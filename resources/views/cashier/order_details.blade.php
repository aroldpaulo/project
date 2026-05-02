<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Cashier Operations - Order Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="casheir.css">
</head>
<body class="min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top z-index-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-success fs-4 fw-bold" href="#">
                <i class="bi bi-shop me-2"></i>CHIBUGAN Cashier Panel 
            </a>
            <div class="d-flex align-items-center">
                <a class="logout-warning text-sm fw-semibold text-decoration-none" href="../../index.html">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="bg-dark shadow-sm sticky-top z-index-top" style="top: 66px;">
        <div class="container-fluid px-4 d-flex">
            
            
            <a href="dashboard.html" class="btn py-3 px-4 rounded-0 fw-bold border-0 text-white" >
                <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
            </a>
            <a href="{{ route('pending_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Pending Orders ()
            </a>
            <a href="{{ route('completed_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-check2-circle me-1"></i> Completed Orders
            </a>
            <a href="customer-wallet.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-credit-card-fill me-1"></i> Customer Wallet
            </a>
        </div>
    </div>

    <div class="container px-4 mt-4 pb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fs-2 fw-bold text-dark"><i class="bi bi-file-text me-2 text-success"></i> Order Details: {{ $order->order_code }}</h1>
            <a href="{{ $order->status == 'Completed' ? route('completed_orders.index') : route('pending_orders.index') }}" class="btn btn-outline-secondary fw-semibold"><i class="bi bi-arrow-left me-1"></i> Back to Queue</a>
        </div>
        
        <div class="row g-4">
            
            <div class="col-lg-8">
                
                <div class="card card-pos bg-white p-4 mb-4 border-start border-warning border-5">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="fs-4 fw-bold mb-1">Order Status</h3>
                            <span class="badge bg-{{ $order->status == 'Completed' ? 'success' : 'warning' }} text-white fw-bold p-3 fs-6">{{ $order->status }}</span>
                        </div>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="mb-0 text-secondary fw-semibold">Customer:</p>
                            <p class="fs-5 fw-bold">{{ $order->user->full_name ?? 'N/A' }} (ID: {{ $order->user_id ?? 'N/A' }})</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0 text-secondary fw-semibold">Source / Table:</p>
                            <p class="fs-5 fw-bold text-info">{{ $order->order_type == 'Dine-In' ? 'Table Order' : 'Online Order' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-0 text-secondary fw-semibold">Time Placed:</p>
                            <p class="fs-5 fw-bold">{{ $order->created_at ? $order->created_at->format('g:i A (M d, Y)') : 'N/A' }}</p>
                        </div>
                    </div>
                </div>

                <div class="card card-pos bg-white p-4">
                    <h3 class="fs-4 fw-bold text-success mb-3 border-bottom pb-2"><i class="bi bi-list-check me-2"></i> Itemized List ({{ $order->orderItems->count() }} Items)</h3>
                    
                    <ul class="list-group list-group-flush">
                        @forelse($order->orderItems as $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                            <div class="flex-grow-1">
                                <span class="badge bg-dark me-2">x {{ $item->quantity }}</span>
                                <span class="fw-bold fs-5">{{ $item->menuItem->name ?? 'Unknown Item' }}</span>
                            </div>
                            <div class="text-end">
                                <p class="mb-0 text-dark fw-semibold">₱ {{ number_format($item->unit_price * $item->quantity, 2) }}</p>
                                <small class="text-muted fst-italic">{{ $order->special_notes ?? 'No special requests' }}</small>
                            </div>
                        </li>
                        @empty
                        <li class="list-group-item px-0 py-3">
                            <span class="text-muted">No items found for this order.</span>
                        </li>
                        @endforelse
                    </ul>
                </div>
                
            </div>
            
            <div class="col-lg-4">
                <div class="card card-pos bg-white p-4 sticky-top" style="top: 120px;">
                    
                    <h3 class="fs-4 fw-bold text-success mb-3 border-bottom pb-2"><i class="bi bi-currency-peso me-2"></i> Payment Summary</h3>
                    
                    <div class="space-y-2 py-4 border-top border-bottom mb-4">
                        <div class="d-flex justify-content-between fw-semibold">
                            <span>Subtotal:</span>
                            <span>₱ {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-sm text-secondary">
                            <span>VAT (0%):</span>
                            <span>₱ 0.00</span>
                        </div>

                        <div class="d-flex justify-content-between fs-3 fw-bold text-danger pt-2">
                            <span>GRAND TOTAL:</span>
                            <span>₱ {{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                    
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