<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CHIBUGAN Customer Portal</title>
    {{-- Assuming you are using Laravel Mix/Vite for app.css --}}
    <link href="{{asset('build/assets/app.css')}}" rel="stylesheet">
    {{-- External custom CSS --}}
    <link href="{{url('CSS/carinderia.css')}}" rel="stylesheet">
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome Icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJqL2hL70TqPzTq2E3mK8iLg/lY24vB5w6Nl+L2O/6t/dE5+R6L03hT82W8XqA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Basic styling for the hero image and content overlay */
        .hero-section {
            position: relative;
            height: 100vh; /* Full viewport height */
            min-height: 500px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
        .hero-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            filter: brightness(60%); /* Darken the image for better text readability */
            z-index: 1;
        }
        .hero-content {
            position: relative;
            z-index: 2;
        }
        .navbar-logo {
            height: 40px; /* Adjust as needed */
            width: auto;
            margin-right: 8px;
            border-radius: 50%;
        }
        /* Style for sticky green navbar separator */
        .sticky-top.bg-success {
            height: 5px; 
            background-color: #198754 !important;
        }
        /* Ensure all form inputs inside modals have correct spacing */
        .modal-body .form-control {
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="hero-section">
    <img src="{{asset('images/Food.jpg')}}" alt="Delicious Food" class="hero-image">

    <nav class="navbar navbar-expand-lg fixed-top bg-transparent">
        <div class="container">
            <a class="navbar-brand fw-bold text-white" href="#">
                <img src="{{asset('images/logo.jpg')}}" class="navbar-logo"> CHIBUGAN
            </a>
            
            <button 
                class="navbar-toggler d-lg-none" 
                type="button" 
                data-bs-toggle="offcanvas" 
                data-bs-target="#offcanvasNav" 
                aria-controls="offcanvasNav"
                aria-expanded="false" 
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse d-none d-lg-block" id="navContentDesktop">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a href="#about" class="nav-link text-white">About</a></li>
                    @guest
                        <li class="nav-item">
                            <a href="#" class="nav-link text-white" data-bs-toggle="modal" data-bs-target="#customerLogin">Login</a>
                        </li>
                    @endguest
                    @auth('customer')
                        <li class="nav-item">
                            <a href="{{ route('customer.dashboard') }}" class="nav-link text-white fw-bold">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="nav-link text-white btn btn-link p-0 bg-transparent border-0" style="vertical-align: baseline;">Logout</button>
                            </form>
                        </li>
                    @endauth
                    <li class="nav-item"><a href="#contact" class="nav-link text-white">Contact</a></li>
                </ul>
            </div>
            
        </div>
    </nav>

    <div class="offcanvas offcanvas-end text-bg-dark d-lg-none" 
        data-bs-theme="dark" 
        tabindex="-1" id="offcanvasNav" aria-labelledby="offcanvasNavLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold" id="offcanvasNavLabel">CHIBUGAN Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a href="#about" class="nav-link text-white fs-5 rounded" data-bs-dismiss="offcanvas">About</a>
                </li>
                @guest
                    <li class="nav-item">
                        <a href="#" class="nav-link text-white fs-5 rounded" data-bs-toggle="modal" data-bs-target="#customerLogin" data-bs-dismiss="offcanvas">Login</a>
                    </li>
                @endguest
                @auth('customer')
                    <li class="nav-item">
                        <a href="{{ route('customer.dashboard') }}" class="nav-link text-white fs-5 rounded">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('customer.logout') }}">
                            @csrf
                            <button type="submit" class="nav-link text-white fs-5 rounded btn btn-link p-2">Logout</button>
                        </form>
                    </li>
                @endauth
                <li class="nav-item">
                    <a href="#contact" class="nav-link text-white fs-5 rounded" data-bs-dismiss="offcanvas">Contact</a>
                </li>
            </ul>
            
            <hr class="my-4 text-secondary">
            <p class="text-secondary small">Your mobile navigation experience.</p>
        </div>
    </div>

    <div class="hero-content text-center text-white">
        <h1 class="display-4 fw-bold">Welcome to CHIBUGAN</h1>
        <p class="lead">Serving freshly cooked meals with love and care</p>
        @guest
            <a href="login-section" class="btn btn-success btn-lg mt-3" data-bs-toggle="modal" data-bs-target="#customerLogin">Get Started</a>
        @endguest
        @auth('customer')
             <a href="{{ route('customer.dashboard') }}" class="btn btn-success btn-lg mt-3">Go to Dashboard</a>
        @endauth
    </div>
</div>

<nav class="navbar sticky-top bg-success">
    <div id="about"></div>
</nav>


<div class="container mt-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if (session('status')) 
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('status') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>
---

<section id="login-section" class="py-5 bg-white">
    <div class="container p-0">
        <h2 class="text-center fw-bold mb-5">Customer Portal</h2>
        <div class="row justify-content-center g-0">

            <div class="col-12 col-md-8 col-lg-6 p-2">
                <div class="card text-center border-0 shadow-sm">
                    <img src="https://images.unsplash.com/photo-1556740758-90de374c12ad?fm=jpg&q=60&w=3000&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8Mnx8Y3VzdG9tZXIlMjBzZXJ2aWNlJTIwcmVwcmVzZW50YXRpdmV8ZW58MHx8MHx8fDA%3D" class="card-img-top rounded" alt="Customer ordering food">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-success">Order & Profile Access</h5>
                        <p class="card-text">Order delicious meals online, manage your delivery details, and view your purchase history securely.</p>
                        @guest
                            <button class="btn btn-success w-100 fw-bold" data-bs-toggle="modal" data-bs-target="#customerLogin">
                                Customer Login
                            </button>
                        @else
                            <a href="{{ route('customer.dashboard') }}" class="btn btn-success w-100 fw-bold">
                                Go to Dashboard
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>
---

<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h2 class="fw-bold mb-4 text-success">About CHIBUGAN Carinderia</h2>
                <p class="lead">
                    CHIBUGAN Carinderia is your neighborhood’s trusted food spot, serving
                    freshly prepared, affordable, and healthy meals for students, workers,
                    and families. We believe that good food doesn’t have to be expensive —
                    it should always be accessible and comforting.
                </p>
                <p>
                    Established with a passion for Filipino cuisine, we bring the taste of home 
                    to every plate we serve. From hearty breakfasts to delicious dinners, our 
                    goal is to keep traditions alive while making each meal memorable.
                </p>
                <p>
                    Our mission is simple: **to serve food that nourishes, comforts, 
                    and connects people**. With every dish, we carry forward the 
                    values of quality, hospitality, and care for our community.
                </p>
            </div>

            <div class="col-lg-5 text-center">
                <div class="card shadow-lg border-0 rounded-4 h-100">
                    
                    <img src="https://i0.wp.com/www.astigvegan.com/wp-content/uploads/2019/11/pampanga-public-market.jpg?resize=576%2C576&ssl=1" 
                        alt="Image showing fresh, local ingredients" 
                        class="card-img-top rounded-top-4"
                        style="max-height: 250px; object-fit: cover;"> 

                    <div class="card-body d-flex flex-column justify-content-center">
                        <h4 class="card-title mb-2 text-success">Our Commitment to Quality</h4>
                        <p class="text-muted fw-semibold">Freshness, Flavor, and Value</p>
                        <p class="small flex-grow-1">
                            We source our meats and produce daily from local markets to ensure 
                            every meal is served at its freshest and tastiest. We specialize in 
                            authentic, home-cooked Filipino recipes, prepared with the care and 
                            love you'd find in your own kitchen. This dedication means great 
                            taste and great value for you, every single day.
                        </p>
                        <span class="badge bg-success py-2 mt-2">Home-Cooked Filipino Comfort Food</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
---

<section class="py-5">
    <div class="container">
        <h2 class="fw-bold text-center mb-5 text-success">What Our Customers Say</h2>

        <div id="reviewCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">

                <div class="carousel-item active text-center">
                    <div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 700px;">
                        <p class="lead fst-italic">
                            "CHIBUGAN Carinderia always feels like home! The food is delicious, affordable, 
                            and perfect after a long day at work."
                        </p>
                        <h5 class="fw-bold mt-3">Rusell Greg Ortega</h5>
                        <p class="text-muted">College Student</p>
                    </div>
                </div>

                <div class="carousel-item text-center">
                    <div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 700px;">
                        <p class="lead fst-italic">
                            "I love how they balance healthy and tasty meals. CHIBUGAN is my go-to spot 
                            whenever I want a home-cooked experience."
                        </p>
                        <h5 class="fw-bold mt-3">Joshua Ibabao</h5>
                        <p class="text-muted">College Student</p>
                    </div>
                </div>

                <div class="carousel-item text-center">
                    <div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 700px;">
                        <p class="lead fst-italic">
                            "The owner and staff are always welcoming. You can taste the love in every dish. 
                            Truly the best carinderia in town!"
                        </p>
                        <h5 class="fw-bold mt-3">Brian Maglinao</h5>
                        <p class="text-muted">College Student</p>
                    </div>
                </div>

                <div class="carousel-item text-center">
                    <div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 700px;">
                        <p class="lead fst-italic">
                            "The food is great also ante is pretty"
                        </p>
                        <h5 class="fw-bold mt-3">Abdul Kusain</h5>
                        <p class="text-muted">College Student</p>
                    </div>
                </div>

            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon bg-dark rounded-circle p-2"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon bg-dark rounded-circle p-2"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>
---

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

<div class="modal fade" id="customerLogin" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4"> 
            
            <div class="text-center mb-3">
                <h4 class="fw-bold text-success">Customer Login</h4>
                <p class="text-muted">Sign in to continue shopping.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="loginForm" method="POST" action="{{ route('customer.login') }}">
                @csrf

                {{-- Customer Login Authentication Error Message (The "credentials do not match" error) --}}
                @if($errors->has('email'))
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->first('email') }}
                    </div>
                @endif

                <div class="mb-3">
                    <input 
                        type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="loginEmail" 
                        name="email" 
                        placeholder="Email Address" 
                        required
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input 
                        type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="loginPassword" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end align-items-center mb-4"> 
                    <a href="#" data-bs-toggle="modal" data-bs-target="#forgotPassword" class="text-success small fw-bold text-decoration-none" data-bs-dismiss="modal">
                        Forgot password?
                    </a>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-bold mb-2">Login</button>
            </form>
            
            <button type="button" class="btn btn-outline-secondary w-100 fw-bold mt-2" 
                    data-bs-toggle="modal" 
                    data-bs-target="#roleSelectionModal"
                    data-bs-dismiss="modal">
                Admin Panel
            </button>
            
            <p class="text-center mt-3 mb-0 small text-muted">
                Don't have an account? 
                <a href="#" data-bs-toggle="modal" data-bs-target="#customerSignup" class="text-success fw-bold text-decoration-none" data-bs-dismiss="modal">Sign Up</a>
            </p>
        </div>
    </div>
</div>

---

<div class="modal fade" id="roleSelectionModal" tabindex="-1" aria-labelledby="roleSelectionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-primary" id="roleSelectionModalLabel">Staff Access: Select Your Role</h4>
                <p class="text-muted">Choose your sign-in level.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="d-grid gap-3">
                
                <button type="button" class="btn btn-success btn-lg fw-bold"
                        data-bs-toggle="modal" 
                        data-bs-target="#cashierLoginModal"
                        data-bs-dismiss="modal">
                    <i class="fas fa-cash-register me-2"></i> Cashier Login
                </button>
                
                <button type="button" class="btn btn-danger btn-lg fw-bold"
                        data-bs-toggle="modal" 
                        data-bs-target="#adminLoginModal"
                        data-bs-dismiss="modal">
                    <i class="fas fa-user-shield me-2"></i> Admin Login
                </button>

            </div>

            <p class="text-center mt-4 mb-0 small text-muted">
                <a href="#" data-bs-toggle="modal" data-bs-target="#customerLogin" class="text-secondary fw-bold text-decoration-none" data-bs-dismiss="modal">
                    ← Back to Customer Login
                </a>
            </p>
        </div>
    </div>
</div>

---

<div class="modal fade" id="cashierLoginModal" tabindex="-1" aria-labelledby="cashierLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4"> 
            
            <div class="text-center mb-3">
                <h4 class="fw-bold text-success" id="cashierLoginModalLabel">Cashier Login</h4>
                <p class="text-muted">Sign in to manage sales and orders.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="cashierLoginForm" method="POST" action="/cashier/login">
                @csrf

                {{-- ✅ Cashier General Auth/Role Error Message (Error Bag: 'cashier') --}}
                {{-- Checks if there are ANY errors in the cashier bag for the 'email' field. This handles both "credentials" and "access denied" errors. --}}
                @if ($errors->cashier->has('email')) 
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->cashier->first('email') }}
                    </div>
                @endif

                <div class="mb-3">
                    <input 
                        type="email" 
                        class="form-control @error('email', 'cashier') is-invalid @enderror" 
                        name="email" 
                        placeholder="Cashier Email Address" 
                        required 
                        value="{{ old('email') }}"
                    > 
                    {{-- Displays validation error specific to the email field in the 'cashier' error bag --}}
                    @error('email', 'cashier') 
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <input 
                        type="password" 
                        class="form-control @error('password', 'cashier') is-invalid @enderror" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                    {{-- Displays validation error specific to the password field in the 'cashier' error bag --}}
                    @error('password', 'cashier') 
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-success w-100 fw-bold">Sign In as Cashier</button>
            </form>
            
            <p class="text-center mt-3 mb-0 small text-muted">
                <a href="#" data-bs-toggle="modal" data-bs-target="#roleSelectionModal" class="text-secondary fw-bold text-decoration-none" data-bs-dismiss="modal">
                    ← Back to Role Selection
                </a>
            </p>
        </div>
    </div>
</div>

---

<div class="modal fade" id="adminLoginModal" tabindex="-1" aria-labelledby="adminLoginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4"> 
            
            <div class="text-center mb-3">
                <h4 class="fw-bold text-danger" id="adminLoginModalLabel">Administrator Login</h4>
                <p class="text-muted">Sign in to manage the entire system.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="adminLoginForm" method="POST" action="/admin/login">
                @csrf
                
                {{-- ✅ Admin General Auth/Role Error Message (Error Bag: 'admin') --}}
                {{-- Checks if there are ANY errors in the admin bag for the 'email' field. This handles both "credentials" and "access denied" errors. --}}
                @if ($errors->admin->has('email'))
                    <div class="alert alert-danger" role="alert">
                        {{ $errors->admin->first('email') }}
                    </div>
                @endif

                <div class="mb-3">
                    <input 
                        type="email" 
                        class="form-control @error('email', 'admin') is-invalid @enderror" 
                        name="email" 
                        placeholder="Admin Email Address" 
                        required 
                        value="{{ old('email') }}"
                    > 
                    {{-- Displays validation error specific to the email field in the 'admin' error bag --}}
                    @error('email', 'admin') 
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-4">
                    <input 
                        type="password" 
                        class="form-control @error('password', 'admin') is-invalid @enderror" 
                        name="password" 
                        placeholder="Password" 
                        required
                    >
                    {{-- Displays validation error specific to the password field in the 'admin' error bag --}}
                    @error('password', 'admin') 
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-danger w-100 fw-bold">Sign In as Admin</button>
            </form>
            
            <p class="text-center mt-3 mb-0 small text-muted">
                <a href="#" data-bs-toggle="modal" data-bs-target="#roleSelectionModal" class="text-secondary fw-bold text-decoration-none" data-bs-dismiss="modal">
                    ← Back to Role Selection
                </a>
            </p>
        </div>
    </div>
</div>

---

<div class="modal fade" id="customerSignup" tabindex="-1" aria-labelledby="signupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-success" id="signupModalLabel">Create Account</h4>
                <p class="text-muted">Join CHIBUGAN for easy online ordering.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="signupForm" method="POST" action="{{ route('customer.register') }}">
                @csrf

                <div class="mb-3">
                    <input 
                        type="text" 
                        class="form-control @error('name') is-invalid @enderror" 
                        id="signupName"
                        name="name" 
                        placeholder="Full Name" 
                        required
                        value="{{ old('name') }}"
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <input 
                        type="text" 
                        class="form-control @error('phone_number') is-invalid @enderror" 
                        id="signupPhone_number"
                        name="phone_number" 
                        placeholder="Contacts (e.g. +63 917 123 4567)" 
                        required
                        value="{{ old('phone_number') }}"
                    >
                    @error('phone_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <input 
                        type="email" 
                        class="form-control @error('email') is-invalid @enderror" 
                        id="signupEmail"
                        name="email" 
                        placeholder="Email Address" 
                        required
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <input 
                        type="password" 
                        class="form-control @error('password') is-invalid @enderror" 
                        id="signupPassword"
                        name="password" 
                        placeholder="Password (Min. 8 characters)" 
                        required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input 
                        type="password" 
                        class="form-control" 
                        id="signupConfirmPassword"
                        name="password_confirmation" 
                        placeholder="Confirm Password" 
                        required>
                </div>
                
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" value="" id="termsCheck" required>
                    <label class="form-check-label small" for="termsCheck">
                        I agree to the <a href="#terms-of-service" class="text-success fw-bold text-decoration-none" target="_blank">Terms of Service</a>
                    </label>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" value="" id="privacyCheck" required>
                    <label class="form-check-label small" for="privacyCheck">
                        I acknowledge the <a href="#privacy-policy" class="text-success fw-bold text-decoration-none" target="_blank">Privacy Policy</a>
                    </label>
                </div>

                <button type="submit" class="btn btn-success w-100 fw-bold">Sign Up</button>
            </form>
            <p class="text-center mt-3 mb-0 small text-muted">
                Already have an account? 
                <a href="#" data-bs-toggle="modal" data-bs-target="#customerLogin" class="text-success fw-bold text-decoration-none" data-bs-dismiss="modal">Login here</a>
            </p>
        </div>
    </div>
</div>

---

<div class="modal fade" id="forgotPassword" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 shadow-lg border-0 rounded-4">
            
            <div class="text-center mb-4">
                <h4 class="fw-bold text-success" id="forgotPasswordLabel">Forgot Password</h4>
                <p class="text-muted">Enter your email address to receive a password reset link.</p>
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body pt-2">
                
                    <form method="POST" action="{{ route('customer.password.request') }}">
                    @csrf

                    {{-- Laravel's password reset link success status --}}
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <input 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            id="forgotEmail" 
                            name="email" 
                            placeholder="Email Address" 
                            required
                            value="{{ old('email') }}"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success w-100 fw-bold">Send Reset Link</button>
                </form>
            </div>
            <p class="text-center mt-3 mb-0 small text-muted">
                <a href="#" data-bs-toggle="modal" data-bs-target="#customerLogin" class="text-secondary fw-bold text-decoration-none" data-bs-dismiss="modal">
                    ← Back to Login
                </a>
            </p>
        </div>
    </div>
</div>

{{-- 
|--------------------------------------------------------------------------
| JAVASCRIPT: EXCLUSIVE MODAL POP-UP LOGIC
|--------------------------------------------------------------------------
--}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        // --- 1. Customer Login Check (Highest Priority)
        // Checks for is-invalid on the customer login form OR the alert-danger/error message within it.
        const hasCustomerLoginErrors = document.querySelectorAll('#loginForm .is-invalid').length > 0 || 
                                       document.querySelector('#customerLogin .alert-danger');

        if (hasCustomerLoginErrors) {
            const loginModal = new bootstrap.Modal(document.getElementById('customerLogin'));
            loginModal.show();
        } 
        
        // --- 2. Cashier Login Check (Exclusive)
        // Checks for is-invalid on cashier form OR the alert-danger/error message within it.
        else if (document.querySelectorAll('#cashierLoginForm .is-invalid').length > 0 || 
                 document.querySelector('#cashierLoginModal .alert-danger')) {
            
            const cashierLoginModal = new bootstrap.Modal(document.getElementById('cashierLoginModal'));
            cashierLoginModal.show();
        }

        // --- 3. Admin Login Check (Exclusive)
        // Checks for is-invalid on admin form OR the alert-danger/error message within it.
        else if (document.querySelectorAll('#adminLoginForm .is-invalid').length > 0 || 
                 document.querySelector('#adminLoginModal .alert-danger')) {
            
            const adminLoginModal = new bootstrap.Modal(document.getElementById('adminLoginModal'));
            adminLoginModal.show();
        }
        
        // --- 4. Customer Signup Check (Exclusive)
        else if (document.querySelectorAll('#signupForm .is-invalid').length > 0) {
            const signupModal = new bootstrap.Modal(document.getElementById('customerSignup'));
            signupModal.show();
        }
        
        // --- 5. Forgot Password Check (Exclusive)
        else if (document.querySelectorAll('#forgotPassword .is-invalid').length > 0 || document.querySelector('#forgotPassword .alert-success')) {
            const forgotPasswordModal = new bootstrap.Modal(document.getElementById('forgotPassword'));
            forgotPasswordModal.show();
        }
    });
</script>
</body>
</html>