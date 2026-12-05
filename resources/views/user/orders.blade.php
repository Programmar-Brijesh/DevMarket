@extends('layouts.userapp')

@section('content')
<div class="container-fluid py-4 downloads-page-container">
    <div class="row g-4">
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Orders Content -->
        <div class="col-lg-9 col-xl-10">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-bag-check-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold text-body-emphasis">My Order History</h2>
                        <p class="text-body-secondary mb-0 small">View your past orders, purchased project details, and download assets.</p>
                    </div>
                </div>
            </div>

            @if($orders->count() > 0)
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-body-tertiary">
                                <tr>
                                    <th class="ps-4 text-body-secondary">Order #</th>
                                    <th class="text-body-secondary">Purchased Projects</th>
                                    <th class="text-body-secondary">Total Amount</th>
                                    <th class="text-body-secondary">Status</th>
                                    <th class="text-body-secondary">Date</th>
                                    <th class="text-end pe-4 text-body-secondary">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                    <tr>
                                        <td class="ps-4 fw-bold">
                                            <a href="{{ route('user.orders.show', $order->id) }}" class="text-primary text-decoration-none hover-primary">
                                                #{{ $order->order_number }}
                                            </a>
                                        </td>
                                        <td>
                                            @foreach($order->items as $item)
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <i class="bi bi-box-seam text-primary"></i>
                                                    @if($item->project)
                                                        <a href="{{ route('projects.show', $item->project->slug) }}" class="fw-bold text-body-emphasis text-decoration-none hover-primary">
                                                            {{ $item->project->title }}
                                                        </a>
                                                        <span class="badge bg-subtle text-body border extra-small ms-1">{{ $item->project->technology }}</span>
                                                    @else
                                                        <span class="fw-bold text-body-emphasis">Purchased Item</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </td>
                                        <td class="fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                                Paid & Delivered
                                            </span>
                                        </td>
                                        <td class="text-body-secondary small">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="text-end pe-4">
                                            <div class="d-inline-flex gap-2">
                                                <a href="{{ route('user.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary fw-semibold" title="View Order Details">
                                                    <i class="bi bi-eye me-1"></i> Details
                                                </a>
                                                @foreach($order->items as $item)
                                                    <a href="{{ route('download.file', $item->id) }}" class="btn btn-sm btn-success fw-bold" title="Download ZIP">
                                                        <i class="bi bi-download me-1"></i> ZIP
                                                    </a>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-transparent py-3">
                        {{ $orders->links() }}
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-body-tertiary">
                    <i class="bi bi-bag-x display-4 text-muted mb-3"></i>
                    <h3 class="h5 fw-bold text-body-emphasis">No Orders Found</h3>
                    <p class="text-body-secondary small mb-4">You haven't placed any orders yet. Discover software starter kits and boilerplates on our marketplace.</p>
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
