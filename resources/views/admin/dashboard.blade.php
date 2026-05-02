<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="admin.css">

</head>
<body class="min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-danger fs-4 fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-gear-fill me-2"></i>CHIBUGAN Admin Panel
            </a>
            <div class="d-flex align-items-center">
            <span class="text-secondary fw-semibold me-4 d-none d-md-inline">
                <i class="bi bi-person-circle me-1"></i> Admin: {{ Auth::user()->full_name ?? '' }}
            </span>
            <form method="POST" action="{{ route('admin.logout') }}" class="m-0 p-0">
                @csrf
                <button type="submit" class="btn btn-link logout-warning text-sm fw-semibold text-decoration-none p-0 bg-transparent border-0" style="vertical-align: baseline;">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
        </div>
    </nav>

    {{-- UPDATED ADMIN NAVIGATION BAR --}}
    <div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
        <div class="container-fluid px-4 d-flex overflow-x-auto">
            <a href="{{ route('cashier.dashboard') }}" class="btn btn-success py-3 px-4 rounded-0 fw-bolder border-0 text-white">
                <i class="bi bi-cash-coin me-1"></i> Cashier Panel
            </a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-danger py-3 px-4 rounded-0 fw-bold border-0">
                <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
            </a>
            <a href="{{ route('admin.manage.users') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-people-fill me-1"></i> Manage Users
            </a>
            <a href="{{ route('admin.menu') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-list-nested me-1"></i> Menu Management
            </a>
            <a href="{{ route('admin.order') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Order Monitoring
            </a>
            <a href="#" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75 d-none d-lg-flex">
                <i class="bi bi-gear-wide-connected me-1"></i> Settings
            </a>
        </div>
    </div>
    {{-- END UPDATED ADMIN NAVIGATION BAR --}}
 <div class="container-fluid px-4 mt-4 pb-5">

        <div id="dashboard" class="mb-5">
            <h2 class="fs-3 fw-bold text-danger mb-4"><i class="bi bi-bar-chart-line-fill me-2"></i> System Overview</h2>

            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-4">
                
                <div class="col">
                    <div class="card card-admin info-card-success p-4">
                        <p class="mb-1 text-uppercase fw-semibold">Today's Sales</p>
                        <h3 class="fs-2 fw-bolder">₱ {{ number_format($totalSales, 2) }}</h3>
                     
                    </div>
                </div>

                <div class="col">
                    <div class="card card-admin info-card-primary p-4">
                        <p class="mb-1 text-uppercase fw-semibold">Active Orders</p>
                        <h3 class="fs-2 fw-bolder">{{ $totalPendingOrdersCount }}</h3>
                        <span class="text-sm"><i class="bi bi-clock-fill"></i> Average wait: 8 mins</span>
                    </div>
                </div>
                
                <div class="col">
                    <div class="card card-admin info-card-warning p-4">
                        <p class="mb-1 text-uppercase fw-semibold">Low Stock Items</p>
                        <h3 class="fs-2 fw-bolder"></h3>
                        <span class="text-sm"><i class="bi bi-exclamation-triangle-fill"></i> Needs re-order</span>
                    </div>
                </div>

            <div class="col">
    <div class="card card-admin bg-white p-4 text-dark">
        <div class="d-flex justify-content-between align-items-start mb-2">
            <p class="mb-0 text-uppercase fw-semibold">Registered Users</p>
        </div>
        
        <h3 class="fs-2 fw-bolder mb-1" id="totalRegisteredUsers">{{ $totalRegisteredUsers }}</h3>
        
        <span class="text-sm text-secondary" id="todayUsersText">
            <i class="bi bi-person-plus-fill"></i> 
        </span>
    </div>
</div>
 
          

            </div>
        </div>
    </div>
</div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card card-admin bg-white p-4 h-100">
                        <h4 class="fs-5 fw-bold text-danger mb-3 border-bottom pb-2">Sales Trend (Last 7 Days)</h4>
                        <div class="text-center py-5 bg-light rounded-3 text-secondary">
                            
                            <p class="mt-3 mb-0">Static Placeholder for a Revenue Line Chart</p>
                        </div>
                    </div>
                </div>

                    <div class="col-lg-4">
    <div class="card card-admin bg-white p-4 h-100">
        <h4 class="fs-5 fw-bold text-danger mb-3 border-bottom pb-2">Top Selling Items</h4>
        <ul class="list-group list-group-flush">
            @foreach($topSellingItems as $index => $item)
                <li class="list-group-item d-flex justify-content-between align-items-center fw-semibold">
                    {{ $item->name }}
                    <span class="badge {{ $index == 0 ? 'bg-danger' : 'bg-secondary' }} rounded-pill">
                        {{ $item->total_sold }} Sold
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</div>