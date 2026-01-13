{{-- resources/views/components/application-logo.blade.php --}}
@props(['class' => 'h-16 w-16'])

<div class="auth-logo-container">
    <!-- Main Logo -->
    <div class="auth-logo-card">
        <div class="auth-logo-icon">
            <i class="fas fa-boxes"></i>
        </div>
        <div class="auth-logo-text">
            <h1 class="auth-logo-title">Product System</h1>
            <p class="auth-logo-subtitle">Many-to-Many Relationships</p>
        </div>
    </div>
    
    <!-- Task Badge -->
    <div class="auth-task-badge">
        <span class="badge bg-warning text-dark">
            <i class="fas fa-shield-alt me-1"></i>Task 07: Authentication
        </span>
    </div>
</div>

<style>
    .auth-logo-container {
        text-align: center;
        margin-bottom: 2rem;
    }
    
    .auth-logo-card {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 15px;
        padding: 2rem;
        display: inline-block;
        color: white;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        margin-bottom: 1rem;
    }
    
    .auth-logo-icon {
        font-size: 3.5rem;
        margin-bottom: 1rem;
    }
    
    .auth-logo-title {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .auth-logo-subtitle {
        opacity: 0.9;
        margin-bottom: 0;
        font-size: 0.9rem;
    }
    
    .auth-task-badge {
        font-size: 0.9rem;
    }
</style>