<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CreditTransaction; 
use App\Models\WalletTopupRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class custWalletController extends Controller
{
    /**
     * Display the cashier wallet interface, showing pending requests.
     */
    public function index()
    {
        // Fetch pending top-up requests with necessary user details
        $pendingRequests = WalletTopupRequest::where('status', 'pending')
            ->with('user:id,full_name,phone_number') 
            ->get();
            
        // Get the selected user from the session, if any
        $selectedUser = session('selected_user');

        return view('cashier.customer_wallet', compact('pendingRequests', 'selectedUser'));
    }

    /**
     * Search for users based on ID, name, or phone number.
     */
    public function find(Request $request) 
    { 
        $request->validate([
            'search' => 'required'
        ]);

        $users = User::where('id', $request->search)
            ->orWhere('full_name', 'LIKE', "%{$request->search}%")
            ->orWhere('phone_number', 'LIKE', "%{$request->search}%")
            ->orWhere('email', 'LIKE', "%{$request->search}%") 
            ->get();

        if ($users->count() == 1) {
            session(['selected_user' => $users->first()]);
            return redirect()->route('cashier.wallet.index')->with('user_selected', true);
        } elseif ($users->count() > 1) {
            // Return to view to allow selection from multiple results
            return view('cashier.customer_wallet', compact('users'));
        } else {
            session()->forget('selected_user');
            return redirect()->route('cashier.wallet.index')->with('error', 'No user found matching the search criteria.');
        }
    }
    
    /**
     * Select a specific user from the search results.
     */
    public function select(Request $request) 
    { 
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($request->user_id);
        session(['selected_user' => $user]);

        return redirect()->route('cashier.wallet.index')->with('user_selected', true); 
    }

    /**
     * Clear the currently selected user from the session.
     */
    public function clear() 
    {
        session()->forget('selected_user');
        return redirect()->route('cashier.wallet.index');
    }

    /**
     * Process a manual (cash) top-up for a selected user.
     */
    public function topup(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'amount'  => 'required|numeric|min:1',
            'cash'    => 'required|numeric|min:1|gte:amount'
        ]);

        $user = User::findOrFail($request->user_id);
        $amount = $request->amount;
        $cashierId = Auth::id();

        DB::transaction(function () use ($user, $amount, $cashierId) {
            // 1. Update user balance
            $user->credit_balance += $amount;
            $user->save();
            
            // 2. Log the transaction
            // The 'created_at' timestamp is automatically set here to the current server time (e.g., 11:50 PM).
            CreditTransaction::create([
                'user_id' => $user->id,
                'cashier_id' => $cashierId,
                'type' => 'Top-Up',
                'amount' => $amount,
                'new_balance' => $user->credit_balance,
                'reason' => 'Manual Cashier Top-Up',
            ]);
        });

        // Refresh the selected user's data in the session
        session(['selected_user' => $user->fresh()]);

        return redirect()
            ->route('cashier.wallet.index')
            ->with('success', 'Wallet successfully topped up!')
            ->with('user_selected', true);
    }
    
    /**
     * Process and approve a pending top-up request initiated by the customer.
     */
   public function approveRequest(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'request_id' => 'required|exists:wallet_topup_requests,id',
        ]);

        $topupRequest = WalletTopupRequest::findOrFail($request->request_id);

        if ($topupRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $user = User::findOrFail($topupRequest->user_id);
        $amount = $topupRequest->amount;
        $cashierId = Auth::id();

        DB::transaction(function () use ($user, $amount, $cashierId, $topupRequest) {
            // 1. Update user balance
            $user->credit_balance += $amount;
            $user->save(); 

            // 2. Log the transaction
            // The 'created_at' timestamp is automatically set here to the current server time (e.g., 11:50 PM).
            CreditTransaction::create([ 
                'user_id' => $user->id,
                'cashier_id' => $cashierId,
                'type' => 'Top-Up',
                'amount' => $amount,
                'new_balance' => $user->credit_balance, 
                'reason' => 'Customer Requested Top-Up Approved (Req ID: ' . $topupRequest->id . ')',
            ]);

            // 3. Mark the request as approved
            $topupRequest->status = 'approved';
            $topupRequest->cashier_id = $cashierId;
            // We explicitly set the processing time here to the current moment.
            $topupRequest->processed_at = now(); 
            $topupRequest->save();
        });

        // Refresh the selected user session data if this user was being viewed
        if (session('selected_user') && session('selected_user')->id == $user->id) {
            session(['selected_user' => $user->fresh()]);
        }
        
        return redirect()->route('cashier.wallet.index')
            ->with('success', "Top-up for {$user->full_name} (₱" . number_format($amount, 2) . ") approved successfully!");
    }
    
    /**
     * Decline and remove a pending top-up request initiated by the customer.
     * Note: For auditing, consider changing the status to 'declined' instead of deleting.
     */
    public function declineRequest(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'request_id' => 'required|exists:wallet_topup_requests,id',
        ]);

        $topupRequest = WalletTopupRequest::with('user:id,full_name')->findOrFail($request->request_id);
        
        if ($topupRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $userName = $topupRequest->user->full_name;
        $amount = $topupRequest->amount;
        
        // 1. Mark as Declined (Best Practice for Audit)
        // If you prefer the original logic (delete), use $topupRequest->delete();

        DB::transaction(function () use ($topupRequest, $request) {
            $topupRequest->status = 'declined'; // Set to 'declined'
            $topupRequest->cashier_id = Auth::id(); // Record who declined it
            $topupRequest->processed_at = now();
            $topupRequest->save();
        });


        // 2. Clear selected user if this was the one being viewed
        if (session('selected_user') && session('selected_user')->id == $topupRequest->user_id) {
            session()->forget('selected_user');
        }

        return redirect()->route('cashier.wallet.index')
            ->with('success', "Top-up request for {$userName} (₱" . number_format($amount, 2) . ") has been declined.");
    }
}