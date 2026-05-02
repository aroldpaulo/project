<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Monitoring | CHIBUGAN Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .order-card {
            border-left: 4px solid #007bff;
            transition: transform 0.2s;
        }
        .order-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .order-column-preparing .order-card {
            border-left-color: #ffc107;
        }
        .order-column-completed .order-card {
            border-left-color: #28a745;
        }
        .order-column-cancelled .order-card {
            border-left-color: #dc3545;
        }
        .nav-active {
            position: relative;
        }
        .nav-active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: white;
        }
        .logout-warning:hover {
            color: #dc3545 !important;
        }
        .status-badge {
            font-size: 0.7rem;
            padding: 3px 6px;
        }
        .order-column {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body class="min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-danger fs-4 fw-bold" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-gear-fill me-2"></i>CHIBUGAN Admin Panel
            </a>
            <div class="d-flex align-items-center">
                <span class="text-secondary fw-semibold me-4 d-none d-md-inline">
                    <i class="bi bi-person-circle me-1"></i> Admin: {{ Auth::user()->full_name ?? 'Admin User' }}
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

   <div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
    <div class="container-fluid px-4 d-flex overflow-x-auto">
        <a href="{{ route('cashier.dashboard') }}" class="btn btn-success py-3 px-4 rounded-0 fw-bolder border-0 text-white">
            <i class="bi bi-cash-coin me-1"></i> Cashier Panel
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
        </a>
        <a href="{{ route('admin.manage.users') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-people-fill me-1"></i> Manage Users
        </a>
        <a href="{{ route('admin.menu') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-list-nested me-1"></i> Menu Management
        </a>
        <a href="{{ route('admin.order') }}" class="btn nav-active btn-danger py-3 px-4 rounded-0 border-0">
            <i class="bi bi-bell-fill me-1"></i> Order Monitoring
        </a>
    </div>
</div>

    <div class="container-fluid px-4 mt-4 pb-5">

        <h1 class="fs-2 fw-bold text-danger mb-4 border-bottom pb-3 d-flex justify-content-between align-items-center">
            <span><i class="bi bi-grid-3x3-gap-fill me-2"></i> Real-time Order Monitoring Board</span>
            <a href="{{ route('admin.order') }}" class="btn btn-outline-danger fw-bold">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh
            </a>
        </h1>

        <!-- SUCCESS/ERROR MESSAGES -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- DEBUG INFO - REMOVE AFTER TESTING -->
        <div class="alert alert-warning mb-4">
            <strong>Debug Info:</strong> 
            Total Orders: {{ $orders->count() }} | 
            Pending/New: {{ $pendingOrders->count() }} |
            Preparing: {{ $preparingOrders->count() }} |
            Completed: {{ $completedOrders->count() }} |
            Cancelled: {{ $cancelledOrders->count() }}
        </div>

        <!-- ALL 4 COLUMNS IN ONE ROW -->
        <div class="row g-4">

            <!-- PENDING/NEW ORDERS -->
            <div class="col-lg-3 col-md-6">
                <div class="order-column p-3 rounded shadow-sm">
                    <h3 class="fs-5 fw-bold text-primary mb-3">
                        <i class="bi bi-plus-circle me-2"></i> Pending/New ({{ $pendingOrders->count() }})
                    </h3>
                    
                    @forelse($pendingOrders as $order)
                    <div class="card order-card p-3 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <span class="fw-bolder fs-6 text-primary">{{ $order->order_number }}</span>
                            <div>
                                <span class="badge bg-dark">{{ $order->order_type }}</span>
                                <span class="badge bg-info status-badge">{{ ucfirst($order->status) }}</span>
                            </div>
                        </div>
                        <p class="mb-1 small">Customer: <strong>{{ $order->customer_name }}</strong></p>
                        <p class="mb-2 small">Total: <span class="fw-bold text-danger">₱ {{ number_format($order->total_amount, 2) }}</span></p>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $order->created_at->diffForHumans() }}</small>
                        
                        <!-- PENDING: Start Preparing or Cancel -->
                        <div class="mt-2 text-center">
                            <div class="row g-2">
                                <div class="col-6">
                                    <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="preparing">
                                        <button type="submit" class="btn btn-sm btn-outline-primary w-100 fw-bold">
                                            <i class="bi bi-arrow-right"></i> Start
                                        </button>
                                    </form>
                                </div>
                                <div class="col-6">
                                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold" 
                                                onclick="return confirm('Cancel order {{ $order->order_number }}?')">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox display-6"></i>
                        <p class="mt-2">No pending orders</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- PREPARING ORDERS -->
            <div class="col-lg-3 col-md-6">
                <div class="order-column order-column-preparing p-3 rounded shadow-sm">
                    <h3 class="fs-5 fw-bold text-warning mb-3">
                        <i class="bi bi-clock-history me-2"></i> Preparing ({{ $preparingOrders->count() }})
                    </h3>
                    
                    @forelse($preparingOrders as $order)
                    <div class="card order-card p-3 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <span class="fw-bolder fs-6 text-warning">{{ $order->order_number }}</span>
                            <div>
                                <span class="badge bg-dark">{{ $order->order_type }}</span>
                                <span class="badge bg-warning text-dark status-badge">Preparing</span>
                            </div>
                        </div>
                        <p class="mb-1 small">Customer: <strong>{{ $order->customer_name }}</strong></p>
                        <p class="mb-2 small">Total: <span class="fw-bold text-danger">₱ {{ number_format($order->total_amount, 2) }}</span></p>
                        <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $order->created_at->diffForHumans() }}</small>
                        
                        <!-- PREPARING: Mark as Completed or Cancel -->
                        <div class="mt-2 text-center">
                            <div class="row g-2">
                                <div class="col-6">
                                    <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="btn btn-sm btn-outline-warning w-100 fw-bold">
                                            <i class="bi bi-check"></i> Complete
                                        </button>
                                    </form>
                                </div>
                                <div class="col-6">
                                    <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger w-100 fw-bold" 
                                                onclick="return confirm('Cancel order {{ $order->order_number }}?')">
                                            <i class="bi bi-x-circle"></i> Cancel
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-clock display-6"></i>
                        <p class="mt-2">No orders preparing</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- COMPLETED ORDERS -->
            <div class="col-lg-3 col-md-6">
                <div class="order-column order-column-completed p-3 rounded shadow-sm">
                    <h3 class="fs-5 fw-bold text-success mb-3">
                        <i class="bi bi-check-circle-fill me-2"></i> Completed ({{ $completedOrders->count() }})
                    </h3>

                    @forelse($completedOrders as $order)
                    <div class="card order-card p-3 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <span class="fw-bolder fs-6 text-success">{{ $order->order_number }}</span>
                            <div>
                                <span class="badge bg-dark">{{ $order->order_type }}</span>
                                <span class="badge bg-success status-badge">Completed</span>
                            </div>
                        </div>
                        <p class="mb-1 small">Customer: <strong>{{ $order->customer_name }}</strong></p>
                        <p class="mb-2 small">Total: <span class="fw-bold text-danger">₱ {{ number_format($order->total_amount, 2) }}</span></p>
                        <small class="text-muted"><i class="bi bi-check-all me-1"></i> Completed: {{ $order->updated_at->diffForHumans() }}</small>
                        
                        <!-- COMPLETED: No Actions -->
                        <div class="mt-2 text-center">
                            <span class="badge bg-success p-2">
                                <i class="bi bi-check-circle me-1"></i> ORDER COMPLETED
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-check-circle display-6"></i>
                        <p class="mt-2">No completed orders</p>
                    </div>
                    @endforelse
                </div>
            </div>

            <!-- CANCELLED ORDERS -->
            <div class="col-lg-3 col-md-6">
                <div class="order-column order-column-cancelled p-3 rounded shadow-sm">
                    <h3 class="fs-5 fw-bold text-danger mb-3">
                        <i class="bi bi-x-circle-fill me-2"></i> Cancelled ({{ $cancelledOrders->count() }})
                    </h3>

                    @forelse($cancelledOrders as $order)
                    <div class="card order-card p-3 shadow-sm mb-3">
                        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                            <span class="fw-bolder fs-6 text-danger">{{ $order->order_number }}</span>
                            <div>
                                <span class="badge bg-dark">{{ $order->order_type }}</span>
                                <span class="badge bg-secondary status-badge">Cancelled</span>
                            </div>
                        </div>
                        <p class="mb-1 small">Customer: <strong>{{ $order->customer_name }}</strong></p>
                        <p class="mb-1 small">Total: <span class="fw-bold text-danger">₱ {{ number_format($order->total_amount, 2) }}</span></p>
                        @if($order->cancellation_reason)
                        <p class="mb-1 small text-muted">
                            <i class="bi bi-chat-left-text me-1"></i> Reason: {{ $order->cancellation_reason }}
                        </p>
                        @endif
                        @if($order->refund_amount > 0)
                        <p class="mb-2 small">
                            <span class="badge bg-success">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>
                                Refunded: ₱{{ number_format($order->refund_amount, 2) }}
                            </span>
                        </p>
                        @endif
                        <small class="text-muted"><i class="bi bi-clock me-1"></i> {{ $order->created_at->format('M j, g:i A') }}</small>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-x-circle display-6"></i>
                        <p class="mt-2">No cancelled orders</p>
                    </div>
                    @endforelse
                </div>
            </div>

        </div>

    </div>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container-fluid px-4 text-center">
            <small>&copy; 2025 CHIBUGAN Admin System. Built with Laravel.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-hide success message after 5 seconds
        const successAlert = document.querySelector('.alert-success');
        if (successAlert) {
            setTimeout(() => {
                successAlert.classList.remove('show');
                setTimeout(() => {
                    successAlert.remove();
                }, 300);
            }, 5000);
        }
    </script>
</body>
</html>