<!-- Fixed & Scrollable Sidebar Component -->
<aside class="dashboard-sidebar bg-body border-end d-flex flex-column" id="dashboardSidebar">
    <div class="sidebar-menu overflow-y-auto py-3 px-2 flex-grow-1 custom-scrollbar">
        <ul class="nav flex-column gap-1">
            <!-- Dashboard Link -->
            <li class="nav-item">
                <!-- Note: 'dashboard' ko apne actual route name se replace kar lena agar alag hai -->
                <a href="{{ route('dashboard') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('dashboard') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-grid-1x2 me-3 fs-5 {{ request()->routeIs('dashboard') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item mt-2 mb-1">
                <span class="text-uppercase text-muted fw-bold sidebar-heading">Account</span>
            </li>
            
            <!-- My Profile Link -->
            <li class="nav-item">
                <a href="{{ route('profile.show') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('profile.show') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-person me-3 fs-5 {{ request()->routeIs('profile.show') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">My Profile</span>
                </a>
            </li>
            
            <!-- Notifications Link -->
            <li class="nav-item">
                <a href="{{ route('notifications.index') }}" class="nav-link sidebar-link d-flex align-items-center justify-content-between rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('notifications.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-bell me-3 fs-5 {{ request()->routeIs('notifications.*') ? '' : 'text-muted' }}"></i>
                        <span class="fw-medium">Notifications</span>
                    </div>
                    @if(Auth::check() && Auth::user()->unreadNotificationsCount() > 0)
                        <span class="badge bg-danger rounded-pill">{{ Auth::user()->unreadNotificationsCount() }}</span>
                    @endif
                </a>
            </li>

            <!-- Security Link -->
            <li class="nav-item">
                <a href="{{ route('profile.security') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('profile.security') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-shield-check me-3 fs-5 {{ request()->routeIs('profile.security') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Security</span>
                </a>
            </li>

            <li class="nav-item mt-3 mb-1">
                <span class="text-uppercase text-muted fw-bold sidebar-heading">Marketplace</span>
            </li>
            
            <!-- Orders Link -->
            <li class="nav-item">
                <a href="{{ route('user.orders.index') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('user.orders.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-bag-check me-3 fs-5 {{ request()->routeIs('user.orders.*') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Orders</span>
                </a>
            </li>
            
            <!-- Downloads Link -->
            <li class="nav-item">
                <a href="{{ route('downloads') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('downloads.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-cloud-arrow-down me-3 fs-5 {{ request()->routeIs('downloads.*') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Downloads</span>
                </a>
            </li>
            
            <!-- Wishlist Link -->
            <li class="nav-item">
                <a href="{{ route('wishlist.index') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('wishlist.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-heart me-3 fs-5 {{ request()->routeIs('wishlist.*') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Wishlist</span>
                </a>
            </li>
            
            <li class="nav-item mt-3 mb-1">
                <span class="text-uppercase text-muted fw-bold sidebar-heading">Settings</span>
            </li>
            
            <!-- Support Link -->
            <li class="nav-item">
                <a href="{{ route('support') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('support.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-life-preserver me-3 fs-5 {{ request()->routeIs('support.*') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Support</span>
                </a>
            </li>
            
            <!-- Settings Link -->
            <li class="nav-item">
                <a href="{{ route('settings') }}" class="nav-link sidebar-link d-flex align-items-center rounded-3 px-3 py-2 mb-1 {{ request()->routeIs('settings.*') ? 'active text-primary bg-primary-subtle fw-medium' : 'text-body' }}">
                    <i class="bi bi-gear me-3 fs-5 {{ request()->routeIs('settings.*') ? '' : 'text-muted' }}"></i>
                    <span class="fw-medium">Settings</span>
                </a>
            </li>
        </ul>
    </div>
</aside>

<style>
/* 1. Strictly Fixed Sidebar */
.dashboard-sidebar {
    width: 250px;
    position: fixed;
    top: 68px; 
    bottom: 0; 
    left: 0;
    z-index: 1020;
}

/* 2. Push Main Content to prevent overlapping */
@media (min-width: 992px) {
    .dashboard-main {
        margin-left: 250px !important; 
    }
}

/* Tight Spacing Utilities */
.sidebar-heading {
    font-size: 0.7rem; 
    letter-spacing: 0.5px; 
    padding-left: 1.25rem;
}

.sidebar-link {
    font-size: 0.9rem;
    transition: background-color 0.2s ease, color 0.2s ease;
}

.sidebar-link .badge {
    font-size: 0.6rem;
    font-weight: 500;
}

/* Hover Effect sirf inactive links ke liye */
.sidebar-link:not(.active):hover {
    background-color: var(--bs-tertiary-bg);
}

/* Custom Scrollbar for Sidebar */
.custom-scrollbar::-webkit-scrollbar {
    width: 4px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: transparent;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background-color: var(--bs-border-color);
    border-radius: 10px;
}
.custom-scrollbar:hover::-webkit-scrollbar-thumb {
    background-color: var(--bs-secondary-color);
}

/* Mobile Responsiveness */
@media (max-width: 991.98px) {
    .dashboard-sidebar {
        position: fixed;
        top: 0;
        left: -250px;
        height: 100vh;
        z-index: 1045;
        transition: left 0.3s ease-in-out;
        box-shadow: 0 0 20px rgba(0,0,0,0.1);
    }
    .dashboard-sidebar.show {
        left: 0;
    }
}
</style>