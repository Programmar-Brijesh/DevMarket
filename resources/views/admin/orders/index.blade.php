@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Customer Sales & Payment Proof Verifications</h1>
            <p class="text-body-secondary small mb-0">Review buyer UPI transaction proofs (UTR & Screenshots), verify payment transfers, and approve download access.</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom p-4">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-search text-body-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search Order #, UTR, or Customer..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select" onchange="this.form.submit()">
                        <option value="">All Payment Statuses</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid & Verified</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="ps-4">Order #</th>
                            <th>Customer Info</th>
                            <th>Purchased Project</th>
                            <th>UTR / Ref ID</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date & Time</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold text-body-emphasis">#{{ $order->order_number }}</td>
                                <td>
                                    <div class="fw-bold text-body-emphasis">{{ $order->user?->name ?? 'Guest Customer' }}</div>
                                    <div class="extra-small text-body-secondary">{{ $order->user?->email }}</div>
                                </td>
                                <td>
                                    @foreach($order->items as $item)
                                        <div class="fw-semibold text-body-emphasis small">
                                            <i class="bi bi-box-seam text-primary me-1"></i> {{ $item->project?->title }}
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    @if($order->transaction_id)
                                        <code class="bg-subtle px-2 py-1 rounded text-body-emphasis border small">{{ $order->transaction_id }}</code>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                <td>
                                    @if($order->payment_status === 'paid')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i> Paid & Approved</span>
                                    @elseif($order->payment_status === 'pending')
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle"><i class="bi bi-clock-history me-1"></i> Pending Verification</span>
                                    @elseif($order->payment_status === 'rejected')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">{{ ucfirst($order->payment_status) }}</span>
                                    @endif
                                </td>
                                <td class="text-body-secondary small">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm {{ $order->payment_status === 'pending' ? 'btn-warning fw-bold shadow-sm' : 'btn-outline-primary fw-semibold' }}">
                                        @if($order->payment_status === 'pending')
                                            <i class="bi bi-shield-check me-1"></i> Verify Payment
                                        @else
                                            View Details <i class="bi bi-arrow-right ms-1"></i>
                                        @endif
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-body-secondary">
                                    <i class="bi bi-receipt display-4 d-block mb-3 text-muted"></i>
                                    No customer sales found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent py-3">
            {{ $orders->links() }}
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
