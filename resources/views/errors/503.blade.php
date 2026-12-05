<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance Mode | {{ \App\Models\Setting::siteName() }}</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ \App\Models\Setting::faviconUrl() }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #070b14;
            color: #f8fafc;
            min-height: 100vh;
        }
        .maint-bg {
            background: radial-gradient(ellipse at 50% 30%, rgba(245, 158, 11, 0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at 80% 80%, rgba(99, 102, 241, 0.12) 0%, transparent 60%),
                        #070b14;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(24px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
        }
        .gear-spin {
            animation: spin 12s linear infinite;
        }
        @keyframes spin {
            100% { transform: rotate(360deg); }
        }
        .pulse-anim {
            animation: pulse 2.5s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 0.9; transform: scale(1); }
            50% { opacity: 1; transform: scale(1.03); }
        }
    </style>
</head>
<body class="maint-bg d-flex align-items-center justify-content-center py-5">
<div class="container" style="max-width: 620px;">
    <div class="glass-card p-4 p-sm-5 text-center shadow-lg position-relative overflow-hidden">
        {{-- Status Badge --}}
        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 small fw-bold mb-4">
            <span class="spinner-grow spinner-grow-sm text-warning" role="status"></span>
            Scheduled Maintenance Active
        </div>

        {{-- Icon Graphic --}}
        <div class="position-relative d-inline-block mb-4">
            <div class="d-flex align-items-center justify-content-center rounded-circle bg-warning bg-opacity-10 text-warning pulse-anim"
                 style="width: 100px; height: 100px; border: 2px solid rgba(245, 158, 11, 0.3);">
                <i class="bi bi-tools fs-1"></i>
            </div>
            <div class="position-absolute top-0 end-0 translate-middle text-info">
                <i class="bi bi-gear-fill fs-4 gear-spin d-block"></i>
            </div>
        </div>

        {{-- Headings --}}
        <h1 class="h3 fw-bold text-white mb-3">System Maintenance Underway</h1>
        <p class="text-secondary fs-6 lh-base mb-4">
            <strong>{{ \App\Models\Setting::siteName() }}</strong> is currently undergoing scheduled platform upgrades and database maintenance. We will be back online shortly!
        </p>

        {{-- Information Notice Box --}}
        <div class="bg-dark bg-opacity-60 border border-secondary border-opacity-50 rounded-3 p-3 mb-4 text-start">
            <div class="d-flex align-items-center gap-2 mb-2">
                <i class="bi bi-shield-check text-success fs-5"></i>
                <span class="fw-bold text-white small">Your Data & Purchases Are Secure</span>
            </div>
            <p class="text-secondary small mb-0" style="font-size: 0.8rem;">
                All active purchases, downloads, and account data remain completely safe. Store operations will resume automatically once updates are finished.
            </p>
        </div>

        {{-- Contact Support Link --}}
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
            <a href="mailto:{{ \App\Models\Setting::get('site_email', 'support@projecthub.com') }}" class="btn btn-outline-warning fw-semibold px-4">
                <i class="bi bi-envelope me-2"></i> Contact Administrator
            </a>
            @auth('superadmin')
            <a href="{{ route('superadmin.settings.platform') }}" class="btn btn-warning fw-bold px-4">
                <i class="bi bi-shield-lock me-2"></i> SuperAdmin Control
            </a>
            @endauth
        </div>

        <div class="text-secondary extra-small mt-4 pt-3 border-top border-secondary border-opacity-25" style="font-size: 0.75rem;">
            &copy; {{ date('Y') }} {{ \App\Models\Setting::siteName() }}. All rights reserved.
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
