<header class="site-header sticky-top bg-body" id="siteHeader">
    <!-- Height wapas pehle jaisi (py-2) -->
    <nav class="navbar navbar-expand-lg py-2" aria-label="Main Navigation">
        <!-- Left-Right se daba hua theek karne ke liye container-fluid with horizontal padding -->
        <div class="container-fluid px-4 px-xl-5">

            <!-- Brand -->
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold pe-lg-4" href="{{ url('/') }}" aria-label="{{ $siteName ?? 'DevMarket' }} Home">
                <img src="{{ $siteLogo ?? \App\Models\Setting::logoUrl('main') }}" alt="{{ $siteName ?? 'DevMarket' }}" class="site-brand-logo" style="height: 36px; width: auto; max-width: 180px; object-fit: contain;">
                <span class="d-none d-sm-inline text-body fs-4">{{ $siteName ?? 'DevMarket' }}</span>
            </a>

            <!-- Mobile Toggle -->
            <button class="navbar-toggler border-0 shadow-none px-0 text-body" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-1 text-primary"></i>
            </button>

            <!-- Navbar Content -->
            <div class="collapse navbar-collapse" id="navbarMain">

                <!-- Main Links -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a>
                    </li>

                    <!-- Mega Menu: Categories -->
                    <li class="nav-item dropdown dropdown-mega">
                        <a class="nav-link dropdown-toggle" href="#" id="categoriesMega" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Categories
                        </a>
                        <div class="dropdown-menu mega-menu bg-body shadow-lg" aria-labelledby="categoriesMega">
                            <div class="container-fluid px-4">
                                <div class="row g-4">
                                    <div class="col-12 col-md-3">
                                        <h6 class="mega-menu-title text-muted">Web Development</h6>
                                        <ul class="mega-menu-list">
                                            <li><a href="{{ route('marketplace.index', ['search' => 'laravel']) }}" class="text-body text-decoration-none"><i class="bi bi-code-slash me-2"></i> Laravel Scripts</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'php']) }}" class="text-body text-decoration-none"><i class="bi bi-file-earmark-code me-2"></i> PHP Projects</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'html']) }}" class="text-body text-decoration-none"><i class="bi bi-layout-wtf me-2"></i> HTML Templates</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'api']) }}" class="text-body text-decoration-none"><i class="bi bi-plug me-2"></i> APIs & Microservices</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mega-menu-title text-muted">Mobile & Desktop</h6>
                                        <ul class="mega-menu-list">
                                            <li><a href="{{ route('marketplace.index', ['search' => 'flutter']) }}" class="text-body text-decoration-none"><i class="bi bi-phone me-2"></i> Flutter Apps</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'android']) }}" class="text-body text-decoration-none"><i class="bi bi-android2 me-2"></i> Android Source</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'ios']) }}" class="text-body text-decoration-none"><i class="bi bi-apple me-2"></i> iOS Projects</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'java']) }}" class="text-body text-decoration-none"><i class="bi bi-cup-hot me-2"></i> Java Applications</a></li>
                                        </ul>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <h6 class="mega-menu-title text-muted">Design & Assets</h6>
                                        <ul class="mega-menu-list">
                                            <li><a href="{{ route('marketplace.index', ['search' => 'ui']) }}" class="text-body text-decoration-none"><i class="bi bi-palette me-2"></i> UI/UX Templates</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'graphics']) }}" class="text-body text-decoration-none"><i class="bi bi-vector-pen me-2"></i> Vector Graphics</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'pdf']) }}" class="text-body text-decoration-none"><i class="bi bi-file-pdf me-2"></i> PDF Guides & Ebooks</a></li>
                                            <li><a href="{{ route('marketplace.index', ['search' => 'font']) }}" class="text-body text-decoration-none"><i class="bi bi-fonts me-2"></i> Custom Fonts</a></li>
                                        </ul>
                                    </div>

                                    <div class="col-12 col-md-3 bg-body-tertiary rounded p-4 text-center d-none d-md-block border">
                                        <i class="bi bi-rocket-takeoff text-primary fs-1 mb-2"></i>
                                        <h6 class="text-body fw-bold">Summer Sale!</h6>
                                        <p class="text-muted small">Get up to 50% off on all premium bundles.</p>
                                        <a href="{{ route('marketplace.index') }}" class="btn btn-sm btn-outline-primary w-100 rounded-pill">View All Projects</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('marketplace.*') ? 'active' : '' }}" href="{{ route('marketplace.index') }}">Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link position-relative {{ request()->routeIs('support') ? 'active' : '' }}" href="{{ route('support') }}" id="headerSupportLink">
                            Support
                            <span id="supportRedDot" class="position-absolute top-50 start-100 translate-middle p-1 bg-danger border border-light rounded-circle d-none">
                                <span class="visually-hidden">New Support Message</span>
                            </span>
                        </a>
                    </li>
                </ul>

                <!-- Search Bar -->
                <form class="header-search ms-auto me-lg-4 d-flex" role="search" action="{{ route('marketplace.index') }}" method="GET">
                    <div class="input-group">
                        <span class="input-group-text bg-transparent border-end-0 text-muted px-3">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="search" class="form-control border-start-0 ps-0 shadow-none bg-transparent text-body" placeholder="Search projects..." aria-label="Search" name="search">
                    </div>
                </form>

                <!-- Action Icons -->
                <div class="d-flex align-items-center gap-2 my-3 my-lg-0 border-start ps-lg-4">

                    <!-- Theme Toggle -->
                    <button class="btn btn-icon theme-toggle text-body border-0 bg-transparent shadow-none fs-5" id="themeToggleBtn" aria-label="Toggle Dark Mode">
                        <i class="bi bi-moon-stars" id="themeIcon"></i>
                    </button>

                    <!-- Notification Bell -->
                    @auth
                        <a href="{{ route('notifications.index') }}" class="btn btn-icon position-relative text-body border-0 bg-transparent shadow-none fs-5 me-2" title="Notifications">
                            <i class="bi bi-bell"></i>
                            @if(Auth::check() && method_exists(Auth::user(), 'unreadNotificationsCount') && Auth::user()->unreadNotificationsCount() > 0)
                                <span class="badge rounded-circle bg-danger position-absolute top-0 start-100 translate-middle extra-small p-1" style="font-size: 0.65rem;">
                                    {{ Auth::user()->unreadNotificationsCount() }}
                                </span>
                            @endif
                        </a>
                    @endauth

                    <!-- Wishlist -->
                    <a href="{{ route('wishlist.index') }}" class="btn btn-icon position-relative text-body border-0 bg-transparent shadow-none fs-5 me-2" aria-label="Wishlist">
                        <i class="bi bi-heart"></i>
                    </a>

                    <!-- Authentication Area -->
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-secondary px-4 fw-medium d-none d-sm-inline-block text-nowrap">Log In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary px-4 fw-medium ms-2 text-nowrap">Sign Up</a>
                    @else

                    <!-- PERFECTED PROFILE DROPDOWN -->
                    <div class="dropdown position-relative profile-dropdown-wrapper ms-2">
                        <button class="btn btn-icon rounded-circle bg-body-tertiary border dropdown-toggle d-flex align-items-center justify-content-center p-0 shadow-sm" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="width:40px; height:40px;">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D8ABC&color=fff" class="rounded-circle w-100 h-100" alt="User Avatar">
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end position-absolute shadow-lg border profile-dropdown-menu bg-body" aria-labelledby="userDropdown" style="right: 0; left: auto; min-width: 220px;">
                            <li><span class="dropdown-item-text fw-bold text-body px-3 py-2 d-block">{{ Auth::user()->name }}</span></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-3 fs-5 text-muted"></i> Dashboard</a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('profile.show') }}"><i class="bi bi-person me-3 fs-5 text-muted"></i> My Profile</a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('notifications.index') }}"><i class="bi bi-bell me-3 fs-5 text-muted"></i> Notifications</a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('user.orders.index') }}"><i class="bi bi-bag-check me-3 fs-5 text-muted"></i> Purchased Orders</a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('wishlist.index') }}"><i class="bi bi-heart me-3 fs-5 text-muted"></i> Saved Wishlist</a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center justify-content-between px-3" href="{{ route('support') }}"><span><i class="bi bi-headset me-3 fs-5 text-muted"></i> Customer Support</span><span id="dropdownSupportRedDot" class="badge bg-danger rounded-pill d-none">New</span></a></li>
                            <li><a class="dropdown-item py-2 text-body d-flex align-items-center px-3" href="{{ route('profile.security') }}"><i class="bi bi-shield-lock me-3 fs-5 text-muted"></i> Security Settings</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger d-flex align-items-center px-3 w-100 bg-transparent border-0"><i class="bi bi-box-arrow-right me-3 fs-5"></i> Log Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>

@auth
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function checkUnreadSupportStatus() {
            fetch("{{ route('support.unread-status') }}", {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                const redDot = document.getElementById('supportRedDot');
                const dropdownRedDot = document.getElementById('dropdownSupportRedDot');
                if (data.has_unread) {
                    if (redDot) redDot.classList.remove('d-none');
                    if (dropdownRedDot) dropdownRedDot.classList.remove('d-none');
                } else {
                    if (redDot) redDot.classList.add('d-none');
                    if (dropdownRedDot) dropdownRedDot.classList.add('d-none');
                }
            })
            .catch(err => {});
        }

        checkUnreadSupportStatus();
        setInterval(checkUnreadSupportStatus, 4000);
    });
</script>
@endauth