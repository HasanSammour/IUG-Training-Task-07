@extends('layouts.app')

@section('title', $product->name)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}"><i class="fas fa-boxes"></i> Products</a></li>
    <li class="breadcrumb-item active"><i class="fas fa-eye"></i> View Product</li>
@endsection

@section('content')
@php
    // Get suppliers count safely
    $suppliers = $product->suppliers ?? collect();
    $suppliersCount = $suppliers->count();
    
    // Calculate statistics
    if($suppliersCount > 0) {
        $costPrices = $suppliers->map(function($supplier) {
            $pivotData = $supplier->getOriginal();
            return $pivotData['pivot_cost_price'] ?? ($supplier->pivot->cost_price ?? 0);
        });
        
        $leadTimes = $suppliers->map(function($supplier) {
            $pivotData = $supplier->getOriginal();
            return $pivotData['pivot_lead_time_days'] ?? ($supplier->pivot->lead_time_days ?? 0);
        });
        
        // Calculate min cost suppliers
        $minCostSuppliers = $suppliers->filter(function($supplier) use ($costPrices) {
            $pivotData = $supplier->getOriginal();
            $cost = $pivotData['pivot_cost_price'] ?? ($supplier->pivot->cost_price ?? 0);
            return $cost == $costPrices->min();
        });
        
        // Calculate max cost suppliers
        $maxCostSuppliers = $suppliers->filter(function($supplier) use ($costPrices) {
            $pivotData = $supplier->getOriginal();
            $cost = $pivotData['pivot_cost_price'] ?? ($supplier->pivot->cost_price ?? 0);
            return $cost == $costPrices->max();
        });
        
        // Calculate best efficiency
        $bestEfficiency = 0;
        $bestSuppliers = collect();
        foreach($suppliers as $supplier) {
            $pivotData = $supplier->getOriginal();
            $cost = $pivotData['pivot_cost_price'] ?? ($supplier->pivot->cost_price ?? 0);
            $lead = $pivotData['pivot_lead_time_days'] ?? ($supplier->pivot->lead_time_days ?? 0);
            $maxCost = $costPrices->max() ?: 1;
            $maxLead = $leadTimes->max() ?: 1;
            $efficiency = 100 - (($cost/$maxCost * 50) + ($lead/$maxLead * 50));
            if ($efficiency > $bestEfficiency) {
                $bestEfficiency = $efficiency;
                $bestSuppliers = collect([$supplier]);
            } elseif ($efficiency == $bestEfficiency && $bestEfficiency > 0) {
                $bestSuppliers->push($supplier);
            }
        }
    }
@endphp

<div class="row fade-in">
    <div class="col-lg-8">
        <!-- Main Product Details Card -->
        <div class="card shadow-lg mb-4 slide-in">
            <div class="card-header d-flex justify-content-between align-items-center 
                @if($product->category && $product->category->name == 'Electronics') bg-primary
                @elseif($product->category && $product->category->name == 'Fashion') bg-danger
                @elseif($product->category && $product->category->name == 'Home & Garden') bg-success
                @elseif($product->category && $product->category->name == 'Books') bg-warning text-dark
                @elseif($product->category && $product->category->name == 'Sports') bg-info
                @elseif($product->category && $product->category->name == 'Health & Beauty') bg-purple
                @elseif($product->category && $product->category->name == 'Toys') bg-teal
                @elseif($product->category && $product->category->name == 'Automotive') bg-orange
                @elseif($product->category && $product->category->name == 'Test Empty Category') bg-secondary
                @else bg-info @endif text-white">
                <div class="d-flex align-items-center">
                    @if($product->category)
                        @switch($product->category->name)
                            @case('Electronics')<i class="fas fa-laptop fa-2x me-3"></i>@break
                            @case('Fashion')<i class="fas fa-tshirt fa-2x me-3"></i>@break
                            @case('Home & Garden')<i class="fas fa-home fa-2x me-3"></i>@break
                            @case('Books')<i class="fas fa-book fa-2x me-3"></i>@break
                            @case('Sports')<i class="fas fa-futbol fa-2x me-3"></i>@break
                            @case('Health & Beauty')<i class="fas fa-spa fa-2x me-3"></i>@break
                            @case('Toys')<i class="fas fa-gamepad fa-2x me-3"></i>@break
                            @case('Automotive')<i class="fas fa-car fa-2x me-3"></i>@break
                            @case('Test Empty Category')<i class="fas fa-question fa-2x me-3"></i>@break
                            @default<i class="fas fa-box fa-2x me-3"></i>
                        @endswitch
                    @else
                        <i class="fas fa-box fa-2x me-3"></i>
                    @endif
                    <div>
                        <h4 class="mb-0">Product Details</h4>
                        <small>
                            <i class="fas fa-project-diagram me-1"></i>
                            Task 06: Many-to-Many Relationships
                        </small>
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-light text-dark fs-5 px-3 py-2">
                        ${{ number_format($product->price, 2) }}
                    </span>
                    <span class="badge bg-warning ms-2 fs-5 px-3 py-2">
                        <i class="fas fa-truck me-1"></i>{{ $suppliersCount }} suppliers
                    </span>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Product Name -->
                <div class="text-center mb-4">
                    <h1 class="display-5 mb-2">{{ $product->name }}</h1>
                    <div class="d-flex justify-content-center align-items-center gap-3">
                        <span class="badge bg-dark fs-6">
                            <i class="fas fa-hashtag me-1"></i>ID: {{ $product->id }}
                        </span>
                        @if($product->category)
                            <span class="badge 
                                @if($product->category->name == 'Electronics') bg-primary
                                @elseif($product->category->name == 'Fashion') bg-danger
                                @elseif($product->category->name == 'Home & Garden') bg-success
                                @elseif($product->category->name == 'Books') bg-warning text-dark
                                @elseif($product->category->name == 'Sports') bg-info
                                @elseif($product->category->name == 'Health & Beauty') bg-purple
                                @elseif($product->category->name == 'Toys') bg-teal
                                @elseif($product->category->name == 'Automotive') bg-orange
                                @elseif($product->category->name == 'Test Empty Category') bg-secondary
                                @else bg-secondary @endif fs-6">
                                <i class="fas fa-tag me-1"></i>{{ $product->category->name }}
                            </span>
                        @else
                            <span class="badge bg-secondary fs-6">
                                <i class="fas fa-tag me-1"></i>No Category
                            </span>
                        @endif
                    </div>
                </div>
                
                <!-- Description Section -->
                <div class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-light rounded-circle p-2 me-3">
                            <i class="fas fa-align-left fa-lg text-warning"></i>
                        </div>
                        <h4 class="mb-0">Product Description</h4>
                    </div>
                    
                    @if($product->description)
                        <div class="card bg-light border-0">
                            <div class="card-body">
                                <p class="lead mb-0">{{ $product->description }}</p>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-light border">
                            <div class="text-center py-3">
                                <i class="fas fa-comment-slash fa-2x text-muted mb-3"></i>
                                <h5 class="text-muted">No Description Available</h5>
                                <p class="text-muted mb-0">This product doesn't have a description yet.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ========== SUPPLIERS SECTION ========== -->
                <div class="mb-5">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-warning rounded-circle p-2 me-3">
                            <i class="fas fa-truck text-white"></i>
                        </div>
                        <div>
                            <h4 class="mb-0">
                                <i class="fas fa-truck me-2 text-warning"></i>Product Suppliers
                            </h4>
                            <small class="text-muted">Suppliers providing this product with cost and lead time details</small>
                        </div>
                    </div>

                    @if($suppliersCount > 0)
                        <div class="row g-3">
                            @foreach($suppliers as $supplier)
                            @php
                                // Access pivot data safely
                                $pivotData = $supplier->getOriginal();
                                $costPrice = $pivotData['pivot_cost_price'] ?? ($supplier->pivot->cost_price ?? 0);
                                $leadTime = $pivotData['pivot_lead_time_days'] ?? ($supplier->pivot->lead_time_days ?? 0);
                            @endphp
                            <div class="col-md-6">
                                <div class="card border h-100 supplier-card-show">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="supplier-name">
                                                <i class="fas fa-truck me-2 text-warning"></i>{{ $supplier->name }}
                                            </div>
                                            <div class="supplier-email">
                                                <i class="fas fa-envelope me-1"></i>{{ $supplier->email }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Cost Price Only -->
                                        <div class="mb-4">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fw-bold">
                                                    <i class="fas fa-money-bill-wave me-1 text-success"></i>Cost Price
                                                </span>
                                                <span class="badge bg-success fs-6">
                                                    ${{ number_format($costPrice, 2) }}
                                                </span>
                                            </div>
                                            <small class="supplier-helper-text d-block">
                                                Price you pay to this supplier
                                            </small>
                                        </div>

                                        <!-- Lead Time Only -->
                                        <div class="mb-2">
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <span class="fw-bold">
                                                    <i class="fas fa-clock me-1 text-info"></i>Lead Time
                                                </span>
                                                <span class="badge bg-info fs-6">
                                                    {{ $leadTime }} days
                                                </span>
                                            </div>
                                            <small class="supplier-helper-text d-block">
                                                Delivery time from this supplier
                                            </small>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-light text-center">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            @if(isset($supplier->pivot) && $supplier->pivot->created_at)
                                                Added: {{ $supplier->pivot->created_at->format('M d, Y') }}
                                            @else
                                                Added: Unknown date
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Supplier Statistics -->
                        <div class="card mt-4 border-0 bg-light">
                            <div class="card-body p-3">
                                <h6 class="mb-3 d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-2">
                                        <i class="fas fa-chart-bar text-primary"></i>
                                    </div>
                                    <span>Supplier Statistics</span>
                                </h6>
                                
                                <div class="row text-center g-2">
                                    <!-- Suppliers Card -->
                                    <div class="col-md-3 col-6">
                                        <div class="bg-white p-2 rounded border">
                                            <div class="text-warning fs-5 mb-1">
                                                <i class="fas fa-truck"></i>
                                            </div>
                                            <div class="h5 mb-1">{{ $suppliersCount }}</div>
                                            <small class="supplier-helper-text">Suppliers</small>
                                            @if($suppliersCount > 0)
                                            <div class="mt-1">
                                                <button type="button" 
                                                        class="btn btn-sm p-0 border-0 bg-transparent" 
                                                        data-bs-toggle="popover" 
                                                        data-bs-html="true"
                                                        data-bs-title="All Suppliers"
                                                        data-bs-content="@foreach($suppliers as $supplier)&bull; {{ $supplier->name }}<br>@endforeach">
                                                    <i class="fas fa-info-circle text-primary" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Min Cost Card -->
                                    <div class="col-md-3 col-6">
                                        <div class="bg-white p-2 rounded border">
                                            <div class="text-success fs-5 mb-1">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div class="h5 mb-1">
                                                ${{ number_format($costPrices->min(), 2) }}
                                            </div>
                                            <small class="supplier-helper-text">Min Cost</small>
                                            @if($minCostSuppliers->count() > 0)
                                            <div class="mt-1">
                                                <button type="button" 
                                                        class="btn btn-sm p-0 border-0 bg-transparent" 
                                                        data-bs-toggle="popover" 
                                                        data-bs-html="true"
                                                        data-bs-title="Lowest Cost Suppliers"
                                                        data-bs-content="@foreach($minCostSuppliers as $supplier)&bull; {{ $supplier->name }}<br>@endforeach">
                                                    <i class="fas fa-info-circle text-success" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Max Cost Card -->
                                    <div class="col-md-3 col-6">
                                        <div class="bg-white p-2 rounded border">
                                            <div class="text-danger fs-5 mb-1">
                                                <i class="fas fa-dollar-sign"></i>
                                            </div>
                                            <div class="h5 mb-1">
                                                ${{ number_format($costPrices->max(), 2) }}
                                            </div>
                                            <small class="supplier-helper-text">Max Cost</small>
                                            @if($maxCostSuppliers->count() > 0)
                                            <div class="mt-1">
                                                <button type="button" 
                                                        class="btn btn-sm p-0 border-0 bg-transparent" 
                                                        data-bs-toggle="popover" 
                                                        data-bs-html="true"
                                                        data-bs-title="Highest Cost Suppliers"
                                                        data-bs-content="@foreach($maxCostSuppliers as $supplier)&bull; {{ $supplier->name }}<br>@endforeach">
                                                    <i class="fas fa-info-circle text-danger" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Best Efficiency Card -->
                                    <div class="col-md-3 col-6">
                                        <div class="bg-white p-2 rounded border">
                                            <div class="text-indigo fs-5 mb-1">
                                                <i class="fas fa-trophy"></i>
                                            </div>
                                            <div class="h5 mb-1">
                                                {{ number_format($bestEfficiency, 0) }}%
                                            </div>
                                            <small class="supplier-helper-text">Best Efficiency</small>
                                            @if($bestSuppliers->count() > 0)
                                            <div class="mt-1">
                                                <button type="button" 
                                                        class="btn btn-sm p-0 border-0 bg-transparent" 
                                                        data-bs-toggle="popover" 
                                                        data-bs-html="true"
                                                        data-bs-title="Most Efficient Suppliers"
                                                        data-bs-content="@foreach($bestSuppliers as $supplier)&bull; {{ $supplier->name }}<br>@endforeach">
                                                    <i class="fas fa-info-circle text-indigo" style="font-size: 0.8rem;"></i>
                                                </button>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <div class="text-center py-4">
                                <i class="fas fa-truck fa-3x text-warning mb-3"></i>
                                <h4>No Suppliers Assigned</h4>
                                <p class="text-muted mb-3">This product doesn't have any suppliers yet.</p>
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-warning">
                                    <i class="fas fa-plus me-2"></i>Add Suppliers
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
                <!-- ========== END SUPPLIERS SECTION ========== -->

                <!-- Details Grid -->
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-plus text-primary me-2"></i>Creation Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center py-3">
                                    <div class="display-6 text-primary mb-2">
                                        {{ $product->created_at->format('M d, Y') }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $product->created_at->format('h:i A') }}
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-primary bg-opacity-10 text-primary">
                                            {{ $product->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-calendar-check text-success me-2"></i>Update Details
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="text-center py-3">
                                    <div class="display-6 text-success mb-2">
                                        {{ $product->updated_at->format('M d, Y') }}
                                    </div>
                                    <div class="text-muted">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $product->updated_at->format('h:i A') }}
                                    </div>
                                    <div class="mt-3">
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            {{ $product->updated_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Category Information -->
                @if($product->category)
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-sitemap text-info me-2"></i>Category Information
                        </h5>
                        <a href="{{ route('categories.products.show', ['category' => $product->category->id]) }}" 
                           class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye me-1"></i>View All in Category
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h4 class="mb-2">{{ $product->category->name }}</h4>
                                @if(isset($product->category->products_count))
                                <p class="text-muted mb-3">
                                    This category contains {{ $product->category->products_count }} products
                                </p>
                                @endif
                                <a href="{{ route('products.edit', $product) }}" class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i>Change Category
                                </a>
                            </div>
                            <div class="col-md-4 text-center">
                                @switch($product->category->name)
                                    @case('Electronics')<i class="fas fa-laptop fa-4x text-primary"></i>@break
                                    @case('Fashion')<i class="fas fa-tshirt fa-4x text-danger"></i>@break
                                    @case('Home & Garden')<i class="fas fa-home fa-4x text-success"></i>@break
                                    @case('Books')<i class="fas fa-book fa-4x text-warning"></i>@break
                                    @case('Sports')<i class="fas fa-futbol fa-4x text-info"></i>@break
                                    @case('Health & Beauty')<i class="fas fa-spa fa-4x text-purple"></i>@break
                                    @case('Toys')<i class="fas fa-gamepad fa-4x text-teal"></i>@break
                                    @case('Automotive')<i class="fas fa-car fa-4x text-orange"></i>@break
                                    @case('Test Empty Category')<i class="fas fa-question fa-4x text-secondary"></i>@break
                                    @default<i class="fas fa-tag fa-4x text-info"></i>
                                @endswitch
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Actions Card -->
        <div class="card shadow-lg mb-4 slide-in" style="animation-delay: 0.1s">
            <div class="card-header bg-dark text-white">
                <div class="d-flex align-items-center">
                    <i class="fas fa-cogs fa-lg me-3"></i>
                    <h4 class="mb-0">Product Actions</h4>
                </div>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    @if(!auth()->user()->isAdmin())
                        <!-- Edit Button -->
                        <a href="{{ route('products.edit', $product) }}" 
                           class="btn btn-warning btn-lg py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-edit fa-2x me-3"></i>
                                <div class="text-start">
                                    <h5 class="mb-1">Edit Product</h5>
                                    <small class="opacity-75">Update product details</small>
                                </div>
                            </div>
                        </a>
                    @endif
                    
                    <!-- Delete Button -->
                    <form action="{{ route('products.destroy', $product) }}" 
                          method="POST" 
                          class="delete-form"
                          data-product-name="{{ $product->name }}"
                          data-product-id="{{ $product->id }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-lg py-3 w-100">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-trash fa-2x me-3"></i>
                                <div class="text-start">
                                    <h5 class="mb-1">Delete Product</h5>
                                    <small class="opacity-75">Permanently remove</small>
                                </div>
                            </div>
                        </button>
                    </form>
                    
                    <!-- Back Button -->
                    <a href="{{ route('products.index') }}" 
                       class="btn btn-secondary btn-lg py-3">
                        <div class="d-flex align-items-center justify-content-center">
                            <i class="fas fa-arrow-left fa-2x me-3"></i>
                            <div class="text-start">
                                <h5 class="mb-1">Back to List</h5>
                                <small class="opacity-75">View all products</small>
                            </div>
                        </div>
                    </a>
                    
                    @if(!auth()->user()->isAdmin())
                        <!-- Add New Button -->
                        <a href="{{ route('products.create') }}" 
                           class="btn btn-primary btn-lg py-3">
                            <div class="d-flex align-items-center justify-content-center">
                                <i class="fas fa-plus-circle fa-2x me-3"></i>
                                <div class="text-start">
                                    <h5 class="mb-1">Add New Product</h5>
                                    <small class="opacity-75">Create another product</small>
                                </div>
                            </div>
                        </a>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Quick Stats -->
        <div class="card shadow-sm mb-4 slide-in" style="animation-delay: 0.3s">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-chart-bar me-2 text-primary"></i>Product Statistics
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <!-- Product ID -->
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center" style="min-width: 0;">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-hashtag text-primary"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-1 text-truncate">Product ID</h6>
                                    <small class="text-muted">Unique identifier</small>
                                </div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <span class="badge bg-primary fs-6 px-3 py-2 text-nowrap">
                                    #{{ $product->id }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Price -->
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center" style="min-width: 0;">
                                <div class="bg-success bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-dollar-sign text-success"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-1 text-truncate">Price</h6>
                                    <small class="text-muted">Retail price</small>
                                </div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <span class="badge bg-success fs-6 px-3 py-2 text-nowrap">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Suppliers Count -->
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center" style="min-width: 0;">
                                <div class="bg-warning bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-truck text-warning"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-1 text-truncate">Suppliers</h6>
                                    <small class="text-muted">Total suppliers</small>
                                </div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <span class="badge bg-warning text-dark fs-6 px-3 py-2 text-nowrap">
                                    {{ $suppliersCount }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Days Since Creation -->
                    @php
                        $daysSinceCreation = abs(round(now()->diffInDays($product->created_at)));
                        $ageText = $daysSinceCreation == 0 ? 'Today' : $daysSinceCreation . ' days';
                    @endphp
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center" style="min-width: 0;">
                                <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-calendar-day text-primary"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-1 text-truncate">Age</h6>
                                    <small class="text-muted">Days in system</small>
                                </div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <span class="badge bg-primary fs-6 px-3 py-2 text-nowrap">
                                    {{ $ageText }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Last Updated -->
                    <div class="list-group-item border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center" style="min-width: 0;">
                                <div class="bg-orange bg-opacity-10 rounded-circle p-2 me-3 flex-shrink-0">
                                    <i class="fas fa-history text-orange"></i>
                                </div>
                                <div class="text-truncate">
                                    <h6 class="mb-1 text-truncate">Last Updated</h6>
                                    <small class="text-muted">Days ago</small>
                                </div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                @php
                                    $daysSinceUpdate = abs(round(now()->diffInDays($product->updated_at)));
                                    $updateText = $daysSinceUpdate == 0 ? 'Today' : $daysSinceUpdate . ' days';
                                @endphp
                                <span class="badge bg-orange fs-6 px-3 py-2 text-nowrap">
                                    {{ $updateText }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Eager Loading Demo -->
        <div class="card shadow-sm slide-in" style="animation-delay: 0.4s">
            <div class="card-header bg-gradient-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-tachometer-alt me-2"></i>Performance Optimized
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-bolt fa-3x text-warning mb-3"></i>
                    <h5>Eager Loading Active</h5>
                </div>
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle me-2"></i>N+1 Problem Solved</h6>
                    <small class="mb-0 d-block">
                        Category and supplier data loaded efficiently:
                    </small>
                    <code class="d-block mt-2 p-2 bg-light rounded">
                        Product::with(['category', 'suppliers'])-&gt;find({{ $product->id }})
                    </code>
                </div>
                <div class="alert alert-info">
                    <h6><i class="fas fa-database me-2"></i>Query Count</h6>
                    <small class="mb-0">
                        Without eager loading: <strong>{{ $suppliersCount + 2 }} queries</strong><br>
                        With eager loading: <strong>1 query</strong>
                    </small>
                </div>
            </div>
        </div>
        
        <!-- Category Products -->
        @if($product->category && $product->category->products_count > 1)
        <div class="card shadow-sm mt-4 slide-in" style="animation-delay: 0.5s">
            <div class="card-header bg-light">
                <h5 class="mb-0">
                    <i class="fas fa-th-list me-2 text-info"></i>Other Products in Category
                </h5>
            </div>
            <div class="card-body">
                <small class="text-muted mb-3 d-block">
                    <i class="fas fa-info-circle me-1"></i>
                    Showing 3 random products from {{ $product->category->name }}
                </small>
                @php
                    $categoryProducts = $product->category->products()
                        ->where('id', '!=', $product->id)
                        ->inRandomOrder()
                        ->take(3)
                        ->get();
                @endphp
                @if($categoryProducts->count() > 0)
                    @foreach($categoryProducts as $relatedProduct)
                    <div class="border-start border-3 
                        @if($product->category->name == 'Electronics') border-primary
                        @elseif($product->category->name == 'Fashion') border-danger
                        @elseif($product->category->name == 'Home & Garden') border-success
                        @elseif($product->category->name == 'Books') border-warning
                        @elseif($product->category->name == 'Sports') border-info
                        @elseif($product->category->name == 'Health & Beauty') border-purple
                        @elseif($product->category->name == 'Toys') border-teal
                        @elseif($product->category->name == 'Automotive') border-orange
                        @elseif($product->category->name == 'Test Empty Category') border-secondary
                        @else border-secondary @endif
                        ps-3 py-2 mb-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-1">{{ $relatedProduct->name }}</h6>
                                <small class="text-muted">
                                    ${{ number_format($relatedProduct->price, 2) }}
                                </small>
                                <div>
                                    <small class="text-warning">
                                        <i class="fas fa-truck me-1"></i>
                                        {{ $relatedProduct->suppliers_count ?? 0 }} suppliers
                                    </small>
                                </div>
                            </div>
                            <a href="{{ route('products.show', $relatedProduct) }}" 
                               class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-info-circle fa-2x text-muted mb-3"></i>
                        <p class="text-muted mb-0">No other products in this category</p>
                    </div>
                @endif
                <div class="text-center mt-3">
                    <a href="{{ route('categories.products.show', ['category' => $product->category->id]) }}" 
                       class="btn btn-sm btn-outline-info">
                        <i class="fas fa-external-link-alt me-1"></i>View All
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add animation to all slide-in elements
        const slideInElements = document.querySelectorAll('.slide-in');
        slideInElements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Highlight current product in stats
        const statsCards = document.querySelectorAll('.card .card-body .row .col-6');
        statsCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });
        
        // Category icon animation
        const categoryIcon = document.querySelector('.category-icon-large');
        if (categoryIcon) {
            categoryIcon.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1) rotate(5deg)';
            });
            categoryIcon.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1) rotate(0deg)';
            });
        }
        
        // Performance optimization info
        console.log('Product Show Page - Eager Loading Active');
        console.log('Category loaded with product: ', {!! json_encode($product->category ? $product->category->name : null) !!});
    });

    document.addEventListener('DOMContentLoaded', function() { 
        // Initialize popovers with HTML enabled
        var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
        var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl, {
                html: true,
                trigger: 'click',
                placement: 'top',
                container: 'body',
                sanitize: false  // Allow HTML content
            });
        });
        
        // Close popovers when clicking outside
        document.addEventListener('click', function(e) {
            if (!e.target.closest('[data-bs-toggle="popover"]') && 
                !e.target.closest('.popover')) {
                popoverList.forEach(function(popover) {
                    popover.hide();
                });
            }
        });
    });
</script>
@endpush
@endsection