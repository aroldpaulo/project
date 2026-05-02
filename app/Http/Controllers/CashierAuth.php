<?php

namespace App\Http\Controllers;

use App\Models\WalletTopup;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; // Required for password handling
use Illuminate\Support\Facades\Storage; // Required for profile picture handling
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Validation\Rule; // Required for unique validation

class CashierAuth extends Controller
{
    /**
     * Show the Cashier login form.
     */

    public function index()
    {
        // Define pending statuses
        $pendingStatuses = ['new', 'pending', 'preparing'];

        // Total sales today: sum of total_amount from all completed orders for today
        // This automatically resets to zero at 12 AM (midnight) due to the date filter
        $totalSales = Order::where('status', 'Completed')
            ->whereDate('updated_at', today())
            ->sum('total_amount');

        // Total wallet top-ups today (same logic: sum for today, resets naturally at midnight)
        $totalTopups = WalletTopup::whereDate('created_at', today())->sum('amount');

        // Count pending orders
        $totalPendingOrdersCount = Order::whereIn('status', $pendingStatuses)->count();

        // Count only TODAY’S COMPLETED ORDERS
        $todayCompletedTransactions = Order::where('status', 'Completed')
            ->whereDate('updated_at', today())
            ->count();
        
        // Get the 3 most recent completed orders
        $recentCompleted = Order::where('status', 'Completed')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
    

        return view('cashier.dashboard', compact(
            'totalSales',
            'totalTopups',
            'totalPendingOrdersCount',
            'todayCompletedTransactions',
            'recentCompleted'
        ));
    }


    public function showLoginForm(): View|RedirectResponse
    {
        // If the user is already authenticated, redirect them to their dashboard
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role === 'Cashier') {
                return redirect()->route('cashier.dashboard');
            }
        }
        
        // Show the login form view
        return view('cashier.login');
    }

    /**
     * Handle Cashier login request.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $errorBag = 'cashier';

        // Attempt to log in the user
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();

            // 1. Check Role: Ensure the authenticated user is a 'Cashier'.
            if ($user->role === 'Cashier') {
                return redirect()->intended(route('cashier.dashboard'));
            } else {
                // 2. Unauthorized Role: Log out non-cashier users.
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Throw validation exception with the 'cashier' error bag
                throw ValidationException::withMessages([
                    'email' => ['Access denied. This portal is for cashiers only.'],
                ])->errorBag($errorBag);
            }
        }

        // 3. Failed Credentials
        // Throw validation exception with the 'cashier' error bag
        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ])->errorBag($errorBag);
    }
    
    // ====================================================================
    // NEW METHODS FOR CASHIER ACCOUNT SETTINGS
    // ====================================================================

    /**
     * Show the cashier account settings page. (Fixes Image 4a95d2.png)
     */
    public function showAccount(): View
    {
        $user = Auth::user(); 
        return view('cashier.settings', compact('user'));
    }

    /**
     * Handle the request to update the cashier's profile details AND password.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $validationRules = [
            'full_name' => ['required', 'string', 'max:100'],
            'phone_number' => [
                'required', 
                'string', 
                'max:15', // Max length rule applied here
                Rule::unique('users')->ignore($user->id), 
            ],
            'profile_picture' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Max 2MB
        ];

        $messages = [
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
            
            // Check if the password is actually new
            if ($request->password && !Hash::check($request->password, $user->password)) {
                 $user->password = Hash::make($request->password);
                 $passwordChanged = true;
            } else if (!$request->password) {
                // Handles case where current password was filled, but new password was empty
                $attemptingPasswordChange = false;
            }
        }

        // Only save if something changed
        if ($user->isDirty() || $passwordChanged) {
            $user->save();
        }


        // --- Dynamic Success Message ---
        $message = '';
        $dataChangesString = '';
        
        if (!empty($dataChanges)) {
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
            $message = 'No changes were saved.';
        }


        // 4. Redirect back with the customized success message
        return redirect()->route('cashier.settings')->with('success', $message);
    }

    /**
     * Log the Cashier out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // Redirect to the home page (where the customer login form usually is)
        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}