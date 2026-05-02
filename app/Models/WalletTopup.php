<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletTopup extends Model 
{
    // ... other code ...

    protected $table = 'credit_transactions'; // Only needed if model name doesn't match table name

    protected $fillable = [
        'user_id',
        'cashier_id',
        'amount',
        'type',        // Needed for credit_transactions table: 'Top-Up' or 'Deduction'
        'new_balance', // Needed for credit_transactions table
        'reason',      // Needed for credit_transactions table
        'cash_tendered' // You need to ensure this column exists in the credit_transactions table or define a new table for top-ups
    ];
    
    // ... other code ...
}