<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Approval – {{ $siteName ?? 'DevMarket' }} Seller</title>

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
            background: radial-gradient(ellipse at 50% 20%, rgba(250,204,21,0.07) 0%, transparent 50%),
                        radial-gradient(ellipse at 80% 80%, rgba(99,102,241,0.08) 0%, transparent 50%), #070b14;
        }
        .glass-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
        }
        .pending-icon-wrap {
            width: 90px; height: 90px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(250,204,21,0.15), rgba(251,146,60,0.15));
            border: 2px solid rgba(250,204,21,0.3);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
            animation: float 3s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .timeline-step { display: flex; align-items: flex-start; gap: 1rem; padding: 0.75rem 0; }
        .timeline-dot {
            width: 32px; height: 32px; border-radius: 50%; flex-shrink: 0;
            display: flex; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: 700;
        }
        .timeline-dot.done { background: rgba(34,197,94,0.2); color: #22c55e; border: 1px solid rgba(34,197,94,0.3); }
        .timeline-dot.active { background: rgba(250,204,21,0.2); color: #facc15; border: 1px solid rgba(250,204,21,0.3); }
        .timeline-dot.idle { background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.3); border: 1px solid rgba(255,255,255,0.1); }
    </style>
</head>
<body class="auth-bg d-flex align-items-center justify-content-center py-5">
<div class="container" style="max-width: 520px;">
    <div class="glass-card p-5 text-center">
        <div class="pending-icon-wrap">
            <i class="bi bi-hourglass-split fs-2 text-warning"></i>
        </div>

        <h1 class="h4 fw-bold text-white mb-2">Awaiting SuperAdmin Approval</h1>
        <p class="text-secondary mb-4">
            Hi <strong class="text-white">{{ $admin->name }}</strong>! Your email is verified.
            Our team will review your seller application and approve it shortly.
        </p>

        @if(session('success'))
        <div class="alert alert-success rounded-3 small py-2 mb-3 text-start">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
        </div>
        @endif

        {{-- Progress Timeline --}}
        <div class="text-start mb-4 px-2">
            <div class="timeline-step">
                <div class="timeline-dot done"><i class="bi bi-check"></i></div>
                <div>
                    <div class="fw-semibold text-white small">Account Created</div>
                    <div class="text-secondary" style="font-size:0.75rem;">Your seller account has been created successfully.</div>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-dot done"><i class="bi bi-check"></i></div>
                <div>
                    <div class="fw-semibold text-white small">Email Verified</div>
                    <div class="text-secondary" style="font-size:0.75rem;">Your email address has been confirmed.</div>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-dot active"><i class="bi bi-hourglass-split" style="font-size:0.7rem;"></i></div>
                <div>
                    <div class="fw-semibold text-warning small">SuperAdmin Review</div>
                    <div class="text-secondary" style="font-size:0.75rem;">Your application is being reviewed. You'll receive an email when approved.</div>
                </div>
            </div>
            <div class="timeline-step">
                <div class="timeline-dot idle">4</div>
                <div>
                    <div class="fw-semibold text-secondary small">Start Selling</div>
                    <div class="text-secondary" style="font-size:0.75rem;">Once approved, access your Seller Studio to upload projects.</div>
                </div>
            </div>
        </div>

        <div class="border rounded-3 p-3 text-start mb-4" style="border-color: rgba(250,204,21,0.15) !important; background: rgba(250,204,21,0.05);">
            <div class="d-flex align-items-center gap-2 mb-1">
                <i class="bi bi-clock text-warning"></i>
                <span class="text-white fw-semibold small">Typical approval time: 1–24 hours</span>
            </div>
            <p class="text-secondary mb-0" style="font-size:0.75rem;">
                You'll receive an email notification at <strong class="text-white">{{ $admin->email }}</strong> once your account is approved or if more information is needed.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">
                <i class="bi bi-box-arrow-left me-2"></i> Sign Out
            </button>
        </form>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
