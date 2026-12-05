@extends('layouts.app')

@section('title', 'Create Account | ' . ($siteName ?? 'DevMarket'))

@push('styles')
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="auth-wrapper d-flex min-vh-100">
    
    <!-- Left Column: Form -->
    <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center bg-main auth-form-col p-4 overflow-y-auto py-5">
        <div class="auth-form-container w-100 fade-in">
            
            <!-- Logo -->
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-4" aria-label="{{ $siteName ?? 'DevMarket' }} Home">
                <img src="{{ $loginLogo ?? \App\Models\Setting::logoUrl('login') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="38" class="img-fluid" style="max-height: 42px; width: auto; object-fit: contain;">
                <span class="fs-4 fw-bold text-primary-dark">{{ $siteName ?? 'DevMarket' }}</span>
            </a>

            <!-- Heading -->
            <h1 class="fw-bold text-primary-dark mb-2">Create Account</h1>
            <p class="text-secondary mb-4">Join 54,000+ developers building the future.</p>

            @if (session('status'))
                <div class="alert alert-success d-flex align-items-center mb-4 rounded-3 border-0 bg-success bg-opacity-10 text-success" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-center mb-4 rounded-3 border-0 bg-danger bg-opacity-10 text-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info d-flex align-items-center mb-4 rounded-3 border-0 bg-info bg-opacity-10 text-info" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i>
                    <div>{{ session('info') }}</div>
                </div>
            @endif

            <!-- Social Registration -->
            <a href="{{ route('social.login', 'google') }}" class="btn btn-outline-secondary btn-lg w-100 d-flex justify-content-center align-items-center gap-2 bg-main text-primary-dark shadow-sm hover-elevation mb-4">
                <i class="bi bi-google text-danger"></i>
                <span class="fw-semibold fs-6">Sign up with Google</span>
            </a>

            <div class="d-flex align-items-center mb-4 opacity-50">
                <hr class="flex-grow-1 border-secondary">
                <span class="mx-3 text-secondary small fw-semibold text-uppercase">Or register with email</span>
                <hr class="flex-grow-1 border-secondary">
            </div>

            <!-- Registration Form -->
            <form method="POST" action="{{ route('register') }}" class="auth-form" id="registerForm">
                @csrf

                <div class="row g-3 mb-3">
                    <!-- Full Name -->
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold text-primary-dark small">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control bg-subtle border-color @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="John Doe" required autocomplete="name" autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <!-- Username (Optional) -->
                    <div class="col-md-6">
                        <label for="username" class="form-label fw-semibold text-primary-dark small">Username <span class="text-secondary fw-normal">(Optional)</span></label>
                        <div class="input-group has-validation">
                            <span class="input-group-text bg-subtle border-color text-secondary border-end-0">@</span>
                            <input type="text" id="username" name="username" class="form-control bg-subtle border-start-0 ps-0 @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="johndoe">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Email Input -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold text-primary-dark small">Email Address <span class="text-danger">*</span></label>
                    <input type="email" id="email" name="email" class="form-control bg-subtle border-color @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@developer.com" required autocomplete="email">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold text-primary-dark small">Password <span class="text-danger">*</span></label>
                    <div class="input-group has-validation position-relative">
                        <input type="password" id="password" name="password" class="form-control bg-subtle border-color border-end-0 @error('password') is-invalid @enderror" placeholder="Create a strong password" required autocomplete="new-password">
                        <button class="btn btn-outline-secondary border-start-0 bg-subtle border-color text-secondary toggle-password" type="button" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Password Strength Meter -->
                    <div class="password-meter mt-2 d-none" id="passwordMeterContainer">
                        <div class="d-flex gap-1 mb-1" style="height: 4px;">
                            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 meter-bar" id="meter1"></div>
                            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 meter-bar" id="meter2"></div>
                            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 meter-bar" id="meter3"></div>
                            <div class="flex-fill rounded-pill bg-secondary bg-opacity-25 meter-bar" id="meter4"></div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <small class="text-secondary fw-semibold" id="passwordMeterText">Too weak</small>
                        </div>
                        <!-- Requirement List -->
                        <ul class="list-unstyled d-flex flex-wrap gap-3 small mt-2 mb-0" id="passwordReqs">
                            <li class="req-item text-secondary" data-req="length"><i class="bi bi-circle me-1"></i>8+ Chars</li>
                            <li class="req-item text-secondary" data-req="upper"><i class="bi bi-circle me-1"></i>Uppercase</li>
                            <li class="req-item text-secondary" data-req="number"><i class="bi bi-circle me-1"></i>Number</li>
                            <li class="req-item text-secondary" data-req="special"><i class="bi bi-circle me-1"></i>Special Char</li>
                        </ul>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold text-primary-dark small">Confirm Password <span class="text-danger">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control bg-subtle border-color" placeholder="Confirm your password" required autocomplete="new-password">
                </div>

                <!-- Terms -->
                <div class="form-check mb-4">
                    <input class="form-check-input shadow-none mt-1" type="checkbox" name="terms" id="terms" required>
                    <label class="form-check-label text-secondary small" for="terms">
                        I agree to the <a href="#" class="text-primary text-decoration-none fw-semibold">Terms of Service</a> and <a href="#" class="text-primary text-decoration-none fw-semibold">Privacy Policy</a>.
                    </label>
                    @error('terms')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold d-flex justify-content-center align-items-center gap-2 btn-submit shadow-sm">
                    <span class="btn-text">Create Account</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <p class="text-center text-secondary mt-4 mb-0">
                Already have an account? 
                <a href="{{ route('login') }}" class="fw-bold text-primary text-decoration-none">Log In</a>
            </p>
        </div>
    </div>

    <!-- Right Column: Promotional Panel -->
    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center auth-promo-col position-relative overflow-hidden bg-primary">
        <!-- Reusing the promo background layout -->
        <div class="promo-blob top-0 start-0 translate-middle"></div>
        <div class="promo-blob bottom-0 end-0"></div>

        <div class="promo-content position-relative z-1 text-white p-5 w-100 max-w-600 text-center">
            <img src="{{ asset('images/illustrations/auth-illustration.svg') }}" alt="Developer Workspace" class="img-fluid mb-5 opacity-75" style="max-height: 250px;" onerror="this.style.display='none'">
            
            <h2 class="display-5 fw-bold mb-3">Join the Developer Marketplace</h2>
            <p class="lead text-white-50 mb-5">Gain access to thousands of premium repositories, boilerplates, and UI kits ready to deploy.</p>

            <div class="d-flex justify-content-center gap-4 pt-4 border-top border-light border-opacity-25 opacity-75">
                <i class="bi bi-shield-check fs-2" title="Secure Platform"></i>
                <i class="bi bi-code-square fs-2" title="Verified Code"></i>
                <i class="bi bi-headset fs-2" title="Premium Support"></i>
                <i class="bi bi-cloud-arrow-down fs-2" title="Instant Downloads"></i>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush