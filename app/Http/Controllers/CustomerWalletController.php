<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CreditTransaction; // Make sure this Model exists and points to your new table
use App\Models\WalletTopupRequest; // Make sure this Model exists and points to your new table
use App\Models\Order; // Assuming you have an Order model for spending transactions
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage; // Make sure this is included for file paths

class CustomerWalletController extends Controller
{
    /**
     * Shows the customer's account/wallet settings page with transaction history data.
     */
    public function index()
    {
        $user = Auth::user();

        // 1. Fetch the latest 50 credit transactions for the authenticated user
        $transactions = CreditTransaction::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(50) // Limit to a reasonable number to prevent slow loading
            ->get();
            
        // 2. Pass the authenticated user and transactions to the view
        return view('customer.account', compact('user', 'transactions'));
    }
    
    public function account()
    {
        // Get the authenticated user
        $user = Auth::user();

        // 1. Get APPROVED Top-Up Transactions
        // We only show 'approved' requests in the customer's history
        $topUps = WalletTopupRequest::where('user_id', $user->id)
                                    ->where('status', 'approved')
                                    ->orderBy('processed_at', 'desc')
                                    ->get();

        // Map Top-Up data to a unified structure
        $topUpTransactions = $topUps->map(function($topUp) use ($user) {
            // Calculate the balance *before* this transaction (for display consistency)
            // NOTE: For simplicity, we assume the 'new_balance' column is not used 
            // in the database and calculate it based on the current balance and the transaction sequence.
            // **A complete system would ideally log the balance_after in the DB.**
            
            // For this response, we calculate the balance by reversing the transaction chain.
            // Since we sort all transactions later, we will fill this in the Blade view.
            
            return [
                'created_at' => Carbon::parse($topUp->processed_at), // Use the approval time
                'type' => 'Top-Up',
                'amount' => (float) $topUp->amount,
                'reason' => 'Credit Top Up (Req ID: ' . $topUp->id . ')',
                'balance_before' => null, // Placeholder to be calculated later
            ];
        });


        // 2. Get Spending Transactions (Example: Completed Orders)
        $spending = Order::where('customer_id', $user->id)
                         ->where('status', 'completed') // Assuming 'completed' orders use credit
                         ->where('total_paid_with_credit', '>', 0) // Only include orders paid with credit
                         ->orderBy('created_at', 'desc')
                         ->get();

        // Map Spending data to a unified structure
        $spendingTransactions = $spending->map(function($order) {
            return [
                'created_at' => Carbon::parse($order->created_at),
                'type' => 'Spend',
                // For a spending transaction, the amount should be positive here, 
                // and the view will display it as a deduction.
                'amount' => (float) $order->total_paid_with_credit, 
                'reason' => 'Order Payment (Order ID: ' . $order->id . ')',
                'balance_before' => null, // Placeholder to be calculated later
            ];
        });

        // 3. Combine and Sort All Transactions by date (Newest first)
        $allTransactions = $topUpTransactions->merge($spendingTransactions)
                                            ->sortByDesc('created_at');


        // 4. Calculate the 'Balance After' for each transaction (Iterating backwards to simulate ledger)
        $currentBalance = (float) $user->credit_balance;
        
        // Reverse the collection to iterate from oldest to newest (bottom of the ledger)
        $transactions = $allTransactions->reverse()->map(function ($transaction) use (&$currentBalance) {
            
            $transaction['balance_after'] = $currentBalance;
            
            if ($transaction['type'] === 'Top-Up') {
                $currentBalance -= $transaction['amount']; // Deduct top-up amount to get balance *before*
            } else { // Type is 'Spend'
                $currentBalance += $transaction['amount']; // Add spend amount (since it was a deduction)
            }
            
            $transaction['balance_before'] = $currentBalance;
            return $transaction;
        })->reverse(); // Reverse back to newest first for display
        

        // Return the view with the user data and the compiled, sorted transactions
        return view('customer.account', compact('user', 'transactions'));
    }

    /**
     * Handles the customer's request to top-up their wallet credit.
     */
    public function requestTopup(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10',
        ]);

        $user = Auth::user();

        // Check for an existing pending request
        $pendingRequest = WalletTopupRequest::where('user_id', $user->id)
                                            ->where('status', 'pending')
                                            ->exists();

        if ($pendingRequest) {
            return redirect()->back()->with('error', 'You already have a pending top-up request. Please wait for the cashier to process it.');
        }

        // Create the new top-up request
        WalletTopupRequest::create([
            'user_id' => $user->id,
            'amount' => $request->input('amount'),
            'status' => 'pending', // Initial status is pending
        ]);

        return redirect()->back()->with('success', 'Your top-up request for ₱' . number_format($request->input('amount'), 2) . ' has been submitted. Please proceed to the cashier.');
    }

    public function viewHistory()
{
    // 1. Get the authenticated user's ID
    $userId = Auth::id();

    // 2. Fetch all credit transactions for that user, ordered newest first
    $transactions = CreditTransaction::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->get();
        
    // 3. Pass the transactions to a partial view to render the history list
    return view('customer.partials.transaction_history', compact('transactions'));
}

    
}