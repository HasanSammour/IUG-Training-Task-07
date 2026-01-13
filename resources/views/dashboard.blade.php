@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</li>
@endsection

@section('content')
<div class="fade-in">
    <!-- Welcome Header -->
    <div class="card shadow-lg mb-4 slide-in">
        <div class="card-header bg-gradient-primary text-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h3 class="mb-1 text-dark">
                        <i class="fas fa-user-circle me-2"></i>
                        Welcome, {{ Auth::user()->name }}!
                        @if(Auth::user()->isAdmin())
                            <span class="badge bg-danger ms-2">Administrator</span>
                        @endif
                    </h3>
                    <p class="mb-0 opacity-75 text-secondary">
                        <i class="fas fa-calendar me-1 text-primary"></i>Member since {{ Auth::user()->created_at->format('F d, Y') }}
                        • <i class="fas fa-envelope ms-2 me-1"></i>{{ Auth::user()->email }}
                        @if(Auth::user()->isAdmin())
                            • <i class="fas fa-crown ms-2 me-1 text-warning"></i>System Administrator
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>


    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <a href="{{ route('products.index') }}" class="card text-decoration-none h-100 border-primary hover-lift">
                <div class="card-body text-center py-4">
                    <div class="display-4 text-primary mb-3">
                        <i class="fas fa-boxes"></i>
                    </div>
                    @if(!Auth::user()->isAdmin())
                        <h4>My Products</h4>
                        <p class="text-muted mb-0">View and manage all your products</p>
                    @else
                        <h4>All Products</h4>
                        <p class="text-muted mb-0">View and manage all products in the system</p>
                    @endif
                </div>
            </a>
        </div>
        
        @if(!Auth::user()->isAdmin())
            <div class="col-md-4 mb-3">
                <a href="{{ route('products.create') }}" class="card text-decoration-none h-100 border-success hover-lift">
                    <div class="card-body text-center py-4">
                        <div class="display-4 text-success mb-3">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <h4>Add Product</h4>
                        <p class="text-muted mb-0">Create new product with suppliers</p>
                    </div>
                </a>
            </div>
        @else
            <div class="col-md-4 mb-3">
                <div class="card h-100 border-secondary opacity-75">
                    <div class="card-body text-center py-4">
                        <div class="display-4 text-secondary mb-3">
                            <i class="fas fa-ban"></i>
                        </div>
                        <h4 class="text-secondary">Add Product</h4>
                        <p class="text-muted mb-2"><small>Administrators cannot create products</small></p>
                    </div>
                </div>
            </div>
        @endif
        
        <div class="col-md-4 mb-3">
            <a href="{{ route('profile.edit') }}" class="card text-decoration-none h-100 border-info hover-lift">
                <div class="card-body text-center py-4">
                    <div class="display-4 text-info mb-3">
                        <i class="fas fa-user-edit"></i>
                    </div>
                    <h4>Edit Profile</h4>
                    <p class="text-muted mb-0">Update your account information</p>
                </div>
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center h-100 slide-in">
                <div class="card-body">
                    <div class="text-primary fs-2 mb-2">
                        <i class="fas fa-box"></i>
                    </div>
                    <h2 class="mb-1">{{ $stats['total_products'] }}</h2>
                    <p class="text-muted mb-0">Total Products</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center h-100 slide-in" style="animation-delay: 0.1s">
                <div class="card-body">
                    <div class="text-success fs-2 mb-2">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h2 class="mb-1">${{ number_format($stats['total_value'], 2) }}</h2>
                    <p class="text-muted mb-0">Total Value</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center h-100 slide-in" style="animation-delay: 0.2s">
                <div class="card-body">
                    <div class="text-warning fs-2 mb-2">
                        <i class="fas fa-truck"></i>
                    </div>
                    <h2 class="mb-1">{{ $stats['suppliers_count'] }}</h2>
                    <p class="text-muted mb-0">Supplier Links</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3 col-6 mb-3">
            <div class="card text-center h-100 slide-in" style="animation-delay: 0.3s">
                <div class="card-body">
                    <div class="text-info fs-2 mb-2">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h2 class="mb-1">{{ $stats['categories_count'] }}</h2>
                    <p class="text-muted mb-0">Categories Used</p>
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT PRODUCTS  -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card h-100">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Products
                    </h5>
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-light">
                        View All <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($recentProducts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        @if(auth()->user()->isAdmin())
                                            <th>Owner</th>
                                        @endif
                                        <th>Product</th>
                                        <th>Category</th>
                                        <th>Price</th>
                                        <th>Suppliers</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentProducts as $product)
                                    @php
                                        // Get actual suppliers count for this product
                                        $suppliersCount = $product->suppliers_count ?? $product->suppliers->count();
                                    @endphp
                                    <tr>
                                        {{-- Show owner for admin --}}
                                        @if(auth()->user()->isAdmin())
                                        <td>
                                            <span class="badge bg-info">
                                                <i class="fas fa-user me-1"></i>{{ $product->user->name }}
                                            </span>
                                        </td>
                                        @endif

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-box text-primary me-2"></i>
                                                <strong>{{ $product->name }}</strong>
                                            </div>
                                        </td>
                                        <td>
                                            @if($product->category)
                                                <span class="badge bg-info">
                                                    {{ $product->category->name }}
                                                </span>
                                            @else
                                                <span class="text-muted">No category</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-success">
                                                ${{ number_format($product->price, 2) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-truck me-1"></i>{{ $suppliersCount }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $product->created_at->format('M d, Y') }}
                                            </small>
                                        </td>
                                        <td>
                                            <a href="{{ route('products.show', $product) }}" 
                                               class="btn btn-sm btn-outline-primary me-1">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @can('update', $product)
                                                <a href="{{ route('products.edit', $product) }}" 
                                                   class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <h5>No Products Yet</h5>
                            <p class="text-muted">Start by adding your first product</p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add First Product
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Category Distribution Card -->
    <div class="mb-4">
        <div class="card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">
                        @if(!Auth::user()->isAdmin())
                            <i class="fas fa-chart-pie me-2"></i>Category Distribution
                        @else
                            <i class="fas fa-chart-pie me-2"></i>Category Distribution Around The System 
                        @endif
                        <span class="badge bg-light text-dark ms-2">{{ $stats['categories_count'] }}</span>
                    </h5>
                    <small class="ms-2 opacity-75">(Click to expand)</small>
                </div>
                <div class="d-flex align-items-center">
                    @php
                        $count = $stats['total_products'];
                    @endphp

                    <span class="badge bg-primary me-3 ms-2">
                        <i class="fas 
                            @if($count == 0) fa-ban 
                            @elseif($count == 1) fa-box 
                            @else fa-boxes 
                            @endif me-1">
                        </i>

                        @if($count == 0)
                            Empty
                        @elseif($count == 1)
                            Single Product
                        @else
                            {{ $count }} Products
                        @endif
                    </span>

                    <button class="btn btn-sm btn-outline-light category-collapse-btn" 
                            type="button" 
                            data-bs-toggle="collapse" 
                            data-bs-target="#categoryDistributionCollapse"
                            aria-expanded="false"
                            aria-controls="categoryDistributionCollapse">
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
            
            <!-- Category Content - Independent -->
            <div class="collapse" id="categoryDistributionCollapse">
                <div class="card-body">
                    @if($categoryDistribution->count() > 0)
                        <div class="category-chart">
                            @foreach($categoryDistribution as $category)
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <span>
                                        <i class="fas fa-folder me-1 text-primary"></i>
                                        {{ $category->name }}
                                    </span>
                                    <span class="fw-bold">{{ $category->products_count }} 
                                        <small class="text-muted">({{ $stats['total_products'] > 0 ? number_format(($category->products_count / $stats['total_products']) * 100, 1) : 0 }}%)</small>
                                    </span>
                                </div>
                                <div class="progress" style="height: 12px;">
                                    @php
                                        $percentage = $stats['total_products'] > 0 
                                            ? ($category->products_count / $stats['total_products']) * 100 
                                            : 0;
                                    @endphp
                                    <div class="progress-bar 
                                        @if($category->name == 'Electronics') bg-primary
                                        @elseif($category->name == 'Fashion') bg-danger
                                        @elseif($category->name == 'Home & Garden') bg-success
                                        @elseif($category->name == 'Books') bg-warning
                                        @elseif($category->name == 'Sports') bg-info
                                        @elseif($category->name == 'Health & Beauty') bg-purple
                                        @elseif($category->name == 'Toys') bg-teal
                                        @elseif($category->name == 'Automotive') bg-orange
                                        @else bg-secondary @endif" 
                                        role="progressbar" 
                                        style="width: {{ $percentage }}%"
                                        aria-valuenow="{{ $percentage }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-tags fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No category data available</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- My Suppliers Card -->
    <div class="mb-4">
        <div class="card">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <h5 class="mb-0">
                        @if(!Auth::user()->isAdmin())
                            <i class="fas fa-truck me-2"></i>My Suppliers
                        @else
                            <i class="fas fa-truck me-2"></i>All Suppliers Around The System
                        @endif
                        <span class="badge bg-warning ms-2">{{ $userSuppliers->count() }}</span>
                    </h5>
                    <small class="ms-2 opacity-75">(Click to expand)</small>
                </div>
                <button class="btn btn-sm btn-outline-light suppliers-collapse-btn" 
                        type="button" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#mySuppliersCollapse"
                        aria-expanded="false"
                        aria-controls="mySuppliersCollapse">
                    <i class="fas fa-chevron-down"></i>
                </button>
            </div>

            <!-- Suppliers Content - Independent -->
            <div class="collapse" id="mySuppliersCollapse">
                <div class="card-body">
                    @if($userSuppliers->count() > 0)
                        <div class="suppliers-list">
                            @foreach($userSuppliers as $index => $supplier)
                            <div class="d-flex align-items-center mb-3 p-2 border rounded hover-light">
                                <div class="position-relative me-3">
                                    <div class="rank-badge bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center" 
                                         style="width: 40px; height: 40px;">
                                        <strong>#{{ $index + 1 }}</strong>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0">{{ $supplier->name }}</h6>
                                        <div>
                                            @if(!Auth::user()->isAdmin())
                                                <span class="badge bg-primary me-1" 
                                                      data-bs-toggle="tooltip" 
                                                      title="Your product links with this supplier">
                                                    {{ $supplier->my_products_count }}
                                                </span>
                                            @endif
                                            <span class="badge bg-secondary" 
                                                  data-bs-toggle="tooltip" 
                                                  title="Total product links in system with this supplier">
                                                {{ $supplier->products_count }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-muted small">
                                        <i class="fas fa-envelope me-1"></i>{{ $supplier->email }}
                                    </div>
                                    @if($supplier->phone)
                                    <div class="text-muted small">
                                        <i class="fas fa-phone me-1"></i>{{ $supplier->phone }}
                                    </div>
                                    @endif
                                </div>
                            </div>
                            @endforeach

                            <!-- Summary -->
                            <div class="mt-4 pt-3 border-top">
                                <div class="row text-center">
                                    <div class="col-4">
                                        <div class="text-success fs-4" data-bs-toggle="tooltip" 
                                             title="Your unique products in inventory">
                                            {{ $stats['total_products'] }}
                                        </div>
                                        <small class="text-muted">
                                            @if(!Auth::user()->isAdmin())
                                                <i class="fas fa-box me-1"></i>My Products
                                            @else
                                                <i class="fas fa-box me-1"></i>Products In The System
                                            @endif
                                        </small>
                                    </div>
                                    @if(!Auth::user()->isAdmin())
                                        <div class="col-4">
                                            <div class="text-primary fs-4" data-bs-toggle="tooltip" 
                                                 title="Your product connections to suppliers">
                                                {{ $userSuppliers->sum('my_products_count') }}
                                            </div>
                                            <small class="text-muted">
                                                <i class="fas fa-link me-1"></i>My Links
                                            </small>
                                        </div>
                                    @else 
                                        <div class="col-4">
                                            <div class="text-primary fs-4" data-bs-toggle="tooltip" 
                                                 title="Your product connections to suppliers">
                                                 0
                                            </div>
                                            <small class="text-error">
                                                <i class="fas fa-link me-1"></i>Admin Have No Links
                                            </small>
                                        </div>
                                    @endif
                                    <div class="col-4">
                                        <div class="text-secondary fs-4" data-bs-toggle="tooltip" 
                                             title="All product-supplier connections in system">
                                            {{ $userSuppliers->sum('products_count') }}
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-globe me-1"></i>System Links
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-truck fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No suppliers linked to your products</p>
                            <a href="{{ route('products.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Add Product with Suppliers
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>


    <!-- Most Expensive Product Highlight -->
    @if($mostExpensive)
    <div class="card border-warning mb-4">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">
                @if(!Auth::user()->isAdmin())
                    <i class="fas fa-crown me-2"></i>Most Expensive Product
                @else 
                    <i class="fas fa-crown me-2"></i>Most Expensive Product In The System
                @endif
            </h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h4 class="mb-2">{{ $mostExpensive->name }}</h4>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-success fs-5 me-3">
                            ${{ number_format($mostExpensive->price, 2) }}
                        </span>
                        @if($mostExpensive->category)
                            <span class="badge bg-info fs-6">
                                {{ $mostExpensive->category->name }}
                            </span>
                        @endif
                        <span class="badge bg-warning text-dark ms-2 fs-6">
                            <i class="fas fa-truck me-1"></i>{{ $mostExpensive->suppliers->count() }} suppliers
                        </span>
                        {{-- Show owner for admin --}}
                        @if(auth()->user()->isAdmin())                
                            <span class="badge bg-secondary ms-2 fs-6">
                                <i class="fas fa-user me-1"></i>{{ $product->user->name }}
                            </span>
                        @endif          
                    </div>
                    @if($mostExpensive->description)
                        <p class="text-muted">{{ Str::limit($mostExpensive->description, 150) }}</p>
                    @endif
                </div>
                <div class="col-md-4 text-center">
                    <a href="{{ route('products.show', $mostExpensive) }}" 
                       class="btn btn-warning btn-lg">
                        <i class="fas fa-eye me-2"></i>View Details
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- System Info -->
    <div class="card border-0 bg-light">
        <div class="card-body">
            <div class="row text-center">
                <div class="col-md-4 mb-3">
                    <div class="bg-white p-3 rounded border">
                        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                        <h6>Task 07 Complete</h6>
                        <small class="text-muted">Authentication & Authorization</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="bg-white p-3 rounded border">
                        <i class="fas fa-user-check fa-2x text-success mb-2"></i>
                        <h6>Logged In</h6>
                        <small class="text-muted">{{ Auth::user()->name }}</small>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="bg-white p-3 rounded border">
                        <i class="fas fa-calendar-check fa-2x text-info mb-2"></i>
                        <h6>Session Active</h6>
                        <small class="text-muted">{{ now()->timezone('Asia/Gaza')->format('h:i A') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* General hover effects */
    .hover-lift:hover {
        transform: translateY(-5px);
        transition: transform 0.3s ease;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .hover-light:hover {
        background-color: rgba(0, 0, 0, 0.03);
        transition: background-color 0.3s ease;
    }
    
    /* Progress bar styling */
    .category-chart .progress {
        border-radius: 5px;
        overflow: hidden;
    }
    
    .progress-bar {
        border-radius: 5px;
    }
    
    .rank-badge {
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    /* Independent card styling */
    .card {
        width: 100%;
    }
    
    .card .collapse {
        border-top: 1px solid rgba(0,0,0,0.1);
    }
    
    /* IDENTICAL COLLAPSE HEADER STYLES */
    .card-header.bg-dark {
        background: linear-gradient(135deg, #343a40 0%, #212529 100%) !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 1rem 1.25rem;
        transition: all 0.3s ease;
    }
    
    .card-header.bg-dark:hover {
        background: linear-gradient(135deg, #3a4249 0%, #262c32 100%) !important;
    }
    
    /* Category collapse button */
    .card-header.bg-dark .category-collapse-btn,
    .card-header.bg-dark .suppliers-collapse-btn {
        background: transparent;
        border: 1px solid rgba(255, 255, 255, 0.3);
        border-radius: 6px;
        padding: 6px 12px;
        color: white;
        font-size: 14px;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        margin-left: 10px;
    }
    
    .card-header.bg-dark .category-collapse-btn:hover,
    .card-header.bg-dark .suppliers-collapse-btn:hover {
        background-color: rgba(255, 255, 255, 0.15);
        border-color: rgba(255, 255, 255, 0.5);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }
    
    .card-header.bg-dark .category-collapse-btn:focus,
    .card-header.bg-dark .suppliers-collapse-btn:focus {
        outline: none;
        box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.25);
    }
    
    .card-header.bg-dark .category-collapse-btn i,
    .card-header.bg-dark .suppliers-collapse-btn i {
        font-size: 14px;
        transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.27, 1.55);
        line-height: 1;
    }
    
    /* Arrow rotation */
    .card-header.bg-dark .category-collapse-btn[aria-expanded="true"] i,
    .card-header.bg-dark .suppliers-collapse-btn[aria-expanded="true"] i {
        transform: rotate(180deg);
    }
    
    .card-header.bg-dark .category-collapse-btn[aria-expanded="false"] i,
    .card-header.bg-dark .suppliers-collapse-btn[aria-expanded="false"] i {
        transform: rotate(0deg);
    }
    
    /* Header title styling */
    .card-header.bg-dark h5.mb-0 {
        font-size: 1.1rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        margin: 0;
    }
    
    .card-header.bg-dark h5.mb-0 i {
        font-size: 1.2rem;
        margin-right: 10px;
    }
    
    .card-header.bg-dark h5.mb-0 .fa-truck {
        color: #ffc107;
    }
    
    .card-header.bg-dark h5.mb-0 .fa-chart-pie {
        color: #0dcaf0;
    }
    
    .card-header.bg-dark small.opacity-75 {
        font-size: 0.8rem;
        margin-left: 8px;
        font-weight: 400;
    }
    
    /* Badge styling */
    .card-header.bg-dark .badge.bg-light {
        background-color: rgba(255, 255, 255, 0.9) !important;
        color: #212529 !important;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.85rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    
    .card-header.bg-dark .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #212529 !important;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 0.85rem;
        box-shadow: 0 2px 4px rgba(255, 193, 7, 0.2);
    }
    
    .card-header.bg-dark .badge.bg-primary {
        background-color: #0d6efd !important;
        color: white !important;
        font-weight: 600;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 0.85rem;
        box-shadow: 0 2px 4px rgba(13, 110, 253, 0.2);
    }
    
    /* Flex layout adjustments */
    .card-header.bg-dark .d-flex.align-items-center {
        gap: 8px;
        flex-wrap: wrap;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Animate stats cards
    const statsCards = document.querySelectorAll('.card.text-center.slide-in');
    statsCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
    });
    
    // Add hover effect to quick action cards
    const actionCards = document.querySelectorAll('.hover-lift');
    actionCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
        });
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Setup collapse buttons SEPARATELY - NO HEIGHT LINKING
    const categoryCollapseBtn = document.querySelector('.category-collapse-btn');
    const suppliersCollapseBtn = document.querySelector('.suppliers-collapse-btn');
    
    if (categoryCollapseBtn) {
        const categoryCollapse = document.getElementById('categoryDistributionCollapse');
        
        // Set initial state
        categoryCollapseBtn.setAttribute('aria-expanded', 'false');
        
        // Listen for collapse events
        categoryCollapse.addEventListener('show.bs.collapse', function() {
            categoryCollapseBtn.setAttribute('aria-expanded', 'true');
            categoryCollapseBtn.querySelector('i').style.transform = 'rotate(180deg)';
        });
        
        categoryCollapse.addEventListener('hide.bs.collapse', function() {
            categoryCollapseBtn.setAttribute('aria-expanded', 'false');
            categoryCollapseBtn.querySelector('i').style.transform = 'rotate(0deg)';
        });
        
        // Add click animation
        categoryCollapseBtn.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    }
    
    if (suppliersCollapseBtn) {
        const suppliersCollapse = document.getElementById('mySuppliersCollapse');
        
        // Set initial state
        suppliersCollapseBtn.setAttribute('aria-expanded', 'false');
        
        // Listen for collapse events
        suppliersCollapse.addEventListener('show.bs.collapse', function() {
            suppliersCollapseBtn.setAttribute('aria-expanded', 'true');
            suppliersCollapseBtn.querySelector('i').style.transform = 'rotate(180deg)';
        });
        
        suppliersCollapse.addEventListener('hide.bs.collapse', function() {
            suppliersCollapseBtn.setAttribute('aria-expanded', 'false');
            suppliersCollapseBtn.querySelector('i').style.transform = 'rotate(0deg)';
        });
        
        // Add click animation
        suppliersCollapseBtn.addEventListener('click', function() {
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    }
    
    console.log('Dashboard loaded for:', '{{ Auth::user()->name }}');
});
</script>
@endpush
@endsection