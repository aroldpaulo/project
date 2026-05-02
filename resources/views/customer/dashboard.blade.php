{{-- customer/dashboard.blade.php --}}

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Customer Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    {{-- Assuming you have a custom CSS file for styles like the welcome banner --}}
    {{-- <link rel="stylesheet" href="css.css"> --}} 
    <style>
        /* Custom styles based on your images */
        .welcome-banner {
            background-color: #0d6efd; /* Blue color */
            color: white;
            padding: 2.5rem;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-link {
            text-decoration: none;
            color: inherit;
        }

        /* --- NEW PROFILE PIC STYLES --- */
        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            margin-right: 8px;
        }
        /* Style for the default icon when no picture is set (White background with gray icon) */
        .profile-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color:rgb(223, 223, 223); /* White background */
            color: white; /* Darker Gray icon color */
            font-size: 25px; 
            margin-right: 8px;
            line-height: 1; 
            
        }

        .navbar-brand .profile-pic, .navbar-brand .profile-icon {
            /* Common sizing for navbar elements */
            width: 30px;
            height: 30px;
            margin-top: -3px; /* Minor vertical adjustment */
        }
    </style>
</head>
<body>

    {{-- Retrieve the authenticated user and profile picture status --}}
    @php
        $user = Auth::user();
        
        // Check if a profile picture exists in storage
        $hasProfilePicture = $user->profile_picture && Storage::disk('public')->exists($user->profile_picture);

        // Get the path only if the picture exists
        $profileImagePath = $hasProfilePicture 
                                ? Storage::url($user->profile_picture) 
                                : null;
    @endphp

    <nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('customer.dashboard') }}">
                {{-- DYNAMIC PROFILE PICTURE IN NAV LEFT SIDE (NEW CODE) --}}
                @if ($hasProfilePicture)
                    <img src="{{ $profileImagePath }}" alt="Profile Picture" class="profile-pic navbar-brand-img">
                @else
                    {{-- Default Icon (Question Mark) --}}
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
                    <li class="nav-item"><a class="nav-link" href="{{ route('customer.account') }}"><i class="bi bi-person-circle me-1"></i>Account</a></li>
                    
                    {{-- DYNAMIC CREDITS IN NAV BAR (BASED ON DATABASE) --}}
                    <li class="nav-item">
                        <span class="nav-link text-white d-flex align-items-center fw-bold">
                            <i class="bi bi-credit-card-fill me-1"></i> ₱{{ number_format($user->credit_balance ?? 0.00, 2) }}
                        </span>
                    </li>
                    
                    {{-- LOGOUT BUTTON REMOVED FROM NAV BAR (It is still available on the Account page) --}}
                    
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5 py-4">
        
        {{-- Success/Status Message Display --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        {{-- Welcome Banner --}}
        <div class="welcome-banner mb-5">
            {{-- Assuming 'full_name' is used, and we capitalize the first name for display --}}
            <h1 class="fw-bold">Welcome back, {{ explode(' ', $user->full_name)[0] ?? 'Customer' }} <i class="bi bi-hand-thumbs-up-fill"></i></h1>
            <p class="lead mb-0">Quick access to your favorite features and latest updates.</p>
        </div>

        <div class="row g-4">
            
            {{-- Daily Deals & Promos Card --}}
            <div class="col-md-4">
                <div class="card shadow h-100 p-3">
                    <div class="card-body text-center">
                        <i class="bi bi-tag-fill text-danger fs-1 mb-3"></i>
                        <h5 class="card-title fw-bold">Daily Deals & Promos</h5>
                        <p class="card-text text-muted">Check out our latest deals and discounts for today's special menu.</p>
                        <a href="#" class="btn btn-success mt-2 w-100">View Menu</a>
                    </div>
                </div>
            </div>

            {{-- Order History Card --}}
            <div class="col-md-4">
                <div class="card shadow h-100 p-3">
                    <div class="card-body text-center">
                        <i class="bi bi-clock-history text-primary fs-1 mb-3"></i>
                        <h5 class="card-title fw-bold">Order History</h5>
                        <p class="card-text text-muted">View your pending order status and review your past purchases.</p>
                        <a href="#" class="btn btn-success mt-2 w-100">Order History</a>
                    </div>
                </div>
            </div>

            {{-- Account Details Card --}}
            <div class="col-md-4">
                <div class="card shadow h-100 p-3">
                    <div class="card-body text-center">
                        <i class="bi bi-person-badge-fill text-warning fs-1 mb-3"></i>
                        <h5 class="card-title fw-bold">Account Details</h5>
                        <p class="card-text text-muted">Update your personal details and check your account credit.</p>
                        {{-- LINKED TO THE NEW ACCOUNT ROUTE --}}
                        <a href="{{ route('customer.account') }}" class="btn btn-secondary mt-2 w-100">
                             <i class="bi bi-gear-fill me-1"></i> Account Settings
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <footer id="contact" class="bg-dark text-white py-4 mt-5">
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
</body>
</html>