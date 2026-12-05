<header class="admin-header fixed-top border-bottom">
    <div class="container-fluid d-flex align-items-center justify-content-between h-100 px-3 px-lg-4">
        
        <!-- Left: Logo & Mobile Toggle -->
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-icon d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
                <i class="bi bi-list fs-4"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2 brand-logo">
                <img src="{{ $siteLogo ?? \App\Models\Setting::logoUrl('main') }}" alt="{{ $siteName ?? 'DevMarket' }}" class="img-fluid" style="height: 30px; width: auto; max-width: 130px; object-fit: contain;">
                <span class="fs-5 fw-bold text-body">Seller Studio</span>
                <span class="badge bg-primary-subtle text-primary ms-1 d-none d-sm-inline-block">{{ $siteName ?? 'DevMarket' }}</span>
            </a>
        </div>

        <!-- Center: Global Search -->
        <div class="d-none d-md-flex align-items-center flex-grow-1 max-w-400 mx-4">
            <div class="input-group">
                <span class="input-group-text bg-transparent border-end-0 text-muted px-3">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" class="form-control border-start-0 shadow-none ps-0" placeholder="Search orders, users, projects...">
            </div>
        </div>

        <!-- Right: Actions -->
        <div class="d-flex align-items-center gap-2 gap-sm-3">
            
            <!-- Mobile Search Icon -->
            <button class="btn btn-icon d-md-none rounded-circle">
                <i class="bi bi-search"></i>
            </button>

            <!-- Theme Toggle -->
            <button class="btn btn-icon rounded-circle" id="theme-toggle" aria-label="Toggle Theme">
                <i class="bi bi-moon-stars" id="theme-icon"></i>
            </button>

            <!-- Notifications -->
            <div class="dropdown">
                @php
                    $adminUser = auth('admin')->user();
                    $adminUnreadCount = $adminUser ? $adminUser->unreadNotificationsCount() : 0;
                    $adminNotifications = $adminUser ? $adminUser->appNotifications()->latest()->take(5)->get() : collect();
                @endphp
                <button class="btn btn-icon rounded-circle position-relative border-0 bg-transparent" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5"></i>
                    @if($adminUnreadCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger p-1" style="font-size: 0.65rem;">
                            {{ $adminUnreadCount }}
                        </span>
                    @endif
                </button>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 notification-dropdown pt-0" style="min-width: 320px;">
                    <div class="p-3 border-bottom d-flex align-items-center justify-content-between">
                        <h6 class="mb-0 fw-semibold text-body-emphasis">Seller Notifications</h6>
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $adminUnreadCount }} New</span>
                    </div>
                    <div class="list-group list-group-flush max-h-300 overflow-y-auto">
                        @forelse($adminNotifications as $notif)
                            <a href="{{ $notif->action_url ?? route('admin.orders.index') }}" class="list-group-item list-group-item-action p-3 small border-bottom">
                                <div class="fw-bold text-body-emphasis mb-1">{{ $notif->title }}</div>
                                <div class="text-body-secondary extra-small mb-1">{{ $notif->message }}</div>
                                <div class="text-muted extra-small">{{ $notif->created_at->diffForHumans() }}</div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-muted small">
                                <i class="bi bi-bell-slash d-block fs-3 mb-2 opacity-50"></i>
                                No new seller notifications
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown ms-1">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle-hidden" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff" alt="Admin" class="rounded-circle avatar-img" width="36" height="36">
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                    <li><div class="dropdown-header">Signed in as <strong>Admin</strong></div></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.profile.index') }}"><i class="bi bi-person"></i> My Profile</a></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear"></i> Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item d-flex align-items-center gap-2 text-danger" href="{{ route('admin.logout') }}"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</header>