<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Account | CHIBUGAN Cashier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> 
    <style>
        /* Styles adapted from customer account for consistency */
        .section-title {
            color: #198754; 
        }
        .profile-pic-lg {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #198754;
        }
        /* NEW STYLES FOR TAB NAVIGATION (Green Theme) */
        .nav-pills .nav-link {
            border-radius: 0.5rem; 
            color: #495057; 
            margin-bottom: 0.5rem;
            padding: 1rem; 
        }
        .nav-pills .nav-link.active, .nav-pills .nav-link:hover {
            background-color: #198754 !important; /* Green background for active/hover */
            color: white !important;
        }
        .nav-pills .nav-link:not(.active) {
            background-color: #f8f9fa; /* Light background for inactive tabs */
        }
    </style>
</head>
<body class="min-vh-100 bg-light">

    {{-- Retrieve the authenticated user --}}
    @php
        $user = Auth::user();
        
        // Check if the user has a profile picture stored
        $hasPicture = $user->profile_picture && Storage::disk('public')->exists($user->profile_picture);
        $imageUrl = $hasPicture 
             ? Storage::url($user->profile_picture) 
             : 'https://via.placeholder.com/150?text=No+Image'; // Placeholder for missing image
    @endphp


    {{-- TOP NAVBAR --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-lg sticky-top z-index-top">
        <div class="container-fluid px-4">
            <a class="navbar-brand text-success fs-4 fw-bold" href="#">
                <i class="bi bi-shop me-2"></i>CHIBUGAN Cashier Panel 
            </a>
            {{-- Logout button for small screens if needed --}}
        </div>
    </nav>

    {{-- CASHIER NAVIGATION BAR (Second Row) --}}
    <div class="bg-dark shadow-sm sticky-top" style="top: 56px;">
        <div class="container-fluid px-4 d-flex overflow-x-auto">
            
            @if (Auth::user()->isAdmin())
                <a href="{{route('admin.dashboard')}}" class="btn btn-danger py-3 px-4 rounded-0 fw-bolder border-0 text-white" >
                    <i class="bi bi-gear-fill me-1"></i> Admin Panel
                </a>
            @endif
            
            <a href="{{route('cashier.dashboard')}}" class="btn py-3 px-4 rounded-0 fw-bold border-0 text-white" style="background-color: #198754;">
                <i class="bi bi-bar-chart-fill me-1"></i> Dashboard
            </a>
            
            <a href="pending-orders.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-bell-fill me-1"></i> Pending Orders (2)
            </a>
            <a href="completed-orders.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-check2-circle me-1"></i> Completed Orders
            </a>
            <a href="customer-wallet.html" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
                <i class="bi bi-credit-card-fill me-1"></i> Customer Wallet
            </a>
            <a href="{{ route('cashier.settings') }}" class="btn text-white py-3 px-4 rounded-0 fw-semibold opacity-75">
            <i class="bi bi-credit-card-fill me-1"></i> Settings
        </a>
        </div>
    </div>
    {{-- END CASHIER NAVIGATION BAR --}}

    <div class="container mt-5 py-4">
        <h1 class="text-center section-title pb-2">Cashier Account Settings</h1>
        <p class="lead text-center text-muted mb-3">Manage your profile, login credentials, and operational settings.</p>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                
                {{-- SUCCESS/ERROR MESSAGES --}}
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <strong>Success!</strong> {!! session('success') !!}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Error!</strong> Please check the form for errors below.
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                {{-- END MESSAGES --}}
                
                {{-- START: TABBED INTERFACE STRUCTURE --}}
                <div class="row mt-n5"> 
                    
                    {{-- LEFT COLUMN: NAVIGATION (Pills) --}}
                    <div class="col-md-4 mb-4">
                        <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                            
                            {{-- 1. PROFILE & SECURITY TAB (Active) --}}
                            <a class="nav-link active" id="v-pills-profile-tab" data-bs-toggle="pill" 
                               href="#v-pills-profile" role="tab" aria-controls="v-pills-profile" 
                               aria-selected="true">
                                <i class="bi bi-person-fill me-2"></i>Profile & Security
                            </a>

                            {{-- 2. OPERATIONAL SETTINGS TAB (Placeholder) --}}
                            <a class="nav-link" id="v-pills-settings-tab" data-bs-toggle="pill" 
                               href="#v-pills-settings" role="tab" aria-controls="v-pills-settings" 
                               aria-selected="false">
                                <i class="bi bi-gear-fill me-2"></i>Operational Settings (TBA)
                            </a>
                            
                            {{-- LOGOUT BUTTON --}}
                            <div class="mt-4">
                                <button type="submit" class="btn btn-outline-danger w-100 fw-bold" 
                                        form="logout-form-account">
                                    <i class="bi bi-box-arrow-right me-1"></i> Logout Account
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT COLUMN: TAB CONTENT --}}
                    <div class="col-md-8">
                        <div class="tab-content" id="v-pills-tabContent">
                            
                            {{-- 1. PROFILE & SECURITY PANE (Active by default) --}}
                            <div class="tab-pane fade show active" id="v-pills-profile" role="tabpanel" aria-labelledby="v-pills-profile-tab">
                                <div class="card shadow p-4 mb-5">
                                    <h4 class="text-success mb-4 text-center"><i class="bi bi-person-fill me-2"></i>Update Profile & Password</h4>
                                    
                                    {{-- PROFILE UPDATE FORM (Pointing to cashier.profile.update route) --}}
                                    <form method="POST" action="{{ route('cashier.profile.update') }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        {{-- Section: Profile Picture --}}
                                        <div class="row align-items-center mb-4">
                                            <div class="col-md-auto text-center mb-3 mb-md-0">
                                                <label for="profile_picture" class="form-label fw-bold d-block">Current Picture</label>
                                                <img src="{{ $imageUrl }}" alt="Profile Picture" class="profile-pic-lg">
                                            </div>
                                            <div class="col-md">
                                                <label for="profile_picture" class="form-label fw-bold">Upload New Profile Picture (Max 2MB, JPG/PNG)</label>
                                                <input class="form-control @error('profile_picture') is-invalid @enderror" type="file" id="profile_picture" name="profile_picture" accept="image/*">
                                                <div class="form-text">Uploading a new image will replace the current one.</div>
                                                @error('profile_picture')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>

                                        <hr>
                                        <h5 class="fw-bold text-secondary mb-3">Personal Details</h5>

                                        {{-- Full Name --}}
                                        <div class="mb-3">
                                            <label for="full_name" class="form-label fw-semibold">Full Name:</label>
                                            <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name', $user->full_name) }}" required>
                                            @error('full_name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Email (Read-only) --}}
                                        <div class="mb-3">
                                            <label for="email" class="form-label fw-semibold">Email:</label>
                                            <input type="email" class="form-control" id="email" value="{{ $user->email }}" readonly disabled>
                                            <small class="form-text text-muted">Email address cannot be changed here.</small>
                                        </div>
                                        
                                        {{-- Phone Number --}}
                                        <div class="mb-4">
                                            <label for="phone_number" class="form-label fw-semibold">Phone Number:</label>
                                            <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone_number" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" required>
                                            @error('phone_number')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <hr>
                                        <h5 class="fw-bold text-secondary mb-3">Change Password (Optional)</h5>
                                        <p class="text-muted">Fill these fields **only** if you wish to change your password.</p>

                                        {{-- Current Password --}}
                                        <div class="mb-3">
                                            <label for="current_password" class="form-label fw-semibold">Current Password:</label>
                                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password">
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        {{-- New Password --}}
                                        <div class="mb-3">
                                            <label for="password" class="form-label fw-semibold">New Password:</label>
                                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Confirm New Password --}}
                                        <div class="mb-4">
                                            <label for="password_confirmation" class="form-label fw-semibold">Confirm New Password:</label>
                                            <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation">
                                            @error('password_confirmation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <hr class="mb-4">

                                        {{-- ACTION BUTTONS: LOGOUT (LEFT) AND SAVE CHANGES (RIGHT) --}}
                                        <div class="d-flex justify-content-end align-items-center">
                                            {{-- NOTE: We use the dedicated logout button in the nav panel for cleaner separation, only showing Save here --}}
                                            <button type="submit" class="btn btn-success fw-bold">
                                                <i class="bi bi-save me-2"></i> Save Changes
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            
                            {{-- 2. OPERATIONAL SETTINGS PANE (Placeholder) --}}
                            <div class="tab-pane fade" id="v-pills-settings" role="tabpanel" aria-labelledby="v-pills-settings-tab">
                                <div class="card shadow p-4 mb-5">
                                    <h4 class="text-success mb-4 text-center"><i class="bi bi-gear-fill me-2"></i>Cashier System Configuration</h4>
                                    <p class="text-muted text-center">This section is reserved for future settings, such as default printer selection, shift details, or transaction limits.</p>
                                    <div class="d-grid">
                                        <button class="btn btn-outline-secondary" disabled>Settings Manager (Under Development)</button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                {{-- END: TABBED INTERFACE STRUCTURE --}}
            </div>
        </div>
    </div>
    
    {{-- HIDDEN LOGOUT FORM (Used by the Logout button in the left nav panel) --}}
    <form id="logout-form-account" method="POST" action="{{ route('cashier.logout') }}" class="d-none">
        @csrf
    </form>

    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container-fluid px-4 text-center">
            <small>&copy; 2025 CHIBUGAN Cashier Portal. Powered by Laravel.</small>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>