<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    protected $fillable = [
        'order_number',
        'order_code',
        'user_id',
        'customer_name',
        'total_amount',
        'cash_tendered',
        'change_due',
        'order_type',
        'status',
        'special_notes',
        'payment_method',
        'cancellation_reason',
        'refund_amount',
        'cancelled_at'
    ];

    protected $casts = [
        'cancelled_at' => 'datetime',
        'refund_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'cash_tendered' => 'decimal:2',
        'change_due' => 'decimal:2'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Ensure consistent status (always lowercase)
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($order) {
            // Ensure status is always lowercase
            if ($order->status) {
                $order->status = strtolower($order->status);
            }
        });
    }

    // Add this method for status badges in views
    public function getStatusBadgeAttribute()
    {
        $badgeClasses = [
            'pending' => 'bg-primary',
            'preparing' => 'bg-warning text-dark',
            'ready' => 'bg-info',
            'completed' => 'bg-success',
            'cancelled' => 'bg-danger',
            'new' => 'bg-secondary'
        ];

        $status = strtolower($this->status);
        $class = $badgeClasses[$status] ?? 'bg-secondary';
        return "<span class='badge {$class}'>{$this->status}</span>";
    }

    // Add this method to check if order can be cancelled
    public function getCanBeCancelledAttribute()
    {
        return in_array(strtolower($this->status), ['pending', 'preparing', 'new']);
    }

    // Add this method to check if order is cancelled
    public function getIsCancelledAttribute()
    {
        return strtolower($this->status) === 'cancelled';
    }

    // Add this method to check if order is complete
    public function getIsCompleteAttribute()
    {
        return strtolower($this->status) === 'completed';
    }

    // Add formatted total amount
    public function getFormattedTotalAttribute()
    {
        return '₱' . number_format($this->total_amount, 2);
    }
}