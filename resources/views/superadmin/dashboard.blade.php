@extends('layouts.superadminapp')

@section('title', 'Master Control Center Dashboard')

@section('content')
<div class="container-fluid py-2">

    <!-- 1. Header Banner -->
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center mb-4 gap-3">
        <div>
            <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-danger bg-opacity-25 text-danger border border-danger-subtle small fw-bold mb-2">
                <i class="bi bi-shield-lock-fill"></i> ROOT PRIVILEGE MASTER CONTROL
            </div>
            <h1 class="h3 fw-bold text-white mb-1">SuperAdmin Master Control Dashboard</h1>
            <p class="text-secondary small mb-0">Real-time system telemetry, administrator accounts, global revenue analytics, and mail servers.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('superadmin.admins.index') }}" class="btn btn-warning fw-bold px-3">
                <i class="bi bi-person-plus-fill me-1"></i> Add New Admin
            </a>
            <a href="{{ route('superadmin.mail-settings.index') }}" class="btn btn-info fw-bold px-3">
                <i class="bi bi-envelope-paper-fill me-1"></i> SMTP Integration
            </a>
            <a href="{{ route('superadmin.system.index') }}" class="btn btn-outline-danger fw-bold px-3">
                <i class="bi bi-cpu-fill me-1"></i> Operations Center
            </a>
        </div>
    </div>

    <!-- 2. System Telemetry Bar -->
    <div class="card border-secondary p-3 mb-4 rounded-4 bg-dark bg-opacity-50">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 text-secondary small">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-hdd-stack text-info fs-5"></i>
                <span class="fw-semibold text-white">Environment:</span>
                <span class="badge bg-dark text-info border border-info-subtle">{{ strtoupper($systemInfo['environment']) }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-code-slash text-danger fs-5"></i>
                <span class="fw-semibold text-white">Laravel Version:</span>
                <span class="badge bg-dark text-danger border border-danger-subtle">v{{ $systemInfo['laravel_version'] }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-filetype-php text-warning fs-5"></i>
                <span class="fw-semibold text-white">PHP Runtime:</span>
                <span class="badge bg-dark text-warning border border-warning-subtle">v{{ $systemInfo['php_version'] }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-database text-success fs-5"></i>
                <span class="fw-semibold text-white">Database:</span>
                <span class="badge bg-dark text-success border border-success-subtle">{{ strtoupper($systemInfo['db_driver']) }}</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-send text-primary fs-5"></i>
                <span class="fw-semibold text-white">Mail Transport:</span>
                <span class="badge bg-dark text-primary border border-primary-subtle">{{ strtoupper($systemInfo['mail_driver']) }}</span>
            </div>
        </div>
    </div>

    <!-- 2.5 Pending Seller Verification Requests Alert -->
    @if($pendingAdminsCount > 0)
    <div class="card border-warning rounded-4 overflow-hidden mb-4 shadow bg-dark bg-opacity-75">
        <div class="card-header bg-warning bg-opacity-10 border-bottom border-warning p-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <span class="spinner-grow spinner-grow-sm text-warning" role="status"></span>
                <h5 class="h6 fw-bold text-warning mb-0">
                    <i class="bi bi-person-exclamation me-1"></i> {{ $pendingAdminsCount }} Pending Seller Verification Request(s) Awaiting Approval
                </h5>
            </div>
            <a href="{{ route('superadmin.admins.index', ['tab' => 'pending']) }}" class="btn btn-warning btn-sm fw-bold px-3">
                View All Pending <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Applicant Name</th>
                            <th>Username / Contact Email</th>
                            <th>Email Status</th>
                            <th>Applied Date</th>
                            <th class="pe-4 text-end">SuperAdmin Approval Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingAdmins as $adm)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                             style="width:36px;height:36px;background:linear-gradient(135deg,#6366f1,#8b5cf6);font-size:0.85rem;">
                                            {{ strtoupper(substr($adm->name, 0, 1)) }}
                                        </div>
                                        <div class="fw-bold text-white">{{ $adm->name }}</div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-info small">@ {{ $adm->username }}</div>
                                    <div class="text-secondary small">{{ $adm->email }}</div>
                                </td>
                                <td>
                                    @if($adm->hasVerifiedEmail())
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i> Email Verified</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="bi bi-clock me-1"></i> Email Unverified</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">{{ $adm->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('superadmin.admins.approve', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success fw-bold px-3 me-1" title="Accept & Approve Seller">
                                            <i class="bi bi-check-circle-fill me-1"></i> Accept Request
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.admins.reject', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="Reject Seller" onclick="return confirm('Reject this seller application?')">
                                            <i class="bi bi-x-circle me-1"></i> Reject
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- 3. Key Telemetry Metrics Cards -->
    <div class="row g-4 mb-4">
        <!-- Revenue Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card p-4 border-secondary h-100 rounded-4 position-relative overflow-hidden">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="extra-small text-uppercase fw-bold text-secondary">Gross Revenue</div>
                        <div class="display-6 fw-bold text-success mt-1">${{ number_format($totalRevenue, 2) }}</div>
                        <div class="extra-small text-success mt-2"><i class="bi bi-graph-up-arrow me-1"></i>{{ $totalOrders }} Total Orders</div>
                    </div>
                    <div class="rounded-circle bg-success bg-opacity-10 p-3 text-success">
                        <i class="bi bi-currency-dollar fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admins Count Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card p-4 border-secondary h-100 rounded-4 position-relative overflow-hidden">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="extra-small text-uppercase fw-bold text-secondary">Admin Accounts</div>
                        <div class="display-6 fw-bold text-warning mt-1">{{ $totalAdmins }}</div>
                        <div class="extra-small text-warning mt-2"><i class="bi bi-shield-check me-1"></i>Root SuperAdmin Active</div>
                    </div>
                    <div class="rounded-circle bg-warning bg-opacity-10 p-3 text-warning">
                        <i class="bi bi-person-shield fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Customers Count Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card p-4 border-secondary h-100 rounded-4 position-relative overflow-hidden">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="extra-small text-uppercase fw-bold text-secondary">Registered Customers</div>
                        <div class="display-6 fw-bold text-info mt-1">{{ $totalUsers }}</div>
                        <div class="extra-small text-info mt-2"><i class="bi bi-people-fill me-1"></i>Active Marketplace Users</div>
                    </div>
                    <div class="rounded-circle bg-info bg-opacity-10 p-3 text-info">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects & Downloads Card -->
        <div class="col-sm-6 col-xl-3">
            <div class="card p-4 border-secondary h-100 rounded-4 position-relative overflow-hidden">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="extra-small text-uppercase fw-bold text-secondary">Projects / Downloads</div>
                        <div class="display-6 fw-bold text-primary mt-1">{{ $totalProjects }} <span class="fs-5 text-secondary">/ {{ $totalDownloads }}</span></div>
                        <div class="extra-small text-primary mt-2"><i class="bi bi-download me-1"></i>ZIP Source Code Packages</div>
                    </div>
                    <div class="rounded-circle bg-primary bg-opacity-10 p-3 text-primary">
                        <i class="bi bi-box-seam fs-2"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 4. Main Tables Section -->
    <div class="row g-4 mb-4">
        <!-- Sales & Transactions Stream -->
        <div class="col-lg-7">
            <div class="card border-secondary rounded-4 overflow-hidden h-100">
                <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-receipt text-success me-2"></i>Recent Sales Transactions</h5>
                        <p class="text-secondary extra-small mb-0">Live transaction log of completed digital purchases.</p>
                    </div>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-1">Real-time</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small">
                                    <th class="ps-4">Order Ref</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th class="pe-4 text-end">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders as $order)
                                    <tr>
                                        <td class="ps-4 font-monospace fw-bold text-info">#{{ $order->order_number }}</td>
                                        <td>
                                            <div class="fw-semibold text-white small">{{ $order->user->name }}</div>
                                            <div class="extra-small text-secondary">{{ $order->user->email }}</div>
                                        </td>
                                        <td class="fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                        <td class="extra-small text-secondary">{{ $order->created_at ? $order->created_at->format('M d, Y h:i A') : 'N/A' }}</td>
                                        <td class="pe-4 text-end"><span class="badge bg-success text-white">PAID</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-secondary">No sales recorded yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Admin Accounts Table -->
        <div class="col-lg-5">
            <div class="card border-secondary rounded-4 overflow-hidden h-100">
                <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-person-badge text-warning me-2"></i>Admin Accounts</h5>
                        <p class="text-secondary extra-small mb-0">Staff administrators with backend permissions.</p>
                    </div>
                    <a href="{{ route('superadmin.admins.index') }}" class="btn btn-sm btn-outline-warning fw-bold">Manage All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small">
                                    <th class="ps-4">Admin Name</th>
                                    <th>Username</th>
                                    <th class="pe-4 text-end">Joined</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentAdmins as $adm)
                                    <tr>
                                        <td class="ps-4 fw-bold text-white">
                                            <div>{{ $adm->name }}</div>
                                            <div class="extra-small text-secondary">{{ $adm->email }}</div>
                                        </td>
                                        <td><code class="text-warning bg-dark px-2 py-1 rounded">{{ $adm->username }}</code></td>
                                        <td class="pe-4 text-end extra-small text-secondary">{{ $adm->created_at ? $adm->created_at->format('M d, Y') : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No regular admin accounts created yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 5. Secondary Data Grid -->
    <div class="row g-4">
        <!-- Recent Registered Customers -->
        <div class="col-lg-6">
            <div class="card border-secondary rounded-4 overflow-hidden">
                <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
                    <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-people-fill text-info me-2"></i>Recent Customer Registrations</h5>
                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle px-3 py-1">New Users</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small">
                                    <th class="ps-4">User</th>
                                    <th>Email</th>
                                    <th class="pe-4 text-end">Registered Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentUsers as $usr)
                                    <tr>
                                        <td class="ps-4 fw-bold text-white">{{ $usr->name }}</td>
                                        <td class="small text-secondary">{{ $usr->email }}</td>
                                        <td class="pe-4 text-end extra-small text-secondary">{{ $usr->created_at ? $usr->created_at->diffForHumans() : 'N/A' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No registered customers found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Downloaded Assets -->
        <div class="col-lg-6">
            <div class="card border-secondary rounded-4 overflow-hidden">
                <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
                    <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-star-fill text-warning me-2"></i>Most Popular Assets</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-1">Top Downloads</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-dark table-hover align-middle mb-0">
                            <thead>
                                <tr class="text-secondary small">
                                    <th class="ps-4">Project Title</th>
                                    <th>Price</th>
                                    <th class="pe-4 text-end">Total Downloads</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topProjects as $proj)
                                    <tr>
                                        <td class="ps-4 fw-bold text-white">{{ $proj->title }}</td>
                                        <td class="fw-bold text-success">${{ number_format($proj->effective_price, 2) }}</td>
                                        <td class="pe-4 text-end"><span class="badge bg-primary rounded-pill px-3 py-1">{{ $proj->downloads_count }} DLs</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center py-4 text-secondary">No downloaded projects yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
