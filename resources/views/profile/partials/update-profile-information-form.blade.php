<section>
    <header>
        <h3 class="text-primary mb-3">
            <i class="fas fa-user-circle me-2"></i>Profile Information
        </h3>
        <p class="text-muted">
            Update your account's profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label fw-bold">
                <i class="fas fa-user me-1"></i>Name
            </label>
            <input type="text" 
                   class="form-control @error('name', 'updateProfileInformation') is-invalid @enderror" 
                   id="name" 
                   name="name" 
                   value="{{ old('name', $user->name) }}" 
                   required 
                   autofocus 
                   autocomplete="name">
            @error('name', 'updateProfileInformation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label for="email" class="form-label fw-bold">
                <i class="fas fa-envelope me-1"></i>Email
            </label>
            <input type="email" 
                   class="form-control @error('email', 'updateProfileInformation') is-invalid @enderror" 
                   id="email" 
                   name="email" 
                   value="{{ old('email', $user->email) }}" 
                   required 
                   autocomplete="email">
            @error('email', 'updateProfileInformation')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3">
                    <p class="text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Your email address is unverified.
                    </p>
                    <button form="send-verification" class="btn btn-sm btn-outline-warning">
                        <i class="fas fa-paper-plane me-1"></i>Click here to re-send the verification email.
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="text-success mt-2">
                            <i class="fas fa-check-circle me-1"></i>
                            A new verification link has been sent to your email address.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center justify-content-between">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i>Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-success mb-0">
                    <i class="fas fa-check-circle me-1"></i>Profile updated successfully.
                </p>
            @endif
        </div>
    </form>
</section>