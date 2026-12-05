@extends('layouts.userapp')

@section('content')
@push('styles')
<link href="{{ asset('css/downloads.css') }}" rel="stylesheet">
@endpush

<div class="container-fluid py-4 downloads-page-container">
    <div class="row g-4">
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Downloads Content -->
        <div class="col-lg-9 col-xl-10">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-cloud-arrow-down-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold">My Purchased Downloads</h2>
                        <p class="text-body-secondary mb-0 small">Access and download source code archives for all your purchased projects.</p>
                    </div>
                </div>
            </div>

            @if(isset($pendingOrders) && $pendingOrders->count() > 0)
                <div class="card border-warning border-opacity-50 bg-warning bg-opacity-10 shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i class="bi bi-hourglass-split text-warning fs-4"></i>
                            <h3 class="h6 fw-bold text-warning-emphasis mb-0">Pending Payment Verifications ({{ $pendingOrders->count() }})</h3>
                        </div>
                        <p class="small text-body-secondary mb-3">The following order payments have been submitted and are currently awaiting seller verification. Downloads will unlock automatically upon seller approval.</p>
                        
                        <div class="table-responsive">
                            <table class="table table-sm align-middle mb-0 bg-transparent">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Project</th>
                                        <th>UTR / Ref ID</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($pendingOrders as $pOrder)
                                        <tr>
                                            <td class="fw-bold">#{{ $pOrder->order_number }}</td>
                                            <td>{{ $pOrder->items->first()?->project?->title }}</td>
                                            <td><code>{{ $pOrder->transaction_id }}</code></td>
                                            <td class="fw-bold">${{ number_format($pOrder->total_amount, 2) }}</td>
                                            <td><span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i> Pending Verification</span></td>
                                            <td>
                                                <a href="{{ route('orders.success', $pOrder->id) }}" class="btn btn-xs btn-outline-warning fw-semibold">View Status</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Top Stats Row -->
            <div class="row g-4 mb-4">
                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 stat-card transition-all h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Purchased Projects</span>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-bag-check-fill"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $purchasedItems->count() }}</h3>
                            <p class="small text-success mb-0 fw-medium">Active Licenses</p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-4 stat-card transition-all h-100">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Completed Orders</span>
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                    <i class="bi bi-receipt"></i>
                                </div>
                            </div>
                            <h3 class="fw-bold mb-1">{{ $orders->count() }}</h3>
                            <p class="small text-body-secondary mb-0">Total Orders</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Purchased Projects Grid -->
            @if($purchasedItems->count() > 0)
                <div class="row g-4">
                    @foreach($purchasedItems as $item)
                        <div class="col-md-6 col-xl-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                                <img src="{{ $item->project->thumbnail_url }}" class="card-img-top object-fit-cover" style="height: 160px;" alt="{{ $item->project->title }}">
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="badge bg-subtle text-primary border me-auto mb-2">{{ $item->project->category?->name }}</div>
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="{{ route('projects.show', $item->project->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                            {{ $item->project->title }}
                                        </a>
                                    </h3>
                                    <p class="text-secondary small text-truncate-2 mb-3">{{ $item->project->short_description }}</p>

                                    <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                        <div class="extra-small text-muted">Purchased: {{ $item->created_at->format('M d, Y') }}</div>
                                        <a href="{{ route('download.file', $item->id) }}" class="btn btn-primary btn-sm fw-bold px-3">
                                            <i class="bi bi-download me-1"></i> Download ZIP
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-body-tertiary">
                    <i class="bi bi-cloud-arrow-down display-4 text-muted mb-3"></i>
                    <h3 class="h5 fw-bold">No Purchased Projects Yet</h3>
                    <p class="text-body-secondary small mb-4">Explore our marketplace to buy high-quality Laravel projects, Flutter apps, and starter kits.</p>
                    <div>
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-shop me-2"></i> Browse Marketplace
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection