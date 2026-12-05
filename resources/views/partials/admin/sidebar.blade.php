<aside class="admin-sidebar offcanvas-lg offcanvas-start border-end" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
    <div class="offcanvas-header border-bottom d-lg-none">
        <h5 class="offcanvas-title fw-bold" id="adminSidebarLabel">Seller Menu</h5>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close"></button>
    </div>
    
    <div class="offcanvas-body p-0 custom-scrollbar">
        <ul class="nav nav-pills flex-column mb-auto sidebar-nav w-100 py-3">
            <li class="nav-heading px-4 py-2 text-uppercase text-muted small fw-semibold">Seller Studio</li>
            
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-grid-1x2"></i> Seller Dashboard
                </a>
            </li>
            
            <li class="nav-heading px-4 pt-4 pb-2 text-uppercase text-muted small fw-semibold">My Catalog</li>
            
            <li class="nav-item">
                <a href="{{ route('admin.projects.index') }}" class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-folder2-open"></i> My Projects
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-cart3"></i> My Sales & Orders
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.inquiries.index') }}" class="nav-link {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-chat-left-text"></i> Customer Inquiries
                </a>
            </li>

            <li class="nav-heading px-4 pt-4 pb-2 text-uppercase text-muted small fw-semibold">Analytics</li>
            
            <li class="nav-item">
                <a href="{{ route('admin.downloads.index') }}" class="nav-link {{ request()->routeIs('admin.downloads.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-cloud-arrow-down"></i> My Download Logs
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reports.index') }}" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-bar-chart-line"></i> My Sales Analytics
                </a>
            </li>

            <li class="nav-heading px-4 pt-4 pb-2 text-uppercase text-muted small fw-semibold">Account</li>

            <li class="nav-item">
                <a href="{{ route('admin.profile.index') }}" class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-person-badge"></i> My Seller Profile
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.payment-setup.index') }}" class="nav-link {{ request()->routeIs('admin.payment-setup.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-qr-code-scan"></i> UPI Payment Setup
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }} d-flex align-items-center gap-3 px-4 py-2-5">
                    <i class="bi bi-person-gear"></i> Account Settings
                </a>
            </li>
        </ul>
        
        <div class="sidebar-footer mt-auto border-top p-3">
            <ul class="nav nav-pills flex-column w-100">
                <li class="nav-item">
                    <a href="{{ route('home') }}" target="_blank" class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-body">
                        <i class="bi bi-box-arrow-up-right"></i> View Marketplace
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.logout') }}" class="nav-link d-flex align-items-center gap-3 px-3 py-2 text-danger">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </div>
</aside>