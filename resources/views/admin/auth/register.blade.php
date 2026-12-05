<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Become a Seller – {{ $siteName ?? 'DevMarket' }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #070b14; min-height: 100vh; }
        .auth-bg {
            background: radial-gradient(ellipse at 20% 50%, rgba(99,102,241,0.15) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 20%, rgba(139,92,246,0.12) 0%, transparent 50%),
                        #070b14;
        }
        .glass-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
        }
        .form-control, .form-select {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: rgba(99,102,241,0.6);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.15);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255,255,255,0.3); }
        .input-group-text {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.5);
        }
        .btn-primary-grad {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.3px;
            padding: 0.8rem;
            transition: all 0.25s;
            box-shadow: 0 4px 20px rgba(99,102,241,0.35);
        }
        .btn-primary-grad:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 30px rgba(99,102,241,0.5);
        }
        .step-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.4);
            margin-bottom: 1.5rem;
        }
        .step-indicator .step {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 26px; height: 26px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 0.72rem;
        }
        .step-indicator .step.active { background: #6366f1; color: #fff; }
        .step-indicator .step.done { background: #22c55e; color: #fff; }
        .step-indicator .step.idle { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.4); }
        .step-indicator .sep { flex: 1; height: 1px; background: rgba(255,255,255,0.1); }
        .perk-item { display: flex; align-items: flex-start; gap: 0.75rem; padding: 0.75rem 0; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .perk-item:last-child { border-bottom: none; }
        .perk-icon { width: 36px; height: 36px; border-radius: 10px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .is-invalid ~ .input-group-text { border-color: var(--bs-danger); }
        label.form-label { color: rgba(255,255,255,0.7); font-size: 0.85rem; font-weight: 500; }
    </style>
</head>
<body class="auth-bg d-flex align-items-center py-5">
<div class="container">
    <div class="row justify-content-center align-items-stretch g-4">

        {{-- LEFT: Perks --}}
        <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-center pe-5">
            <div class="mb-4">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-2 mb-5">
                    <img src="{{ $siteLogo ?? \App\Models\Setting::logoUrl('main') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="38" class="img-fluid" style="max-height: 40px; width: auto; object-fit: contain;">
                    <span class="fw-bold text-white fs-5">{{ $siteName ?? 'DevMarket' }}</span>
                </a>
                <h1 class="display-6 fw-bold text-white lh-sm mb-2">Start selling your<br><span style="background: linear-gradient(135deg,#818cf8,#c084fc); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">digital projects</span></h1>
                <p class="text-secondary fs-6">Join our creator marketplace and earn from your code, scripts, and digital assets.</p>
            </div>

            <div class="mt-2">
                <div class="perk-item">
                    <div class="perk-icon" style="background: rgba(99,102,241,0.15);">
                        <i class="bi bi-shield-check text-primary"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-white small">Verified Seller Badge</div>
                        <div class="text-secondary" style="font-size:0.78rem;">After SuperAdmin approval, you get a verified badge building trust with buyers.</div>
                    </div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon" style="background: rgba(34,197,94,0.12);">
                        <i class="bi bi-wallet2 text-success"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-white small">Instant Earnings</div>
                        <div class="text-secondary" style="font-size:0.78rem;">Earn money every time a buyer purchases your project.</div>
                    </div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon" style="background: rgba(251,146,60,0.12);">
                        <i class="bi bi-bar-chart-line text-warning"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-white small">Sales Analytics</div>
                        <div class="text-secondary" style="font-size:0.78rem;">Track downloads, revenue, and order history in real time.</div>
                    </div>
                </div>
                <div class="perk-item">
                    <div class="perk-icon" style="background: rgba(56,189,248,0.12);">
                        <i class="bi bi-people text-info"></i>
                    </div>
                    <div>
                        <div class="fw-semibold text-white small">Built-In Audience</div>
                        <div class="text-secondary" style="font-size:0.78rem;">Reach thousands of developers browsing the marketplace daily.</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Register Form --}}
        <div class="col-lg-7 col-xl-6">
            <div class="glass-card p-5">
                <div class="step-indicator">
                    <div class="step active">1</div>
                    <div class="sep"></div>
                    <span>Create Account</span>
                    <div class="sep"></div>
                    <div class="step idle">2</div>
                    <div class="sep"></div>
                    <span style="opacity:0.4">Verify Email</span>
                    <div class="sep"></div>
                    <div class="step idle">3</div>
                    <div class="sep"></div>
                    <span style="opacity:0.4">Get Approved</span>
                </div>

                <h2 class="h4 fw-bold text-white mb-1">Create your seller account</h2>
                <p class="text-secondary small mb-4">Already have an account? <a href="{{ route('admin.login') }}" class="text-primary text-decoration-none fw-semibold">Sign in</a></p>

                {{-- Errors --}}
                @if($errors->any())
                <div class="alert alert-danger rounded-3 small py-2 mb-3">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    {{ $errors->first() }}
                </div>
                @endif

                <form method="POST" action="{{ route('admin.register.submit') }}" novalidate>
                    @csrf

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label class="form-label" for="reg_name">Full Name</label>
                            <input type="text" id="reg_name" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="e.g. Rahul Kumar" required autofocus>
                            @error('name')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="reg_username">Username</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-at"></i></span>
                                <input type="text" id="reg_username" name="username" value="{{ old('username') }}"
                                       class="form-control @error('username') is-invalid @enderror"
                                       placeholder="rahulcodes" required>
                                @error('username')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label" for="reg_email">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="reg_email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       placeholder="you@example.com" required>
                                @error('email')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="reg_password">Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="reg_password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Min 8 chars, mixed case, number" required>
                                @error('password')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label" for="reg_password_confirmation">Confirm Password</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="reg_password_confirmation" name="password_confirmation"
                                       class="form-control"
                                       placeholder="Repeat password" required>
                            </div>
                        </div>
                    </div>

                    <p class="text-secondary mt-3 mb-3" style="font-size:0.78rem;">
                        <i class="bi bi-info-circle me-1"></i>
                        After registering you'll verify your email. A SuperAdmin will then review and approve your account before you can start selling.
                    </p>

                    <button type="submit" class="btn btn-primary-grad text-white w-100 mt-1">
                        <i class="bi bi-rocket-takeoff me-2"></i> Create Seller Account
                    </button>
                </form>

                <p class="text-center text-secondary mt-4 mb-0" style="font-size:0.78rem;">
                    By registering you agree to our
                    <a href="#" class="text-primary text-decoration-none">Terms of Service</a> &amp;
                    <a href="#" class="text-primary text-decoration-none">Privacy Policy</a>.
                </p>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>