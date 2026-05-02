<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderDetailsController extends Controller
{
    public function show($order_code)
    {
        $order = Order::with(['user', 'orderItems.menuItem'])->where('order_code', $order_code)->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Order not found.');
        }

        return view('order_details', compact('order'));
    }
}