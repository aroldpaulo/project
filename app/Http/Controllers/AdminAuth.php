<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use App\Models\Order;
use App\Models\WalletTopup;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB; 

class AdminAuth extends Controller
{
    public function index()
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

        // Get Top Selling Menu Items using DB facade
        // NOTE: This assumes you have run a migration to add 'is_available' to 'menu_items'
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
            // Temporarily commented out this line to prevent errors if you haven't run the migration yet.
            // ->where('menu_items.is_available', true) 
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

    // VVVVVV THESE FUNCTIONS WERE MOVED INSIDE THE CLASS VVVVVV
    
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $errorBag = 'admin';

        // Attempt to log in the user
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $request->session()->regenerate();

            // 1. Check Role: Ensure the authenticated user is an 'Admin'.
            if ($user->role === 'Admin') {
                return redirect()->intended(route('admin.dashboard'));
            } else {
                // 2. Unauthorized Role: Log out non-admin users.
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                // Throw validation exception with the 'admin' error bag
                throw ValidationException::withMessages([
                    'email' => ['Access denied. This portal is for administrators only.'],
                ])->errorBag($errorBag);
            }
        }

        // 3. Failed Credentials
        // Throw validation exception with the 'admin' error bag
        throw ValidationException::withMessages([
            'email' => ['The provided credentials do not match our records.'],
        ])->errorBag($errorBag);
    }

    /**
     * Log the Admin out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
} // <-- This is the class closing brace.