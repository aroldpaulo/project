<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse; 
use Illuminate\Support\Facades\DB; 
use Illuminate\Validation\Rule; // ADDED: For conditional unique rules

// Renamed class to the conventional AdminUserController
class AdminUser extends Controller 
{
    /**
     * Display a listing of the users (with search and filter).
     */
    public function index(Request $request): View
    {
        // 1. Start with the base query for all users
        $query = User::orderBy('id', 'asc'); 

        // 2. Handle Role Filter
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // 3. Handle Search Query (Name, ID, Email)
        if ($request->filled('search')) {
            $search = $request->search;
            $searchTerm = '%' . $search . '%';

            $query->where(function ($q) use ($searchTerm, $search) {
                $q->where('full_name', 'like', $searchTerm)
                  ->orWhere('email', 'like', $searchTerm);
                
                if (is_numeric($search)) {
                    $q->orWhere('id', $search);
                }
            });
        }
        
        // 4. Fetch the results, using pagination
        $users = $query->paginate(15)->withQueryString(); 
        
        return view('admin.manage-users', compact('users')); 
    }
    
    // --- Store Method (New User Creation) ---

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $role = $request->input('role');
        
        // Define base validation rules
        $rules = [
            'full_name' => 'required|string|max:255', 
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:Customer,Cashier,Admin',
            'initial_balance' => 'nullable|numeric|min:0', // Will only be set for Customers
            
            'phone_number' => 'nullable|string|max:20', 
        ];

        // CONDITIONAL VALIDATION: Require phone_number for Customers
        if ($role === 'Customer') {
            // Overwrite the base rule, adding 'required' and 'unique' constraint
            $rules['phone_number'] = 'required|string|max:20|unique:users';
            // Also ensure initial_balance is numeric if provided
            $rules['initial_balance'] = 'nullable|numeric|min:0.00'; 
        }

        $request->validate($rules);
        
        // 2. Prepare Data
        $creditBalance = 0.00;
        
        // Initial Balance Logic
        if ($role === 'Customer' && $request->filled('initial_balance')) {
            $creditBalance = (float) $request->input('initial_balance');
        }

        $phoneNumber = $request->filled('phone_number') ? $request->input('phone_number') : null;

        // 3. Create the User.
        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password), 
            'role' => $role,
            // SAVE THE INITIAL CREDIT BALANCE
            'credit_balance' => $creditBalance, 
            'status' => 'Active', 
            'email_verified_at' => now(), 
            'phone_number' => $phoneNumber, 
        ]);
        
        // 4. Redirect with a success message back to the user list
        return redirect()->route('admin.manage.users')->with('success', 
            "Successfully created new user: **{$user->full_name}** ({$role}). Initial Balance: ₱" . number_format($creditBalance, 2)
        );
    }

    // --- Update Method (Edit Profile and Balance Adjustment) ---

    /**
     * Update the specified user in storage (handles balance and password).
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // 1. --- Balance Adjustment Logic (from transactionModal) ---
        if ($request->has('transaction_type')) {
            $request->validate([
                'transaction_type' => 'required|in:topup,deduct,reset',
                'amount' => 'nullable|numeric|min:0', 
                'reason' => 'nullable|string|max:255',
            ]);

            // Ensure amount is validated only if it's topup/deduct
            if (in_array($request->input('transaction_type'), ['topup', 'deduct'])) {
                 $request->validate(['amount' => 'required|numeric|min:0.01']);
            }

            $type = $request->input('transaction_type');
            $amount = (float) $request->input('amount', 0);
            $newBalance = (float)($user->credit_balance ?? 0.00); // Ensure float conversion
            $message = '';
            
            DB::beginTransaction();

            try {
                // Balance Adjustment Calculation Logic
                switch ($type) {
                    case 'topup':
                        $newBalance += $amount;
                        $message = "Top-up of ₱" . number_format($amount, 2);
                        break;
                    case 'deduct':
                        $newBalance -= $amount;
                        // Added check for non-negative balance after deduction
                        if ($newBalance < 0) {
                            DB::rollBack();
                            return back()->with('error', "Deduction failed: Amount (₱" . number_format($amount, 2) . ") exceeds current balance.");
                        }
                        $message = "Deduction of ₱" . number_format($amount, 2);
                        break;
                    case 'reset':
                        $newBalance = 0.00;
                        $message = "Credit balance reset to zero";
                        break;
                    default:
                        DB::rollBack();
                        return back()->with('error', 'Invalid transaction type selected.');
                }
            
                // Save the new balance
                $user->credit_balance = $newBalance;
                $user->save();
                
                DB::commit();

                // You should add audit logging here!

                return redirect()->route('admin.manage.users')->with('success', 
                    "User **{$user->full_name}** balance updated. New Balance: ₱" . number_format($newBalance, 2) . ". ($message)"
                );
            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error("Balance Update Error for User ID {$user->id}: " . $e->getMessage());
                return back()->with('error', 'Balance update failed due to a server error.');
            }
        }

        // 2. --- Password Update Logic (if not a balance adjustment) ---
        
        // 🔑 ADMIN PASSWORD RESET LOGIC: 
        // This runs if 'transaction_type' is NOT present, but 'password' IS present.
        if ($request->filled('password')) {
            $request->validate([
                   'password' => ['required', 'string', 'min:8', 'confirmed'],
            ]);

            $user->password = Hash::make($request->password);
            
            // ⭐ CRITICAL: Reset the password_reset_requested flag
            // This clears the highlight in the admin table.
            if ($user->password_reset_requested) {
                $user->password_reset_requested = false;
                $message = " and Password Reset Request status cleared";
            } else {
                $message = "";
            }

            $user->save();
            
            return redirect()->route('admin.manage.users')->with('success', "User **{$user->full_name}** password updated successfully{$message}.");
        }
        
        // 3. --- Profile Field Update Logic (if not balance or password) ---
        
        // This handles updates to: full_name, email, role, status, phone_number
        if ($request->filled('full_name') || $request->filled('email') || $request->filled('role') || $request->filled('status') || $request->filled('phone_number')) {
            
            $rules = [
                'full_name' => 'required|string|max:255', 
                // Ensure email is unique, but ignore the current user's email
                'email' => [
                    'required',
                    'string',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($user->id),
                ],
                'role' => 'required|in:Customer,Cashier,Admin',
                'status' => 'required|in:Active,Inactive,Suspended',
                'phone_number' => 'nullable|string|max:20', 
            ];
            
            $newRole = $request->input('role');

            // CONDITIONAL VALIDATION: Handle Customer-specific fields
            if ($newRole === 'Customer') {
                // Phone number is required for Customers and must be unique (ignoring current user)
                $rules['phone_number'] = [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('users')->ignore($user->id, 'id'),
                ];
            }

            $request->validate($rules);
            
            // Apply the updates
            $user->full_name = $request->input('full_name');
            $user->email = $request->input('email');
            $user->role = $newRole;
            $user->status = $request->input('status');
            
            // Update phone_number, setting to null if not provided and not required (i.e., non-Customer role)
            // It will be guaranteed non-null if the new role is Customer, due to validation.
            $user->phone_number = $request->filled('phone_number') ? $request->input('phone_number') : null;

            // If the role is changed from Customer, clear the phone_number
            if ($user->isDirty('role') && $newRole !== 'Customer') {
                $user->phone_number = null;
            }

            $user->save();
            
            return redirect()->route('admin.manage.users')->with('success', "User **{$user->full_name}** profile details updated successfully.");
        }

        // If no balance adjustment, no password reset, and no other profile fields are handled,
        // we return an error indicating nothing happened.
        return redirect()->route('admin.manage.users')->with('error', 'No change detected or missing update logic.');
    }

    // --- Destroy Method (User Deletion) ---

    /**
     * Remove the specified user from storage.
     * Returns JSON for AJAX, or RedirectResponse for regular requests.
     */
    public function destroy(User $user, Request $request): RedirectResponse|JsonResponse
    {
        // Prevent deleting the currently authenticated user if necessary
        // if ($user->id === auth()->id()) {
        //     return response()->json(['success' => false, 'message' => 'Cannot delete yourself.'], 403);
        // }

        $userName = $user->full_name;
        $userId = $user->id;

        // Perform the deletion
        $user->delete();

        // Check if it was an AJAX request (from the custom delete function in Blade)
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => "User **{$userName}** (ID: {$userId}) successfully deleted.",
            ]);
        }

        // Fallback: Redirect back to the user list for non-AJAX requests
        return redirect()->route('admin.manage.users')->with('success', 
            "User **{$userName}** (ID: {$userId}) successfully deleted."
        );
    }
}