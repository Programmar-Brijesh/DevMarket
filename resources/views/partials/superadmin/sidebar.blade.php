<aside class="superadmin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="superSidebar">
    <div class="offcanvas-header border-bottom border-secondary d-lg-none p-3">
        <h5 class="offcanvas-title fw-bold text-white fs-6">SuperAdmin Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#superSidebar"></button>
    </div>
    
    <div class="offcanvas-body p-3">
        <ul class="nav nav-pills flex-column w-100 gap-1">
            <li class="nav-item">
                <a href="{{ route('superadmin.dashboard') }}" class="nav-link {{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 text-info"></i>
                    <span>Master Dashboard</span>
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="nav-section-title">Master Controls</div>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.admins.index') }}" class="nav-link {{ request()->routeIs('superadmin.admins.*') ? 'active' : '' }}">
                    <i class="bi bi-person-shield text-warning"></i>
                    <span>Admin Accounts</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.projects.index') }}" class="nav-link {{ request()->routeIs('superadmin.projects.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam text-success"></i>
                    <span>Project Submissions</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.categories.index') }}" class="nav-link {{ request()->routeIs('superadmin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags text-primary"></i>
                    <span>Categories</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.users.index') }}" class="nav-link {{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-people text-info"></i>
                    <span>Marketplace Customers</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.activities.index') }}" class="nav-link {{ request()->routeIs('superadmin.activities.*') ? 'active' : '' }}">
                    <i class="bi bi-activity text-danger"></i>
                    <span>Live Activity Feed</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.inquiries.index') }}" class="nav-link {{ request()->routeIs('superadmin.inquiries.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-text text-warning"></i>
                    <span>Inquiries & Support</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.downloads.index') }}" class="nav-link {{ request()->routeIs('superadmin.downloads.*') ? 'active' : '' }}">
                    <i class="bi bi-download text-warning"></i>
                    <span>Download Audit Logs</span>
                </a>
            </li>

            <li class="nav-item mt-2">
                <div class="nav-section-title">System Settings</div>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.settings.platform') }}" class="nav-link {{ request()->routeIs('superadmin.settings.platform') ? 'active' : '' }}">
                    <i class="bi bi-sliders text-success"></i>
                    <span>Platform Settings</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.mail-settings.index') }}" class="nav-link {{ request()->routeIs('superadmin.mail-settings.*') ? 'active' : '' }}">
                    <i class="bi bi-envelope-at text-primary"></i>
                    <span>SMTP & Email Config</span>
                </a>
            </li>

            <li class="nav-item">
                <a href="{{ route('superadmin.system.index') }}" class="nav-link {{ request()->routeIs('superadmin.system.*') ? 'active' : '' }}">
                    <i class="bi bi-cpu text-danger"></i>
                    <span>System & Operations</span>
                </a>
            </li>

            <li class="nav-item mt-3">
                <div class="nav-section-title">Portals</div>
            </li>

            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" target="_blank" class="nav-link">
                    <i class="bi bi-box-arrow-up-right text-primary"></i>
                    <span>Staff Admin Panel</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('home') }}" target="_blank" class="nav-link">
                    <i class="bi bi-globe text-success"></i>
                    <span>Public Storefront</span>
                </a>
            </li>
        </ul>
    </div>
</aside>
