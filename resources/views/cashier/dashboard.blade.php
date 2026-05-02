<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Cashier Operations - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="casheir.css">
    
    <style>

    </style>
</head>
<body class="min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top z-index-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-success fs-4 fw-bold" href="#">
                <i class="bi bi-shop me-2"></i>CHIBUGAN  Cashier Panel 
            </a>
            <div class="d-flex align-items-center">
            
            </div>
        </div>
    </nav>

    {{-- UPDATED CASHIER NAVIGATION BAR --}}
    <div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
    <div class="container-fluid px-4 d-flex overflow-x-auto">
        
        {{-- CONDITIONAL ADMIN LINK: This check relies on the corrected isAdmin() method in User.php --}}
        @if (Auth::user()->isAdmin())
            <a href="{{route('admin.dashboard')}}" class="btn btn-danger py-3 px-4 rounded-0 fw-bolder border-0 text-white" >
                <i class="bi bi-gear-fill me-1"></i> Admin Panel
            </a>
        @endif
        
        {{-- CASHIER DASHBOARD LINK (Highlighted as the active page) --}}
        <a href="{{route('cashier.dashboard')}}" class="btn py-3 px-4 rounded-0 fw-bold border-0 text-white" style="background-color: #198754;">
            <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
        </a>
        
        {{-- ... other cashier links below ... --}}
          <a href="{{ route('cashier.pending_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Pending Orders 
            </a>
            <a href="{{ route('cashier.completed_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-check2-circle me-1"></i> Completed Orders
            </a>
            <a href="{{ route('cashier.wallet.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-credit-card-fill me-1"></i> Customer Wallet
            </a>
        <a href="{{ route('cashier.settings') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-credit-card-fill me-1"></i> Settings
        </a>
    </div>
</div>
    {{-- END UPDATED CASHIER NAVIGATION BAR --}}

    <div class="container-fluid px-4 mt-4 pb-5">
        <h1 class="fs-2 fw-bold text-dark mb-4"><i class="bi bi-speedometer2 me-2 text-success"></i> Operations Dashboard</h1>
        <p class="text-secondary mb-4">A high-level overview of key operational metrics for today.</p>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4 mb-5 h-100">
            
            <div class="col-sm-6 col-lg-3">
                <div class="card card-pos kpi-card p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-secondary fw-semibold mb-1">Total Sales</p>
                            <h2 class="display-5 fw-bolder text-success">₱ {{ number_format($totalSales, 2) }}</h2> <!-- Now shows daily sales from cache -->
                        </div>
                        <i class="bi bi-graph-up-arrow display-4 text-success opacity-50"></i>
                    </div>
                    <small class="text-muted mt-2">Target: ₱ 5,000.00</small>
                </div>
            </div>
<div class="col-sm-6 col-lg-3">
    <div class="card card-pos kpi-card p-4 bg-white border-start border-warning border-4">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <p class="text-uppercase text-secondary fw-semibold mb-1">Pending Orders</p>
                <h2 class="display-5 fw-bolder text-warning">
                    {{ $totalPendingOrdersCount }}

                </h2>
            </div>
            <i class="bi bi-bell display-4 text-warning opacity-50"></i>
        </div>
        <small class="text-muted mt-2">Review required</small>
    </div>
</div>

            
            <div class="col-sm-6 col-lg-3 h-100">
                <div class="card card-pos kpi-card p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-secondary fw-semibold mb-1">Total Transactions</p>
                            <h2 class="display-5 fw-bolder text-dark">
    {{ $todayCompletedTransactions }}
</h2>

                        </div> 
                        <i class="bi bi-receipt display-4 text-dark opacity-50"></i>
                    </div>
                    <small class="text-muted mt-2">Completed & Pending</small>
                </div>
            </div>
            
            <div class="col-sm-6 col-lg-3 h-100">
                <div class="card card-pos kpi-card p-4 bg-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-uppercase text-secondary fw-semibold mb-1">Wallet Top-Ups</p>
                            <h2 class="display-5 fw-bolder text-primary">₱ {{ number_format($totalTopups, 2) }}</h2>                        
                        <i class="bi bi-wallet2 display-4 text-primary opacity-50"></i>
                         </div>
                    </div>
                    <small class="text-muted mt-2">Total credit added</small>
                </div>
            </div>
        </div>

        <div class="row g-4">
            
            <div class="col-lg-6">
                <div class="card card-pos bg-white p-4 h-100">
                    <h3 class="fs-4 fw-bold text-dark mb-3 border-bottom pb-2"><i class="bi bi-clock-history me-2 text-dark"></i> Recent Completed Transactions</h3>
           <ul class="list-group list-group-flush">
    @forelse($recentCompleted as $order)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div class="fw-semibold">T-ID: #{{ $order->id }}</div>

            <div class="text-end">
                <span class="badge 
                    @if($order->payment_method === 'Cash') bg-success 
                    @elseif($order->payment_method === 'Online') bg-info 
                    @else bg-secondary 
                    @endif
                    me-2">
                    {{ $order->payment_method }}
                </span>

                <span class="fw-bold text-success">₱ {{ number_format($order->total_amount, 2) }}</span>
            </div>
        </li>
    @empty
        <li class="list-group-item text-center text-muted">
            No completed transactions yet.
        </li>
    @endforelse
</ul>


                    <a href="{{ route('cashier.completed_orders.index') }}" class="btn btn-sm btn-outline-secondary mt-3">View All Completed Orders <i class="bi bi-arrow-right"></i></a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card card-pos bg-white p-4 h-100">
                    <h3 class="fs-4 fw-bold text-dark mb-3 border-bottom pb-2"><i class="bi bi-fire me-2 text-danger"></i> Top Selling Items (Today)</h3>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">1. Chicken Adobo</div>
                            <span class="badge bg-secondary rounded-pill">15 sold</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">2. Rice (Cup)</div>
                            <span class="badge bg-secondary rounded-pill">12 sold</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">3. Pork Sinigang</div>
                            <span class="badge bg-secondary rounded-pill">10 sold</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">4. Iced Tea</div>
                            <span class="badge bg-secondary rounded-pill">9 sold</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="fw-semibold">5. Leche Flan</div>
                            <span class="badge bg-secondary rounded-pill">8 sold</span>
                        </li>
                    </ul>
                </div>
            </div>
            
        </div>
        
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container-fluid px-4 text-center">
            <small>&copy; 2025 CHIBUGAN POS System. Static Mockup.</small>
        </div>
    </footer>

</body>
</html>