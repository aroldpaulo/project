<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PendingOrdersController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->where('status', '!=', 'Completed')->paginate(10);
        return view('cashier.pending_orders', compact('orders'));
    }

    public function complete($id)
    {
        $order = Order::findOrFail($id);
        $order->update(['status' => 'Completed']);

        // Add to daily sales cache
        $current_sales = Cache::get('daily_sales', 0.00);
        Cache::put('daily_sales', $current_sales + $order->total_amount);

        return redirect()->route('cashier.completed_orders.index')->with('success', 'Order completed successfully!');
    }
}