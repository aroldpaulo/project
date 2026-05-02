<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users | CHIBUGAN Admin</title>
    {{-- CSS Frameworks --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    {{-- Assuming 'admin.css' is linked correctly in the actual project structure --}}
    <link rel="stylesheet" href="{{ asset('admin.css') }}"> 
    
    <style>
        /* General Profile Image Style */
        .profile-modal-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #dc3545; /* Red border for emphasis */
        }
        /* Style for the question mark icon container (default state) */
        .profile-modal-icon-container {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #e9ecef; /* Light gray background */
            border: 3px solid #6c757d; /* Gray border */
            color: #6c757d; /* Gray icon color */
        }
        /* Style for the question mark icon itself */
        .profile-modal-icon {
            font-size: 50px; 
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

{{-- Sub-Navigation/Tabs --}}
<div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
    <div class="container-fluid px-4 d-flex overflow-x-auto">
        
        {{-- CASHIER LINK (Always visible to Admin users) --}}
        <a href="{{route('cashier.dashboard')}}" class="btn btn-success py-3 px-4 rounded-0 fw-bolder border-0 text-white" style="background-color: #198754;">
                <i class="bi bi-cash-coin me-1"></i> Cashier Panel
            </a>
            
            <a href="{{route('admin.dashboard')}}" class="btn btn-danger py-3 px-4 rounded-0 fw-bold border-0">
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
            <a href="settings.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75 d-none d-lg-flex">
                <i class="bi bi-gear-wide-connected me-1"></i> Settings
            </a>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- MAIN CONTENT --}}
{{-- ========================================================================= --}}

<div class="container-fluid px-4 mt-4 pb-5">

    <h1 class="fs-2 fw-bold text-danger mb-4 border-bottom pb-3"><i class="bi bi-person-gear me-2"></i> Manage Users</h1>

    {{-- Session Messages (Laravel default messages) --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {!! session('success') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-octagon-fill me-2"></i> {!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any() && old('role')) 
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> The user creation failed due to the errors below. Please check the form and try again.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    
    {{-- Custom Alert for JS/AJAX feedback --}}
    <div id="ajaxAlert" class="alert alert-dismissible fade d-none" role="alert">
        <span id="ajaxAlertMessage"></span>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>

    <div class="card card-admin bg-white p-4">

        {{-- Search & Filter Form --}}
        <form action="{{ route('admin.manage.users') }}" method="GET" class="row mb-4 g-3 align-items-center">
            <div class="col-12 col-md-7 order-1 order-md-1">
                <div class="input-group">
                    <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                    <input type="text" 
                            name="search" 
                            class="form-control p-2" 
                            placeholder="Search users by name, ID, or email..."
                            value="{{ request('search') }}">
                    @if (request()->has('search') && request('search') != '')
                        <a href="{{ route('admin.manage.users', array_merge(request()->except('search', 'page'), ['role' => request('role')])) }}" 
                            class="btn btn-outline-secondary" 
                            title="Clear Search">
                            &times;
                        </a>
                    @endif
                </div>
            </div>
            
            {{-- Filter by Role Dropdown --}}
            <div class="col-6 col-md-3 order-2 order-md-2">
                <select name="role" class="form-select" onchange="this.form.submit()">
                    <option value="">Filter by Role</option>
                    @php $roles = ['Admin', 'Cashier', 'Customer']; @endphp
                    @foreach($roles as $role)
                        <option value="{{ $role }}" 
                                                {{ request('role') === $role ? 'selected' : '' }}>
                                                    {{ $role }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            {{-- Add New User Button --}}
            <div class="col-6 col-md-2 order-3 order-md-3 text-end text-md-start">
                <button type="button" class="btn btn-danger fw-bold text-nowrap w-100" data-bs-toggle="modal" data-bs-target="#roleSelectModal">
                    <i class="bi bi-person-plus-fill me-1"></i> Add New User
                </button>
            </div>
        </form>

        {{-- Users Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Role</th>
                        <th scope="col">Balance/Credits</th>
                        <th scope="col" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody id="users-table-body">
                    @forelse ($users ?? [] as $user) 
                    @php
                        // Check if $user exists and has the property/attribute
                        $resetRequested = $user->password_reset_requested ?? false;
                        // Determine the profile picture URL. Use the full path if set, otherwise an empty string.
                        $profilePicUrl = isset($user->profile_picture) 
                                             ? asset('storage/' . $user->profile_picture) 
                                             : ''; 
                    @endphp
                    
                    <tr id="user-row-{{ $user->id }}" 
                        class="{{ strtolower($user->role) === 'admin' ? 'table-danger' : '' }}"
                        @if ($resetRequested) 
                            style="background-color: #fff3cd; border-left: 5px solid #ffc107;" 
                        @endif
                    >
                        <td>{{ $user->id }}</td>
                        <td>{{ $user->full_name }}</td>
                        
                        <td @if ($resetRequested) style="font-weight: bold; color: #ffc107;" @endif>
                            @if ($resetRequested)
                                <i class="bi bi-exclamation-octagon-fill me-1" title="Password Reset Pending" style="color: #ffc107;"></i>
                            @endif
                            {{ $user->email }}
                        </td>
                        
                        <td class="fw-bold">
                            @if (strtolower($user->role) === 'admin')
                                <span class="badge bg-danger">Administrator</span>
                            @elseif (strtolower($user->role) === 'cashier')
                                <span class="badge bg-secondary">Cashier</span>
                            @else 
                                <span class="badge bg-primary">Customer</span>
                            @endif
                        </td>
                        <td>₱ {{ number_format($user->credit_balance ?? 0.00, 2) }}</td>
                        <td class="text-center">
                            {{-- Edit Button (Transaction Modal) --}}
                            <a href="#" class="btn btn-sm btn-primary me-2 edit-user-btn" 
                                data-bs-toggle="modal" 
                                data-bs-target="#transactionModal"
                                data-user-id="{{ $user->id }}"
                                data-full-name="{{ $user->full_name }}"
                                data-user-email="{{ $user->email }}"
                                data-user-role="{{ ucfirst($user->role) }}"
                                data-current-balance="{{ number_format($user->credit_balance ?? 0, 2, '.', '') }}"
                                data-reset-requested="{{ $resetRequested ? 'true' : 'false' }}"
                                data-profile-picture="{{ $profilePicUrl }}"
                                >
                                <i class="bi bi-pencil"></i> Edit Profile
                            </a>
                            
                            {{-- Delete Form: Modified for JS confirmation --}}
                            <form id="delete-form-{{ $user->id }}" action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline delete-user-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger delete-btn" 
                                    data-user-id="{{ $user->id }}"
                                    data-user-name="{{ $user->full_name }}"
                                    @if (strtolower($user->role) === 'admin') disabled @endif> 
                                     <i class="bi bi-x-octagon"></i> Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr id="no-users-row">
                        <td colspan="6" class="text-center text-muted py-4">
                            No users found matching your current search or filter criteria.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-between align-items-center p-3 border-top">
            @if (($users ?? collect())->total() > 0)
                <small class="text-secondary">
                    Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} users
                </small>
            @endif
            <nav>
                {{ ($users ?? collect())->links('pagination::bootstrap-5') }}
            </nav>
        </div>
    </div>

</div>


{{-- ========================================================================= --}}
{{-- MODALS --}}
{{-- ========================================================================= --}}

{{-- MODAL: EDIT USER/BALANCE (transactionModal) --}}
<div class="modal fade" id="transactionModal" tabindex="-1" aria-labelledby="transactionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="transactionModalLabel"><i class="bi bi-person-vcard me-2"></i> Edit User Profile & Balance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                
                <div class="p-3 mb-4 border rounded bg-light d-flex align-items-center">
                    <div class="me-4">
                        {{-- Profile Picture/Icon Container --}}
                        <div id="profilePictureContainer">
                            {{-- Image element (shown if profilePic is set) --}}
                            <img id="modalProfilePicture" src="" alt="Profile Picture" class="profile-modal-img d-none"> 
                            
                            {{-- Icon element (shown if profilePic is NOT set) --}}
                            <div id="modalDefaultIcon" class="profile-modal-icon-container">
                                <i class="bi bi-question-circle-fill profile-modal-icon"></i>
                            </div>
                        </div>
                    </div>
                    <div>
                        {{-- Reset status message container --}}
                        <div id="passwordResetAlertContainer" class="mb-2">
                            {{-- Alert inserted by JS if reset is requested --}}
                        </div>

                        <p class="mb-1 text-muted small">Editing User:</p>
                        <h5 class="fw-bold text-dark mb-0" id="modalUserName"></h5>
                        <p class="mb-0 text-secondary small">ID: <span id="modalUserID"></span> | Email: <span id="modalUserEmail"></span> | Role: <span id="modalUserRole"></span></p>
                        <p class="mb-0 fs-4 fw-bolder text-success">Current Balance: <span id="modalUserBalance"></span></p>
                    </div>
                </div>
                
                <div class="card-admin bg-white p-0">
                    <form id="balanceAdjustmentForm" method="POST" action=""> 
                        @csrf
                        {{-- Note: We use PUT method override for AJAX submission --}}
                        <input type="hidden" name="_method" value="PUT"> 
                        <input type="hidden" name="user_id" id="modalFormUserID">
                        
                        {{-- === PASSWORD RESET SECTION === --}}
                        <h4 class="fs-5 fw-bold text-danger border-bottom pb-2 mb-3 mt-4"><i class="bi bi-key-fill me-2"></i> Password Reset</h4>
                        <p class="text-muted small">Only fill these fields if you need to **force a password reset** for this user. Leave them blank to keep the current password. Minimum 8 characters.</p>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="newPassword" class="form-label fw-semibold">New Password</label>
                                <input type="password" class="form-control" id="newPassword" name="password" placeholder="New Password (min 8 chars)">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirmNewPassword" class="form-label fw-semibold">Confirm Password</label>
                                <input type="password" class="form-control" id="confirmNewPassword" name="password_confirmation" placeholder="Confirm New Password">
                                <small class="text-danger" id="passwordMatchWarning" style="display: none;">Passwords do not match.</small>
                            </div>
                        </div>

                        {{-- === BALANCE ADJUSTMENT SECTION (Only for Non-Admin/Cashier if needed) === --}}
                        <h4 class="fs-5 fw-bold text-success border-bottom pb-2 mb-3 mt-4"><i class="bi bi-cash-stack me-2"></i> Balance Adjustment</h4>
                        
                        <div class="mb-4">
                            <label for="transactionType" class="form-label fw-semibold">Adjustment Action</label>
                            <select id="transactionType" name="transaction_type" class="form-select form-select-lg">
                                <option value="" selected disabled>Select an action (Optional)</option>
                                <option value="topup">Top-Up (Add Credits)</option>
                                <option value="deduct">Deduct (Remove Credits/Adjust)</option>
                                <option value="reset">Reset to Zero</option>
                            </select>
                        </div>
                        
                        <div class="mb-4">
                            <label for="amount" class="form-label fw-semibold">Amount (₱)</label>
                            <div class="input-group">
                                <span class="input-group-text fw-bold">₱</span>
                                <input type="number" class="form-control form-control-lg" id="amount" name="amount" placeholder="e.g., 500.00" min="0" step="0.01">
                            </div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="reason" class="form-label fw-semibold">Reason / Notes</label>
                            <textarea class="form-control" id="reason" name="reason" rows="2" placeholder="e.g., Customer top-up via cash, or Adjustment for error."></textarea>
                            <small class="text-muted">This will be logged in the system audit trail.</small>
                        </div>

                    </form>
                </div>
            </div>
            
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="balanceAdjustmentForm" class="btn btn-success btn-lg fw-bold px-4"> 
                    <i class="bi bi-check-circle-fill me-2"></i> Save Changes
                </button>
            </div>
            
        </div>
    </div>
</div>

{{-- MODAL: ROLE SELECT (roleSelectModal) --}}
<div class="modal fade" id="roleSelectModal" tabindex="-1" aria-labelledby="roleSelectModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content p-3 shadow-lg border-0 rounded-4">
            <div class="text-center mb-3">
                <h4 class="fw-bold text-danger"><i class="bi bi-person-plus-fill me-2"></i> Select User Role</h4>
                <p class="text-muted small">Choose the type of user you want to create.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <button type="button" class="btn btn-primary btn-lg w-100 mb-3 fw-bold" onclick="selectRole('Customer')" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-person-circle me-2"></i> Customer
                </button>
                <button type="button" class="btn btn-secondary btn-lg w-100 fw-bold" onclick="selectRole('Cashier')" data-bs-dismiss="modal" data-bs-toggle="modal" data-bs-target="#addUserModal">
                    <i class="bi bi-cash me-2"></i> Cashier
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: ADD NEW USER (addUserModal) --}}
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4">
            <div class="text-center mb-3">
                <h4 class="fw-bold text-danger">Create New User: <span id="selectedRoleDisplay" class="badge bg-danger">{{ old('role') }}</span></h4>
                <p class="text-muted">Enter the details for the new user account.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUserForm" method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <input type="hidden" id="userRoleInput" name="role" value="{{ old('role') }}">

                <div class="mb-3">
                    <label for="fullName" class="form-label fw-semibold">Full Name</label>
                    <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="fullName" name="full_name" placeholder="Juan Delarosa" value="{{ old('full_name') }}" required>
                    @error('full_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="userEmail" class="form-label fw-semibold">Email Address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="userEmail" name="email" placeholder="@chibugan.com" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phoneNumber" class="form-label fw-semibold">Phone Number</label>
                    <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phoneNumber" name="phone_number" placeholder="e.g., 09171234567" value="{{ old('phone_number') }}">
                    @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password Fields --}}
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="passwordConfirmation" class="form-label fw-semibold">Confirm Password</label>
                        <input type="password" class="form-control" id="passwordConfirmation" name="password_confirmation" required>
                    </div>
                </div>

                {{-- Initial Balance (Customer Only) --}}
                <div class="mb-3" id="initialBalanceGroup" style="{{ old('role') === 'Customer' ? 'display: block;' : 'display: none;' }}">
                    <label for="initialBalance" class="form-label fw-semibold">Initial Credit Balance (₱)</label>
                    <input type="number" 
                            class="form-control @error('initial_balance') is-invalid @enderror" 
                            id="initialBalance" 
                            name="initial_balance" 
                            placeholder="e.g., 100.00" 
                            value="{{ old('initial_balance') }}" 
                            min="0" 
                            step="0.01"
                            {{ old('role') === 'Customer' ? 'required' : '' }}>
                    @error('initial_balance')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Only applies to **Customer** accounts. Recommended to enter initial top-up here.</small>
                </div>
                
                <div class="text-center pt-3 border-top">
                    <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold"><i class="bi bi-person-plus-fill me-2"></i> Create User Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL: DELETE CONFIRMATION (deleteConfirmModal) --}}
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered">
        <div class="modal-content border-danger border-2 rounded-4">
            <div class="modal-header bg-danger text-white border-0">
                <h5 class="modal-title" id="deleteConfirmModalLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Deletion</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center p-4">
                <p class="mb-0 text-dark">Are you absolutely sure you want to **permanently delete** the user: </p>
                <p class="fw-bold fs-5 text-danger" id="deleteUserName"></p>
                <p class="small text-muted">This action cannot be undone.</p>
            </div>
            <div class="modal-footer justify-content-center border-0 pt-0 pb-3">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="confirmDeleteBtn" class="btn btn-danger fw-bold">Delete User</button>
            </div>
        </div>
    </div>
</div>


{{-- ========================================================================= --}}
{{-- JAVASCRIPT / AJAX IMPLEMENTATION --}}
{{-- ========================================================================= --}}

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Helper function for showing AJAX alerts
    function showAjaxAlert(message, type = 'success') {
        const alertDiv = document.getElementById('ajaxAlert');
        const alertMessage = document.getElementById('ajaxAlertMessage');
        
        // Clear existing classes and set new ones
        alertDiv.classList.remove('d-none', 'alert-success', 'alert-danger', 'alert-warning', 'alert-info');
        alertDiv.classList.add(`alert-${type}`, 'show');

        // Set the appropriate icon
        let iconHtml = '';
        if (type === 'success') {
            iconHtml = '<i class="bi bi-check-circle-fill me-2"></i> ';
        } else if (type === 'danger') {
            iconHtml = '<i class="bi bi-x-octagon-fill me-2"></i> ';
        } else if (type === 'warning' || type === 'info') {
            iconHtml = '<i class="bi bi-exclamation-triangle-fill me-2"></i> ';
        }
        alertMessage.innerHTML = iconHtml + message;

        // Automatically hide after 5 seconds
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getInstance(alertDiv);
            if (bsAlert) {
                bsAlert.dispose();
            }
            alertDiv.classList.remove('show');
            alertDiv.classList.add('d-none');
        }, 5000);
    }

    document.addEventListener('DOMContentLoaded', function() {
        
        // --- Variables Setup ---
        const transactionModalElement = document.getElementById('transactionModal');
        const balanceAdjustmentForm = document.getElementById('balanceAdjustmentForm');
        const newPasswordInput = document.getElementById('newPassword');
        const confirmNewPasswordInput = document.getElementById('confirmNewPassword');
        const passwordWarning = document.getElementById('passwordMatchWarning');
        const submitButton = balanceAdjustmentForm ? balanceAdjustmentForm.querySelector('button[type="submit"]') : null;
        const deleteConfirmModal = new bootstrap.Modal(document.getElementById('deleteConfirmModal'));
        let userToDeleteId = null;
        let timeout = null;
        
        // Check for server-side validation errors and re-open the Add User modal
        @if ($errors->any() && old('role')) 
            var addUserModal = new bootstrap.Modal(document.getElementById('addUserModal'));
            addUserModal.show();
            window.selectRole('{{ old('role') }}');
        @endif


        // =========================================================================
        // 1. Logic to set the selected role for the Add User Modal
        // =========================================================================
        window.selectRole = function(role) {
            document.getElementById('selectedRoleDisplay').textContent = role;
            document.getElementById('userRoleInput').value = role;
            
            const initialBalanceGroup = document.getElementById('initialBalanceGroup');
            const initialBalanceInput = document.getElementById('initialBalance');
            const phoneNumberInput = document.getElementById('phoneNumber');
            
            // Toggle initial balance and set required/placeholder based on role
            if (role === 'Customer') {
                initialBalanceGroup.style.display = 'block';
                initialBalanceInput.setAttribute('required', 'required'); 
                phoneNumberInput.setAttribute('required', 'required'); 
                phoneNumberInput.setAttribute('placeholder', 'Required for Customer');
            } else {
                initialBalanceGroup.style.display = 'none';
                initialBalanceInput.removeAttribute('required');
                initialBalanceInput.value = '0.00'; // Clear value for non-customer
                phoneNumberInput.removeAttribute('required');
                phoneNumberInput.setAttribute('placeholder', 'Optional');
            }
        }
            
        // =========================================================================
        // 2. Logic to populate the Edit/Transaction Modal with user data
        //    (Includes Password Match/Validation Setup)
        // =========================================================================
        if (transactionModalElement) {
            transactionModalElement.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget; 

                var userId = button.getAttribute('data-user-id');
                var fullName = button.getAttribute('data-full-name');
                var email = button.getAttribute('data-user-email');
                var role = button.getAttribute('data-user-role');
                var balance = button.getAttribute('data-current-balance');
                var resetRequested = button.getAttribute('data-reset-requested') === 'true';
                var profilePicturePath = button.getAttribute('data-profile-picture');
                
                // --- PROFILE PICTURE LOGIC ---
                const profileImage = document.getElementById('modalProfilePicture');
                const defaultIconContainer = document.getElementById('modalDefaultIcon');

                if (profilePicturePath && profilePicturePath !== '') {
                    // Show the image, hide the icon
                    profileImage.src = profilePicturePath;
                    profileImage.classList.remove('d-none');
                    defaultIconContainer.classList.add('d-none');
                } else {
                    // Show the icon, hide the image
                    profileImage.classList.add('d-none');
                    profileImage.src = ''; 
                    defaultIconContainer.classList.remove('d-none');
                }
                // -----------------------------

                // Update the modal's content
                document.getElementById('modalUserName').textContent = fullName; 
                document.getElementById('modalUserID').textContent = userId;
                document.getElementById('modalUserEmail').textContent = email;
                document.getElementById('modalUserRole').textContent = role; 
                
                // Format the display balance
                const formattedBalance = parseFloat(balance).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                document.getElementById('modalUserBalance').textContent = '₱ ' + formattedBalance; 
                
                document.getElementById('modalFormUserID').value = userId;

                // **CRITICAL:** Set the form action dynamically
                // Uses the Laravel route helper for correct URL generation
                balanceAdjustmentForm.action = '{{ route('admin.users.update', ['user' => 'TEMP_ID']) }}'.replace('TEMP_ID', userId); 

                // Clear form inputs and remove validation states when modal is opened
                document.getElementById('transactionType').value = '';
                document.getElementById('amount').value = '';
                document.getElementById('reason').value = '';
                newPasswordInput.value = '';
                confirmNewPasswordInput.value = '';
                passwordWarning.style.display = 'none';
                newPasswordInput.classList.remove('is-invalid');
                confirmNewPasswordInput.classList.remove('is-invalid');


                // Handle Password Reset Alert Display
                const resetAlertContainer = document.getElementById('passwordResetAlertContainer');
                resetAlertContainer.innerHTML = ''; 

                if (resetRequested) {
                    resetAlertContainer.innerHTML = `
                        <div class="alert alert-warning alert-dismissible fade show mb-2 p-3 d-flex align-items-center" role="alert">
                            <i class="bi bi-exclamation-triangle-fill fs-4 me-3"></i>
                            <div>
                                <h6 class="mb-0 fw-bold">PASSWORD RESET REQUEST PENDING</h6>
                                <p class="mb-0 small">The user **${email}** has submitted a password reset request. Please use the password fields below to set a new password, then save changes.</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    `;
                }

                // Add Password Match Validation
                const validatePasswords = () => {
                    const isPasswordEntered = newPasswordInput.value.length > 0 || confirmNewPasswordInput.value.length > 0;
                    
                    if (isPasswordEntered && newPasswordInput.value !== confirmNewPasswordInput.value) {
                        passwordWarning.style.display = 'block';
                        confirmNewPasswordInput.classList.add('is-invalid');
                        newPasswordInput.classList.add('is-invalid');
                    } else {
                        passwordWarning.style.display = 'none';
                        confirmNewPasswordInput.classList.remove('is-invalid');
                        // Only remove invalid class from newPassword if both fields match OR if both are empty.
                        if (newPasswordInput.value === confirmNewPasswordInput.value || !isPasswordEntered) {
                             newPasswordInput.classList.remove('is-invalid');
                        }
                    }
                };

                // Remove existing handlers to prevent multiple bindings on subsequent modal open events
                newPasswordInput.onkeyup = null; 
                confirmNewPasswordInput.onkeyup = null;

                // Add new handlers
                newPasswordInput.onkeyup = validatePasswords;
                confirmNewPasswordInput.onkeyup = validatePasswords;
            });
        }


        // =========================================================================
        // 3. Balance Adjustment/Password Change Form Submission (AJAX)
        // =========================================================================
        if (balanceAdjustmentForm && submitButton) {
            balanceAdjustmentForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                // 1. Password Match Check
                if (newPasswordInput.value !== confirmNewPasswordInput.value) {
                    showAjaxAlert("Password fields do not match. Please correct them.", 'warning');
                    return;
                }
                
                // 2. Handle Required Fields (if password fields are used, they must meet min length)
                if (newPasswordInput.value.length > 0 && newPasswordInput.value.length < 8) {
                    showAjaxAlert("New Password must be at least 8 characters long.", 'warning');
                    return;
                }

                // 3. Disable button
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Saving...';

                const formData = new FormData(balanceAdjustmentForm);
                const currentUserId = formData.get('user_id'); // Get user ID for table update

                // Convert FormData to JSON (essential for PUT/PATCH via fetch)
                const jsonPayload = {};
                formData.forEach((value, key) => {
                    if (key !== '_method' && key !== '_token') {
                         jsonPayload[key] = value;
                    }
                });
                
                // Check if the reset alert was visible before submission (to help DOM update)
                const wasResetRequested = !!document.getElementById('passwordResetAlertContainer').querySelector('.alert');

                try {
                    const response = await fetch(balanceAdjustmentForm.action, {
                        method: 'POST', // Sent as POST with override header
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': formData.get('_token'),
                            'X-HTTP-Method-Override': 'PUT' // Use PUT method override
                        },
                        body: JSON.stringify(jsonPayload)
                    });

                    const data = await response.json();

                    if (!response.ok) {
                        let errorMessage = data.message || `Server Error: ${response.status}`;
                        if (data.errors) {
                            const validationErrors = Object.values(data.errors).flat();
                            errorMessage = `Validation failed:<br>• ${validationErrors.join('<br>• ')}`;
                        }
                        throw new Error(errorMessage);
                    }
                    
                    // --- Success Handling ---
                    showAjaxAlert(data.message || 'User profile, balance, and/or password updated successfully.', 'success');
                    
                    // Update the table row in the background (DOM update)
                    if (data.user) {
                        const user = data.user;
                        const row = document.getElementById(`user-row-${user.id}`);
                        if (row) {
                            const newFormattedBalance = parseFloat(user.credit_balance).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
                            row.cells[4].textContent = `₱ ${newFormattedBalance}`;
                            
                            // Handle the visual warning for password reset pending
                            const isResetPending = user.password_reset_requested;
                            const emailCell = row.cells[2];

                            // If the password was changed AND a reset was pending, update the row visuals
                            if (wasResetRequested && !isResetPending) {
                                row.style.backgroundColor = (user.role.toLowerCase() === 'admin' ? '#f8d7da' : '');
                                row.style.borderLeft = '';
                                emailCell.style.fontWeight = '';
                                emailCell.style.color = '';
                                emailCell.innerHTML = user.email; // Remove the icon
                            }
                        }
                    }
                    
                    // Close modal
                    const modalInstance = bootstrap.Modal.getInstance(transactionModalElement);
                    modalInstance.hide();

                } catch (error) {
                    console.error('Update Error:', error);
                    showAjaxAlert(error.message || 'An unknown error occurred during update.', 'danger');
                }
                finally {
                    // Re-enable button and reset text
                    submitButton.disabled = false;
                    submitButton.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i> Save Changes';
                }
            });
        }


        // =========================================================================
        // 4. Custom Delete Confirmation and AJAX Deletion 
        // =========================================================================
        
        // Attach event listeners to all delete buttons
        document.querySelectorAll('.delete-btn').forEach(button => {
            button.addEventListener('click', function() {
                if (this.disabled) return; 

                userToDeleteId = this.getAttribute('data-user-id');
                const userName = this.getAttribute('data-user-name');

                document.getElementById('deleteUserName').textContent = userName;
                deleteConfirmModal.show();
            });
        });

        // Handle the confirmation click in the custom modal
        document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
            if (!userToDeleteId) return;

            deleteConfirmModal.hide(); 
            
            const deleteForm = document.getElementById(`delete-form-${userToDeleteId}`);
            if (!deleteForm) {
                showAjaxAlert('Error: Delete form element not found.', 'danger');
                userToDeleteId = null;
                return;
            }

            const actionUrl = deleteForm.action;
            const csrfToken = deleteForm.querySelector('input[name="_token"]').value;
            
            showAjaxAlert(`Processing deletion of user ID ${userToDeleteId}...`, 'info');

            try {
                const response = await fetch(actionUrl, {
                    method: 'POST', 
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-CSRF-TOKEN': csrfToken 
                    },
                    body: `_method=DELETE&_token=${csrfToken}`
                });

                if (!response.ok) {
                    const errorData = await response.json().catch(() => ({ message: 'A server error occurred.' }));
                    throw new Error(errorData.message || `Failed to delete user ID ${userToDeleteId}. Status: ${response.status}`);
                }

                const data = await response.json(); 
                
                const userRow = document.getElementById(`user-row-${userToDeleteId}`);
                if (userRow) {
                    userRow.remove();
                }

                const tableBody = document.getElementById('users-table-body');
                if (tableBody.children.length === 1 && tableBody.querySelector('#no-users-row') === null) {
                    // Check if the table is now empty (or only has the deleted row, which is removed)
                    if (tableBody.children.length === 0) {
                        const noUsersRowHtml = `
                            <tr id="no-users-row">
                                <td colspan="6" class="text-center text-muted py-4">
                                    No users found matching your current search or filter criteria.
                                </td>
                            </tr>
                        `;
                        tableBody.innerHTML = noUsersRowHtml;
                    }
                }

                showAjaxAlert(data.message || `User ID ${userToDeleteId} successfully deleted.`, 'success');

            } catch (error) {
                console.error('Delete Error:', error);
                showAjaxAlert(error.message || 'An unknown error occurred during deletion.', 'danger');
            }
            
            userToDeleteId = null; 
        });

        // 5. Auto-submit form when typing stops in search field (Debounce)
        const searchInput = document.querySelector('input[name="search"]');
        const searchForm = document.querySelector('.row.mb-4.g-3.align-items-center'); 
        
        if (searchInput && searchForm) {
            searchInput.addEventListener('keyup', function() {
                // Clear previous timer
                clearTimeout(timeout);
                
                // Set a new timer to submit after 800ms of inactivity
                timeout = setTimeout(() => {
                    searchForm.submit();
                }, 800); 
            });
        }

        // 6. Logout Warning
        document.querySelectorAll('.logout-warning').forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Are you sure you want to log out of the Admin Panel?')) {
                    e.preventDefault();
                }
            });
        });

    });
</script>

</body>
</html>