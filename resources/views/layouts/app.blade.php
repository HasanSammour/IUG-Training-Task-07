<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Product CRUD</title>
    
    <!-- Bootstrap 5 -->
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="{{ asset('font-awesome/css/all.min.css') }}" rel="stylesheet">

    <!-- Custom Animations CSS -->
    <link href="{{ asset('bootstrap/css/animations.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap/css/custom.css') }}" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark slide-in">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-database me-2"></i>Product System
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Home -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">
                            <i class="fas fa-home me-1"></i>Home
                        </a>
                    </li>
                    
                    <!-- Products (Only for authenticated users) -->
                    @auth
                        <li class="nav-item">
                            @if(!auth()->user()->isAdmin())
                                <a class="nav-link" href="{{ route('products.index') }}">
                                    <i class="fas fa-boxes me-1"></i>My Products
                                </a>
                            @else
                                <a class="nav-link" href="{{ route('products.index') }}">
                                    <i class="fas fa-boxes me-1"></i>All Products
                                </a>
                            @endif
                        </li>
                        @if(!auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('products.create') }}">
                                    <i class="fas fa-plus me-1"></i>Add Product
                                </a>
                            </li>
                        @endif  
                    @endauth
                    
                   <!-- Deprecated Feature Link -->
                    <li class="nav-item">
                        <a class="nav-link text-danger fw-bold" href="{{ route('categories.products.show', 1) }}">
                            <i class="fas fa-exclamation-triangle me-1"></i>Deprecated Feature
                        </a>
                    </li>
                    
                    <!-- Authentication Links -->
                    @guest
                        <!-- Login & Register for guests -->
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    @else
                        <!-- User Dropdown for authenticated users -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user-circle me-1"></i>
                                {{ Auth::user()->name }}
                                @if(Auth::user()->isAdmin())
                                    <span class="badge bg-danger ms-1">Admin</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="{{ route('dashboard') }}">
                                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                                    </a>
                                </li>
                                @if(!Auth::user()->isAdmin())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('products.index') }}">
                                            <i class="fas fa-boxes me-2"></i>My Products
                                        </a>
                                    </li>
                                @endif
                                <li>
                                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                        <i class="fas fa-user-edit me-2"></i>Profile
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-4 page-transition">
        <!-- Authentication Status Messages -->
        @if(session('status'))
            <div class="alert alert-info alert-dismissible fade show fade-in">
                <i class="fas fa-info-circle me-2"></i>{{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show fade-in">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show fade-in">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Breadcrumb -->
        @hasSection('breadcrumb')
            <nav aria-label="breadcrumb" class="mb-3 fade-in">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/"><i class="fas fa-home"></i> Home</a></li>
                    @yield('breadcrumb')
                </ol>
            </nav>
        @endif
        
        <!-- Page Content -->
        @yield('content')
    </div>

    <!-- Footer - UPDATED FOR TASK 07 -->
    <footer class="text-center text-muted fade-in">
        <div class="container py-3">
            <p class="mb-1">
                <i class="fas fa-code me-2"></i>Laravel Task 07 - Authentication & Authorization
            </p>
            <small>
                @auth
                    <i class="fas fa-user me-1"></i>Logged in as: <strong>{{ Auth::user()->name }}</strong> |
                @else
                    <i class="fas fa-user me-1"></i>Not logged in |
                @endauth
                <i class="fas fa-exchange-alt ms-2 me-1"></i>Product Ownership |
                <i class="fas fa-shield-alt ms-2 me-1"></i>User Authorization
            </small>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Custom Animations JS -->
    <script src="{{ asset('bootstrap/js/animations.js') }}"></script>
    <script src="{{ asset('bootstrap/js/script.js') }}"></script>
    <script src="{{ asset('bootstrap/js/delete-confirm.js') }}"></script>
    
    @stack('scripts')
</body>
</html>