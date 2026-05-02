<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Management | CHIBUGAN Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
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
        .image-preview {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #dee2e6;
        }
        .image-upload-area {
            border: 2px dashed #dee2e6;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }
        .image-upload-area:hover {
            border-color: #007bff;
            background-color: #f8f9fa;
        }
        .image-preview-container {
            position: relative;
            display: inline-block;
            margin: 5px;
        }
        .remove-image-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #dc3545;
            color: white;
            border: none;
            font-size: 12px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .current-images-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        /* Carousel styles */
        .carousel-image {
            height: 400px;
            object-fit: contain;
            background-color: #f8f9fa;
            border-radius: 10px;
            cursor: pointer;
        }
        .carousel-container {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
        }
        .carousel-container .carousel-item {
            transition: transform 0.5s ease-in-out;
        }
        .carousel-indicators {
            bottom: 10px;
            z-index: 10;
        }
        .carousel-indicators button {
            width: 10px !important;
            height: 10px !important;
            border-radius: 50% !important;
            margin: 0 5px !important;
            background-color: rgba(255, 255, 255, 0.5);
            border: none;
        }
        .carousel-indicators button.active {
            background-color: white;
        }
        .carousel-control-prev,
        .carousel-control-next {
            width: 15%;
            z-index: 10;
            opacity: 0.5;
            transition: opacity 0.3s;
        }
        .carousel-control-prev:hover,
        .carousel-control-next:hover {
            opacity: 0.9;
        }
        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            background-size: 60%;
        }
        .carousel-tap-area {
            position: absolute;
            top: 0;
            height: 100%;
            z-index: 5;
            cursor: pointer;
        }
        .carousel-tap-prev {
            left: 0;
            width: 45%;
        }
        .carousel-tap-next {
            right: 0;
            width: 45%;
        }
        .carousel-tap-area:hover {
            background: rgba(0, 0, 0, 0.05);
        }
        .auto-rotate-indicator {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .details-card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .details-label {
            color: #6c757d;
            font-weight: 500;
            min-width: 120px;
        }
        .details-value {
            font-weight: 500;
            color: #212529;
        }
        .btn-action {
            min-width: 100px;
        }
        /* Search highlighting */
        .highlight {
            background-color: #fff3cd;
            padding: 2px 4px;
            border-radius: 3px;
        }
        /* No results message */
        .no-results {
            text-align: center;
            padding: 40px;
            color: #6c757d;
            font-style: italic;
        }
        /* Loading indicator */
        .search-loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        /* Quantity styles */
        .quantity-badge {
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 12px;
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
        .quantity-good {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }
        /* Image error placeholder */
        .image-error-placeholder {
            width: 100px;
            height: 100px;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            border: 2px dashed #dee2e6;
            cursor: pointer;
        }
        .image-error-placeholder i {
            font-size: 2rem;
            color: #adb5bd;
            margin-bottom: 5px;
        }
        @media (max-width: 768px) {
            .carousel-image {
                height: 300px;
            }
            .carousel-control-prev,
            .carousel-control-next {
                width: 20%;
            }
        }
        @media (max-width: 576px) {
            .carousel-image {
                height: 250px;
            }
            .auto-rotate-indicator {
                top: 5px;
                right: 5px;
                font-size: 0.7rem;
                padding: 3px 8px;
            }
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
        <a href="{{ route('admin.menu') }}" class="btn nav-active btn-danger py-3 px-4 rounded-0 border-0">
            <i class="bi bi-list-nested me-1"></i> Menu Management
        </a>
        <a href="{{ route('admin.order') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-bell-fill me-1"></i> Order Monitoring
        </a>
    </div>
</div>

    <div class="container-fluid px-4 mt-4 pb-5">
        
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h1 class="fs-2 fw-bold text-danger mb-0"><i class="bi bi-list-nested me-3"></i> Menu Management</h1>
            <a href="#" class="btn btn-danger fw-bold py-2 px-4 rounded-pill" data-bs-toggle="modal" data-bs-target="#addItemModal">
                <i class="bi bi-plus-circle-fill me-2"></i> Add New Item
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong><i class="bi bi-exclamation-triangle me-2"></i> Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card card-admin bg-white p-4 shadow-sm mb-4">
            <h5 class="fw-bold text-dark border-bottom pb-2 mb-3"><i class="bi bi-filter-square me-2 text-primary"></i> Filter & Search</h5>
            <form method="GET" action="{{ route('admin.menu') }}" id="searchForm">
                <div class="row g-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-secondary"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" 
                                   id="searchInput" 
                                   placeholder="Search by Item Name or ID..." 
                                   value="{{ request('search') }}"
                                   autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select name="category" class="form-select" id="categoryFilter">
                            <option value="">Filter by Category</option>
                            <option value="Main Dish" {{ request('category') == 'Main Dish' ? 'selected' : '' }}>Main Dish</option>
                            <option value="Dessert" {{ request('category') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                            <option value="Drinks" {{ request('category') == 'Drinks' ? 'selected' : '' }}>Drinks</option>
                            <option value="Sides" {{ request('category') == 'Sides' ? 'selected' : '' }}>Sides</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select" id="statusFilter">
                            <option value="">Filter by Availability</option>
                            <option value="In Stock" {{ request('status') == 'In Stock' ? 'selected' : '' }}>In Stock</option>
                            <option value="Low Stock" {{ request('status') == 'Low Stock' ? 'selected' : '' }}>Low Stock</option>
                            <option value="Out of Stock" {{ request('status') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-primary w-100 fw-bold"><i class="bi bi-funnel"></i></button>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Loading Indicator -->
        <div class="search-loading" id="searchLoading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Searching...</p>
        </div>
        
        <!-- Search Results Counter -->
        <div class="alert alert-info d-none" id="resultsCounter">
            <i class="bi bi-info-circle me-2"></i>
            Found <span id="resultsCount">0</span> items matching your search
        </div>
        
        <div class="card card-admin bg-white shadow-lg p-0" id="menuTableContainer">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th scope="col" class="fw-bold text-dark">Image</th>
                            <th scope="col" class="fw-bold text-dark">Item Name</th>
                            <th scope="col" class="fw-bold text-dark">Category</th>
                            <th scope="col" class="fw-bold text-dark">Price (₱)</th>
                            <th scope="col" class="fw-bold text-dark">Quantity</th>
                            <th scope="col" class="fw-bold text-dark">Status</th>
                            <th scope="col" class="fw-bold text-dark text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="menuItemsTable">
                        @forelse($menuItems as $item)
                        <tr data-item-id="{{ $item->id }}" 
                            data-item-name="{{ $item->name }}" 
                            data-item-description="{{ $item->description }}" 
                            data-item-category="{{ $item->category }}" 
                            data-item-price="{{ $item->price }}" 
                            data-item-quantity="{{ $item->quantity }}" 
                            data-item-original-quantity="{{ $item->original_quantity }}" 
                            data-item-status="{{ $item->status }}" 
                            data-item-is-available="{{ $item->is_available }}"
                            data-item-images="{{ json_encode($item->images ?? []) }}"
                            class="menu-item-row">
                            <td>
                                @php
                                    $images = $item->images ?? [];
                                    $firstImage = $item->first_image ?? null;
                                @endphp
                                @if($firstImage)
                                    <div class="position-relative" onclick="showItemDetails({{ $item->id }})" style="cursor: pointer;">
                                        <img src="{{ asset('storage/' . $firstImage) }}" 
                                            alt="{{ $item->name }}" 
                                            class="image-preview"
                                            data-bs-toggle="tooltip" 
                                            data-bs-title="{{ $item->name }}"
                                            onerror="handleImageError(this, {{ $item->id }})">
                                    </div>
                                @else
                                    <div class="image-error-placeholder" onclick="showItemDetails({{ $item->id }})">
                                        <i class="bi bi-image"></i>
                                        <small>No image</small>
                                    </div>
                                @endif
                            </td>
                            <td class="item-name">{{ $item->name }}</td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'Main Dish' => 'bg-primary',
                                        'Dessert' => 'bg-info text-dark',
                                        'Drinks' => 'bg-secondary',
                                        'Sides' => 'bg-warning text-dark'
                                    ][$item->category] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }} text-uppercase fw-bold item-category">{{ $item->category }}</span>
                            </td>
                            <td><span class="price-tag fw-semibold item-price">₱{{ number_format($item->price, 2) }}</span></td>
                            <td>
                                @php
                                    // Calculate dynamic low stock threshold (30% of original quantity)
                                    $lowStockThreshold = $item->original_quantity ? max(1, floor($item->original_quantity * 0.3)) : max(1, floor($item->quantity * 0.3));
                                    
                                    $quantityClass = 'quantity-good';
                                    if ($item->quantity <= 0) {
                                        $quantityClass = 'quantity-out';
                                    } elseif ($item->quantity <= $lowStockThreshold) {
                                        $quantityClass = 'quantity-low';
                                    }
                                @endphp
                                <span class="quantity-badge {{ $quantityClass }} fw-bold">
                                    {{ $item->quantity }}
                                </span>
                                @if($item->original_quantity)
                                <br><small class="text-muted">of {{ $item->original_quantity }}</small>
                                @endif
                            </td>
                            <td>
                                @php
                                    $statusClass = [
                                        'In Stock' => 'bg-success',
                                        'Low Stock' => 'bg-warning text-dark',
                                        'Out of Stock' => 'bg-danger'
                                    ][$item->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $statusClass }} fw-bold item-status">{{ $item->status }}</span>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-2 btn-action edit-btn" 
                                        data-item-id="{{ $item->id }}"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editModal{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                                
                                <button class="btn btn-sm btn-outline-info me-2 btn-action view-details-btn" 
                                        data-item-id="{{ $item->id }}">
                                    <i class="bi bi-info-circle"></i> View Details
                                </button>
                                
                                <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST" class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger btn-action delete-btn" 
                                            data-item-name="{{ $item->name }}">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr id="noResultsRow">
                            <td colspan="7" class="text-center py-4">No menu items found. <a href="#" data-bs-toggle="modal" data-bs-target="#addItemModal">Add your first item</a></td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- =============== ADD ITEM MODAL =============== -->
    <div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="addItemModalLabel">
                        <i class="bi bi-plus-circle-fill me-2"></i> Add New Menu Item
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('admin.menu.store') }}" method="POST" id="addItemForm" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="itemName" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="itemName" name="name" 
                                           placeholder="e.g., Sisig Special" required value="{{ old('name') }}">
                                    @error('name')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="itemDescription" class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control" id="itemDescription" name="description" 
                                              rows="3" placeholder="Describe the item (optional)">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="itemPrice" class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">₱</span>
                                        <input type="number" class="form-control" id="itemPrice" name="price" 
                                               step="0.01" min="0" placeholder="e.g., 180.00" required value="{{ old('price') }}">
                                    </div>
                                    @error('price')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label for="itemQuantity" class="form-label fw-semibold">Initial Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="itemQuantity" name="quantity" 
                                           min="0" placeholder="e.g., 100" required value="{{ old('quantity', 100) }}">
                                    <small class="text-muted">Total number of servings available (admin can set any amount)</small>
                                    @error('quantity')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="itemCategory" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                    <select id="itemCategory" name="category" class="form-select" required>
                                        <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select Category</option>
                                        <option value="Main Dish" {{ old('category') == 'Main Dish' ? 'selected' : '' }}>Main Dish</option>
                                        <option value="Dessert" {{ old('category') == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                        <option value="Drinks" {{ old('category') == 'Drinks' ? 'selected' : '' }}>Drinks</option>
                                        <option value="Sides" {{ old('category') == 'Sides' ? 'selected' : '' }}>Sides</option>
                                    </select>
                                    @error('category')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Low Stock Alert</label>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Low stock threshold is automatically set at <strong>30%</strong> of the original quantity.
                                        <br><small class="text-muted">Example: 500 quantity → Low stock at 150 (30% of 500)</small>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="itemStock" class="form-label fw-semibold">Initial Stock Status <span class="text-danger">*</span></label>
                                    <select id="itemStock" name="status" class="form-select" required>
                                        <option value="In Stock" {{ old('status', 'In Stock') == 'In Stock' ? 'selected' : '' }}>In Stock</option>
                                        <option value="Low Stock" {{ old('status') == 'Low Stock' ? 'selected' : '' }}>Low Stock</option>
                                        <option value="Out of Stock" {{ old('status') == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                                    </select>
                                    <small class="text-muted">Status will auto-update based on quantity</small>
                                    @error('status')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Upload Images (Max 3)</label>
                                    <div class="image-upload-area" onclick="document.getElementById('addImages').click()">
                                        <i class="bi bi-cloud-arrow-up display-4 text-muted"></i>
                                        <p class="mt-2 mb-1">Click to upload images</p>
                                        <small class="text-muted">JPG, PNG, or GIF (Max 2MB each)</small>
                                    </div>
                                    <input type="file" id="addImages" name="images[]" multiple accept="image/*" style="display: none;" onchange="previewAddImages(event)">
                                    
                                    <div id="addImagePreview" class="current-images-container mt-3"></div>
                                    
                                    @error('images')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    @error('images.*')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-save me-2"></i> Save New Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- =============== EDIT ITEM MODALS =============== -->
    @foreach($menuItems as $item)
    <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $item->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="editModalLabel{{ $item->id }}">
                        <i class="bi bi-pencil-square me-2"></i> Edit Menu Item
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <form action="{{ route('admin.menu.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="edit-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editName{{ $item->id }}" class="form-label fw-semibold">Item Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="editName{{ $item->id }}" 
                                           name="name" value="{{ $item->name }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editDescription{{ $item->id }}" class="form-label fw-semibold">Description</label>
                                    <textarea class="form-control" id="editDescription{{ $item->id }}" 
                                              name="description" rows="3">{{ $item->description }}</textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editPrice{{ $item->id }}" class="form-label fw-semibold">Price (₱) <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text">₱</span>
                                        <input type="number" class="form-control" id="editPrice{{ $item->id }}" 
                                               name="price" step="0.01" value="{{ $item->price }}" required>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editQuantity{{ $item->id }}" class="form-label fw-semibold">Current Quantity <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="editQuantity{{ $item->id }}" 
                                           name="quantity" value="{{ $item->quantity }}" min="0" required>
                                    <small class="text-muted">Available servings. Status updates automatically.</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editOriginalQuantity{{ $item->id }}" class="form-label fw-semibold">Original Quantity</label>
                                    <input type="number" class="form-control" id="editOriginalQuantity{{ $item->id }}" 
                                        name="original_quantity" value="{{ $item->original_quantity ?: $item->quantity }}" min="0">
                                    <small class="text-muted">Initial stock quantity (for low stock calculation - 30% of this)</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="editCategory{{ $item->id }}" class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                                    <select id="editCategory{{ $item->id }}" name="category" class="form-select" required>
                                        <option value="Main Dish" {{ $item->category == 'Main Dish' ? 'selected' : '' }}>Main Dish</option>
                                        <option value="Dessert" {{ $item->category == 'Dessert' ? 'selected' : '' }}>Dessert</option>
                                        <option value="Drinks" {{ $item->category == 'Drinks' ? 'selected' : '' }}>Drinks</option>
                                        <option value="Sides" {{ $item->category == 'Sides' ? 'selected' : '' }}>Sides</option>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Low Stock Alert</label>
                                    <div class="alert alert-info">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Low stock threshold is automatically set at <strong>30%</strong> of the original quantity.
                                        <br>
                                        @php
                                            $lowStockThreshold = $item->original_quantity ? max(1, floor($item->original_quantity * 0.3)) : max(1, floor($item->quantity * 0.3));
                                        @endphp
                                        <small class="text-muted">Current: {{ $item->original_quantity ?: $item->quantity }} quantity → Low stock at {{ $lowStockThreshold }} (30%)</small>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="editStatus{{ $item->id }}" class="form-label fw-semibold">Current Stock Status</label>
                                    <select id="editStatus{{ $item->id }}" name="status" class="form-select" required>
                                        <option value="In Stock" {{ $item->status == 'In Stock' ? 'selected' : '' }}>In Stock</option>
                                        <option value="Low Stock" {{ $item->status == 'Low Stock' ? 'selected' : '' }}>Low Stock</option>
                                        <option value="Out of Stock" {{ $item->status == 'Out of Stock' ? 'selected' : '' }}>Out of Stock</option>
                                    </select>
                                    <small class="text-muted">Will auto-update based on quantity</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Images</label>
                                        
                                    <!-- Current Images -->
                                    <div id="currentImages{{ $item->id }}" class="current-images-container">
                                        @if($item->images && count($item->images) > 0)
                                            @php
                                                $images = $item->images;
                                            @endphp
                                            @foreach($images as $image)
                                                <div class="image-preview-container">
                                                    <img src="{{ asset('storage/' . $image) }}" 
                                                         class="image-preview" 
                                                         alt="{{ $item->name }}"
                                                         onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNnB4IiBmaWxsPSIjODk5NmEzIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';">
                                                    <input type="hidden" name="existing_images[]" value="{{ $image }}">
                                                    <button type="button" class="remove-image-btn" 
                                                            onclick="removeExistingImage({{ $item->id }}, this)">
                                                        <i class="bi bi-x"></i>
                                                    </button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                    
                                    <!-- Add More Images -->
                                    <div class="mt-2">
                                        <div class="image-upload-area" onclick="document.getElementById('editImages{{ $item->id }}').click()">
                                            <i class="bi bi-plus-circle display-4 text-muted"></i>
                                            <p class="mt-2 mb-1">Add more images</p>
                                            <small class="text-muted">Max 3 total images</small>
                                        </div>
                                        <input type="file" id="editImages{{ $item->id }}" 
                                               name="new_images[]" 
                                               multiple 
                                               accept="image/*" 
                                               style="display: none;" 
                                               onchange="previewEditImages(event, {{ $item->id }})">
                                        
                                        <div id="editImagePreview{{ $item->id }}" class="current-images-container mt-3"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i> Update Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach

    <!-- Item Details Modal -->
    <div class="modal fade" id="itemDetailsModal" tabindex="-1" aria-labelledby="itemDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="itemDetailsModalLabel">
                        <i class="bi bi-info-circle me-2"></i> Item Details
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="detailsContent">
                        <!-- Content will be loaded here by JavaScript -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="editCurrentItem()">
                        <i class="bi bi-pencil-square me-2"></i> Edit Item
                    </button>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
        
        // Clear add modal form when it's closed
        const addModal = document.getElementById('addItemModal');
        if (addModal) {
            addModal.addEventListener('hidden.bs.modal', function () {
                const form = this.querySelector('form');
                if (form) {
                    const hasErrors = form.querySelectorAll('.text-danger').length > 0;
                    if (!hasErrors) {
                        form.reset();
                        document.getElementById('addImagePreview').innerHTML = '';
                    }
                }
            });
        }
        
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
        
        // Delete confirmation
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const itemName = this.getAttribute('data-item-name');
                
                if (confirm(`Are you sure you want to delete "${itemName}"?`)) {
                    form.submit();
                }
            });
        });
        
        // View details button click
        document.querySelectorAll('.view-details-btn').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.getAttribute('data-item-id');
                showItemDetails(parseInt(itemId));
            });
        });
        
        // Initialize search functionality
        initSearch();
    });
    
    // Store current item ID for edit button
    let currentItemId = null;
    let carouselInstance = null;
    let carouselInterval = null;
    
    // Search functionality
    function initSearch() {
        const searchInput = document.getElementById('searchInput');
        const categoryFilter = document.getElementById('categoryFilter');
        const statusFilter = document.getElementById('statusFilter');
        const searchForm = document.getElementById('searchForm');
        
        // Debounce function to limit API calls
        let searchTimeout;
        let lastSearchTerm = '';
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.trim();
            
            // Clear previous timeout
            clearTimeout(searchTimeout);
            
            // Only search if term has changed and has at least 2 characters or is empty
            if (searchTerm !== lastSearchTerm && (searchTerm.length >= 2 || searchTerm.length === 0)) {
                lastSearchTerm = searchTerm;
                
                // Show loading indicator
                document.getElementById('searchLoading').style.display = 'block';
                
                // Set timeout for debouncing
                searchTimeout = setTimeout(() => {
                    performSearch();
                }, 500); // 500ms delay
            }
        });
        
        // Also trigger search when filters change
        categoryFilter.addEventListener('change', function() {
            performSearch();
        });
        
        statusFilter.addEventListener('change', function() {
            performSearch();
        });
        
        // Prevent form submission on Enter (we'll handle it with AJAX)
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch();
        });
    }
    
    function performSearch() {
        const searchTerm = document.getElementById('searchInput').value.trim();
        const category = document.getElementById('categoryFilter').value;
        const status = document.getElementById('statusFilter').value;
        
        // Show loading indicator
        document.getElementById('searchLoading').style.display = 'block';
        
        // Build query string
        const params = new URLSearchParams();
        if (searchTerm) params.append('search', searchTerm);
        if (category) params.append('category', category);
        if (status) params.append('status', status);
        
        // Update URL without page reload
        const newUrl = window.location.pathname + '?' + params.toString();
        window.history.pushState({}, '', newUrl);
        
        // Fetch data via AJAX
        fetch('{{ route("admin.menu") }}?' + params.toString(), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.text();
        })
        .then(html => {
            // Parse the HTML response
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            
            // Extract the table body content
            const newTableBody = doc.getElementById('menuItemsTable');
            
            // Update the table
            if (newTableBody) {
                document.getElementById('menuItemsTable').innerHTML = newTableBody.innerHTML;
                
                // Reattach event listeners to new buttons
                reattachEventListeners();
                
                // Highlight search terms
                if (searchTerm) {
                    highlightSearchTerms(searchTerm);
                }
                
                // Update results counter
                updateResultsCounter();
                
                // Reinitialize tooltips
                const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.forEach(tooltipTriggerEl => {
                    new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        })
        .catch(error => {
            console.error('Error performing search:', error);
            // Fallback to traditional form submission
            document.getElementById('searchForm').submit();
        })
        .finally(() => {
            // Hide loading indicator
            document.getElementById('searchLoading').style.display = 'none';
        });
    }
    
    function highlightSearchTerms(searchTerm) {
        const rows = document.querySelectorAll('.menu-item-row');
        const searchWords = searchTerm.toLowerCase().split(' ').filter(word => word.length > 0);
        
        rows.forEach(row => {
            // Get all text content from the row
            const itemName = row.querySelector('.item-name').textContent.toLowerCase();
            const itemDescription = row.querySelector('.item-description')?.textContent.toLowerCase() || '';
            const itemCategory = row.querySelector('.item-category').textContent.toLowerCase();
            const itemPrice = row.querySelector('.item-price').textContent.toLowerCase();
            const itemStatus = row.querySelector('.item-status').textContent.toLowerCase();
            
            let matchFound = false;
            
            // Check each search word against all fields
            searchWords.forEach(word => {
                if (itemName.includes(word) || 
                    itemDescription.includes(word) || 
                    itemCategory.includes(word) || 
                    itemPrice.includes(word) || 
                    itemStatus.includes(word)) {
                    matchFound = true;
                }
            });
                
            if (matchFound) {
                row.style.display = '';
                
                // Highlight text in name
                searchWords.forEach(word => {
                    if (word.length > 0) {
                        highlightText(row.querySelector('.item-name'), word);
                        if (row.querySelector('.item-description')) {
                            highlightText(row.querySelector('.item-description'), word);
                        }
                    }
                });
            } else {
                row.style.display = 'none';
            }
        });
        
        // Show/hide no results message
        const visibleRows = document.querySelectorAll('.menu-item-row[style=""]');
        const noResultsRow = document.getElementById('noResultsRow');
        
        if (visibleRows.length === 0) {
            if (!noResultsRow) {
                const tbody = document.getElementById('menuItemsTable');
                const tr = document.createElement('tr');
                tr.id = 'noResultsRow';
                tr.innerHTML = `
                    <td colspan="7" class="text-center py-4 no-results">
                        <i class="bi bi-search me-2"></i>
                        No items found matching your search.
                        <br>
                        <small class="text-muted">Try different keywords or filters</small>
                    </td>
                `;
                tbody.appendChild(tr);
            }
        } else if (noResultsRow) {
            noResultsRow.remove();
        }
    }
    
    function highlightText(element, searchWord) {
        if (!element || !searchWord) return;
        
        const text = element.innerHTML;
        const regex = new RegExp(`(${searchWord})`, 'gi');
        const highlighted = text.replace(regex, '<span class="highlight">$1</span>');
        element.innerHTML = highlighted;
    }
    
    function updateResultsCounter() {
        const visibleRows = document.querySelectorAll('.menu-item-row[style=""]').length || 
                           document.querySelectorAll('.menu-item-row').length;
        const totalRows = document.querySelectorAll('.menu-item-row').length;
        const searchTerm = document.getElementById('searchInput').value.trim();
        const category = document.getElementById('categoryFilter').value;
        const status = document.getElementById('statusFilter').value;
        
        const resultsCounter = document.getElementById('resultsCounter');
        const resultsCount = document.getElementById('resultsCount');
        
        if (searchTerm || category || status) {
            resultsCount.textContent = visibleRows;
            resultsCounter.classList.remove('d-none');
        } else {
            resultsCounter.classList.add('d-none');
        }
    }
    
    function reattachEventListeners() {
        // Reattach delete confirmation
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                const itemName = this.getAttribute('data-item-name');
                
                if (confirm(`Are you sure you want to delete "${itemName}"?`)) {
                    form.submit();
                }
            });
        });
        
        // Reattach view details buttons
        document.querySelectorAll('.view-details-btn').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.getAttribute('data-item-id');
                showItemDetails(parseInt(itemId));
            });
        });
        
        // Reattach edit buttons (they should work since modals are already in DOM)
        document.querySelectorAll('.edit-btn').forEach(button => {
            button.addEventListener('click', function() {
                const itemId = this.getAttribute('data-item-id');
                currentItemId = itemId;
            });
        });
    }
    
    function showItemDetails(itemId) {
        currentItemId = itemId;
        
        // Find the item row
        const itemRow = document.querySelector(`tr[data-item-id="${itemId}"]`);
        if (!itemRow) {
            console.error('Item row not found for ID:', itemId);
            return;
        }
        
        // Get item data from data attributes
        const itemName = itemRow.getAttribute('data-item-name');
        const itemDescription = itemRow.getAttribute('data-item-description') || 'No description';
        const itemCategory = itemRow.getAttribute('data-item-category');
        const itemPrice = '₱' + parseFloat(itemRow.getAttribute('data-item-price')).toFixed(2);
        const itemQuantity = parseInt(itemRow.getAttribute('data-item-quantity'));
        const itemOriginalQuantity = parseInt(itemRow.getAttribute('data-item-original-quantity')) || itemQuantity;
        const itemStatus = itemRow.getAttribute('data-item-status');
        const itemIsAvailable = itemRow.getAttribute('data-item-is-available') === '1';
        
        // Get images from data attribute
        let images = [];
        try {
            const imagesJson = itemRow.getAttribute('data-item-images');
            if (imagesJson && imagesJson !== 'null' && imagesJson !== '[]') {
                images = JSON.parse(imagesJson);
                if (!Array.isArray(images)) {
                    images = [];
                }
            }
        } catch (e) {
            console.error('Error parsing images JSON:', e, imagesJson);
            images = [];
        }
        
        // Calculate dynamic low stock threshold
        const lowStockThreshold = Math.max(1, Math.floor(itemOriginalQuantity * 0.3));
        const isLowStock = itemQuantity <= lowStockThreshold && itemQuantity > 0;
        const isOutOfStock = itemQuantity <= 0 || !itemIsAvailable;
        
        // Build the carousel HTML
        let carouselHtml = '';
        if (images.length > 0 && images[0]) {
            // Carousel with proper Bootstrap structure
            carouselHtml = `
                <div class="carousel-container">
                    <div id="itemCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
            `;
            
            // Add carousel items
            images.forEach((image, index) => {
                if (!image) return;
                const activeClass = index === 0 ? 'active' : '';
                carouselHtml += `
                    <div class="carousel-item ${activeClass}">
                        <img src="{{ asset('storage/') }}/${image}" 
                             class="d-block w-100 carousel-image" 
                             alt="${itemName}"
                             onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cmVjdCB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgZmlsbD0iI2Y4ZjlmYSIvPjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0iY2VudHJhbCIgdGV4dC1hbmNob3I9Im1pZGRsZSIgZm9udC1zaXplPSIxNnB4IiBmaWxsPSIjODk5NmEzIj5ObyBJbWFnZTwvdGV4dD48L3N2Zz4=';">
                    </div>
                `;
            });
            
            carouselHtml += `
                        </div>
            `;
            
            // Add indicators if more than 1 image
            if (images.length > 1) {
                carouselHtml += `
                    <div class="carousel-indicators">
                `;
                images.forEach((_, index) => {
                    const activeClass = index === 0 ? 'active' : '';
                    carouselHtml += `
                        <button type="button" data-bs-target="#itemCarousel" 
                                data-bs-slide-to="${index}" 
                                class="${activeClass}"
                                aria-label="Slide ${index + 1}"></button>
                    `;
                });
                carouselHtml += `</div>`;
                
                // Add navigation controls
                carouselHtml += `
                    <button class="carousel-control-prev" type="button" data-bs-target="#itemCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#itemCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                    
                    <!-- Tap areas for easier navigation -->
                    <div class="carousel-tap-area carousel-tap-prev" onclick="document.querySelector('#itemCarousel .carousel-control-prev').click()"></div>
                    <div class="carousel-tap-area carousel-tap-next" onclick="document.querySelector('#itemCarousel .carousel-control-next').click()"></div>
                    
                    <!-- Auto-rotate indicator -->
                    <div class="auto-rotate-indicator">
                        <i class="bi bi-clock"></i> Auto-rotates every 5s
                    </div>
                `;
            } else {
                carouselHtml += `
                    <div class="auto-rotate-indicator">
                        <i class="bi bi-image"></i> Single image
                    </div>
                `;
            }
            
            carouselHtml += `</div></div>`;
        } else {
            carouselHtml = `
                <div class="text-center py-5 bg-light rounded">
                    <i class="bi bi-image display-1 text-muted"></i>
                    <p class="mt-3">No images available</p>
                </div>
            `;
        }
        
        // Determine badge classes
        const categoryBadgeClass = {
            'Main Dish': 'bg-primary',
            'Dessert': 'bg-info text-dark',
            'Drinks': 'bg-secondary',
            'Sides': 'bg-warning text-dark'
        }[itemCategory] || 'bg-secondary';
        
        const statusBadgeClass = isOutOfStock ? 'bg-danger' : 
                                isLowStock ? 'bg-warning text-dark' : 
                                'bg-success';
        const statusText = isOutOfStock ? 'Out of Stock' : 
                          isLowStock ? 'Low Stock' : 
                          'In Stock';
        
        // Calculate stock percentage
        let stockPercentage = 0;
        let stockMessage = '';
        if (itemOriginalQuantity > 0) {
            stockPercentage = (itemQuantity / itemOriginalQuantity) * 100;
            
            if (stockPercentage <= 0) {
                stockMessage = 'Out of stock';
            } else if (stockPercentage <= 30) {
                stockMessage = 'Low stock - consider restocking';
            } else if (stockPercentage <= 50) {
                stockMessage = 'Moderate stock';
            } else {
                stockMessage = 'Good stock level';
            }
        }
        
        // Build the details content
        const content = `
            <div class="row">
                <div class="col-md-6">
                    ${carouselHtml}
                </div>
                
                <div class="col-md-6">
                    <div class="details-card p-4">
                        <h4 class="fw-bold text-primary mb-3">${itemName}</h4>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-start mb-2">
                                <span class="details-label">Description:</span>
                                <span class="details-value flex-grow-1">${itemDescription}</span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Category:</span>
                                <span class="details-value">
                                    <span class="badge ${categoryBadgeClass}">${itemCategory}</span>
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Price:</span>
                                <span class="details-value fw-bold text-danger fs-5">${itemPrice}</span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Current Quantity:</span>
                                <span class="details-value fw-bold fs-5 ${isOutOfStock ? 'text-danger' : (isLowStock ? 'text-warning' : 'text-success')}">
                                    ${itemQuantity} units
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Original Quantity:</span>
                                <span class="details-value">${itemOriginalQuantity} units</span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Low Stock Threshold:</span>
                                <span class="details-value">${lowStockThreshold} units (30% of ${itemOriginalQuantity})</span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Status:</span>
                                <span class="details-value">
                                    <span class="badge ${statusBadgeClass}">${statusText}</span>
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-center mb-2">
                                <span class="details-label">Available:</span>
                                <span class="details-value">
                                    <span class="badge ${itemIsAvailable ? 'bg-success' : 'bg-danger'}">
                                        ${itemIsAvailable ? 'Yes' : 'No'}
                                    </span>
                                </span>
                            </div>
                            
                            <div class="d-flex align-items-center">
                                <span class="details-label">Images:</span>
                                <span class="details-value">
                                    <span class="badge bg-secondary">${images.length} image(s)</span>
                                </span>
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <div class="mt-3">
                            <h6 class="fw-bold text-dark mb-2">Stock Information:</h6>
                            <div class="progress mb-2" style="height: 20px;">
                                <div class="progress-bar ${isOutOfStock ? 'bg-danger' : (isLowStock ? 'bg-warning' : 'bg-success')}" 
                                     role="progressbar" 
                                     style="width: ${stockPercentage}%;" 
                                     aria-valuenow="${stockPercentage}" 
                                     aria-valuemin="0" 
                                     aria-valuemax="100">
                                    ${Math.round(stockPercentage)}%
                                </div>
                            </div>
                            <div class="alert ${!isOutOfStock ? (isLowStock ? 'alert-warning' : 'alert-success') : 'alert-danger'} mb-0">
                                <i class="bi ${!isOutOfStock ? (isLowStock ? 'bi-exclamation-triangle' : 'bi-check-circle') : 'bi-x-circle'} me-2"></i>
                                This item is currently <strong>${statusText}</strong>.
                                ${!isOutOfStock ? (isLowStock ? `Running low on stock (below ${lowStockThreshold} units). Consider restocking soon.` : 'Ready for orders!') : 'Currently unavailable for orders.'}
                                ${stockMessage ? '<br><small>' + stockMessage + '</small>' : ''}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        document.getElementById('detailsContent').innerHTML = content;
        
        // Show the modal
        const modal = new bootstrap.Modal(document.getElementById('itemDetailsModal'));
        modal.show();
        
        // Initialize carousel
        setTimeout(() => {
            const carouselElement = document.getElementById('itemCarousel');
            if (carouselElement && images.length > 0) {
                carouselInstance = new bootstrap.Carousel(carouselElement, {
                    interval: 5000
                });
                
                // Clear any existing interval
                if (carouselInterval) {
                    clearInterval(carouselInterval);
                }
                
                // Auto-rotate every 5 seconds
                carouselInterval = setInterval(() => {
                    if (carouselInstance) {
                        carouselInstance.next();
                    }
                }, 5000);
            }
        }, 100);
    }
    
    // Clean up interval when modal closes
    document.getElementById('itemDetailsModal').addEventListener('hidden.bs.modal', function () {
        if (carouselInterval) {
            clearInterval(carouselInterval);
            carouselInterval = null;
        }
        if (carouselInstance) {
            carouselInstance = null;
        }
    });
    
    function editCurrentItem() {
        if (currentItemId) {
            // Close details modal
            const detailsModal = bootstrap.Modal.getInstance(document.getElementById('itemDetailsModal'));
            if (detailsModal) {
                detailsModal.hide();
            }
            
            // Clear interval
            if (carouselInterval) {
                clearInterval(carouselInterval);
                carouselInterval = null;
            }
            carouselInstance = null;
            
            // Open edit modal for this item
            setTimeout(() => {
                const editModalElement = document.getElementById(`editModal${currentItemId}`);
                if (editModalElement) {
                    const editModal = new bootstrap.Modal(editModalElement);
                    editModal.show();
                }
            }, 300);
        }
    }
    
    function previewAddImages(event) {
        const preview = document.getElementById('addImagePreview');
        preview.innerHTML = '';
        const files = event.target.files;
        
        if (files.length > 3) {
            alert('Maximum 3 images allowed');
            event.target.value = '';
            return;
        }
        
        for (let i = 0; i < files.length; i++) {
            if (i >= 3) break;
            
            const file = files[i];
            if (!file.type.match('image.*')) {
                alert('Only image files are allowed');
                continue;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                alert('File size should be less than 2MB');
                continue;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.createElement('div');
                container.className = 'image-preview-container';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'image-preview';
                
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-image-btn';
                removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                removeBtn.onclick = function() {
                    container.remove();
                    const dt = new DataTransfer();
                    const input = document.getElementById('addImages');
                    for (let j = 0; j < input.files.length; j++) {
                        if (j !== i) {
                            dt.items.add(input.files[j]);
                        }
                    }
                    input.files = dt.files;
                };
                
                container.appendChild(img);
                container.appendChild(removeBtn);
                preview.appendChild(container);
            };
            reader.readAsDataURL(file);
        }
    }
    
    function previewEditImages(event, itemId) {
        const preview = document.getElementById('editImagePreview' + itemId);
        const existingCount = document.getElementById('currentImages' + itemId).querySelectorAll('.image-preview-container').length;
        const files = event.target.files;
        
        if (existingCount + files.length > 3) {
            alert('Maximum 3 images total. You can add ' + (3 - existingCount) + ' more images.');
            event.target.value = '';
            return;
        }
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            if (!file.type.match('image.*')) {
                alert('Only image files are allowed');
                continue;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                alert('File size should be less than 2MB');
                continue;
            }
            
            const reader = new FileReader();
            reader.onload = function(e) {
                const container = document.createElement('div');
                container.className = 'image-preview-container';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'image-preview';
                
                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'remove-image-btn';
                removeBtn.innerHTML = '<i class="bi bi-x"></i>';
                removeBtn.onclick = function() {
                    container.remove();
                    const dt = new DataTransfer();
                    const input = document.getElementById('editImages' + itemId);
                    for (let j = 0; j < input.files.length; j++) {
                        if (j !== i) {
                            dt.items.add(input.files[j]);
                        }
                    }
                    input.files = dt.files;
                };
                
                container.appendChild(img);
                container.appendChild(removeBtn);
                preview.appendChild(container);
            };
            reader.readAsDataURL(file);
        }
    }
    
    function removeExistingImage(itemId, button) {
        const container = button.closest('.image-preview-container');
        container.remove();
    }

    function handleImageError(imgElement, itemId) {
        imgElement.onerror = null; // Prevent infinite loop
        imgElement.style.display = 'none';
        
        // Create error placeholder
        const placeholder = document.createElement('div');
        placeholder.className = 'image-error-placeholder';
        placeholder.onclick = function() {
            showItemDetails(itemId);
        };
        
        const icon = document.createElement('i');
        icon.className = 'bi bi-image';
        
        const text = document.createElement('small');
        text.textContent = 'No image';
        
        placeholder.appendChild(icon);
        placeholder.appendChild(text);
        
        // Replace the image with placeholder
        imgElement.parentNode.replaceChild(placeholder, imgElement);
    }
    </script>
</body>
</html>