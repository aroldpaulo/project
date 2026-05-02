<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'menu_item_id',
        'item_name',
        'price',
        'unit_price',
        'quantity'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'quantity' => 'integer'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function menuItem()
    {
        return $this->belongsTo(MenuItem::class, 'menu_item_id');
    }

    // Simple method to calculate total
    public function getTotalAttribute()
    {
        return $this->price * $this->quantity;
    }

    // Formatted total
    public function getFormattedTotalAttribute()
    {
        return '₱' . number_format($this->total, 2);
    }
}