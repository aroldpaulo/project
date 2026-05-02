<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\WalletTopup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Define pending statuses
        $pendingStatuses = ['new', 'pending', 'preparing'];

        // Total sales today: sum of total_amount from all completed orders for today
        // This automatically resets to zero at 12 AM (midnight) due to the date filter
        $totalSales = Order::where('status', 'Completed')
            ->whereDate('updated_at', today())
            ->sum('total_amount');

        // Total wallet top-ups today (same logic: sum for today, resets naturally at midnight)
        $totalTopups = WalletTopup::whereDate('created_at', today())->sum('amount');

        // Count pending orders
        $totalPendingOrdersCount = Order::whereIn('status', $pendingStatuses)->count();

        // Count only TODAY’S COMPLETED ORDERS
        $todayCompletedTransactions = Order::where('status', 'Completed')
            ->whereDate('updated_at', today())
            ->count();
        
        // Get the 3 most recent completed orders
        $recentCompleted = Order::where('status', 'Completed')
            ->orderBy('updated_at', 'desc')
            ->take(3)
            ->get();
    

        return view('cashier.dashboard', compact(
            'totalSales',
            'totalTopups',
            'totalPendingOrdersCount',
            'todayCompletedTransactions',
            'recentCompleted'
        ));
    }
}