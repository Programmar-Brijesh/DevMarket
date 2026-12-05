<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seller Studio') - {{ $siteName ?? 'DevMarket' }}</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">
    <link rel="shortcut icon" href="{{ $siteFavicon ?? \App\Models\Setting::faviconUrl() }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/admin/layout.css">
    <link rel="stylesheet" href="/css/admin/header.css">
    <link rel="stylesheet" href="/css/admin/sidebar.css">
    @stack('styles')
</head>
<body>

    <!-- Fixed Header -->
    @include('partials.admin.header')

    <!-- Layout Wrapper -->
    <div class="admin-wrapper d-flex">
        
        <!-- Fixed/Offcanvas Sidebar -->
        @include('partials.admin.sidebar')

        <!-- Scrollable Main Content -->
        <main class="admin-main flex-grow-1">
            <div class="container-fluid p-4">
                @yield('content')
            </div>
        </main>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="/js/admin/layout.js"></script>
    <script src="{{ asset('js/ajax-handler.js') }}"></script>
    @stack('scripts')
</body>
</html>