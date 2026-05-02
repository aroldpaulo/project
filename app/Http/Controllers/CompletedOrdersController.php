<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class CompletedOrdersController extends Controller
{
    public function index(Request $request)
    {
        // Check and reset daily sales based on current date
        $today = Carbon::today()->toDateString();
        $last_reset_date = Cache::get('last_reset_date');
        if ($last_reset_date !== $today) {
            Cache::put('daily_sales', 0.00);
            Cache::put('last_reset_date', $today);
        }

        // Query only completed orders from today (resets display when date changes)
        $query = Order::with('user')->where('status', 'Completed')->whereDate('updated_at', $today);

        // Search by order_code, customer name (via user), or date (within today)
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($userQuery) use ($search) {
                      $userQuery->where('full_name', 'like', "%{$search}%");
                  })
                  ->orWhereDate('updated_at', $search);
            });
        }

        // Filter by date (must be today or within today's range)
        if ($request->has('date') && !empty($request->date)) {
            $query->whereDate('updated_at', $request->date);
        }

        $orders = $query->paginate(10);
        $daily_sales = Cache::get('daily_sales', 0.00);

        return view('cashier.completed_orders', compact('orders', 'daily_sales'));
    }
}