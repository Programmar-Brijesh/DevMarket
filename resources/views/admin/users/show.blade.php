@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary mb-2"><i class="bi bi-arrow-left me-1"></i> Back to Users Directory</a>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">User Profile: {{ $user->name }}</h1>
            <p class="text-body-secondary small mb-0">Overview of user account details, order history, and saved wishlist projects.</p>
        </div>
    </div>

    <!-- User Header Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-column flex-md-row align-items-center gap-4">
                <img src="{{ $user->avatar_url }}" class="rounded-circle border shadow-sm object-fit-cover" style="width: 80px; height: 80px;" alt="{{ $user->name }}">
                <div class="flex-grow-1 text-center text-md-start">
                    <h3 class="h5 fw-bold text-body-emphasis mb-1">
                        {{ $user->name }}
                        @if($user->hasVerifiedEmail())
                            <i class="bi bi-patch-check-fill text-primary ms-1" data-bs-toggle="tooltip" title="Verified Account"></i>
                        @endif
                    </h3>
                    <p class="text-body-secondary mb-2 small"><i class="bi bi-envelope me-1"></i> {{ $user->email }} • <span class="badge bg-subtle text-primary border">@<span>{{ $user->username ?? 'user' }}</span></span></p>
                    <div class="d-flex flex-wrap gap-2 justify-content-center justify-content-md-start">
                        <span class="badge bg-body-tertiary text-body-secondary border px-3 py-2 rounded-pill small">
                            Phone: {{ $user->phone ?? 'Not set' }}
                        </span>
                        <span class="badge bg-body-tertiary text-body-secondary border px-3 py-2 rounded-pill small">
                            Joined: {{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}
                        </span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
                            Total Spent: ${{ number_format($totalSpent, 2) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order History Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-transparent border-bottom p-4">
            <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-receipt text-primary me-2"></i>User Purchase History ({{ $user->orders->count() }})</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="ps-4">Order #</th>
                            <th>Projects Purchased</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($user->orders as $order)
                            <tr>
                                <td class="ps-4 fw-bold text-body-emphasis">#{{ $order->order_number }}</td>
                                <td>
                                    @foreach($order->items as $item)
                                        <div class="fw-semibold text-body-emphasis small">
                                            <i class="bi bi-box-seam text-primary me-1"></i> {{ $item->project?->title }}
                                        </div>
                                    @endforeach
                                </td>
                                <td class="fw-bold text-success">${{ number_format($order->total_amount, 2) }}</td>
                                <td><span class="badge bg-success-subtle text-success border border-success-subtle">{{ ucfirst($order->payment_status) }}</span></td>
                                <td class="text-body-secondary small">{{ $order->created_at->format('M d, Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-light border">View Order</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-body-secondary">User has not placed any orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
