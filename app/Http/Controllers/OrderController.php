<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Customer - View their own orders
    public function index()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }
        
        // Get authenticated user's orders
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)
                      ->with('items')
                      ->latest()
                      ->get();
        
        // Group by status
        $pendingOrders = $orders->filter(function($order) {
            $status = strtolower($order->status);
            return $status === 'pending' || $status === 'new';
        });
        
        $preparingOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'preparing';
        });
        
        $readyOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'ready';
        });
        
        $completedOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'completed';
        });
        
        $cancelledOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'cancelled';
        });
        
        return view('customer.orders', compact(
            'pendingOrders', 
            'preparingOrders', 
            'readyOrders', 
            'completedOrders',
            'cancelledOrders',
            'orders'
        ));
    }
    
    // Admin - View all orders (separate method)
    public function adminIndex()
    {
        // Check if admin
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        // Get ALL orders for admin
        $orders = Order::with('items', 'user')->latest()->get();
        
        // Group by status
        $pendingOrders = $orders->filter(function($order) {
            $status = strtolower($order->status);
            return $status === 'pending' || $status === 'new';
        });
        
        $preparingOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'preparing';
        });
        
        $readyOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'ready';
        });
        
        $completedOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'completed';
        });
        
        $cancelledOrders = $orders->filter(function($order) {
            return strtolower($order->status) === 'cancelled';
        });
        
        return view('admin.orders', compact(
            'pendingOrders', 
            'preparingOrders', 
            'readyOrders', 
            'completedOrders',
            'cancelledOrders',
            'orders'
        ));
    }
    
    // Update order status (for admin)
    public function updateStatus(Request $request, Order $order)
    {
        // Check if admin
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,completed,cancelled,new'
        ]);
        
        $order->update(['status' => $request->status]);
        
        return redirect()->route('admin.orders')->with('success', 'Order status updated!');
    }
    
    // Show single order (for customer)
    public function show(Order $order)
    {
        // Check if user owns this order or is admin
        if (!Auth::check()) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }
        
        $userId = Auth::id();
        if ($order->user_id !== $userId && Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.orders')->with('error', 'Access denied.');
        }
        
        $order->load('items.menuItem');
        return view('customer.orders.show', compact('order'));
    }
    
    // Cancel order (for customer)
    public function cancel(Order $order)
    {
        // Check if user owns this order
        if (!Auth::check()) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }
        
        $userId = Auth::id();
        if ($order->user_id !== $userId) {
            return redirect()->route('customer.orders')->with('error', 'Access denied.');
        }
        
        // Allow cancelling only pending or preparing orders
        $status = strtolower($order->status);
        if (in_array($status, ['pending', 'preparing', 'new'])) {
            $order->update(['status' => 'cancelled']);
            return redirect()->route('customer.orders')->with('success', 'Order #' . $order->order_number . ' cancelled successfully!');
        }
        
        return redirect()->route('customer.orders')->with('error', 'Cannot cancel order that is already ' . $order->status);
    }
    
    // Keep destroy for resource route
    public function destroy(Order $order)
    {
        // Check if admin
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            return redirect()->route('customer.menu')->with('error', 'Access denied.');
        }
        
        $order->delete();
        return redirect()->route('admin.orders')->with('success', 'Order deleted successfully!');
    }
}