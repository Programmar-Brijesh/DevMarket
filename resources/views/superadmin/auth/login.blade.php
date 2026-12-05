<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SuperAdmin Master Login - {{ $siteName ?? 'DevMarket' }}</title>
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #0b0f19 100%);
            min-height: 100vh;
        }
        .login-card {
            background-color: #0f172a;
            border: 1px solid #1e293b;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">

    <div class="card login-card shadow-lg rounded-4 p-4 p-md-5 w-100" style="max-width: 440px;">
        <div class="text-center mb-4">
            <img src="{{ $loginLogo ?? \App\Models\Setting::logoUrl('login') }}" alt="{{ $siteName ?? 'DevMarket' }}" class="img-fluid mb-3" style="max-height: 48px; width: auto; object-fit: contain;">
            <div class="badge bg-danger px-3 py-2 fs-6 fw-bold mb-2 d-block mx-auto" style="max-width: fit-content;">SUPERADMIN PORTAL</div>
            <h1 class="h4 fw-bold text-white mb-1">{{ $siteName ?? 'DevMarket' }} Control</h1>
            <p class="text-secondary small mb-0">Authorized SuperAdmin personnel login only.</p>
        </div>

        @if(session('error'))
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4 small" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4 small" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4 small" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('superadmin.login.submit') }}" method="POST" id="superAdminLoginForm">
            @csrf
            <div class="mb-3">
                <label class="form-label text-secondary small fw-bold">SuperAdmin Email</label>
                <input type="email" name="email" class="form-control form-control-lg bg-dark text-white border-secondary" placeholder="superadmin@projecthub.com" value="{{ old('email') }}" required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label text-secondary small fw-bold">Master Password</label>
                <input type="password" name="password" class="form-control form-control-lg bg-dark text-white border-secondary" placeholder="••••••••" required>
            </div>

            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="rememberCheck" checked>
                <label class="form-check-label text-secondary small" for="rememberCheck">Keep Master Session Active (Stay Logged In)</label>
            </div>

            <button type="submit" class="btn btn-danger btn-lg w-100 fw-bold shadow">
                <i class="bi bi-shield-lock-fill me-2"></i> Authenticate SuperAdmin
            </button>
        </form>

        <div class="text-center mt-4 pt-3 border-top border-secondary opacity-75">
            <a href="{{ route('admin.login') }}" class="text-secondary text-decoration-none extra-small me-3">Regular Admin Login</a>
            <a href="{{ route('home') }}" class="text-secondary text-decoration-none extra-small">Public Storefront</a>
        </div>
    </div>

    <script>
        // Auto-refresh page on tab focus if page was idle over 15 mins to avoid 419 expired tokens
        let pageLoadedAt = Date.now();
        window.addEventListener('focus', function() {
            if (Date.now() - pageLoadedAt > 15 * 60 * 1000) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
