<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Customer Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .section-title {
            color: #198754;
        }
        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            margin-right: 8px;
        }
        .profile-pic-lg {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #198754;
        }
        .profile-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color:rgb(223, 223, 223); 
            color: white;
            font-size: 25px; 
            margin-right: 8px;
        }
        .profile-icon-lg {
            background-color: #198754; 
            font-size: 50px; 
            border: 3px solid #198754;
        }
        .navbar-brand .profile-pic, .navbar-brand .profile-icon {
            width: 30px;
            height: 30px;
            margin-top: -3px; 
        }
        .nav-pills .nav-link {
            border-radius: 0.5rem; 
            color: #495057; 
            margin-bottom: 0.5rem;
            padding: 1rem; 
        }
        .nav-pills .nav-link.active, .nav-pills .nav-link:hover {
            background-color: #198754 !important; 
            color: white !important;
        }
        .nav-pills .nav-link:not(.active) {
            background-color: #f8f9fa; 
        }
        /* Add for password section toggle */
        .password-toggle-btn {
            cursor: pointer;
            color: #198754;
        }
        .password-toggle-btn:hover {
            text-decoration: underline;
        }
        .optional-field {
            opacity: 0.8;
        }
    </style>
</head>
<body>

    @php
        // $user is now guaranteed to be set if this route is protected by auth middleware
        // $transactions is also passed from the controller, even if it's an empty collection
        $hasProfilePicture = $user->profile_picture && Storage::disk('public')->exists($user->profile_picture);
        $profileImagePath = $hasProfilePicture 
                             ? Storage::url($user->profile_picture) 
                             : null;
    @endphp

    {{-- Navigation Bar --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('customer.dashboard') }}">
                @if ($hasProfilePicture)
                    <img src="{{ $profileImagePath }}" alt="Profile Picture" class="profile-pic navbar-brand-img">
                @else
                    <i class="bi bi-question-circle-fill profile-icon profile-pic"></i> 
                @endif
                CHIBUGAN
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
                    data-bs-target="#navbarNav" aria-controls="navbarNav" 
                    aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                     
                    <li class="nav-item"><a class="nav-link active" href="{{ route('customer.dashboard') }}" aria-current="page"><i class="bi bi-house-door-fill me-1"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.menu') }}"><i class="bi bi-list-check me-1"></i>Menu</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.orders') }}"><i class="bi bi-clock-history me-1"></i>Orders</a></li>
                    
                    {{-- ACCOUNT ROUTE ADDED --}}
                    <li class="nav-item"><a class="nav-link active" href="{{ route('customer.account') }}" aria-current="page"><i class="bi bi-person-circle me-1"></i>Account</a></li>
                    <li class="nav-item">
                        <span class="nav-link text-white d-flex align-items-center fw-bold">
                            <i class="bi bi-credit-card-fill me-1"></i> ₱{{ number_format($user->credit_balance ?? 0.00, 2) }}
                        </span>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    {{-- End Navigation Bar --}}

    <div class="container mt-5 py-4">
        <h1 class="text-center section-title pb-2">My Account Settings</h1>
        <p class="lead text-center text-muted mb-5">Manage your personal information, wallet, and security.</p>

        {{-- Display Success/Error Messages --}}
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        Please fix the errors below and try again.
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
            </div>
        </div>
        
        {{-- START: TABBED INTERFACE STRUCTURE --}}
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="row">
                    
                    {{-- LEFT COLUMN: NAVIGATION (Pills) --}}
                    <div class="col-md-4 mb-4">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            
                            {{-- 1. PERSONAL DETAILS & SECURITY TAB --}}
                            <a class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" 
                               href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" 
                               aria-selected="true">
                                <i class="bi bi-gear-fill me-2"></i>Personal Details & Security
                            </a>

                            {{-- 2. WALLET & PAYMENTS TAB --}}
                            <a class="nav-link" id="v-pills-wallet-tab" data-bs-toggle="pill" 
                               href="#v-pills-wallet" role="tab" aria-controls="v-pills-wallet" 
                               aria-selected="false">
                                <i class="bi bi-credit-card-fill me-2"></i>Wallet & Payments
                            </a>
                            
                            <div class="mt-4">
                                <button type="submit" class="btn btn-outline-danger w-100" 
                                        form="logout-form-account">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout Account
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT COLUMN: TAB CONTENT --}}
                    <div class="col-md-8">
                        <div class="tab-content" id="v-pills-tabContent">
                            
                            {{-- 1. PERSONAL DETAILS & SECURITY PANE --}}
                            <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <div class="card shadow p-4 mb-5">
                                    <h4 class="text-success mb-4"><i class="bi bi-person-fill me-2"></i>Edit Profile & Credentials</h4>
                                    
                                    <form method="POST" action="{{ route('customer.profile.update') }}" id="profileForm" enctype="multipart/form-data"> 
                                        @csrf
                                        @method('PUT') 

                                        {{-- PROFILE PICTURE DISPLAY --}}
                                        <div class="row align-items-center mb-4">
                                            <div class="col-md-auto text-center mb-3 mb-md-0">
                                                <label for="profile_picture" class="form-label fw-bold d-block">
                                                    Current Picture
                                                </label>
                                                @if ($hasProfilePicture)
                                                    <img src="{{ $profileImagePath }}" alt="Profile Picture" class="profile-pic-lg">
                                                @else
                                                    <i class="bi bi-question-circle-fill profile-icon profile-pic-lg"></i>
                                                @endif
                                            </div>
                                            <div class="col-md">
                                                <label for="profile_picture" class="form-label fw-bold">Upload New Profile Picture (Max 2MB, JPG/PNG)</label>
                                                <input 
                                                    type="file" 
                                                    class="form-control @error('profile_picture') is-invalid @enderror" 
                                                    id="profile_picture" 
                                                    name="profile_picture" 
                                                    accept="image/*"
                                                >
                                                @error('profile_picture')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Uploading a new image will replace the current one. Leave empty to keep current picture.</div>
                                            </div>
                                        </div>
                                        {{-- END PROFILE PICTURE DISPLAY --}}

                                        <div class="mb-3">
                                            <label for="fullName" class="form-label fw-bold">Full Name <span class="text-danger">*</span></label>
                                            <input 
                                                type="text" 
                                                class="form-control @error('full_name') is-invalid @enderror" 
                                                id="fullName" 
                                                name="full_name" 
                                                value="{{ old('full_name', $user->full_name) }}" 
                                                required
                                            >
                                            @error('full_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="email" class="form-label fw-bold">Email Address</label>
                                                <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly>
                                                <div class="form-text">Email cannot be changed.</div>
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="phone_number" class="form-label fw-bold">Phone Number</label>
                                                <input 
                                                    type="tel" 
                                                    class="form-control @error('phone_number') is-invalid @enderror" 
                                                    id="phone_number" 
                                                    name="phone_number" 
                                                    value="{{ old('phone_number', $user->phone_number) }}" 
                                                    required
                                                    readonly
                                                >
                                                @error('phone_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <div class="form-text">Contact admin to change your phone number.</div>
                                            </div>
                                        </div>
                                        
                                        {{-- START: OPTIONAL PASSWORD CHANGE FIELDS --}}
                                        <div class="mt-4 mb-4 pt-3 border-top">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h5 class="text-success mb-0"><i class="bi bi-lock-fill me-2"></i>Change Password (Optional)</h5>
                                                <span class="password-toggle-btn" onclick="togglePasswordFields()">
                                                    <i class="bi bi-pencil-square me-1"></i> Click to change password
                                                </span>
                                            </div>
                                            <p class="form-text text-muted">Only fill these fields if you want to change your password. You can save profile changes without touching these fields.</p>
                                            
                                            <div id="passwordFields" style="display: none;">
                                                <div class="mb-3">
                                                    <label for="current_password" class="form-label fw-bold optional-field">Current Password</label>
                                                    <input 
                                                        type="password" 
                                                        class="form-control @error('current_password') is-invalid @enderror" 
                                                        id="current_password" 
                                                        name="current_password"
                                                        placeholder="Enter your current password"
                                                    >
                                                    @error('current_password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <div class="form-text">Required only if you're changing your password.</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="password" class="form-label fw-bold optional-field">New Password</label>
                                                        <input 
                                                            type="password" 
                                                            class="form-control @error('password') is-invalid @enderror" 
                                                            id="password" 
                                                            name="password"
                                                            placeholder="Enter new password"
                                                        >
                                                        @error('password')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="password_confirmation" class="form-label fw-bold optional-field">Confirm New Password</label>
                                                        <input 
                                                            type="password" 
                                                            class="form-control @error('password_confirmation') is-invalid @enderror" 
                                                            id="password_confirmation" 
                                                            name="password_confirmation"
                                                            placeholder="Confirm new password"
                                                        >
                                                        @error('password_confirmation')
                                                            <div class="invalid-feedback">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                                <div class="alert alert-info">
                                                    <i class="bi bi-info-circle me-2"></i>
                                                    <strong>Note:</strong> If you fill any password field, you must fill all three fields correctly.
                                                </div>
                                            </div>
                                        </div>
                                        {{-- END: PASSWORD CHANGE FIELDS --}}

                                        <div class="d-flex justify-content-end align-items-center pt-3">
                                            {{-- SAVE PROFILE BUTTON --}}
                                            <button type="submit" class="btn btn-success">
                                                <i class="bi bi-save me-1"></i> Save Profile Changes
                                            </button>
                                        </div>

                                    </form>
                                </div>
                            </div>
                            
                            {{-- 2. WALLET & PAYMENTS PANE --}}
                            <div class="tab-pane fade" id="v-pills-wallet" role="tabpanel" aria-labelledby="v-pills-wallet-tab">
                                <div class="card shadow p-4 mb-5">
                                    <h4 class="text-success mb-4"><i class="bi bi-wallet-fill me-2"></i>Wallet Management</h4>
                                    
                                    <div class="wallet-status mb-4 bg-light p-3 rounded">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <p class="mb-1 text-success fw-bold">Available Balance (CHIBUGAN Credits):</p>
                                                <h2 class="fw-bolder">₱ {{ number_format($user->credit_balance ?? 0.00, 2) }}</h2>
                                            </div>
                                            <div>
                                                <i class="bi bi-credit-card-2-front fs-1 text-success opacity-75"></i>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    {{-- START OF MODAL TRIGGER AND ACTIONS --}}
                                    <div class="d-grid gap-2">
                                        <button class="btn btn-success py-3" type="button" data-bs-toggle="modal" data-bs-target="#topupRequestModal">
                                            <i class="bi bi-cash me-2"></i>Request Credit Top Up
                                        </button>
                                        <button class="btn btn-outline-info py-3" type="button" data-bs-toggle="modal" data-bs-target="#transactionHistoryModal">
                                            <i class="bi bi-arrow-down-up me-2"></i>View Transaction History
                                        </button>
                                    </div>
                                    {{-- END OF MODAL TRIGGER AND ACTIONS --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- END: TABBED INTERFACE STRUCTURE --}}

        {{-- TOP-UP REQUEST MODAL --}}
        <div class="modal fade" id="topupRequestModal" tabindex="-1" aria-labelledby="topupRequestModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="topupRequestModalLabel">Credit Top-Up Request</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="{{ route('customer.wallet.request_topup') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <p class="mb-3">Enter the amount you wish to top up. After submitting, please hand the cash to the cashier for approval.</p>
                            <div class="form-group">
                                <label for="request_amount" class="form-label fw-semibold">Top-Up Amount (₱)</label>
                                <input type="number" name="amount" id="request_amount" class="form-control p-3 fs-4" required min="10" step="any" placeholder="e.g., 500.00">
                            </div>

                            @error('amount') 
                                <div class="alert alert-danger mt-3">{{ $message }}</div> 
                            @enderror
                            @if (session('error') && str_contains(session('error'), 'pending'))
                                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-success fw-bold">Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


        {{-- TRANSACTION HISTORY MODAL --}}
        <div class="modal fade" id="transactionHistoryModal" tabindex="-1" aria-labelledby="transactionHistoryModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title" id="transactionHistoryModalLabel"><i class="bi bi-clock-history me-2"></i>Your Transaction History</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        @if ($transactions->isNotEmpty())
                            <div class="table-responsive">
                                <table class="table table-striped table-hover table-sm">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Type</th>
                                            <th class="text-end">Amount (₱)</th>
                                            <th>Description/Reason</th>
                                            <th class="text-end">Balance After (₱)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($transactions as $transaction)
                                            <tr>
                                                <td>{{ $transaction->created_at->format('M d, Y h:i A') }}</td>
                                                <td>
                                                    @if ($transaction->type === 'Top-Up')
                                                        <span class="badge bg-success">Top-Up</span>
                                                    @elseif ($transaction->type === 'Purchase')
                                                        <span class="badge bg-danger">Spend</span>
                                                    @else
                                                        <span class="badge bg-secondary">{{ $transaction->type }}</span>
                                                    @endif
                                                </td>
                                                <td class="text-end fw-bold {{ $transaction->type === 'Top-Up' ? 'text-success' : 'text-danger' }}">
                                                    {{ $transaction->type === 'Top-Up' ? '+' : '-' }} {{ number_format($transaction->amount, 2) }}
                                                </td>
                                                <td>{{ $transaction->reason ?? 'Order payment' }}</td>
                                                <td class="text-end fw-bold">{{ number_format($transaction->new_balance, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="text-muted text-center mt-3">Showing the latest {{ $transactions->count() }} transactions.</p>
                        @else
                            <div class="alert alert-warning text-center">You have no transaction history yet.</div>
                        @endif
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        {{-- END: TRANSACTION HISTORY MODAL --}}

        {{-- Hidden Logout Form --}}
        <form id="logout-form-account" method="POST" action="{{ route('customer.logout') }}" class="d-none">
            @csrf
        </form>
    </div>

    {{-- Footer --}}
    <footer id="contact" class="bg-dark text-white py-4">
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
        // Toggle password fields visibility
        function togglePasswordFields() {
            const passwordFields = document.getElementById('passwordFields');
            const toggleBtn = document.querySelector('.password-toggle-btn');
            
            if (passwordFields.style.display === 'none') {
                passwordFields.style.display = 'block';
                toggleBtn.innerHTML = '<i class="bi bi-x-circle me-1"></i> Cancel password change';
                toggleBtn.classList.add('text-danger');
            } else {
                passwordFields.style.display = 'none';
                toggleBtn.innerHTML = '<i class="bi bi-pencil-square me-1"></i> Click to change password';
                toggleBtn.classList.remove('text-danger');
                
                // Clear password fields when hiding
                document.getElementById('current_password').value = '';
                document.getElementById('password').value = '';
                document.getElementById('password_confirmation').value = '';
            }
        }

        // Form validation: Only require password fields if at least one is filled
        document.getElementById('profileForm').addEventListener('submit', function(e) {
            const currentPassword = document.getElementById('current_password').value;
            const newPassword = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            // Check if any password field is filled
            const anyPasswordFilled = currentPassword || newPassword || confirmPassword;
            
            if (anyPasswordFilled) {
                // If any password field is filled, all must be filled
                if (!currentPassword || !newPassword || !confirmPassword) {
                    e.preventDefault();
                    alert('If you want to change your password, please fill all three password fields.');
                    return false;
                }
                
                // Check if new password matches confirmation
                if (newPassword !== confirmPassword) {
                    e.preventDefault();
                    alert('New password and confirmation do not match.');
                    return false;
                }
                
                // Check if new password is different from current
                if (newPassword === currentPassword) {
                    e.preventDefault();
                    alert('New password must be different from current password.');
                    return false;
                }
            }
            
            // If no password fields are filled, form submits normally (just updating profile)
            return true;
        });

        // Auto-focus password field when showing password section
        document.querySelector('.password-toggle-btn').addEventListener('click', function() {
            setTimeout(() => {
                if (document.getElementById('passwordFields').style.display === 'block') {
                    document.getElementById('current_password').focus();
                }
            }, 100);
        });
    </script>
    
    {{-- Script to automatically show the Top-Up modal if there were errors related to the top-up amount --}}
    @if ($errors->has('amount') || (session('error') && str_contains(session('error'), 'pending')))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('topupRequestModal'));
            myModal.show();
        });
    </script>
    @endif
</body>
</html>