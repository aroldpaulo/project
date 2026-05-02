@php
    // Status badge - Note: Your ENUM values are capitalized
    $badgeClass = [
        'New' => 'bg-primary',
        'Preparing' => 'bg-warning text-dark',
        'Ready' => 'bg-info',
        'Served' => 'bg-success',
        'Completed' => 'bg-dark', // Changed from 'Complete' to 'Completed'
        'Cancelled' => 'bg-danger'
    ][$order->status] ?? 'bg-secondary';
    
    // Check if order can be cancelled - Based on your ENUM values
    $canCancel = in_array($order->status, ['New', 'Preparing']);
    $isCancelled = $order->status == 'Cancelled';
    $isComplete = $order->status == 'Completed'; // Changed from 'Complete' to 'Completed'
    
    // Determine card class
    $cardClass = '';
    if ($isCancelled) $cardClass = 'cancelled-order';
    if ($isComplete) $cardClass = 'completed-order';
    
    // Status icon
    $statusIcons = [
        'New' => 'bi-bell',
        'Preparing' => 'bi-egg-fried',
        'Ready' => 'bi-check-circle',
        'Served' => 'bi-truck',
        'Completed' => 'bi-check2-all', // Changed from 'Complete' to 'Completed'
        'Cancelled' => 'bi-x-circle'
    ];
    $statusIcon = $statusIcons[$order->status] ?? 'bi-clock';
@endphp

<div class="col-md-6 col-lg-4">
    <div class="card order-card p-3 h-100 {{ $cardClass }}">
        <div class="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
            <div>
                <span class="fw-bolder fs-5 text-primary order-number">{{ $order->order_number }}</span>
                <div class="small text-muted">#{{ $order->order_code }}</div>
            </div>
            <div class="text-end">
                <span class="badge order-type-badge">{{ $order->order_type }}</span>
                <div class="mt-1">
                    <span class="badge {{ $badgeClass }} status-badge">
                        <i class="bi {{ $statusIcon }} me-1"></i>{{ $order->status }}
                    </span>
                </div>
            </div>
        </div>
        
        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted small">Total Amount:</span>
                <span class="fw-bold fs-5 text-danger">₱{{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>
        
        @if($order->cash_tendered > 0)
        <div class="mb-2 small">
            <div class="d-flex justify-content-between">
                <span>Cash Tendered:</span>
                <span>₱{{ number_format($order->cash_tendered, 2) }}</span>
            </div>
            @if($order->change_due > 0)
            <div class="d-flex justify-content-between">
                <span>Change Due:</span>
                                <span class="text-success">₱{{ number_format($order->change_due, 2) }}</span>
            </div>
            @endif
        </div>
        @endif
        
        @if($isCancelled && $order->refund_amount > 0)
        <div class="mb-2">
            <div class="d-flex justify-content-between align-items-center">
                <span class="badge refund-badge">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Refunded
                </span>
                <span class="fw-bold text-success">₱{{ number_format($order->refund_amount, 2) }}</span>
            </div>
        </div>
        @endif
        
        <div class="mb-3">
            <strong class="d-block mb-2">
                <i class="bi bi-cart3 me-1"></i>Items ({{ $order->items->count() }})
            </strong>
            <div class="order-items" style="max-height: 150px; overflow-y: auto;">
                @foreach($order->items as $item)
                <div class="d-flex justify-content-between align-items-center border-bottom pb-1 mb-1">
                    <div class="small">
                        <span class="fw-semibold">{{ $item->quantity }}x</span> {{ $item->item_name }}
                    </div>
                    <div class="text-muted item-price">
                        ₱{{ number_format($item->price * $item->quantity, 2) }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        
        @if($order->special_notes)
        <div class="mb-2">
            <strong class="small">Notes:</strong>
            <p class="small text-muted mb-0 mt-1" style="font-style: italic;">"{{ $order->special_notes }}"</p>
        </div>
        @endif
        
        <div class="mt-auto pt-2 border-top">
            @if($isComplete)
            <div class="alert alert-success p-2 mb-2 text-center small">
                <i class="bi bi-check-circle-fill me-1"></i>
                This order has been completed
            </div>
            @elseif($isCancelled)
            <div class="alert alert-secondary p-2 mb-2 text-center small">
                <i class="bi bi-x-circle-fill me-1"></i>
                This order was cancelled on {{ $order->updated_at->format('M j, g:i A') }}
            </div>
            @elseif($canCancel)
            <button class="btn btn-outline-danger w-100 btn-sm cancel-order-btn" 
                    data-order-id="{{ $order->id }}" 
                    data-order-number="{{ $order->order_number }}"
                    data-total-amount="{{ $order->total_amount }}">
                <i class="bi bi-x-circle me-1"></i> Cancel Order
            </button>
            @else
            <div class="alert alert-info p-2 mb-2 text-center small">
                <i class="bi bi-info-circle me-1"></i>
                Order is being processed and cannot be cancelled
            </div>
            @endif
            
            <small class="text-muted d-block mt-2 order-date">
                <i class="bi bi-clock me-1"></i>
                Ordered: {{ $order->created_at->format('M j, Y g:i A') }}
            </small>
        </div>
    </div>
</div>