<section>
    <header>
        <h3 class="text-warning mb-3">
            <i class="fas fa-key me-2"></i>Update Password
        </h3>
        <p class="text-muted">
            Ensure your account is using a long, random password to stay secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <!-- Current Password -->
        <div class="mb-3">
            <label for="current_password" class="form-label fw-bold">
                <i class="fas fa-lock me-1"></i>Current Password
            </label>
            <input type="password" 
                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                   id="current_password" 
                   name="current_password" 
                   autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- New Password -->
        <div class="mb-3">
            <label for="password" class="form-label fw-bold">
                <i class="fas fa-lock me-1"></i>New Password
            </label>
            <input type="password" 
                   class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-bold">
                <i class="fas fa-lock me-1"></i>Confirm Password
            </label>
            <input type="password" 
                   class="form-control" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   autocomplete="new-password">
        </div>

        <div class="d-flex align-items-center justify-content-between">
            <button type="submit" class="btn btn-warning">
                <i class="fas fa-key me-1"></i>Update Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-success mb-0">
                    <i class="fas fa-check-circle me-1"></i>Password updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>