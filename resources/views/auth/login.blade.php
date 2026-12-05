@extends('layouts.app')

@section('title', 'Log In | ' . ($siteName ?? 'DevMarket'))

@push('styles')
    <link href="{{ asset('css/auth.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="auth-wrapper d-flex min-vh-100">
    
    <!-- Left Column: Form -->
    <div class="col-12 col-lg-6 d-flex align-items-center justify-content-center bg-main auth-form-col p-4">
        <div class="auth-form-container w-100 fade-in">
            
            <!-- Logo -->
            <a href="{{ url('/') }}" class="d-flex align-items-center gap-2 text-decoration-none mb-5" aria-label="{{ $siteName ?? 'DevMarket' }} Home">
                <img src="{{ $loginLogo ?? \App\Models\Setting::logoUrl('login') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="38" class="img-fluid" style="max-height: 42px; width: auto; object-fit: contain;">
                <span class="fs-4 fw-bold text-primary-dark">{{ $siteName ?? 'DevMarket' }}</span>
            </a>

            <!-- Heading -->
            <h1 class="fw-bold text-primary-dark mb-2">Welcome Back</h1>
            <p class="text-secondary mb-4">Log in to access your purchased projects and downloads.</p>

            <!-- Alerts (Session/Success/Error/Info) -->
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

            <!-- Login Form -->
            <form method="POST" action="{{ route('login') }}" class="auth-form" id="loginForm">
                @csrf

                <!-- Email Input -->
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold text-primary-dark">Email Address</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text bg-subtle border-end-0 text-secondary">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email" id="email" name="email" class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="name@developer.com" required autocomplete="email" autofocus>
                        @error('email')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Password Input -->
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label for="password" class="form-label fw-semibold text-primary-dark mb-0">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-primary small fw-semibold text-decoration-none">Forgot Password?</a>
                        @endif
                    </div>
                    <div class="input-group has-validation position-relative">
                        <span class="input-group-text bg-subtle border-end-0 text-secondary">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password" id="password" name="password" class="form-control border-start-0 border-end-0 ps-0 @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                        <button class="btn btn-outline-secondary border-start-0 bg-subtle text-secondary toggle-password" type="button" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback fw-medium">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-4 d-flex align-items-center">
                    <input class="form-check-input mt-0 shadow-none" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label ms-2 text-secondary small" for="remember">
                        Keep me logged in for 30 days
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold d-flex justify-content-center align-items-center gap-2 btn-submit shadow-sm">
                    <span class="btn-text">Log In to Account</span>
                    <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                </button>
            </form>

            <!-- Divider -->
            <div class="d-flex align-items-center my-4 opacity-50">
                <hr class="flex-grow-1 border-secondary">
                <span class="mx-3 text-secondary small fw-semibold text-uppercase">Or</span>
                <hr class="flex-grow-1 border-secondary">
            </div>

            <!-- Social Login -->
            <a href="{{ route('social.login', 'google') }}" class="btn btn-outline-secondary btn-lg w-100 d-flex justify-content-center align-items-center gap-2 bg-main text-primary-dark shadow-sm hover-elevation">
                <i class="bi bi-google text-danger"></i>
                <span class="fw-semibold fs-6">Continue with Google</span>
            </a>

            <!-- Register Link -->
            <p class="text-center text-secondary mt-5 mb-0">
                Don't have an account? 
                <a href="{{ route('register') }}" class="fw-bold text-primary text-decoration-none">Create Account</a>
            </p>
        </div>
    </div>

    <!-- Right Column: Promotional Panel -->
    <div class="col-lg-6 d-none d-lg-flex align-items-center justify-content-center auth-promo-col position-relative overflow-hidden">
        <!-- Abstract Background Elements -->
        <div class="promo-blob top-0 start-0 translate-middle"></div>
        <div class="promo-blob bottom-0 end-0"></div>

        <div class="promo-content position-relative z-1 text-white p-5 w-100 max-w-600">
            <div class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2 mb-4 border border-light border-opacity-25 backdrop-blur">
                <i class="bi bi-shield-check me-1"></i> SSL Encrypted & Secure
            </div>
            
            <h2 class="display-5 fw-bold mb-4">Build faster with premium digital assets.</h2>
            
            <ul class="list-unstyled d-flex flex-column gap-3 mb-5 fs-5">
                <li class="d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-info"></i> Production-ready source code</li>
                <li class="d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-info"></i> Instant downloads after purchase</li>
                <li class="d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-info"></i> Lifetime access & free updates</li>
                <li class="d-flex align-items-center gap-3"><i class="bi bi-check-circle-fill text-info"></i> Premium developer support</li>
            </ul>

            <div class="row g-4 pt-4 border-top border-light border-opacity-25">
                <div class="col-6">
                    <div class="fs-2 fw-bold">54k+</div>
                    <div class="text-white-50 small text-uppercase letter-spacing-1">Happy Developers</div>
                </div>
                <div class="col-6">
                    <div class="fs-2 fw-bold">12k+</div>
                    <div class="text-white-50 small text-uppercase letter-spacing-1">Premium Projects</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auth.js') }}"></script>
@endpush