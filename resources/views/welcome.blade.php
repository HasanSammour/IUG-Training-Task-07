@extends('layouts.app')

@section('title', 'Task 07 Solution')

@section('content')
<div class="row fade-in">
    <div class="col-12">
        <!-- Logo Header Section -->
        <div class="row align-items-center mb-5">
            <!-- University Logo -->
            <div class="col-md-4 slide-left">
                <div class="logo-container text-center">
                    <div class="logo-card p-3 rounded shadow-sm">
                        <div class="logo-image-container mb-3" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('images/university-logo.png') }}" 
                                 alt="University Logo" 
                                 class="img-fluid h-100" 
                                 style="object-fit: contain; width: auto; max-width: 100%;"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/300x100/007bff/ffffff?text=IUG+Logo'">
                        </div>
                        <h5 class="fw-bold">Islamic University Of Gaza IUG</h5>
                        <p class="text-muted mb-2">Computer Engineering Department</p>
                        <small class="text-primary">
                            <i class="fas fa-map-marker-alt me-1"></i> Gaza, Palestine
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Center Title -->
            <div class="col-md-4 text-center fade-in">
                <h1 class="display-5 mb-2">
                    <i class="fas fa-shield-alt text-warning"></i> Task 07
                </h1>
                <p class="lead text-muted">Authentication & Authorization System</p>
                <div class="badge bg-warning text-dark p-2 mt-2">
                    <i class="fas fa-calendar-alt me-1"></i> January 2026 <i class="fas fa-calendar-alt ms-1"></i>
                </div>
            </div>
            
            <!-- Training Company Logo -->
            <div class="col-md-4 slide-right">
                <div class="logo-container text-center">
                    <div class="logo-card p-3 rounded shadow-sm">
                        <div class="logo-image-container mb-3" style="height: 100px; display: flex; align-items: center; justify-content: center;">
                            <img src="{{ asset('images/Shefra-Logo.png') }}" 
                                 alt="Company Logo" 
                                 class="img-fluid h-100" 
                                 style="object-fit: contain; width: auto; max-width: 100%;"
                                 onerror="this.onerror=null; this.src='https://via.placeholder.com/300x100/28a745/ffffff?text=Shifra+Training'">
                        </div>
                        <h5 class="fw-bold">Shifra Training Center</h5>
                        <p class="text-muted mb-2">Back-End {Laravel} Workshop</p>
                        <small class="text-success">
                            <i class="fas fa-certificate me-1"></i> Professional Training
                        </small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Authentication Status Card -->
        @auth
        <div class="card mb-5 border-success fade-in">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">
                    <i class="fas fa-user-check me-2"></i>Welcome, {{ Auth::user()->name }}!
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5><i class="fas fa-user-circle me-2 text-primary"></i>Account Information</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><strong>Email:</strong> {{ Auth::user()->email }}</li>
                            <li class="mb-2"><strong>Member Since:</strong> {{ Auth::user()->created_at->format('F d, Y') }}</li>
                            <li><strong>Account Age:</strong> {{ Auth::user()->created_at->diffForHumans() }}</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-database me-2 text-warning"></i>Your Product Statistics</h5>
                        @php
                            $userProducts = Auth::user()->products()->withCount('suppliers')->get();
                            $totalProducts = $userProducts->count();
                            $totalValue = $userProducts->sum('price');
                            $totalSuppliers = $userProducts->sum('suppliers_count');
                        @endphp
                        <ul class="list-unstyled">
                            <li class="mb-2"><strong>Total Products:</strong> {{ $totalProducts }}</li>
                            <li class="mb-2"><strong>Total Value:</strong> ${{ number_format($totalValue, 2) }}</li>
                            <li><strong>Total Suppliers:</strong> {{ $totalSuppliers }}</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        @else
        <div class="card mb-5 border-warning fade-in">
            <div class="card-header bg-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i>Authentication Required
                </h4>
            </div>
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5>Please login or register to access the product management system</h5>
                        <p class="text-muted">This system requires user authentication to manage products, categories, and suppliers.</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <div class="d-grid gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-success btn-lg">
                                <i class="fas fa-user-plus me-2"></i>Register
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endauth
        
        <!-- Main Header -->
        <div class="text-center mb-5 fade-in">
            <h2 class="display-6 mb-3">
                <i class="fas fa-shield-alt text-warning"></i> 
                Task 07: Authentication & Authorization
                <i class="fas fa-user-lock text-warning"></i>
            </h2>
            <p class="text-muted">Products ↔ Users Ownership with Protected Routes & Policies</p>
        </div>
        
        <!-- Task Progress Timeline -->
        <div class="mb-5 fade-in">
            <div class="text-center mb-4">
                <h3><i class="fas fa-tasks me-2 text-primary"></i>Project Progress Timeline</h3>
                <p class="text-muted">From Basic CRUD to Full Authentication System</p>
            </div>
            
            <div class="row g-4">
                <!-- Task 03: CRUD -->
                <div class="col-md-2 col-6">
                    <div class="task-card card border-primary h-100 slide-in">
                        <div class="card-header bg-primary text-white text-center py-3">
                            <div class="task-number">03</div>
                            <h6 class="mb-0 mt-2"><i class="fas fa-database"></i> CRUD</h6>
                        </div>
                        <div class="card-body text-center p-3">
                            <div class="task-icon mb-3">
                                <i class="fas fa-box fa-2x text-primary"></i>
                            </div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="fas fa-check-circle text-success me-1"></i>Create</li>
                                <li class="mb-1"><i class="fas fa-check-circle text-success me-1"></i>Read</li>
                                <li class="mb-1"><i class="fas fa-check-circle text-success me-1"></i>Update</li>
                                <li><i class="fas fa-check-circle text-success me-1"></i>Delete</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-primary bg-opacity-10 text-center py-2">
                            <small class="text-muted">Basic Operations</small>
                        </div>
                    </div>
                </div>
        
                <!-- Task 04: Validation -->
                <div class="col-md-2 col-6">
                    <div class="task-card card border-success h-100 slide-in" style="animation-delay: 0.1s">
                        <div class="card-header bg-success text-white text-center py-3">
                            <div class="task-number">04</div>
                            <h6 class="mb-0 mt-2"><i class="fas fa-shield-alt"></i> Validation</h6>
                        </div>
                        <div class="card-body text-center p-3">
                            <div class="task-icon mb-3">
                                <i class="fas fa-check-circle fa-2x text-success"></i>
                            </div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="fas fa-file-signature text-info me-1"></i>Form Requests</li>
                                <li class="mb-1"><i class="fas fa-unique text-info me-1"></i>Unique Rules</li>
                                <li><i class="fas fa-exclamation-triangle text-info me-1"></i>Error Handling</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-success bg-opacity-10 text-center py-2">
                            <small class="text-muted">Data Integrity</small>
                        </div>
                    </div>
                </div>
        
                <!-- Task 05: Categories (1-M) -->
                <div class="col-md-2 col-6">
                    <div class="task-card card border-info h-100 slide-in" style="animation-delay: 0.2s">
                        <div class="card-header bg-info text-white text-center py-3">
                            <div class="task-number">05</div>
                            <h6 class="mb-0 mt-2"><i class="fas fa-sitemap"></i> 1-Many</h6>
                        </div>
                        <div class="card-body text-center p-3">
                            <div class="task-icon mb-3">
                                <i class="fas fa-project-diagram fa-2x text-info"></i>
                            </div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="fas fa-folder text-info me-1"></i>Categories</li>
                                <li class="mb-1"><i class="fas fa-link text-info me-1"></i>Relationships</li>
                                <li><i class="fas fa-arrow-right text-info me-1"></i>Foreign Keys</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-info bg-opacity-10 text-center py-2">
                            <small class="text-muted">Database Design</small>
                        </div>
                    </div>
                </div>
        
                <!-- Task 06: Suppliers (M-M) -->
                <div class="col-md-2 col-6">
                    <div class="task-card card border-warning h-100 slide-in" style="animation-delay: 0.3s">
                        <div class="card-header bg-warning text-dark text-center py-3">
                            <div class="task-number">06</div>
                            <h6 class="mb-0 mt-2"><i class="fas fa-exchange-alt"></i> M-M</h6>
                        </div>
                        <div class="card-body text-center p-3">
                            <div class="task-icon mb-3">
                                <i class="fas fa-truck fa-2x text-warning"></i>
                            </div>
                            <ul class="list-unstyled small mb-0">
                                <li class="mb-1"><i class="fas fa-industry text-warning me-1"></i>Suppliers</li>
                                <li class="mb-1"><i class="fas fa-table text-warning me-1"></i>Pivot Data</li>
                                <li><i class="fas fa-sync-alt text-warning me-1"></i>Sync Method</li>
                            </ul>
                        </div>
                        <div class="card-footer bg-warning bg-opacity-10 text-center py-2">
                            <small class="text-muted">Advanced Relationships</small>
                        </div>
                    </div>
                </div>
        
                <!-- Task 07: Authentication -->
                <div class="col-md-4 col-12">
                    <div class="task-card card border-danger h-100 slide-in pulse-animation" style="animation-delay: 0.4s">
                        <div class="card-header bg-danger text-white text-center py-3">
                            <div class="task-number">07</div>
                            <h4 class="mb-0 mt-2"><i class="fas fa-user-shield"></i> Authentication</h4>
                            <small class="opacity-75">Current Task</small>
                        </div>
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-md-4 text-center">
                                    <div class="auth-icon mb-3">
                                        <i class="fas fa-lock fa-3x text-danger"></i>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span class="fw-bold">Laravel Breeze</span>
                                            <small class="d-block text-muted">Login/Register System</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span class="fw-bold">Product Ownership</span>
                                            <small class="d-block text-muted">User → Products (1-M)</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span class="fw-bold">Authorization Policy</span>
                                            <small class="d-block text-muted">Update/Delete Permissions</small>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <span class="fw-bold">Protected Routes</span>
                                            <small class="d-block text-muted">Middleware Security</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-danger bg-opacity-10 text-center py-2">
                            <small><i class="fas fa-star me-1 text-warning"></i>Security & Access Control</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Authentication Features Section -->
        <div class="card mb-5 fade-in">
            <div class="card-header bg-gradient-warning text-dark">
                <h4 class="mb-0">
                    <i class="fas fa-user-shield me-2"></i>Authentication & Authorization Implemented
                </h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-warning rounded-circle p-2 me-3">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div>
                                <h5>User Registration & Login</h5>
                                <p class="text-muted mb-0">Laravel Breeze with Bootstrap styling</p>
                                <small><code>php artisan breeze:install blade</code></small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-success rounded-circle p-2 me-3">
                                <i class="fas fa-link text-white"></i>
                            </div>
                            <div>
                                <h5>Product Ownership</h5>
                                <p class="text-muted mb-0">Each product belongs to a user</p>
                                <small><code>products.user_id → users.id</code></small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-primary rounded-circle p-2 me-3">
                                <i class="fas fa-shield-alt text-white"></i>
                            </div>
                            <div>
                                <h5>Route Protection</h5>
                                <p class="text-muted mb-0">Middleware protects product routes</p>
                                <small><code>-&gt;middleware(['auth'])</code></small>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-danger rounded-circle p-2 me-3">
                                <i class="fas fa-gavel text-white"></i>
                            </div>
                            <div>
                                <h5>Product Policy</h5>
                                <p class="text-muted mb-0">Users can only edit/delete their own products</p>
                                <small><code>ProductPolicy::update()</code></small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start mb-3">
                            <div class="bg-info rounded-circle p-2 me-3">
                                <i class="fas fa-eye text-white"></i>
                            </div>
                            <div>
                                <h5>Filtered Views</h5>
                                <p class="text-muted mb-0">Users see only their products</p>
                                <small><code>-&gt;where('user_id', auth()-&gt;id())</code></small>
                            </div>
                        </div>
                        
                        <div class="d-flex align-items-start">
                            <div class="bg-purple rounded-circle p-2 me-3">
                                <i class="fas fa-users text-white"></i>
                            </div>
                            <div>
                                <h5>User Relationships</h5>
                                <p class="text-muted mb-0">User hasMany Products, Product belongsTo User</p>
                                <small><code>User::products() / Product::user()</code></small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="text-center mb-5 fade-in">
            @auth
                @if(!auth()->user()->isAdmin())
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg float-animation me-3">
                        <i class="fas fa-boxes me-2"></i> View My Products
                    </a>
                @else 
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg float-animation me-3">
                        <i class="fas fa-boxes me-2"></i> View All Products In The System
                    </a>
                @endif 
                @if(!auth()->user()->isAdmin())
                    <a href="{{ route('products.create') }}" class="btn btn-warning btn-lg rotate-on-hover">
                        <i class="fas fa-plus-circle me-2"></i> Add New Product
                    </a>
                @endif
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="btn btn-outline-danger btn-lg ms-3">
                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg float-animation me-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Login to System
                </a>
                <a href="{{ route('register') }}" class="btn btn-success btn-lg rotate-on-hover">
                    <i class="fas fa-user-plus me-2"></i> Register Account
                </a>
                <a href="#" class="btn btn-outline-info btn-lg ms-3" data-bs-toggle="modal" data-bs-target="#suppliersModal">
                    <i class="fas fa-truck me-2"></i> View Suppliers
                </a>
            @endauth
        </div>

        <!-- Commands Used -->
        <div class="card fade-in">
            <div class="card-header bg-gradient-info text-white">
                <h5><i class="fas fa-terminal me-2"></i> Task 07 Commands Used</h5>
            </div>
            <div class="card-body">
                <div class="bg-light p-3 rounded mb-3">
                    <code>$ php artisan breeze:install blade</code><br>
                    <code>$ php artisan make:migration add_user_id_to_products_table</code><br>
                    <code>$ php artisan migrate</code><br>
                    <code>$ php artisan make:policy ProductPolicy --model=Product</code><br><br>
                    
                    <code>// Test authentication</code><br>
                    <code>>> Auth::user()-&gt;products</code><br>
                    <code>>> $product-&gt;user-&gt;name</code><br>
                    <code>>> auth()-&gt;id()</code><br>
                    <code>>> Gate::allows('update', $product)</code>
                </div>
                <small class="text-muted">
                    <i class="fas fa-lightbulb me-1"></i>
                    Authentication ensures each user manages only their own products with proper authorization checks!
                </small>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Update category dropdown with live data
        const stats = document.querySelectorAll('.category-stats');
        stats.forEach((stat, index) => {
            stat.style.animationDelay = `${index * 0.1}s`;
        });
        
        // User statistics animation
        @auth
        const userStats = document.querySelector('.card.border-success');
        if (userStats) {
            userStats.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.transition = 'transform 0.3s ease';
            });
            userStats.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        }
        @endauth
    });
</script>
@endpush
@endsection