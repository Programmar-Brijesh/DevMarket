<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Command Center - {{ $siteName ?? 'DevMarket' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin/login.css') }}">
</head>
<body>

    <div class="container-fluid p-0 overflow-hidden">
        <div class="row g-0 min-vh-100">
            
            <!-- LEFT PANEL: ADMIN BRANDING (Hidden on Mobile) -->
            <div class="col-lg-5 col-xl-6 d-none d-lg-flex flex-column justify-content-between admin-brand-panel position-relative p-5">
                
                <!-- Techy Grid Background -->
                <div class="tech-grid"></div>
                <!-- Glowing Orbs -->
                <div class="glow-orb orb-1"></div>
                <div class="glow-orb orb-2"></div>

                <!-- Top: Logo -->
                <div class="position-relative z-index-1">
                    <div class="d-flex align-items-center gap-3 text-white">
                        <img src="{{ $loginLogo ?? \App\Models\Setting::logoUrl('login') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="38" class="img-fluid" style="max-height: 42px; width: auto; object-fit: contain;">
                        <span class="fs-4 fw-bold font-outfit tracking-wide">{{ strtoupper($siteName ?? 'DevMarket') }}</span>
                    </div>
                </div>

                <!-- Middle: Big Typography & Vibe -->
                <div class="position-relative z-index-1 mt-auto mb-auto pe-xl-5">
                    <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold mb-4 border border-light font-outfit shadow-sm">
                        <i class="bi bi-shield-lock-fill me-1"></i> RESTRICTED ACCESS
                    </span>
                    <h1 class="display-4 fw-bolder text-white font-outfit mb-3 lh-sm shadow-text">
                        System Command <br> <span class="text-primary-glow">Center</span>
                    </h1>
                    <p class="text-white-50 fs-5 font-jakarta pe-xl-5 mb-5">
                        Centralized administration portal. Monitor analytics, manage users, and control marketplace settings securely.
                    </p>

                    <!-- Glassmorphism Floating Stats Card -->
                    <div class="glass-card p-4 rounded-4 shadow-lg animate-float max-w-350">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="text-white-50 small fw-semibold text-uppercase tracking-wide">System Status</div>
                            <div class="badge bg-success-subtle text-success border border-success border-opacity-25"><span class="pulse-dot"></span> Online</div>
                        </div>
                        <div class="d-flex align-items-end gap-3">
                            <h2 class="text-white fw-bold mb-0 font-outfit">99.9%</h2>
                            <div class="text-white-50 small mb-1">Server Uptime</div>
                        </div>
                        <div class="progress mt-3" style="height: 4px; background: rgba(255,255,255,0.1);">
                            <div class="progress-bar bg-success" role="progressbar" style="width: 99.9%"></div>
                        </div>
                    </div>
                </div>

                <!-- Bottom: Footer -->
                <div class="position-relative z-index-1 text-white-50 small font-jakarta">
                    &copy; {{ date('Y') }} Marketplace Inc. All rights reserved.<br>
                    <i class="bi bi-shield-check text-success me-1"></i> End-to-end encrypted connection.
                </div>
            </div>

            <!-- RIGHT PANEL: LOGIN FORM -->
            <div class="col-lg-7 col-xl-6 d-flex flex-column justify-content-center align-items-center bg-white p-4 p-md-5 position-relative form-panel">
                
                <!-- Mobile Logo (Visible only on small screens) -->
                <div class="d-lg-none d-flex align-items-center gap-2 mb-5">
                    <img src="{{ $loginLogo ?? \App\Models\Setting::logoUrl('login') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="32" class="img-fluid" style="max-height: 34px; width: auto; object-fit: contain;">
                    <span class="fs-5 fw-bold font-outfit text-dark">{{ $siteName ?? 'DevMarket' }} ADMIN</span>
                </div>

                <div class="w-100 max-w-450 animate-fade-in">
                    
                    <div class="mb-5">
                        <h2 class="fw-bolder font-outfit text-dark mb-2">Administrator Login</h2>
                        <p class="text-muted font-jakarta">Please enter your secure credentials to proceed.</p>
                    </div>

                    @if(session('error'))
                        <div class="alert alert-danger border-0 rounded-3 mb-4 small" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success border-0 rounded-3 mb-4 small" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login') }}" id="adminLoginForm" novalidate class="font-jakarta">
                        @csrf

                        <!-- Email Input -->
                        <div class="mb-4 form-floating-custom">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase tracking-wide">Admin Email</label>
                            <div class="input-group admin-input-group @error('email') is-invalid-group @enderror">
                                <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="admin@marketplace.com" required autofocus>
                            </div>
                            @error('email')
                                <div class="invalid-feedback d-block mt-2 fw-medium"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password Input -->
                        <div class="mb-4 form-floating-custom">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="password" class="form-label fw-semibold text-secondary small text-uppercase tracking-wide mb-0">Secure Password</label>
                            </div>
                            <div class="input-group admin-input-group @error('password') is-invalid-group @enderror">
                                <span class="input-group-text"><i class="bi bi-key"></i></span>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••••••" required>
                                <span class="input-group-text cursor-pointer toggle-password" title="Toggle Password">
                                    <i class="bi bi-eye-slash"></i>
                                </span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block mt-2 fw-medium"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Options Row -->
                        <div class="d-flex justify-content-between align-items-center mb-5">
                            <div class="form-check custom-checkbox">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label text-muted fw-medium user-select-none" for="remember">
                                    Remember my session
                                </label>
                            </div>
                            <a href="#" class="text-primary text-decoration-none fw-semibold auth-link">Forgot Access?</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-100 py-3 rounded-3 fw-bold fs-6 shadow-lg btn-admin-login d-flex align-items-center justify-content-center gap-2">
                            <span>Authorize & Enter</span>
                            <i class="bi bi-fingerprint fs-5"></i>
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- Custom JavaScript -->
    <script src="{{ asset('js/admin/login.js') }}"></script>
</body>
</html>