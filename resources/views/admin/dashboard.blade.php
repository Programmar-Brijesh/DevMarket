@extends('layouts.adminapp')

@section('title', 'Seller Dashboard')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Seller Operations Studio</h1>
            <p class="text-body-secondary small mb-0">Overview of your uploaded digital assets, sales performance, and approval statuses.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary btn-sm fw-bold shadow-sm px-4">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload New Project
            </a>
        </div>
    </div>

    <!-- Seller Metrics Cards Grid -->
    <div class="row g-4 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 text-primary">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">My Earnings</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">${{ number_format($totalRevenue ?? 0, 2) }}</div>
                    </div>
                    <i class="bi bi-cash-stack display-4 text-primary opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-success bg-opacity-10 text-success">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">My Sales Orders</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">{{ $totalOrders ?? 0 }}</div>
                    </div>
                    <i class="bi bi-cart-check display-4 text-success opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-info bg-opacity-10 text-info">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">My Projects</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">{{ $totalProjects ?? 0 }}</div>
                    </div>
                    <i class="bi bi-box-seam display-4 text-info opacity-75"></i>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-4 bg-warning bg-opacity-10 text-warning">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <div class="small fw-semibold text-uppercase opacity-75">Pending Approval</div>
                        <div class="display-6 fw-bold mt-1 text-body-emphasis">{{ $pendingProjects ?? 0 }}</div>
                    </div>
                    <i class="bi bi-clock-history display-4 text-warning opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Tables Grid -->
    <div class="row g-4 mb-4">
        <!-- Recent Orders Table -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-transparent border-bottom py-3 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-receipt text-primary me-2"></i>My Recent Asset Sales</h5>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">View All Sales</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-body-tertiary">
                                <tr>
                                    <th class="ps-4">Order #</th>
                                    <th>Customer</th>
                                    <th>Amount</th>
                                    <th class="pe-4 text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentOrders ?? [] as $order)
                                    <tr>
                                        <td class="ps-4 fw-bold text-body-emphasis">#{{ $order->order_number }}</td>
                                        <td>
                                            <div class="fw-semibold text-body-emphasis small">{{ $order->user->name }}</div>
                                            <div class="extra-small text-body-secondary">{{ $order->user->email }}</div>
                                        </td>
                                        <td class="fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                        <td class="pe-4 text-end">
                                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-light border">
                                                View <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">No recent sales for your projects.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Projects Table -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="card-header bg-transparent border-bottom py-3 p-4 d-flex justify-content-between align-items-center">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-folder2-open text-primary me-2"></i>My Recent Projects</h5>
                    <a href="{{ route('admin.projects.index') }}" class="btn btn-sm btn-outline-primary fw-semibold">Manage My Catalog</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-body-tertiary">
                                <tr>
                                    <th class="ps-4">Title</th>
                                    <th>Category</th>
                                    <th>Price</th>
                                    <th class="pe-4 text-end">Verification</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentProjects ?? [] as $proj)
                                    <tr>
                                        <td class="ps-4 fw-bold">
                                            <a href="{{ route('admin.projects.show', $proj->id) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                                {{ $proj->title }}
                                            </a>
                                        </td>
                                        <td><span class="badge bg-subtle text-primary border">{{ $proj->category?->name }}</span></td>
                                        <td class="fw-bold text-body-emphasis">${{ number_format($proj->effective_price, 2) }}</td>
                                        <td class="pe-4 text-end">
                                            @if($proj->approval_status === 'approved')
                                                <span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>
                                            @elseif($proj->approval_status === 'rejected')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rejected</span>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-body-secondary">No projects uploaded yet.</td>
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