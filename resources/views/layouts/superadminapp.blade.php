<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SuperAdmin Control Center') - {{ $siteName ?? 'DevMarket' }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0b0f19;
            color: #f8fafc;
            overflow-x: hidden;
        }
        .superadmin-header {
            background-color: #0f172a;
            border-bottom: 1px solid #1e293b;
            height: 61px;
            z-index: 1030;
        }
        .superadmin-layout {
            display: flex;
            min-height: calc(100vh - 61px);
        }
        .superadmin-sidebar {
            width: 250px;
            min-width: 250px;
            max-width: 250px;
            background-color: #0f172a;
            border-right: 1px solid #1e293b;
            position: sticky;
            top: 61px;
            height: calc(100vh - 61px);
            overflow-y: auto;
            flex-shrink: 0;
            white-space: nowrap;
        }
        .superadmin-sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .superadmin-sidebar::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        .superadmin-main {
            flex-grow: 1;
            background-color: #0b0f19;
            min-width: 0;
            overflow-y: auto;
        }
        .superadmin-sidebar .nav-link {
            color: #94a3b8;
            border-radius: 0.5rem;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.55rem 0.85rem;
            white-space: nowrap;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.2s ease-in-out;
        }
        .superadmin-sidebar .nav-link:hover {
            color: #f8fafc;
            background-color: rgba(255, 255, 255, 0.05);
        }
        .superadmin-sidebar .nav-link.active {
            color: #38bdf8;
            background-color: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.2);
        }
        .superadmin-sidebar .nav-section-title {
            font-size: 0.68rem;
            letter-spacing: 0.05em;
            color: #64748b;
            text-transform: uppercase;
            font-weight: 700;
            padding: 0.5rem 0.85rem 0.25rem;
            white-space: nowrap;
        }
        .card {
            background-color: #0f172a;
            border-color: #1e293b;
        }
        .extra-small {
            font-size: 0.75rem;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- SuperAdmin Header -->
    <header class="superadmin-header py-2 px-4 d-flex align-items-center justify-content-between sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#superSidebar">
                <i class="bi bi-list fs-5"></i>
            </button>
            <a href="{{ route('superadmin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                <img src="{{ $siteDarkLogo ?? \App\Models\Setting::darkLogoUrl() }}" alt="{{ $siteName ?? 'DevMarket' }}" height="28" class="img-fluid" style="max-height: 30px; width: auto; object-fit: contain;">
                <span class="badge bg-danger px-2 py-1 fs-6 fw-bold">SUPER</span>
                <span class="fs-5 fw-bold text-white d-none d-sm-inline">Control Center</span>
            </a>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="small text-secondary d-none d-sm-inline">Logged in: <strong class="text-info">{{ Auth::guard('superadmin')->user()->name }}</strong></span>
            <a href="{{ route('superadmin.logout') }}" class="btn btn-sm btn-outline-danger fw-bold">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </a>
        </div>
    </header>

    <div class="superadmin-layout">
        <!-- Fixed Sidebar Component -->
        @include('partials.superadmin.sidebar')

        <!-- Scrollable Main Content Area -->
        <main class="superadmin-main p-3 p-lg-4">
            @yield('content')
        </main>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/ajax-handler.js') }}"></script>
    @stack('scripts')
</body>
</html>
