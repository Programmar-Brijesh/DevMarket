@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary mb-2"><i class="bi bi-arrow-left me-1"></i> Back to Orders Log</a>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Order #{{ $order->order_number }} Payment Verification</h1>
            <p class="text-body-secondary small mb-0">Review buyer payment evidence (UTR & receipt screenshot) and authorize project download access.</p>
        </div>
        <div>
            @if($order->payment_status === 'paid')
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 fs-6">
                    <i class="bi bi-check-circle-fill me-1"></i> Paid & Verified
                </span>
            @elseif($order->payment_status === 'pending')
                <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 fs-6">
                    <i class="bi bi-clock-history me-1"></i> Pending Verification
                </span>
            @elseif($order->payment_status === 'rejected')
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 fs-6">
                    <i class="bi bi-x-circle-fill me-1"></i> Payment Rejected
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-warning rounded-3 mb-4">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
        </div>
    @endif

    <div class="row g-4">
        <!-- Left Side: Order Items & Payment Verification Evidence -->
        <div class="col-lg-7">
            <!-- Payment Proof Evidence Box -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 border-start border-4 {{ $order->payment_status === 'paid' ? 'border-success' : ($order->payment_status === 'pending' ? 'border-warning' : 'border-danger') }}">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-shield-check text-primary me-2"></i>Buyer Payment Evidence</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="extra-small text-body-secondary fw-bold text-uppercase">Transaction UTR / Ref ID</label>
                            <div class="d-flex align-items-center gap-2 mt-1">
                                <code class="fs-5 fw-bold bg-subtle px-3 py-1 rounded border text-body-emphasis">{{ $order->transaction_id ?? 'N/A' }}</code>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="extra-small text-body-secondary fw-bold text-uppercase">Payment App / Method</label>
                            <div class="fw-bold text-body-emphasis fs-6 mt-1"><i class="bi bi-phone me-1 text-primary"></i> {{ $order->payment_app ?? 'UPI' }}</div>
                        </div>
                    </div>

                    @if($order->payment_screenshot_url)
                        <div class="mb-4">
                            <label class="extra-small text-body-secondary fw-bold text-uppercase mb-2 d-block">Submitted Receipt Screenshot</label>
                            <div class="p-2 border rounded bg-subtle text-center d-inline-block">
                                <a href="{{ $order->payment_screenshot_url }}" target="_blank" title="Click to view full image">
                                    <img src="{{ $order->payment_screenshot_url }}" class="img-fluid rounded border shadow-sm" style="max-height: 350px; object-fit: contain;" alt="Payment Screenshot">
                                </a>
                                <div class="extra-small text-muted mt-2"><i class="bi bi-box-arrow-up-right me-1"></i> Click screenshot to view full resolution</div>
                            </div>
                        </div>
                    @endif

                    @if($order->buyer_note)
                        <div class="p-3 bg-subtle rounded border mb-3">
                            <strong class="extra-small text-body-secondary text-uppercase d-block mb-1">Buyer Note:</strong>
                            <div class="small text-body-emphasis">{{ $order->buyer_note }}</div>
                        </div>
                    @endif

                    @if($order->rejection_reason)
                        <div class="p-3 bg-danger bg-opacity-10 text-danger rounded border border-danger-subtle mb-3">
                            <strong class="extra-small text-uppercase d-block mb-1">Rejection Reason:</strong>
                            <div class="small">{{ $order->rejection_reason }}</div>
                        </div>
                    @endif
                </div>

                <!-- Action Buttons for Seller -->
                <div class="card-footer bg-body-tertiary p-4">
                    @if($order->payment_status === 'pending')
                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <form action="{{ route('admin.orders.approve', $order->id) }}" method="POST" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-success btn-lg w-100 fw-bold shadow-sm" onclick="return confirm('Are you sure you verified this UTR payment? This will grant instant download access to the buyer.')">
                                    <i class="bi bi-check-circle-fill me-2"></i> Approve Payment & Unlock Download
                                </button>
                            </form>

                            <button type="button" class="btn btn-outline-danger btn-lg fw-bold" data-bs-toggle="collapse" data-bs-target="#rejectCollapse">
                                <i class="bi bi-x-circle me-1"></i> Reject Payment
                            </button>
                        </div>

                        <!-- Reject Form Collapse -->
                        <div class="collapse mt-3" id="rejectCollapse">
                            <div class="card card-body border-danger border-opacity-50 bg-danger bg-opacity-10">
                                <h6 class="fw-bold text-danger mb-2">Reject Payment Submission</h6>
                                <form action="{{ route('admin.orders.reject', $order->id) }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label class="form-label small text-danger fw-bold">Reason for Rejection <span class="text-danger">*</span></label>
                                        <textarea name="rejection_reason" class="form-control" rows="2" placeholder="e.g. Invalid UTR ID, screenshot does not match amount..." required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-danger fw-bold">Confirm Reject</button>
                                </form>
                            </div>
                        </div>
                    @elseif($order->payment_status === 'paid')
                        <div class="text-success fw-bold">
                            <i class="bi bi-check-circle-fill me-2"></i> Verified on {{ $order->verified_at ? $order->verified_at->format('M d, Y H:i') : $order->updated_at->format('M d, Y') }}. Download access is unlocked for the buyer.
                        </div>
                    @else
                        <div class="text-danger fw-bold">
                            <i class="bi bi-x-circle-fill me-2"></i> Payment rejected. Buyer has been notified.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Side: Purchased Items & Customer Info -->
        <div class="col-lg-5">
            <!-- Purchased Items -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-box-seam text-primary me-2"></i>Purchased Items</h5>
                </div>
                <div class="card-body p-4">
                    @foreach($order->items as $item)
                        <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom last-border-0">
                            <img src="{{ $item->project?->thumbnail_url }}" class="rounded border object-fit-cover" style="width: 70px; height: 50px;" alt="{{ $item->project?->title }}">
                            <div class="flex-grow-1">
                                <h6 class="fw-bold mb-1">
                                    <a href="{{ route('projects.show', $item->project?->slug ?? '#') }}" target="_blank" class="text-body-emphasis text-decoration-none hover-primary">
                                        {{ $item->project?->title }}
                                    </a>
                                </h6>
                                <div class="extra-small text-body-secondary">
                                    Tech: {{ $item->project?->technology }}
                                </div>
                            </div>
                            <div class="fw-bold text-success fs-5">
                                ${{ number_format($item->price, 2) }}
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="card-footer bg-body-tertiary p-4 d-flex justify-content-between align-items-center">
                    <span class="fw-bold text-body-emphasis">Total Payable</span>
                    <span class="fs-4 fw-bold text-success">${{ number_format($order->total_amount, 2) }}</span>
                </div>
            </div>

            <!-- Customer Overview -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-person text-primary me-2"></i>Customer Information</h5>
                </div>
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label class="extra-small text-body-secondary fw-bold text-uppercase">Buyer Name</label>
                        <div class="fw-bold text-body-emphasis fs-6">{{ $order->user?->name }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="extra-small text-body-secondary fw-bold text-uppercase">Email Address</label>
                        <div class="fw-bold text-body-emphasis fs-6">{{ $order->user?->email }}</div>
                    </div>
                    <div>
                        <label class="extra-small text-body-secondary fw-bold text-uppercase">Order Submission Date</label>
                        <div class="fw-bold text-body-emphasis fs-6">{{ $order->created_at->format('F d, Y \a\t H:i:s') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
