<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Cashier Operations - Customer Wallet</title>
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
            
        </div>
    </nav>

    <div class="bg-dark shadow-sm sticky-top z-index-top" style="top: 66px;">
        <div class="container-fluid px-4 d-flex">
            
             {{-- CONDITIONAL ADMIN LINK: This check relies on the corrected isAdmin() method in User.php --}}
        @if (Auth::user()->isAdmin())
            <a href="{{route('admin.dashboard')}}" class="btn btn-danger py-3 px-4 rounded-0 fw-bolder border-0 text-white" >
                <i class="bi bi-gear-fill me-1"></i> Admin Panel
            </a>
        @endif

            <a href="{{ route('cashier.dashboard') }}" class="btn py-3 px-4 rounded-0 fw-bold border-0 text-white" >
                <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
            </a>
            <a href="{{ route('cashier.pending_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Pending Orders ()
            </a>
            <a href="{{ route('cashier.completed_orders.index') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-check2-circle me-1"></i> Completed Orders
            </a>
            <a href="{{ route('cashier.wallet.index') }}" class="btn btn-success py-3 px-4 rounded-0 fw-bold border-0">
                <i class="bi bi-credit-card-fill me-1"></i> Customer Wallet
            </a>
             <a href="{{ route('cashier.settings') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-credit-card-fill me-1"></i> Settings
            </a>
        </div>
    </div>

    <div class=" px-4 mt-4 pb-5">
        <h1 class="fs-2 fw-bold text-dark mb-4"><i class="bi bi-wallet2 me-2 text-success"></i> Customer Credit Management</h1>
        <p class="text-secondary mb-4">Search for a customer to view their balance, process a credit top-up, or approve pending requests.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row g-4"> 
            
            {{-- NEW PENDING REQUESTS PANEL (Left Column) --}}
           {{-- NEW PENDING REQUESTS PANEL (Left Column) --}}
            <div class="col-lg-5 col-md-12">
                <div class="card card-pos bg-white p-4 shadow-xl h-100">
                    <h3 class="fs-4 fw-bold text-dark mb-3"><i class="bi bi-list-check me-2 text-warning"></i> Pending Top-Up Requests</h3>
                    
                    {{-- Check if $pendingRequests variable exists and is not empty (passed from controller) --}}
                    @if(isset($pendingRequests) && $pendingRequests->isNotEmpty())
                    <p class="text-secondary">Customers are waiting for you to process their cash payment.</p>
                    <div class="table-responsive">
                        <table class="table table-sm table-striped">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th class="text-end">Amount</th>
                                    <th>Actions</th> 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendingRequests as $request)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $request->user->full_name }}</div>
                                            <small class="text-muted">#CUST{{ $request->user->id }}</small>
                                        </td>
                                        <td class="fw-bold text-end">₱ {{ number_format($request->amount, 2) }}</td>
                                        <td>
                                            <div class="d-flex gap-2">
                                                
                                                {{-- APPROVE BUTTON (Base style inline, hover via JS) --}}
                                                <form action="{{ route('cashier.wallet.approve_request') }}" method="POST" class="flex-fill">
                                                    @csrf
                                                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                                                    <button type="submit" 
                                                            id="approve-{{ $request->id }}"
                                                            style="background-color: white; border: 2px solid #198754; color: #198754; font-weight: 600; transition: all 0.2s; width: 100%;"
                                                            onmouseover="this.style.backgroundColor='#198754'; this.style.color='white';"
                                                            onmouseout="this.style.backgroundColor='white'; this.style.color='#198754';"
                                                            class="btn btn-sm" 
                                                            title="Approve and add credit to customer balance">Approve</button>
                                                </form>
                                                
                                                {{-- DECLINE BUTTON (Base style inline, hover via JS) --}}
                                                <form action="{{ route('cashier.wallet.decline_request') }}" method="POST" class="flex-fill">
                                                    @csrf
                                                    @method('DELETE')
                                                    <input type="hidden" name="request_id" value="{{ $request->id }}">
                                                    <button type="submit" 
                                                            id="decline-{{ $request->id }}"
                                                            style="background-color: white; border: 2px solid #dc3545; color: #dc3545; font-weight: 600; transition: all 0.2s; width: 100%;" 
                                                            onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                                                            onmouseout="this.style.backgroundColor='white'; this.style.color='#dc3545';"
                                                            class="btn btn-sm"
                                                            onclick="return confirm('Are you sure you want to DECLINE this top-up request (₱{{ number_format($request->amount, 2) }})? This action cannot be undone.');"
                                                            title="Decline and remove the request">Decline</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info mb-0">No pending top-up requests at this time.</div>
                    @endif
                </div>
            </div>
            
            {{-- FIND CUSTOMER PANEL (Right Side - Combined with Top-Up/Selection) --}}
            <div class="col-lg-7 col-md-12"> 
                <div class="card card-pos bg-white p-4 shadow-xl mb-4">
                    <h3 class="fs-4 fw-bold text-dark mb-3"><i class="bi bi-search me-2 text-success"></i> Find Customer</h3>
                    <form method="POST" action="{{ route('cashier.wallet.find') }}">
                        @csrf
                        <div class="d-flex gap-2">
                            <input type="text" name="search" placeholder="Enter Customer ID, Name, or Phone (e.g., CUST1001)" class="form-control p-3 rounded-3 fs-6" required>
                            <button class="btn btn-dark px-4 py-3 rounded-3 fw-semibold">Lookup</button>
                        </div>
                    </form>

                    @error('search')
                    <div class="alert alert-danger mt-3">{{ $message }}</div>
                    @enderror
                    
                    {{-- ✅ CUSTOMER INFO ONLY SHOWS IF FOUND --}}
                    @if(session('selected_user'))
                    @php $user = session('selected_user'); @endphp
                    <div class="mt-4 p-4 bg-light rounded-3 border position-relative">
                        <form method="POST" action="{{ route('cashier.wallet.clear') }}" class="position-absolute top-0 end-0 p-2">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-secondary" title="Close and clear selection">×</button>
                        </form>
                        <h4 class="fs-4 fw-bold text-success mb-1">{{ $user->full_name }}</h4>
                        <p class="text-secondary mb-1">Customer ID: CUST{{ $user->id }} | Contact: {{ $user->phone_number }}</p>
                        <hr>
                        <p class="text-uppercase text-secondary fw-semibold mb-1">Current Wallet Balance:</p>
                        <p class="display-5 fw-bolder text-success mb-0">₱ {{ number_format($user->credit_balance, 2) }}</p>
                    </div>
                    @endif

                    @if(isset($users))
                    <div class="mt-4">
                        <h4 class="fw-bold text-warning">Multiple accounts found - Select one to edit:</h4>
                        @foreach($users as $u)
                        <div class="card mb-3 border-warning shadow">
                            <div class="card-body">
                                <h5 class="card-title text-success">{{ $u->full_name }}</h5>
                                <p class="card-text text-secondary">
                                    Customer ID: CUST{{ $u->id }} | Contact: {{ $u->phone_number }}
                                </p>
                                <p class="card-text text-secondary fw-semibold">Current Wallet Balance: ₱ {{ number_format($u->credit_balance, 2) }}</p>
                                <form method="POST" action="{{ route('cashier.wallet.select') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{ $u->id }}">
                                    <button class="btn btn-primary">Select this account</button>
                                </form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @endif
                </div>

                @if(session('selected_user'))
                @php $user = session('selected_user'); @endphp
                <div class="card card-pos bg-white p-4 shadow-xl">
                    <h3 class="fs-4 fw-bold text-dark mb-3"><i class="bi bi-arrow-up-circle-fill me-2 text-success"></i> Process Wallet Top-Up</h3>
                    
                    <form method="POST" action="{{ route('cashier.wallet.topup') }}">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $user->id }}">
                    
                        <div class="row g-3 mb-3">
                            <div class="col-12">
                                <label for="amount" class="form-label fw-semibold">Amount to Add (₱)</label>
                                <input type="number" name="amount" id="amount" placeholder="e.g., 500.00" class="form-control p-3 rounded-3 fs-4" min="1" step="any" required>
                            </div>
                            <div class="col-12">
                                <label for="cash" class="form-label fw-semibold">Cash Tendered</label>
                                <input type="number" name="cash" id="cash" placeholder="Enter actual cash received" class="form-control p-3 rounded-3 fs-4" min="1" step="any" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold mb-2">Quick Top-Up Amounts:</label>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-outline-success flex-fill fw-semibold" onclick="quick(100)">₱ 100</button>
                                <button type="button" class="btn btn-outline-success flex-fill fw-semibold" onclick="quick(500)">₱ 500</button>
                                <button type="button" class="btn btn-outline-success flex-fill fw-semibold" onclick="quick(1000)">₱ 1,000</button>
                            </div>
                        </div>

                        <div class="p-3 mb-4 bg-primary text-white rounded-3">
                            <p class="fs-5 fw-bold mb-1">Change Due:</p>
                            <p class="display-6 fw-bolder mb-0" id="change">₱ 0.00</p>
                        </div>

                        <button class="btn btn-success w-100 py-3 rounded-3 fw-bold fs-5">
                            <i class="bi bi-wallet-fill me-2"></i> Complete Top-Up Transaction
                        </button>
                    </form>

                    @error('topup')
                    <div class="alert alert-danger mt-3">{{ $message }}</div>
                    @enderror
                </div>
                @endif
            </div>
            
        </div> 
    </div>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container-fluid px-4 text-center">
            <small>&copy; 2025 CHIBUGAN POS System. Static Mockup.</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function quick(value){
            document.getElementById('amount').value = value;
            // Also update cash to match amount for quick selection default
            document.getElementById('cash').value = value; 
            compute();
        }

        document.getElementById('amount')?.addEventListener('input', compute);
        document.getElementById('cash')?.addEventListener('input', compute);

        function compute(){
            let amount = parseFloat(document.getElementById('amount').value) || 0;
            let cash = parseFloat(document.getElementById('cash').value) || 0;
            let change = cash - amount;
            document.getElementById('change').innerText = '₱ ' + (change > 0 ? change.toFixed(2) : "0.00");
        }
        
        // Initial computation when the page loads if values are present
        window.addEventListener('load', compute);
    </script>
</body>
</html>