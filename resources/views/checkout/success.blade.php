@extends('layouts.app')

@section('title', 'Order Status - ' . $order->order_number)

@section('content')
<div class="py-5">
    <div class="container container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <div class="card border shadow-sm rounded-3 p-4 p-md-5">
                    @if($order->payment_status === 'paid')
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success rounded-circle p-3 mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-check-lg display-4"></i>
                            </div>
                            <h1 class="h2 fw-bold text-body-emphasis">Payment Verified & Completed!</h1>
                            <p class="text-body-secondary">Thank you for your purchase. Order <strong>#{{ $order->order_number }}</strong> has been verified. You can now download the project files immediately.</p>
                            <span class="badge bg-success text-white px-3 py-2 fs-6 rounded-pill"><i class="bi bi-unlock-fill me-1"></i> Instant Download Unlocked</span>
                        </div>
                    @elseif($order->payment_status === 'pending')
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning rounded-circle p-3 mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-hourglass-split display-4"></i>
                            </div>
                            <h1 class="h2 fw-bold text-body-emphasis">Payment Proof Submitted</h1>
                            <p class="text-body-secondary mb-1">Order <strong>#{{ $order->order_number }}</strong> is currently <strong>awaiting seller verification</strong>.</p>
                            <span class="badge bg-warning text-dark px-3 py-2 fs-6 rounded-pill"><i class="bi bi-clock-history me-1"></i> Pending Seller Verification</span>
                        </div>
                    @else
                        <div class="mb-4">
                            <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 text-danger rounded-circle p-3 mb-3" style="width: 80px; height: 80px;">
                                <i class="bi bi-x-circle-fill display-4"></i>
                            </div>
                            <h1 class="h2 fw-bold text-body-emphasis">Payment Verification Issue</h1>
                            <p class="text-body-secondary">The seller rejected your submitted payment proof for Order <strong>#{{ $order->order_number }}</strong>.</p>
                            @if($order->rejection_reason)
                                <div class="alert alert-danger bg-danger bg-opacity-10 text-danger border-0 small max-w-md mx-auto rounded-3">
                                    <strong>Seller Reason:</strong> {{ $order->rejection_reason }}
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="card border bg-subtle p-3 text-start rounded-3 mb-4">
                        <h2 class="h6 fw-bold mb-3 border-bottom pb-2 text-body-emphasis"><i class="bi bi-receipt me-2"></i>Order & Payment Verification Details</h2>
                        <div class="row g-2 small text-body-secondary mb-3">
                            <div class="col-sm-6">
                                <div><strong>Transaction UTR ID:</strong> {{ $order->transaction_id ?? 'N/A' }}</div>
                                <div><strong>Payment App:</strong> {{ $order->payment_app ?? 'UPI' }}</div>
                            </div>
                            <div class="col-sm-6">
                                <div><strong>Total Amount:</strong> ${{ number_format($order->total_amount, 2) }}</div>
                                <div><strong>Status:</strong> {{ ucfirst($order->payment_status) }}</div>
                            </div>
                        </div>

                        @foreach($order->items as $item)
                            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 py-3 border-top">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item->project->thumbnail_url }}" class="rounded border object-fit-cover" style="width: 65px; height: 50px;" alt="{{ $item->project->title }}">
                                    <div>
                                        <div class="fw-bold text-body-emphasis">{{ $item->project->title }}</div>
                                        <div class="extra-small text-body-secondary">{{ $item->project->technology }} • Seller: {{ $item->project->admin?->name ?? 'Verified Seller' }}</div>
                                    </div>
                                </div>
                                <div>
                                    @if($order->payment_status === 'paid')
                                        <a href="{{ route('download.file', $item->id) }}" class="btn btn-success btn-sm fw-bold shadow-sm">
                                            <i class="bi bi-download me-1"></i> Download Project ZIP
                                        </a>
                                    @elseif($order->payment_status === 'pending')
                                        <button class="btn btn-secondary btn-sm opacity-75" disabled title="Pending seller payment verification">
                                            <i class="bi bi-lock-fill me-1"></i> Download Locked (Pending)
                                        </button>
                                    @else
                                        <span class="badge bg-danger">Verification Rejected</span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                        <a href="{{ route('downloads') }}" class="btn btn-outline-primary fw-semibold">
                            <i class="bi bi-box-seam me-1"></i> My Downloads & Orders
                        </a>
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary fw-semibold">
                            Browse Marketplace <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
