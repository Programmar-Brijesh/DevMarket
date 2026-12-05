<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Your Email – {{ $siteName ?? 'DevMarket' }} Seller</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { font-family: 'Inter', sans-serif; background: #070b14; min-height: 100vh; }
        .auth-bg {
            background: radial-gradient(ellipse at 30% 40%, rgba(99,102,241,0.12) 0%, transparent 50%),
                        radial-gradient(ellipse at 70% 70%, rgba(139,92,246,0.1) 0%, transparent 50%), #070b14;
        }
        .glass-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
        }
        .email-icon-wrap {
            width: 90px; height: 90px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(99,102,241,0.2), rgba(139,92,246,0.2));
            border: 2px solid rgba(99,102,241,0.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            animation: pulse-ring 2s infinite;
        }
        @keyframes pulse-ring {
            0%, 100% { box-shadow: 0 0 0 0 rgba(99,102,241,0.3); }
            50% { box-shadow: 0 0 0 12px rgba(99,102,241,0); }
        }
        .btn-primary-grad {
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none; border-radius: 10px; font-weight: 600;
            transition: all 0.25s; box-shadow: 0 4px 20px rgba(99,102,241,0.35);
        }
        .btn-primary-grad:hover { transform: translateY(-1px); box-shadow: 0 8px 30px rgba(99,102,241,0.5); }
        .step-indicator {
            display: flex; align-items: center; gap: 0.5rem;
            font-size: 0.78rem; color: rgba(255,255,255,0.4); margin-bottom: 1.5rem;
        }
        .step { display:flex; align-items:center; justify-content:center; width:26px; height:26px; border-radius:50%; font-weight:700; font-size:0.72rem; }
        .step.done { background: #22c55e; color: #fff; }
        .step.active { background: #6366f1; color: #fff; }
        .step.idle { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.4); }
        .sep { flex: 1; height: 1px; background: rgba(255,255,255,0.1); }
    </style>
</head>
<body class="auth-bg d-flex align-items-center justify-content-center py-5">
<div class="container" style="max-width: 500px;">
    <div class="glass-card p-5 text-center">
        <div class="step-indicator mb-4">
            <div class="step done"><i class="bi bi-check" style="font-size:0.8rem;"></i></div>
            <div class="sep"></div>
            <div class="step active">2</div>
            <div class="sep"></div>
            <span style="opacity:0.5">Verify Email</span>
            <div class="sep"></div>
            <div class="step idle">3</div>
            <div class="sep"></div>
            <span style="opacity:0.3">Get Approved</span>
        </div>

        <div class="email-icon-wrap">
            <i class="bi bi-envelope-open-heart-fill fs-2" style="color: #818cf8;"></i>
        </div>

        <h1 class="h4 fw-bold text-white mb-2">Check your inbox</h1>
        <p class="text-secondary mb-1">
            We sent a verification link to:
        </p>
        <p class="fw-bold text-white mb-4">{{ auth('admin')->user()->email ?? '' }}</p>

        @if(session('success'))
        <div class="alert alert-success rounded-3 small py-2 mb-3">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
        @endif

        <p class="text-secondary small mb-4">
            Click the verification link in the email to proceed.
            If you don't see it, check your spam folder.
        </p>

        <form method="POST" action="{{ route('admin.verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary-grad text-white w-100 mb-3">
                <i class="bi bi-arrow-clockwise me-2"></i> Resend Verification Email
            </button>
        </form>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary btn-sm w-100">
                <i class="bi bi-box-arrow-left me-2"></i> Back to Login
            </button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
