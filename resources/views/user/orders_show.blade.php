@extends('layouts.userapp')

@section('content')
<div class="container-fluid py-4 downloads-page-container">
    <div class="row g-4">
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Order Details Content -->
        <div class="col-lg-9 col-xl-10">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-receipt-cutoff fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold text-body-emphasis">Order Details #{{ $order->order_number }}</h2>
                        <p class="text-body-secondary mb-0 small">Placed on {{ $order->created_at->format('F d, Y \a\t H:i') }}</p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('user.orders.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                        <i class="bi bi-arrow-left me-1"></i> Back to Orders
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <!-- Purchased Items Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Purchased Items</h3>
                        </div>
                        <div class="card-body p-4">
                            @foreach($order->items as $item)
                                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 pb-4 mb-4 border-bottom last-border-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item->project->thumbnail_url }}" class="rounded border object-fit-cover" style="width: 90px; height: 65px;" alt="{{ $item->project->title }}">
                                        <div>
                                            <h4 class="h6 fw-bold mb-1">
                                                <a href="{{ route('projects.show', $item->project->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                                    {{ $item->project->title }}
                                                </a>
                                            </h4>
                                            <div class="text-body-secondary small mb-1">
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">{{ $item->project->category?->name }}</span>
                                                <span>{{ $item->project->technology }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <a href="{{ route('projects.show', $item->project->slug) }}" class="btn btn-sm btn-outline-primary fw-semibold">
                                            <i class="bi bi-eye me-1"></i> Product Info
                                        </a>
                                        <a href="{{ route('download.file', $item->id) }}" class="btn btn-sm btn-success fw-bold">
                                            <i class="bi bi-download me-1"></i> Download ZIP
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Setup & Quick Start Guide -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-journal-code text-primary me-2"></i>Quick Start Instructions</h3>
                        </div>
                        <div class="card-body p-4 text-body-secondary small lh-lg">
                            <ol class="mb-0">
                                <li>Click the <strong>Download ZIP</strong> button above to download your full source code archive.</li>
                                <li>Extract the contents to your local development environment directory.</li>
                                <li>Follow the setup guidelines in the included <code>README.md</code> or documentation file.</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <!-- Invoice Summary Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-receipt me-2"></i>Payment Summary</h3>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between mb-3 text-body-secondary small">
                                <span>Order Number</span>
                                <span class="fw-semibold text-body-emphasis">#{{ $order->order_number }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-body-secondary small">
                                <span>Payment Status</span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Paid</span>
                            </div>
                            <div class="d-flex justify-content-between mb-3 text-body-secondary small">
                                <span>Payment Method</span>
                                <span class="fw-semibold text-body-emphasis">Direct Checkout</span>
                            </div>
                            <hr class="border-secondary-subtle">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-body-emphasis">Total Paid</span>
                                <span class="fs-5 fw-bold text-success">${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
