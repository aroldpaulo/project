<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\MenuItem;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CustomerMenuController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category', 'all');
        
        // Get ALL menu items (both available and out of stock)
        $menuItems = MenuItem::query();
        
        // Filter by category if specified
        if ($category !== 'all') {
            $menuItems = $menuItems->where('category', $category);
        }
        
        $menuItems = $menuItems->get();
        
        // Get all categories for filter (from ALL items)
        $categories = MenuItem::select('category')
                            ->distinct()
                            ->pluck('category');
        
        // Get authenticated user info
        $user = Auth::user();
        
        return view('customer.menu', compact('menuItems', 'categories', 'category', 'user'));
    }
    
    public function customerOrders()
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('customer.login')->with('error', 'Please login first.');
        }
        
        $userId = Auth::id();
        $orders = Order::where('user_id', $userId)
                      ->with('items')
                      ->latest()
                      ->get();
        
        return view('customer.orders', compact('orders'));
    }
    
    public function processOrder(Request $request)
    {
        Log::info('=== ORDER PROCESSING START ===');
        Log::info('Request data:', $request->all());
        
        DB::beginTransaction();
        
        try {
            // 1. Get authenticated user
            $user = Auth::user();
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Please login first'
                ], 401);
            }
            
            Log::info('Processing order for user:', [
                'id' => $user->id, 
                'name' => $user->full_name,
                'balance' => $user->credit_balance
            ]);
            
            // 2. Validate items
            if (empty($request->items) || !is_array($request->items)) {
                return response()->json([
                    'success' => false,
                    'message' => 'No items in cart'
                ], 400);
            }
            
            // 3. Check stock availability for all items BEFORE processing
            $insufficientStock = [];
            $total = 0;
            
            foreach ($request->items as $item) {
                $menuItem = MenuItem::find($item['menu_item_id']);
                
                if (!$menuItem) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Item not found: ' . $item['item_name']
                    ], 404);
                }
                
                // Check if item has enough quantity
                if ($menuItem->quantity < $item['quantity']) {
                    $insufficientStock[] = [
                        'item' => $item['item_name'],
                        'available' => $menuItem->quantity,
                        'requested' => $item['quantity']
                    ];
                }
                
                $total += ($item['price'] * $item['quantity']);
            }
            
            if (!empty($insufficientStock)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Insufficient stock for some items.',
                    'insufficient_stock' => $insufficientStock
                ], 400);
            }
            
            Log::info('Total calculated:', ['total' => $total]);
            
            // 4. Check payment method
            $paymentMethod = $request->payment_method ?? 'credit';
            
            // 5. For credit payment, check balance
            if ($paymentMethod === 'credit') {
                if ($user->credit_balance < $total) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Insufficient credit balance. Need ₱' . number_format($total - $user->credit_balance, 2) . ' more.'
                    ], 400);
                }
            }
            
            // 6. Generate order number
            $orderCount = Order::count() + 1;
            $orderNumber = 'ORD' . str_pad($orderCount, 4, '0', STR_PAD_LEFT);
            
            // 7. Create order
            $order = Order::create([
                'order_number' => $orderNumber,
                'order_code' => $orderNumber,
                'user_id' => $user->id,
                'customer_name' => $user->full_name,
                'order_type' => $request->order_type ?? 'Take-Out',
                'total_amount' => $total,
                'special_notes' => $request->special_notes ?? '',
                'payment_method' => $paymentMethod,
                'status' => 'New' // Changed from 'new' to 'pending'
            ]);
            
            Log::info('Order created:', ['order_id' => $order->id]);
            
            // 8. Create order items and reduce stock
            foreach ($request->items as $item) {
                $menuItem = MenuItem::find($item['menu_item_id']);
                
                // Reduce stock
                $menuItem->quantity -= $item['quantity'];
                $menuItem->save();
                
                // Update status based on new quantity
                if ($menuItem->quantity <= 0) {
                    $menuItem->status = 'Out of Stock';
                    $menuItem->is_available = false;
                } elseif ($menuItem->low_stock_threshold && $menuItem->quantity <= $menuItem->low_stock_threshold) {
                    $menuItem->status = 'Low Stock';
                    $menuItem->is_available = true;
                } else {
                    $menuItem->status = 'In Stock';
                    $menuItem->is_available = true;
                }
                $menuItem->save();
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['menu_item_id'],
                    'item_name' => $item['item_name'],
                    'price' => $item['price'],
                    'unit_price' => $item['price'],
                    'quantity' => $item['quantity']
                ]);
                
                Log::info('Stock reduced for item:', [
                    'item' => $item['item_name'],
                    'quantity_reduced' => $item['quantity'],
                    'remaining_stock' => $menuItem->quantity
                ]);
            }
            
            // 9. Process payment if credit
            if ($paymentMethod === 'credit') {
                $user->credit_balance -= $total;
                $user->save();
                
                Log::info('Credit deducted. New balance:', ['balance' => $user->credit_balance]);
            }
            
            DB::commit();
            
            Log::info('=== ORDER PROCESSING SUCCESS ===');
            
            return response()->json([
                'success' => true,
                'order_number' => $orderNumber,
                'credit_deduction' => ($paymentMethod === 'credit'),
                'new_balance' => $user->credit_balance,
                'message' => 'Order #' . $orderNumber . ' placed successfully!'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order error: ' . $e->getMessage());
            Log::error('Stack trace:', ['trace' => $e->getTraceAsString()]);
            
            return response()->json([
                'success' => false,
                'message' => 'Order failed: ' . $e->getMessage()
            ], 500);
        }
    }
    
    public function cancelOrder(Request $request)
    {
        Log::info('=== CANCELLATION REQUEST STARTED ===');
        
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login first.'
            ], 401);
        }
        
        $userId = Auth::id();
        
        try {
            $data = $request->validate([
                'order_id' => 'required|integer',
                'reason' => 'nullable|string|max:500'
            ]);
            
            $order = Order::where('id', $data['order_id'])
                         ->where('user_id', $userId)
                         ->first();
            
            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found or unauthorized.'
                ], 404);
            }
            
            // Check if order can be cancelled
            $status = strtolower($order->status);
            if (!in_array($status, ['pending', 'preparing', 'new'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'This order can no longer be cancelled.'
                ], 400);
            }
            
            DB::beginTransaction();
            
            // Refund if credit payment
            $refundAmount = 0;
            if ($order->payment_method === 'credit') {
                $refundAmount = $order->total_amount;
                
                $user = User::find($userId);
                if ($user) {
                    $user->credit_balance += $refundAmount;
                    $user->save();
                }
            }
            
            // Restore stock for each item
            foreach ($order->items as $orderItem) {
                $menuItem = MenuItem::find($orderItem->menu_item_id);
                if ($menuItem) {
                    $menuItem->quantity += $orderItem->quantity;
                    
                    // Update status based on new quantity
                    if ($menuItem->quantity <= 0) {
                        $menuItem->status = 'Out of Stock';
                        $menuItem->is_available = false;
                    } elseif ($menuItem->low_stock_threshold && $menuItem->quantity <= $menuItem->low_stock_threshold) {
                        $menuItem->status = 'Low Stock';
                        $menuItem->is_available = true;
                    } else {
                        $menuItem->status = 'In Stock';
                        $menuItem->is_available = true;
                    }
                    $menuItem->save();
                    
                    Log::info('Stock restored for item:', [
                        'item' => $orderItem->item_name,
                        'quantity' => $orderItem->quantity,
                        'new_stock' => $menuItem->quantity
                    ]);
                }
            }
            
            // Update order status
            $order->update([
                'status' => 'cancelled',
                'cancellation_reason' => $data['reason'] ?? null,
                'refund_amount' => $refundAmount,
                'cancelled_at' => now()
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Order cancelled successfully.' . 
                            ($refundAmount > 0 ? ' ₱' . number_format($refundAmount, 2) . ' refunded.' : ''),
                'order_number' => $order->order_number,
                'refund_amount' => $refundAmount,
                'new_balance' => $user->credit_balance ?? 0
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Cancellation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel order.'
            ], 500);
        }
    }
    
    // Remove old methods that are no longer needed
    public function setTempUser(Request $request)
    {
        // This method is no longer needed
        return redirect()->route('customer.login')->with('error', 'Please login with your account.');
    }
    
    public function selectUser(Request $request)
    {
        // This method is no longer needed
        return redirect()->route('customer.login')->with('error', 'Please login with your account.');
    }
    
    public function logoutUser()
    {
        // Use the standard logout instead
        Auth::logout();
        return redirect()->route('customer.login')->with('info', 'Logged out successfully.');
    }
}