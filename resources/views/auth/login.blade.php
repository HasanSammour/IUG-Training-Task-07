
<x-guest-layout>
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header">
                    <div class="auth-logo">
                        <i class="fas fa-database"></i>
                    </div>
                    <h1 class="auth-title">Product System</h1>
                    <p class="auth-subtitle">Task 07: Authentication</p>
                </div>
                
                <div class="auth-body">
                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert alert-success auth-alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <!-- Email Address -->
                        <div class="auth-form-group">
                            <label for="email" class="auth-label">
                                <i class="fas fa-envelope me-2 text-primary"></i>Email Address
                            </label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   class="auth-input @error('email') is-invalid @enderror" 
                                   value="{{ old('email') }}" 
                                   required 
                                   autofocus 
                                   autocomplete="email">
                            <x-input-error :messages="$errors->get('email')" />
                        </div>

                        <!-- Password -->
                        <div class="auth-form-group">
                            <label for="password" class="auth-label">
                                <i class="fas fa-lock me-2 text-primary"></i>Password
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       id="password" 
                                       name="password" 
                                       class="auth-input @error('password') is-invalid @enderror" 
                                       required 
                                       autocomplete="current-password">
                                <button type="button" class="password-toggle">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" />
                        </div>

                        <!-- Remember Me -->
                        <div class="auth-form-group">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember_me" name="remember">
                                <label class="form-check-label" for="remember_me">Remember Me</label>
                            </div>
                        </div>

                        <div class="auth-form-group">
                            <button type="submit" class="auth-button">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </div>

                        <div class="text-center mt-4">
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="auth-link">
                                    <i class="fas fa-key me-1"></i>Forgot your password?
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
                
                <div class="auth-footer">
                    <p class="mb-0">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="auth-link fw-bold">Register now</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>