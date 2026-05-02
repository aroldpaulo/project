<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Customer Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .menu-item-card {
            transition: transform 0.2s, box-shadow 0.2s;
            border: none;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            height: 100%;
        }
        .menu-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
        }
        .out-of-stock {
            opacity: 0.7;
            cursor: not-allowed;
            border: 1px dashed #dc3545 !important;
        }
        .nav-pills .nav-link.active {
            background-color: #198754;
            color: white;
        }
        .price-tag {
            color: #2c3e50;
        }
        .order-panel {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            position: sticky;
            top: 100px;
        }
        .summary-row {
            padding: 8px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .credit-balance {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 4px 6px rgba(25, 135, 84, 0.2);
        }
        .buy-now-btn {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            border: none;
            transition: all 0.3s;
        }
        .buy-now-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(25, 135, 84, 0.3);
        }
        .buy-now-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .add-to-order-btn {
            background: #198754;
            color: white;
            border: none;
            transition: all 0.3s;
        }
        .add-to-order-btn:hover {
            background: #157347;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(25, 135, 84, 0.2);
        }
        .add-to-order-btn:disabled {
            background: #6c757d;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        .menu-item-image {
            height: 150px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px 8px 0 0;
            background-color: #f8f9fa;
        }
        .image-container {
            position: relative;
            height: 150px;
            overflow: hidden;
            border-radius: 8px 8px 0 0;
        }
        .status-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            z-index: 1;
        }
        .no-image-placeholder {
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f8f9fa;
            border-radius: 8px 8px 0 0;
        }
        .no-image-placeholder i {
            font-size: 3rem;
            color: #adb5bd;
        }
        .btn-process {
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            color: white;
            border: none;
            transition: all 0.3s;
            font-weight: 600;
        }
        .btn-process:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(25, 135, 84, 0.3);
        }
        .alert-success-custom {
            background: linear-gradient(135deg, #d1e7dd 0%, #f8f9fa 100%);
            border: 1px solid #198754;
            color: #0f5132;
        }
        .quantity-display {
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 12px;
            display: inline-block;
        }
        .quantity-good {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        .quantity-low {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }
        .quantity-out {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .stock-warning {
            background-color: #fff3cd;
            border: 1px solid #ffeaa7;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            margin-top: 5px;
        }
        .cart-quantity-controls {
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .cart-quantity-btn {
            width: 24px;
            height: 24px;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
        }
        .cart-quantity-value {
            min-width: 30px;
            text-align: center;
            font-weight: bold;
        }
        .out-of-stock-card {
            opacity: 0.7;
            border: 1px dashed #dc3545 !important;
        }
        .profile-pic {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            margin-right: 8px;
        }
        .profile-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgb(223, 223, 223);
            color: white;
            font-size: 25px;
            margin-right: 8px;
            line-height: 1;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            margin-top: -3px;
        }
    </style>
</head>
<body>
    <!-- REMOVED HIDDEN INPUTS - Using Auth::user() instead -->

<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
    <div class="container">
        
        <a class="navbar-brand fw-bold" href="{{ route('customer.menu') }}">
            @php
                $user = Auth::user();
                $hasProfilePicture = $user->profile_picture && Storage::disk('public')->exists($user->profile_picture);
                $profileImagePath = $hasProfilePicture ? Storage::url($user->profile_picture) : null;
            @endphp
            
            @if ($hasProfilePicture)
                <img src="{{ $profileImagePath }}" alt="Profile Picture" class="profile-pic">
            @else
                <i class="bi bi-person-circle profile-icon"></i>
            @endif
            CHIBUGAN Menu
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                data-bs-target="#navbarNav" aria-controls="navbarNav" 
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                                        <li class="nav-item"><a class="nav-link active" href="{{ route('customer.dashboard') }}" aria-current="page"><i class="bi bi-house-door-fill me-1"></i>Dashboard</a></li>

                    <a class="nav-link active" href="{{ route('customer.menu') }}" aria-current="page">
                        <i class="bi bi-list-check me-1"></i>Menu
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.orders') }}">
                        <i class="bi bi-clock-history me-1"></i>My Orders
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('customer.account') }}">
                        <i class="bi bi-person-circle me-1"></i>Account
                    </a>
                </li>
                @auth
                <li class="nav-item">
                    <span class="nav-link text-warning fw-bold">
                        <i class="bi bi-credit-card-fill me-1"></i>
                        ₱{{ number_format(Auth::user()->credit_balance, 2) }}
                    </span>
                </li>
                @endauth
               
            </ul>
        </div>
    </div>
</nav>

<div class="container-fluid pos-container p-4">
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="menu-panel h-100">
                <h2 class="fs-5 fw-bold mb-3 text-dark">
                    <i class="bi bi-list-task me-2"></i> Menu Items
                    <small class="text-muted fs-6">(From Admin Database)</small>
                </h2>

                @auth
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-person-check-fill me-2"></i>
                    Ordering as: <strong>{{ Auth::user()->full_name }}</strong> | 
                    Credit Balance: <strong>₱{{ number_format(Auth::user()->credit_balance, 2) }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endauth

                <ul class="nav nav-pills mb-3 bg-light p-2 rounded-3" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('customer.menu', ['category' => 'all']) }}" 
                           class="nav-link fw-bold text-dark {{ isset($category) && $category == 'all' ? 'active' : '' }}">
                            All Items
                        </a>
                    </li>
                    @foreach($categories as $cat)
                    <li class="nav-item" role="presentation">
                        <a href="{{ route('customer.menu', ['category' => $cat]) }}" 
                           class="nav-link fw-bold text-dark {{ isset($category) && $category == $cat ? 'active' : '' }}">
                            {{ $cat }}
                        </a>
                    </li>
                    @endforeach
                </ul>

                <div class="available-items-section">
                    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3" id="availableItemsContainer">
                        @php
                            // Separate available and out-of-stock items
                            $availableItems = [];
                            $outOfStockItems = [];
                            
                            foreach($menuItems as $item) {
                                $isAvailable = $item->quantity > 0 && $item->is_available;
                                if ($isAvailable) {
                                    $availableItems[] = $item;
                                } else {
                                    $outOfStockItems[] = $item;
                                }
                            }
                            
                            // Combine: available items first, then out-of-stock items
                            $displayItems = array_merge($availableItems, $outOfStockItems);
                        @endphp
                        
                        @forelse($displayItems as $item)
                        @php
                            $isAvailable = $item->quantity > 0 && $item->is_available;
                            $quantityClass = 'quantity-good';
                            
                            if (!$isAvailable) {
                                $quantityClass = 'quantity-out';
                            } elseif ($item->status == 'Low Stock') {
                                $quantityClass = 'quantity-low';
                            }
                            
                            $maxQuantity = $isAvailable ? $item->quantity : 0;
                        @endphp
                        <div class="col">
                            <div class="card menu-item-card p-3 text-center h-100 {{ !$isAvailable ? 'out-of-stock-card' : '' }}" 
                                 data-name="{{ $item->name }}" data-price="{{ $item->price }}">
                                
                                <!-- Image Display Area -->
                                <div class="image-container">
                                    @if($item->images && count($item->images) > 0)
                                        @if(count($item->images) > 1)
                                            <!-- Carousel for multiple images -->
                                            <div id="carousel-{{ $item->id }}" class="carousel slide" data-bs-ride="carousel">
                                                <div class="carousel-inner">
                                                    @foreach($item->images as $index => $image)
                                                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                                            <img src="{{ asset('storage/' . $image) }}" 
                                                                 alt="{{ $item->name }}"
                                                                 class="menu-item-image"
                                                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNnB4IiBmaWxsPSIjODk5NmEzIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';">
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @if(count($item->images) > 1)
                                                    <button class="carousel-control-prev" type="button" data-bs-target="#carousel-{{ $item->id }}" data-bs-slide="prev">
                                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Previous</span>
                                                    </button>
                                                    <button class="carousel-control-next" type="button" data-bs-target="#carousel-{{ $item->id }}" data-bs-slide="next">
                                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                                        <span class="visually-hidden">Next</span>
                                                    </button>
                                                    <div class="carousel-indicators">
                                                        @foreach($item->images as $index => $image)
                                                            <button type="button" data-bs-target="#carousel-{{ $item->id }}" 
                                                                    data-bs-slide-to="{{ $index }}" 
                                                                    class="{{ $index === 0 ? 'active' : '' }}"></button>
                                                        @endforeach
                                                    </div>
                                                    <div class="image-counter">
                                                        <i class="bi bi-image"></i> {{ count($item->images) }}
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <!-- Single image -->
                                            <img src="{{ asset('storage/' . $item->first_image) }}" 
                                                 alt="{{ $item->name }}"
                                                 class="menu-item-image"
                                                 onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNnB4IiBmaWxsPSIjODk5NmEzIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';">
                                        @endif
                                        
                                        <!-- Status Badge -->
                                        @if(!$isAvailable)
                                            <span class="badge bg-danger status-badge">SOLD OUT</span>
                                        @elseif($item->status == 'Low Stock')
                                            <span class="badge bg-warning text-dark status-badge">LOW STOCK</span>
                                        @else
                                            <span class="badge bg-success status-badge">AVAILABLE</span>
                                        @endif
                                    @else
                                        <!-- No image placeholder -->
                                        <div class="no-image-placeholder">
                                            <i class="bi bi-cup-hot-fill {{ $isAvailable ? 'text-success' : 'text-muted' }}"></i>
                                            @if(!$isAvailable)
                                                <span class="badge bg-danger status-badge">SOLD OUT</span>
                                            @elseif($item->status == 'Low Stock')
                                                <span class="badge bg-warning text-dark status-badge">LOW STOCK</span>
                                            @else
                                                <span class="badge bg-success status-badge">AVAILABLE</span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                
                                <!-- Item Details -->
                                <div class="card-body p-2">
                                    <h6 class="fw-bold mb-1 {{ !$isAvailable ? 'text-muted' : '' }}">{{ $item->name }}</h6>
                                    <p class="fs-4 fw-bolder mb-1 {{ !$isAvailable ? 'text-muted' : 'text-dark' }}">₱ {{ number_format($item->price, 2) }}</p>
                                    
                                    <!-- Quantity Display -->
                                    <div class="mb-2">
                                        <span class="quantity-display {{ $quantityClass }} fw-bold">
                                            @if(!$isAvailable)
                                                Out of Stock
                                            @else
                                                {{ $item->quantity }} available
                                            @endif
                                        </span>
                                        @if($isAvailable && $item->status == 'Low Stock')
                                            <div class="stock-warning text-warning mt-1">
                                                <i class="bi bi-exclamation-triangle me-1"></i>
                                                Low stock - order soon!
                                            </div>
                                        @endif
                                    </div>
                                    
                                    @if($item->description)
                                        <p class="small text-muted mb-2" style="font-size: 0.8rem; line-height: 1.2;">
                                            {{ Str::limit($item->description, 60) }}
                                        </p>
                                    @endif
                                    
                                    <!-- Quantity Input -->
                                    <div class="d-flex justify-content-center align-items-center gap-2 mt-2 pt-2">
                                        <button class="btn btn-sm btn-outline-secondary minus-btn" data-target="quantity-{{ $item->id }}"
                                                {{ !$isAvailable ? 'disabled' : '' }}>
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="number" 
                                               class="form-control form-control-sm text-center quantity-input" 
                                               id="quantity-{{ $item->id }}"
                                               value="{{ $isAvailable ? '1' : '0' }}" 
                                               min="0" 
                                               max="{{ $maxQuantity }}" 
                                               style="width: 55px;" 
                                               aria-label="Quantity"
                                               data-max-quantity="{{ $item->quantity }}"
                                               {{ !$isAvailable ? 'disabled' : '' }}>
                                        <button class="btn btn-sm btn-outline-secondary plus-btn" data-target="quantity-{{ $item->id }}"
                                                {{ !$isAvailable ? 'disabled' : '' }}>
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="d-grid gap-2 mt-3">
                                        <button class="btn btn-sm w-100 {{ $isAvailable ? 'add-to-order-btn' : 'btn-secondary' }} 
                                            {{ !$isAvailable ? 'disabled' : '' }}" 
                                            data-item-id="{{ $item->id }}"
                                            data-item-name="{{ $item->name }}" 
                                            data-item-price="{{ $item->price }}"
                                            {{ !$isAvailable ? 'disabled' : '' }}>
                                            
                                            @if(!$isAvailable)
                                                <i class="bi bi-x-circle-fill"></i> Sold Out
                                            @else
                                                <i class="bi bi-plus-circle-fill"></i> Add to Order
                                            @endif
                                        </button>
                                        
                                        <button class="btn btn-sm w-100 {{ $isAvailable ? 'buy-now-btn' : 'btn-secondary' }}"
                                            data-item-id="{{ $item->id }}"
                                            data-item-name="{{ $item->name }}" 
                                            data-item-price="{{ $item->price }}"
                                            {{ !$isAvailable ? 'disabled' : '' }}>
                                            
                                            @if(!$isAvailable)
                                                <i class="bi bi-x-circle-fill"></i> Unavailable
                                            @else
                                                <i class="bi bi-lightning-fill"></i> Buy Now
                                            @endif
                                        </button>
                                    </div>
                                    
                                    <!-- Restock Notice for out of stock items -->
                                    @if(!$isAvailable)
                                        <div class="mt-2">
                                            <small class="text-danger">
                                                <i class="bi bi-clock-history me-1"></i>
                                                Check back soon!
                                            </small>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center">
                                <i class="bi bi-info-circle me-2"></i>
                                No items in this category.
                            </div>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Panel -->
        <div class="col-lg-4">
            <div class="order-panel">
                <h2 class="fs-5 fw-bold mb-3 text-success"><i class="bi bi-receipt me-2"></i> Current Order</h2>

                @auth
                <div class="credit-balance">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <small class="opacity-75">Current User:</small>
                            <h6 class="mb-0 fw-bold">{{ Auth::user()->full_name }}</h6>
                        </div>
                        <div class="text-end">
                            <small class="opacity-75">Credit Balance</small>
                            <h4 class="mb-0 fw-bold">₱ {{ number_format(Auth::user()->credit_balance, 2) }}</h4>
                        </div>
                    </div>
                </div>
                @endauth

                <div class="bg-white p-3 rounded mb-3 border border-success">
                    <label for="orderType" class="form-label fw-semibold mb-1">Order Details</label>
                    <div class="input-group mb-2">
                        <select id="orderType" class="form-select">
                            <option value="Take-Out" selected>Take-Out</option>
                            <option value="Dine-In">Dine-In</option>
                        </select>
                    </div>
                    
                    <div class="mb-2">
                        <label for="specialNotes" class="form-label">Special Instructions (Optional)</label>
                        <textarea class="form-control" id="specialNotes" rows="2" 
                                  placeholder="Add any special requests here..."></textarea>
                    </div>
                </div>
                
                <div class="order-item-list p-2 mb-3 bg-white rounded border">
                    <ul class="list-group list-group-flush" id="orderItemsList">
                        <li class="list-group-item text-center text-muted">
                            <i class="bi bi-cart-x me-2"></i>No items added yet
                        </li>
                    </ul>
                </div>
                
                <div class="summary-area mb-3 bg-white p-3 rounded border">
                    <div class="d-flex justify-content-between summary-row">
                        <span>Subtotal:</span>
                        <span class="fw-semibold" id="subtotal">₱ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between summary-row border-bottom mb-2">
                        <span class="fs-4">TOTAL DUE:</span>
                        <span class="fs-4 fw-bolder" id="totalDue">₱ 0.00</span>
                    </div>
                    
                    <div class="mt-3">
                        <div class="auto-credit-badge">
                            <i class="bi bi-wallet2"></i>
                            <span>Auto Credit Payment</span>
                        </div>
                        <small class="text-muted d-block mt-2">
                            Payment will be automatically deducted from your credit balance.
                        </small>
                    </div>
                </div>
                
                @auth
                <button class="btn btn-process w-100 py-3" id="processPaymentBtn">
                    <i class="bi bi-credit-card-fill me-2"></i> Process Order
                </button>
                
                <button class="btn btn-outline-secondary w-100 mt-2" id="clearOrderBtn">
                    <i class="bi bi-trash-fill me-2"></i> Clear Order
                </button>
                @else
                <a href="{{ route('customer.login') }}" class="btn btn-warning w-100 py-3">
                    <i class="bi bi-box-arrow-in-right me-2"></i> Login to Order
                </a>
                @endauth
            </div>
        </div>

    </div>
</div>

<!-- Buy Now Confirmation Modal -->
<div class="modal fade" id="buyNowConfirmModal" tabindex="-1" aria-labelledby="buyNowConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="buyNowConfirmModalLabel">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Purchase
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="bi bi-cart-check-fill text-success" style="font-size: 3rem;"></i>
                </div>
                <h6 class="text-center fw-bold mb-3" id="buyNowItemName"></h6>
                <div class="alert alert-success-custom">
                    <div class="d-flex justify-content-between">
                        <span>Quantity:</span>
                        <span class="fw-bold" id="buyNowQuantity">1</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>Price:</span>
                        <span class="fw-bold" id="buyNowPrice">₱ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2 border-top pt-2">
                        <span class="fw-bold">Total:</span>
                        <span class="fw-bold fs-5" id="buyNowTotal">₱ 0.00</span>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="buyNowSpecialNotes" class="form-label">Special Instructions (Optional)</label>
                    <textarea class="form-control" id="buyNowSpecialNotes" rows="2" 
                              placeholder="Any special requests?"></textarea>
                </div>
                <div class="alert alert-success">
                    <div class="d-flex justify-content-between">
                        <span>Your Credit Balance:</span>
                        <span class="fw-bold" id="buyNowBalance">₱ 0.00</span>
                    </div>
                    <div class="d-flex justify-content-between mt-2">
                        <span>After Purchase:</span>
                        <span class="fw-bold" id="buyNowAfterBalance">₱ 0.00</span>
                    </div>
                </div>
                <div id="stockCheckMessage" class="alert alert-warning d-none">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <span id="stockCheckText">Checking stock availability...</span>
                </div>
                <div class="alert alert-light border mt-3">
                    <small class="text-muted">
                        <i class="bi bi-info-circle me-1"></i>
                        This purchase will be processed immediately using your credit balance.
                        You cannot cancel once confirmed.
                    </small>
                </div>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i> Cancel
                </button>
                <button type="button" class="btn btn-success w-50" id="confirmBuyNowBtn" disabled>
                    <i class="bi bi-check-circle-fill me-2"></i> Confirm & Purchase
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="paymentModalLabel">
                    <i class="bi bi-check-circle-fill me-2"></i> Confirm Your Order
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="fs-6 fw-semibold mb-3 text-dark text-center">
                    Please review your order details before confirming.
                </p>
                <div id="orderSummaryContent">
                    <!-- Order summary will be populated by JavaScript -->
                </div>
                <div class="customer-info mt-3 p-3 bg-light rounded">
                    <h6 class="fw-bold mb-2"><i class="bi bi-person me-2"></i>Ordering as:</h6>
                    <div class="d-flex justify-content-between align-items-center">
                        <span id="customerNameDisplay" class="fw-semibold">{{ Auth::user()->full_name ?? 'Guest' }}</span>
                    </div>
                    <div class="mt-2">
                        <small>Payment Method:</small>
                        <div class="fw-bold text-success">
                            <i class="bi bi-wallet2 me-1"></i> Credit Balance (Auto-deduct)
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer justify-content-between">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-pencil-square me-2"></i> Edit Order
                </button>
                <button type="button" class="btn btn-success fw-bold" id="confirmPaymentBtn" disabled>
                    <i class="bi bi-check-circle-fill me-2"></i> Confirm Order
                </button>
            </div>
        </div>
    </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <h5>CHIBUGAN Carinderia</h5>
                <p>Serving Panabo City with affordable, tasty meals since 1995. Visit us today!</p>
            </div>
            <div class="col-md-6 text-md-end">
                <h5>Contact Us</h5>
                <p>Email: CHIBUGAN@gmail.com | Phone: 0995-102-1259</p>
                <p>Brgy. Cagangohan, Panabo City</p>
            </div>
        </div>
        <hr>
        <p class="text-center mb-0">&copy; 2025 CHIBUGAN. All Rights Reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // ============================================
    // CART FUNCTIONALITY - UPDATED FOR AUTHENTICATED USERS
    // ============================================
    
    let cart = [];
    const paymentMethod = 'credit';
    let currentBuyNowItem = null;
    
    // Helper functions
    function getCurrentUserId() {
        return {{ Auth::id() ?? 'null' }};
    }
    
    function getCurrentUserBalance() {
        return {{ Auth::user()->credit_balance ?? 0 }};
    }
    
    // Get available quantity for an item
    function getItemAvailableQuantity(itemId) {
        const input = document.getElementById(`quantity-${itemId}`);
        if (!input) return 0;
        return parseInt(input.dataset.maxQuantity) || 0;
    }
    
    // Calculate remaining available quantity (total available - already in cart)
    function getRemainingAvailableQuantity(itemId) {
        const totalAvailable = getItemAvailableQuantity(itemId);
        const inCart = cart.find(item => item.id === itemId);
        const cartQuantity = inCart ? inCart.quantity : 0;
        return Math.max(0, totalAvailable - cartQuantity);
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Page loaded. User ID:', getCurrentUserId(), 'Balance:', getCurrentUserBalance());
        
        // Add to order button click
        document.querySelectorAll('.add-to-order-btn:not(.disabled)').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = parseInt(this.dataset.itemId);
                const itemName = this.dataset.itemName;
                const itemPrice = parseFloat(this.dataset.itemPrice);
                const quantityInput = this.closest('.menu-item-card').querySelector('.quantity-input');
                const requestedQuantity = parseInt(quantityInput.value) || 1;
                const availableQuantity = getItemAvailableQuantity(itemId);
                
                // Calculate how many we can actually add
                const remainingAvailable = getRemainingAvailableQuantity(itemId);
                const quantityToAdd = Math.min(requestedQuantity, remainingAvailable);
                
                if (quantityToAdd <= 0) {
                    showToast(`No more ${itemName} available!`, 'warning');
                    return;
                }
                
                if (quantityToAdd < requestedQuantity) {
                    showToast(`Only ${quantityToAdd} ${itemName} added (${remainingAvailable} available)`, 'warning');
                }
                
                addToCart(itemId, itemName, itemPrice, quantityToAdd);
                
                // Reset quantity input to 1
                quantityInput.value = 1;
            });
        });
        
        // Buy Now button click
        document.querySelectorAll('.buy-now-btn:not(:disabled)').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = parseInt(this.dataset.itemId);
                const itemName = this.dataset.itemName;
                const itemPrice = parseFloat(this.dataset.itemPrice);
                const quantityInput = this.closest('.menu-item-card').querySelector('.quantity-input');
                const quantity = parseInt(quantityInput.value) || 1;
                
                showBuyNowConfirmation(itemId, itemName, itemPrice, quantity);
            });
        });
        
        // Plus/Minus buttons
        document.querySelectorAll('.plus-btn').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.dataset.target;
                const input = document.getElementById(targetId);
                if (input && !input.disabled) {
                    const current = parseInt(input.value) || 0;
                    const itemId = targetId.replace('quantity-', '');
                    const maxAvailable = getItemAvailableQuantity(itemId);
                    
                    if (current < maxAvailable) {
                        input.value = current + 1;
                    } else {
                        showToast(`Maximum ${maxAvailable} units available!`, 'warning');
                    }
                }
            });
        });
        
        document.querySelectorAll('.minus-btn').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.dataset.target;
                const input = document.getElementById(targetId);
                if (input && !input.disabled) {
                    const current = parseInt(input.value) || 1;
                    if (current > 1) {
                        input.value = current - 1;
                    }
                }
            });
        });
        
        // Clear order button
        document.getElementById('clearOrderBtn').addEventListener('click', function() {
            if (confirm('Clear current order?')) {
                clearCart();
            }
        });
        
        // Process payment button
        document.getElementById('processPaymentBtn').addEventListener('click', function() {
            // Check if cart has items
            if (cart.length === 0) {
                alert('Your cart is empty! Please add items first.');
                return;
            }
            
            showOrderSummary();
        });

        // Confirm payment button
        document.getElementById('confirmPaymentBtn').addEventListener('click', function() {
            processOrder();
        });
        
        // Confirm buy now button
        document.getElementById('confirmBuyNowBtn').addEventListener('click', function() {
            processBuyNowOrder();
        });
    });
    
    function showBuyNowConfirmation(itemId, itemName, itemPrice, quantity) {
        const userId = getCurrentUserId();
        const userBalance = getCurrentUserBalance();
        const availableQuantity = getItemAvailableQuantity(itemId);
        
        if (!userId) {
            alert('Please login first!');
            window.location.href = '{{ route("customer.login") }}';
            return;
        }
        
        // Check if quantity exceeds available stock
        if (quantity > availableQuantity) {
            alert(`Only ${availableQuantity} units available! Please reduce quantity.`);
            return;
        }
        
        const total = itemPrice * quantity;
        const afterBalance = userBalance - total;
        
        currentBuyNowItem = {
            id: itemId,
            name: itemName,
            price: itemPrice,
            quantity: quantity,
            availableQuantity: availableQuantity
        };
        
        // Update modal
        document.getElementById('buyNowItemName').textContent = itemName;
        document.getElementById('buyNowQuantity').textContent = quantity;
        document.getElementById('buyNowPrice').textContent = `₱ ${itemPrice.toFixed(2)}`;
        document.getElementById('buyNowTotal').textContent = `₱ ${total.toFixed(2)}`;
        document.getElementById('buyNowBalance').textContent = `₱ ${userBalance.toFixed(2)}`;
        document.getElementById('buyNowAfterBalance').textContent = `₱ ${afterBalance.toFixed(2)}`;
        
        // Check stock availability
        checkStockAvailability(itemId, quantity, 'buyNow');
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('buyNowConfirmModal'));
        modal.show();
    }
    
    function checkStockAvailability(itemId, quantity, type = 'cart') {
        // For now, we'll do a simple check
        const availableQuantity = getItemAvailableQuantity(itemId);
        const stockMessage = document.getElementById(type === 'buyNow' ? 'stockCheckText' : 'stockCheckTextCart');
        const stockAlert = document.getElementById(type === 'buyNow' ? 'stockCheckMessage' : 'stockCheckMessageCart');
        const confirmBtn = document.getElementById(type === 'buyNow' ? 'confirmBuyNowBtn' : 'confirmPaymentBtn');
        
        if (quantity > availableQuantity) {
            if (stockMessage) {
                stockMessage.textContent = `Only ${availableQuantity} units available. Please reduce quantity.`;
            }
            if (stockAlert) stockAlert.classList.remove('d-none');
            if (confirmBtn) {
                confirmBtn.disabled = true;
                confirmBtn.className = type === 'buyNow' ? 'btn btn-danger w-50' : 'btn btn-danger fw-bold';
                confirmBtn.innerHTML = type === 'buyNow' 
                    ? '<i class="bi bi-x-circle me-2"></i> Out of Stock' 
                    : '<i class="bi bi-x-circle me-2"></i> Out of Stock';
            }
        } else {
            if (stockAlert) stockAlert.classList.add('d-none');
            
            // Check credit balance
            const userBalance = getCurrentUserBalance();
            let total = 0;
            
            if (type === 'buyNow') {
                total = currentBuyNowItem ? currentBuyNowItem.price * currentBuyNowItem.quantity : 0;
            } else {
                total = getSubtotal();
            }
            
            if (total > userBalance) {
                if (confirmBtn) {
                    confirmBtn.disabled = true;
                    confirmBtn.className = type === 'buyNow' ? 'btn btn-danger w-50' : 'btn btn-danger fw-bold';
                    confirmBtn.innerHTML = type === 'buyNow' 
                        ? '<i class="bi bi-x-circle me-2"></i> Insufficient Credits' 
                        : '<i class="bi bi-x-circle me-2"></i> Insufficient Credits';
                }
            } else {
                if (confirmBtn) {
                    confirmBtn.disabled = false;
                    confirmBtn.className = type === 'buyNow' ? 'btn btn-success w-50' : 'btn btn-success fw-bold';
                    confirmBtn.innerHTML = type === 'buyNow' 
                        ? '<i class="bi bi-check-circle-fill me-2"></i> Confirm & Purchase' 
                        : '<i class="bi bi-check-circle-fill me-2"></i> Confirm Order';
                }
            }
        }
    }
    
    function processBuyNowOrder() {
        if (!currentBuyNowItem) return;
        
        const userId = getCurrentUserId();
        if (!userId) {
            alert('Please login first!');
            return;
        }
        
        const total = currentBuyNowItem.price * currentBuyNowItem.quantity;
        const userBalance = getCurrentUserBalance();
        const availableQuantity = currentBuyNowItem.availableQuantity;
        
        // Double-check stock
        if (currentBuyNowItem.quantity > availableQuantity) {
            alert(`Only ${availableQuantity} units available!`);
            return;
        }
        
        if (total > userBalance) {
            alert('Insufficient credit balance!');
            return;
        }
        
        const orderData = {
            user_id: userId,
            order_type: document.getElementById('orderType').value,
            special_notes: document.getElementById('buyNowSpecialNotes').value || '',
            payment_method: paymentMethod,
            items: [{
                menu_item_id: currentBuyNowItem.id,
                quantity: currentBuyNowItem.quantity,
                item_name: currentBuyNowItem.name,
                price: currentBuyNowItem.price
            }]
        };
        
        console.log('Buy Now Order:', orderData);
        
        // Send to server
        fetch('{{ route("customer.order.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(orderData)
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            console.log('Response:', data);
            if (data.success) {
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('buyNowConfirmModal'));
                if (modal) modal.hide();
                
                alert(`Order #${data.order_number} successful!`);
                
                // Refresh page
                setTimeout(() => window.location.reload(), 1000);
            } else {
                if (data.insufficient_stock) {
                    let message = 'Insufficient stock:\n';
                    data.insufficient_stock.forEach(item => {
                        message += `- ${item.item}: ${item.requested} requested, ${item.available} available\n`;
                    });
                    alert(message);
                } else {
                    alert('Error: ' + data.message);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to place order: ' + (error.message || 'Unknown error'));
        });
    }
    
    function addToCart(id, name, price, quantity) {
        const itemId = parseInt(id);
        const availableQuantity = getItemAvailableQuantity(itemId);
        
        // Check if quantity exceeds available stock
        if (quantity > availableQuantity) {
            showToast(`Only ${availableQuantity} units available!`, 'warning');
            return;
        }
        
        // Check if already in cart
        const existingItem = cart.find(item => item.id === itemId);
        
        if (existingItem) {
            // Check if total quantity would exceed available stock
            const totalQuantity = existingItem.quantity + quantity;
            if (totalQuantity > availableQuantity) {
                showToast(`Cannot add more than ${availableQuantity} units total!`, 'warning');
                return;
            }
            existingItem.quantity += quantity;
            existingItem.availableQuantity = availableQuantity;
        } else {
            cart.push({
                id: itemId,
                name: name,
                price: price,
                quantity: quantity,
                availableQuantity: availableQuantity
            });
        }
        
        updateCartDisplay();
        showToast(`${quantity}x ${name} added!`, 'success');
    }
    
    function updateCartDisplay() {
        const orderItemsList = document.getElementById('orderItemsList');
        const subtotalElement = document.getElementById('subtotal');
        const totalDueElement = document.getElementById('totalDue');
        const processPaymentBtn = document.getElementById('processPaymentBtn');
        const clearOrderBtn = document.getElementById('clearOrderBtn');
        
        if (cart.length === 0) {
            orderItemsList.innerHTML = '<li class="list-group-item text-center text-muted"><i class="bi bi-cart-x me-2"></i>No items added yet</li>';
            subtotalElement.textContent = '₱ 0.00';
            totalDueElement.textContent = '₱ 0.00';
            processPaymentBtn.disabled = true;
            clearOrderBtn.disabled = true;
            return;
        }
        
        let subtotal = 0;
        orderItemsList.innerHTML = '';
        
        // ENABLE the clear order button when cart has items
        clearOrderBtn.disabled = false;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            // Check if quantity exceeds available stock
            const exceedsStock = item.quantity > item.availableQuantity;
            
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center px-0';
            li.innerHTML = `
                <div>
                    <span class="badge ${exceedsStock ? 'bg-danger' : 'bg-success'} me-2">${item.quantity}x</span>
                    <span class="fw-semibold">${item.name}</span>
                    ${exceedsStock ? 
                        `<small class="text-danger d-block">
                            <i class="bi bi-exclamation-triangle"></i> 
                            Max: ${item.availableQuantity} available
                        </small>` : ''}
                </div>
                <div class="d-flex align-items-center">
                    <div class="cart-quantity-controls me-2">
                        <button class="btn btn-sm btn-outline-secondary cart-quantity-btn minus-cart-item" 
                                data-id="${item.id}" ${item.quantity <= 1 ? 'disabled' : ''}>
                            <i class="bi bi-dash"></i>
                        </button>
                        <span class="cart-quantity-value">${item.quantity}</span>
                        <button class="btn btn-sm btn-outline-secondary cart-quantity-btn plus-cart-item" 
                                data-id="${item.id}" 
                                ${item.quantity >= item.availableQuantity ? 'disabled' : ''}>
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>
                    <span class="fw-bold me-2">₱ ${itemTotal.toFixed(2)}</span>
                    <button class="btn btn-sm btn-outline-danger py-0 px-1 remove-item" data-id="${item.id}">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            orderItemsList.appendChild(li);
        });
        
        // Add event listeners for cart quantity controls
        document.querySelectorAll('.minus-cart-item').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = parseInt(this.dataset.id);
                updateCartQuantity(itemId, -1);
            });
        });
        
        document.querySelectorAll('.plus-cart-item').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = parseInt(this.dataset.id);
                updateCartQuantity(itemId, 1);
            });
        });
        
        // Add remove event listeners
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = parseInt(this.dataset.id);
                removeFromCart(itemId);
            });
        });
        
        subtotalElement.textContent = `₱ ${subtotal.toFixed(2)}`;
        totalDueElement.textContent = `₱ ${subtotal.toFixed(2)}`;
        
        // Enable process payment button only if cart has items
        if (cart.length > 0) {
            processPaymentBtn.disabled = false;
        } else {
            processPaymentBtn.disabled = true;
        }
    }
    
    // Update cart quantity (add or subtract)
    function updateCartQuantity(itemId, change) {
        const itemIndex = cart.findIndex(item => item.id === itemId);
        if (itemIndex === -1) return;
        
        const item = cart[itemIndex];
        const newQuantity = item.quantity + change;
        
        if (newQuantity < 1) {
            // If quantity would be 0, remove item instead
            removeFromCart(itemId);
            return;
        }
        
        if (newQuantity > item.availableQuantity) {
            showToast(`Maximum ${item.availableQuantity} units available!`, 'warning');
            return;
        }
        
        cart[itemIndex].quantity = newQuantity;
        updateCartDisplay();
        showToast(`${item.name} quantity updated to ${newQuantity}`, 'info');
    }
    
    function getSubtotal() {
        return cart.reduce((total, item) => total + (item.price * item.quantity), 0);
    }
    
    function removeFromCart(id) {
        cart = cart.filter(item => item.id !== id);
        updateCartDisplay();
        showToast('Item removed from cart', 'warning');
    }
    
    function clearCart() {
        cart = [];
        updateCartDisplay();
        showToast('Order cleared', 'info');
    }
    
    function showOrderSummary() {
        const userId = getCurrentUserId();
        const userBalance = getCurrentUserBalance();
        
        if (!userId) {
            alert('Please login first!');
            window.location.href = '{{ route("customer.login") }}';
            return;
        }
        
        // Check if cart is empty
        if (cart.length === 0) {
            alert('Your cart is empty! Please add items first.');
            return;
        }

        const orderSummaryContent = document.getElementById('orderSummaryContent');
        const customerNameDisplay = document.getElementById('customerNameDisplay');
        const subtotal = getSubtotal();
        
        // Check for stock issues
        let stockIssues = [];
        cart.forEach(item => {
            const availableQuantity = getItemAvailableQuantity(item.id);
            if (item.quantity > availableQuantity) {
                stockIssues.push({
                    item: item.name,
                    requested: item.quantity,
                    available: availableQuantity
                });
            }
        });
        
        let summaryHTML = `
            <div class="card mb-3 border-success">
                <div class="card-body p-3">
                    <h6 class="card-title fw-bold mb-2">Order for ${document.getElementById('orderType').value}:</h6>
                    <ul class="list-unstyled mb-0">
        `;
        
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            const availableQuantity = getItemAvailableQuantity(item.id);
            const exceedsStock = item.quantity > availableQuantity;
            
            summaryHTML += `
                <li class="d-flex justify-content-between align-items-center small mb-1">
                    <div>
                        <span><span class="fw-bold me-1">${item.quantity}x</span> ${item.name}</span>
                        ${exceedsStock ? 
                            `<small class="text-danger d-block">
                                <i class="bi bi-exclamation-triangle"></i> 
                                Only ${availableQuantity} available
                            </small>` : ''}
                    </div>
                    <span>₱ ${itemTotal.toFixed(2)}</span>
                </li>
            `;
        });
        
        summaryHTML += `
                    </ul>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between fw-semibold small">
                        <span>Subtotal:</span>
                        <span>₱ ${subtotal.toFixed(2)}</span>
                    </div>
                </div>
            </div>
        `;
        
        // Add stock warning if needed
        if (stockIssues.length > 0) {
            summaryHTML += `
                <div class="alert alert-warning mb-3">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Stock Issues:</strong>
                    <ul class="mb-0 mt-2">
            `;
            stockIssues.forEach(issue => {
                summaryHTML += `
                    <li>${issue.item}: ${issue.requested} requested, ${issue.available} available</li>
                `;
            });
            summaryHTML += `
                    </ul>
                </div>
            `;
        }
        
        summaryHTML += `
            <div class="alert ${subtotal > userBalance ? 'alert-danger' : 'alert-success-custom'} fw-bolder fs-4 mb-3">
                <div class="d-flex justify-content-between">
                    <span>TOTAL DUE:</span>
                    <span>₱ ${subtotal.toFixed(2)}</span>
                </div>
                ${subtotal > userBalance ? 
                    `<div class="text-danger small mt-1">Need ₱${(subtotal - userBalance).toFixed(2)} more credits.</div>` : ''}
            </div>
        `;
        
        orderSummaryContent.innerHTML = summaryHTML;
        customerNameDisplay.textContent = '{{ Auth::user()->full_name ?? "Guest" }}';
        
        // Update confirm button based on stock and balance
        const confirmBtn = document.getElementById('confirmPaymentBtn');
        
        // Check if cart is empty (shouldn't happen, but just in case)
        if (cart.length === 0 || stockIssues.length > 0 || subtotal > userBalance) {
            confirmBtn.disabled = true;
            confirmBtn.innerHTML = cart.length === 0 
                ? '<i class="bi bi-cart-x me-2"></i> Empty Cart'
                : (stockIssues.length > 0 
                    ? '<i class="bi bi-x-circle me-2"></i> Stock Issues'
                    : '<i class="bi bi-x-circle me-2"></i> Insufficient Credits');
            confirmBtn.className = 'btn btn-danger fw-bold';
        } else {
            confirmBtn.disabled = false;
            confirmBtn.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Confirm Order';
            confirmBtn.className = 'btn btn-success fw-bold';
        }
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('paymentModal'));
        modal.show();
    }
    
    function processOrder() {
        const userId = getCurrentUserId();
        
        if (!userId) {
            alert('Please login first!');
            window.location.href = '{{ route("customer.login") }}';
            return;
        }

        // Double check cart is not empty
        if (cart.length === 0) {
            alert('Your cart is empty!');
            return;
        }

        // Check stock one more time before sending
        let stockIssues = [];
        cart.forEach(item => {
            const availableQuantity = getItemAvailableQuantity(item.id);
            if (item.quantity > availableQuantity) {
                stockIssues.push({
                    item: item.name,
                    requested: item.quantity,
                    available: availableQuantity
                });
            }
        });

        if (stockIssues.length > 0) {
            let message = 'Some items are out of stock:\n';
            stockIssues.forEach(issue => {
                message += `- ${issue.item}: ${issue.requested} requested, ${issue.available} available\n`;
            });
            alert(message);
            return;
        }

        const orderData = {
            user_id: userId,
            order_type: document.getElementById('orderType').value,
            special_notes: document.getElementById('specialNotes').value || '',
            payment_method: paymentMethod,
            items: cart.map(item => ({
                menu_item_id: item.id,
                quantity: item.quantity,
                item_name: item.name,
                price: item.price
            }))
        };

        console.log('Sending order:', orderData);

        // Send order to server
        fetch('{{ route("customer.order.process") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: JSON.stringify(orderData)
        })
        .then(response => {
            console.log('Response status:', response.status);
            if (!response.ok) {
                return response.json().then(err => { throw err; });
            }
            return response.json();
        })
        .then(data => {
            console.log('Response data:', data);
            if (data.success) {
                alert(`Order #${data.order_number} successful!`);
                clearCart();
                
                // Close modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('paymentModal'));
                if (modal) modal.hide();
                
                // Refresh page
                setTimeout(() => window.location.reload(), 1000);
            } else {
                if (data.insufficient_stock) {
                    let message = 'Insufficient stock for some items:\n';
                    data.insufficient_stock.forEach(item => {
                        message += `- ${item.item}: ${item.requested} requested, ${item.available} available\n`;
                    });
                    alert(message);
                } else {
                    alert('Error: ' + data.message);
                }
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to place order: ' + (error.message || 'Unknown error'));
        });
    }
    
    // Toast notification
    function showToast(message, type = 'info') {
        let toastContainer = document.getElementById('toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toast-container';
            toastContainer.style.cssText = 'position: fixed; top: 20px; right: 20px; z-index: 9999;';
            document.body.appendChild(toastContainer);
        }
        
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.id = toastId;
        toast.className = 'toast align-items-center text-white bg-' + 
                         (type === 'success' ? 'success' : 
                          type === 'warning' ? 'warning' : 
                          type === 'danger' ? 'danger' : 'info') + ' border-0';
        toast.setAttribute('role', 'alert');
        
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        `;
        
        toastContainer.appendChild(toast);
        
        const bsToast = new bootstrap.Toast(toast, { autohide: true, delay: 3000 });
        bsToast.show();
        
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }
</script>
</body>
</html>