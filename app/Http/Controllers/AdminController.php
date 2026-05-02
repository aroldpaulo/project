<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\WalletTopup;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function dashboard()
    {
        // Define pending statuses
        $pendingStatuses = ['new', 'pending', 'preparing'];

        // Get daily sales from cache
        $totalSales = Cache::get('daily_sales', 0.00);

        // Total wallet top-ups today
        $totalTopups = WalletTopup::whereDate('created_at', today())->sum('amount');

        // Count pending orders
        $totalPendingOrdersCount = Order::whereIn('status', $pendingStatuses)->count();

        // Count only TODAY'S COMPLETED ORDERS
        $todayCompletedTransactions = Order::where('status', 'Completed')
            ->whereDate('updated_at', today())
            ->count();
        
        // Get total registered users
        $totalRegisteredUsers = User::count();
        
        // Get today's new registered users
        $todayRegisteredUsers = User::whereDate('created_at', today())->count();
        
        // Get the 3 most recent completed orders
        $recentCompleted = Order::where('status', 'Completed')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
        
        // Get recent registered users (last 5)
        $recentRegisteredUsers = User::latest()->take(5)->get();

        // Get Top Selling Menu Items
        $topSellingItems = DB::table('order_items')
            ->selectRaw('
                menu_items.id,
                menu_items.name,
                menu_items.category,
                menu_items.price,
                SUM(order_items.quantity) as total_sold,
                SUM(order_items.quantity * order_items.unit_price) as total_revenue
            ')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('menu_items', 'order_items.menu_item_id', '=', 'menu_items.id')
            ->where('orders.status', 'Completed')
            ->groupBy('menu_items.id', 'menu_items.name', 'menu_items.category', 'menu_items.price')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalSales',
            'totalTopups',
            'totalPendingOrdersCount',
            'todayCompletedTransactions',
            'totalRegisteredUsers',
            'todayRegisteredUsers',
            'recentCompleted',
            'recentRegisteredUsers',
            'topSellingItems'
        ));
    }

    /**
     * Display menu management page
     */
    public function menu()
    {
        $menuItems = MenuItem::all();
        return view('admin.menu', compact('menuItems'));
    }

    /**
     * Display orders monitoring page
     */
    public function orders()
    {
        // Get all orders grouped by status - FIXED: using 'items' instead of 'orderItems'
        $orders = Order::with(['items' => function($query) {
            $query->with('menuItem');
        }])->latest()->get();
        
        // Fix status queries to match lowercase statuses from your Order model
        $pendingOrders = Order::where('status', 'pending')->orWhere('status', 'new')->get();
        $preparingOrders = Order::where('status', 'preparing')->get();
        $completedOrders = Order::where('status', 'completed')->get();
        $cancelledOrders = Order::where('status', 'cancelled')->get();
        
        return view('admin.orders', compact(
            'orders',
            'pendingOrders',
            'preparingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }

    /**
     * Store new menu item
     */
    public function storeMenuItem(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'status' => 'required|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Generate item code
        $itemCode = 'ITEM-' . strtoupper(substr(md5(time()), 0, 8));
        
        $menuItem = MenuItem::create([
            'item_code' => $itemCode,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'original_quantity' => $request->quantity,
            'category' => $request->category,
            'status' => $request->status,
            'is_available' => $request->status !== 'Out of Stock',
            'low_stock_threshold' => $request->quantity * 0.3
        ]);
        
        // Handle image uploads
        if ($request->hasFile('images')) {
            $imagePaths = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('menu-items', 'public');
                $imagePaths[] = $path;
            }
            $menuItem->images = $imagePaths;
            $menuItem->save();
        }
        
        return redirect()->route('admin.menu')->with('success', 'Menu item added successfully!');
    }

    /**
     * Update menu item
     */
    public function updateMenuItem(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'original_quantity' => 'nullable|integer|min:0',
            'category' => 'required|string',
            'status' => 'required|string',
            'new_images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Update menu item
        $menuItem->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'original_quantity' => $request->original_quantity ?: $request->quantity,
            'category' => $request->category,
            'status' => $request->status,
            'is_available' => $request->status !== 'Out of Stock',
            'low_stock_threshold' => ($request->original_quantity ?: $request->quantity) * 0.3
        ]);
        
        // Handle existing images
        $existingImages = $request->existing_images ?? [];
        
        // Handle new images
        $newImages = [];
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $image) {
                $path = $image->store('menu-items', 'public');
                $newImages[] = $path;
            }
        }
        
        // Combine existing and new images
        $allImages = array_merge($existingImages, $newImages);
        
        // Limit to 3 images
        $allImages = array_slice($allImages, 0, 3);
        
        $menuItem->images = $allImages;
        $menuItem->save();
        
        return redirect()->route('admin.menu')->with('success', 'Menu item updated successfully!');
    }

    /**
     * Delete menu item
     */
    public function destroyMenuItem($id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();
        
        return redirect()->route('admin.menu')->with('success', 'Menu item deleted successfully!');
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();
        
        return redirect()->route('admin.order')->with('success', 'Order status updated successfully!');
    }

    /**
     * Cancel order
     */
    public function cancelOrder(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'cancelled';
        $order->cancellation_reason = $request->reason ?? 'Cancelled by admin';
        $order->save();
        
        return redirect()->route('admin.order')->with('success', 'Order cancelled successfully!');
    }

    /**
     * Logout admin
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}