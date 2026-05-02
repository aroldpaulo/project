<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;

class CustomerAuth extends Controller
{
    /**
     * Show the customer account settings page.
     */
    public function showAccount(): View
    {
        $user = Auth::user(); 
    $transactions = $user->transactions ?? collect();  
    return view('customer.account', compact('user', 'transactions'));
}

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($user->role === 'Cashier') {
                return redirect()->route('cashier.dashboard');
            }
            if ($user->role === 'Customer') {
                return redirect()->route('customer.dashboard');
            }
            
            Auth::logout();
            return redirect()->route('home')->withErrors(['error' => 'Invalid user role detected.']);
        }
        
        return view('index'); 
    }

    /**
     * Handle user registration request (Customer sign up).
     */
   public function register(Request $request): RedirectResponse
    {
        // 1. Validation (aligned with common form fields)
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            // UPDATED: Added max length validation for phone_number
            'phone_number' => ['required', 'string', 'max:15'], 
        ], [
            'email.unique' => 'This email is already registered. Please login.',
        ]);

        // 2. Create the User (Saves to Database)
        $user = User::create([
            'full_name' => $request->name,
            'email' => $request->email,
            'role' => 'Customer', 
            'password' => Hash::make($request->password),
            'phone_number' => $request->phone_number,
        ]);

        // 3. Redirect to the home page (where the login form is shown) 
        return redirect()->route('home')->with('success', 'Your account has been created successfully. Please log in.'); 
    }


    /**
     * Handle an incoming authentication request for customers.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->role === 'Customer') {
                return redirect()->intended(route('customer.dashboard'));
            } else {
                // Deny access to Admin/Cashier accounts via the customer portal
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                throw ValidationException::withMessages([
                    'email' => 'Access denied. This portal is for customers only.',
                ]);
            }
        }

        // If login fails
        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Handle the request to update the customer's profile details AND password.
     * Includes logic for dynamic success messages.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validationRules = [
            'full_name' => ['required', 'string', 'max:100'],
            'phone_number' => [
                'required', 
                'string', 
                // UPDATED: Added max length validation for phone_number
                'max:15', 
                Rule::unique('users')->ignore($user->id), 
            ],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Max 2MB
        ];

        $messages = [
            // ADDED CUSTOM MESSAGE FOR PHONE NUMBER MAX LENGTH
            'phone_number.max' => 'The phone number cannot exceed 15 digits/characters.',
        ];
        $dataChanges = [];
        $passwordChanged = false;

        // Check if password fields are present (i.e., the user is trying to change their password)
        $attemptingPasswordChange = $request->filled('current_password') || $request->filled('password');

        if ($attemptingPasswordChange) {
            $validationRules['current_password'] = ['required', 'string'];
            $validationRules['password'] = ['required', 'string', 'min:8', 'confirmed', 'different:current_password'];
            $messages['password.different'] = 'The new password must be different from the current password.';
        }

        // 1. Run Validation
        $request->validate($validationRules, $messages);


        // --- Profile Picture Logic ---
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profiles', $fileName, 'public');

            // Delete old profile picture
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }
            $user->profile_picture = $path;
            $dataChanges[] = 'Profile Picture';
        }

        // --- Personal Details Logic ---
        if ($user->full_name !== $request->full_name) {
            $user->full_name = $request->full_name;
            $dataChanges[] = 'Full Name';
        }
        
        if ($user->phone_number !== $request->phone_number) {
            $user->phone_number = $request->phone_number;
            $dataChanges[] = 'Phone Number';
        }

        
        // --- Password Update Logic (Optional) ---
        if ($attemptingPasswordChange) {
             // Verify Current Password
            if (!Hash::check($request->current_password, $user->password)) {
                // Throw a ValidationException linked to the 'current_password' field
                throw ValidationException::withMessages([
                    'current_password' => 'The current password provided is incorrect.',
                ]);
            }
            
            // Check if the password is actually new (to prevent unnecessary hashing/saving)
            if ($request->password && !Hash::check($request->password, $user->password)) {
                 $user->password = Hash::make($request->password);
                 $passwordChanged = true;
            } else if (!$request->password) {
                // If current_password was filled, but new password was empty (validation should catch this, but just in case)
                $attemptingPasswordChange = false;
            }
        }

        // Only save if something changed (to fire fewer model events)
        if ($user->isDirty() || $passwordChanged) {
            $user->save();
        }


        // --- Dynamic Success Message ---
        $message = '';
        $dataChangesString = '';
        
        if (!empty($dataChanges)) {
            // Join the list of changes with commas and ' and '
            $lastChange = array_pop($dataChanges);
            $dataChangesString = !empty($dataChanges) 
                ? implode(', ', $dataChanges) . ' and ' . $lastChange
                : $lastChange;
        }

        if ($passwordChanged && $dataChangesString) {
            $message = "Profile details ($dataChangesString) and your **password** have been updated successfully!";
        } elseif ($passwordChanged) {
            $message = 'Your **password** has been changed successfully!';
        } elseif ($dataChangesString) {
            $message = "Profile details ($dataChangesString) have been updated successfully!";
        } else {
             // Fallback if nothing changed
            $message = 'No changes were saved.';
        }


        // 4. Redirect back with the customized success message
        return redirect()->route('customer.account')->with('success', $message);
    }

    /**
     * Handles the customer's request to reset their password (Admin-Mediated).
     */
    public function requestPasswordReset(Request $request): RedirectResponse
    {
        // 1. Validate that the email is provided and exists
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        // 2. Find the user by email
        $user = User::where('email', $request->email)->first();

        // 3. Set the flag (Assumes 'password_reset_requested' column exists in 'users' table)
        if ($user && $user->role === 'Customer') {
            $user->password_reset_requested = true;
            $user->save();
        }

        // 4. Redirect with a generic success message for security and instructions
        return redirect()->route('home')->with([
            'password_request_sent' => true,
            'email_requested' => $user->email ?? 'your account',
            'status' => 'We have received your request. An administrator will review it and contact you shortly.',
        ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}