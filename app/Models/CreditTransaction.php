<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditTransaction extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'credit_transactions';

    /**
     * The attributes that are mass assignable.
     * These must match the columns in your database migration for credit_transactions.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'cashier_id',
        'type', // 'Top-Up' or 'Deduction'
        'amount',
        'new_balance',
        'reason',
        // Note: 'cash_tendered' is NOT in your credit_transactions migration,
        // so it is excluded here.
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'new_balance' => 'decimal:2',
    ];

    // Relationships
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cashier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }
}