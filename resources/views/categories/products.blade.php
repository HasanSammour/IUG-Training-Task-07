@extends('layouts.app')

@section('title', 'Category Products - Deprecated')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('products.index') }}"><i class="fas fa-boxes"></i> Products</a></li>
    <li class="breadcrumb-item active"><i class="fas fa-exclamation-triangle text-warning"></i> Feature Deprecated</li>
@endsection

@section('content')
<div class="row justify-content-center fade-in">
    <div class="col-md-8">
        <div class="card shadow-lg border-warning">
            <div class="card-header bg-warning text-dark">
                <div class="d-flex align-items-center">
                    <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                    <div>
                        <h3 class="mb-0">Feature Deprecated</h3>
                        <small>Task 07: Authentication & Authorization Update</small>
                    </div>
                </div>
            </div>
            
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <i class="fas fa-ban fa-5x text-warning mb-4"></i>
                    <h2 class="mb-3">Category Products View Removed</h2>
                    
                    <div class="alert alert-info mx-auto" style="max-width: 600px;">
                        <h5><i class="fas fa-info-circle me-2"></i>Why This Changed?</h5>
                        <p class="mb-0">
                            With Task 07 implementation, each user now manages their own products. 
                            Category-based filtering across all users' products is no longer applicable 
                            in the new authentication system.
                        </p>
                    </div>
                    
                    <div class="row mt-5">
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 bg-light">
                                <div class="card-body">
                                    <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                                    <h5>New System</h5>
                                    <p>Each user has private product management</p>
                                    <ul class="text-start">
                                        <li>Products are user-specific</li>
                                        <li>No cross-user visibility</li>
                                        <li>Enhanced privacy & security</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <div class="card h-100 border-0 bg-light">
                                <div class="card-body">
                                    <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                                    <h5>What To Do Instead</h5>
                                    <p>Use these alternatives:</p>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('products.index') }}" class="btn btn-primary">
                                            <i class="fas fa-boxes me-2"></i>View My Products
                                        </a>
                                        <a href="{{ route('dashboard') }}" class="btn btn-success">
                                            <i class="fas fa-tachometer-alt me-2"></i>Go to Dashboard
                                        </a>
                                        @if(!auth()->user()->isAdmin())
                                            <a href="{{ route('products.create') }}" class="btn btn-warning">
                                                <i class="fas fa-plus me-2"></i>Add New Product
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert alert-warning mt-4 mx-auto" style="max-width: 800px;">
                        <h6><i class="fas fa-lightbulb me-2"></i>Technical Details</h6>
                        <small>
                            In Task 07, we added <code>user_id</code> to products table and implemented 
                            <code>ProductPolicy</code> for authorization. Products are now filtered by 
                            <code>where('user_id', auth()->id())</code> making category-wide views obsolete.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .deprecated-card {
        border-width: 3px;
        border-style: dashed;
    }
    
    .feature-removed {
        background: linear-gradient(135deg, #fff9e6 0%, #fff3cd 100%);
    }
</style>
@endpush
@endsection