@extends('layouts.superadminapp')

@section('title', 'Platform Live Activity Log Center')

@section('content')
<div class="container-fluid py-2">
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">
                <i class="bi bi-activity text-warning me-2"></i> Live Platform Activity Center
                <span class="badge bg-success bg-opacity-25 text-success ms-2 font-monospace fs-6 px-3 py-1">
                    <span class="spinner-grow spinner-grow-sm text-success me-1" role="status" style="width: 8px; height: 8px;"></span> Live Feed
                </span>
            </h1>
            <p class="text-secondary small mb-0">Real-time surveillance of customer signups, seller applications, orders, UTR payments, and support tickets.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button id="manualRefreshBtn" class="btn btn-outline-warning btn-sm fw-bold">
                <i class="bi bi-arrow-clockwise me-1"></i> Refresh Now
            </button>
        </div>
    </div>

    <!-- Key Metrics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg">
            <div class="card border-secondary bg-dark text-white rounded-4 p-3 shadow-sm">
                <div class="text-secondary small text-uppercase fw-bold mb-1"><i class="bi bi-people text-info me-1"></i> Customers</div>
                <div class="fs-4 fw-bold text-white" id="stat-total-users">{{ number_format($stats['total_users']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-secondary bg-dark text-white rounded-4 p-3 shadow-sm">
                <div class="text-secondary small text-uppercase fw-bold mb-1"><i class="bi bi-shop text-warning me-1"></i> Sellers</div>
                <div class="fs-4 fw-bold text-warning" id="stat-total-admins">{{ number_format($stats['total_admins']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-secondary bg-dark text-white rounded-4 p-3 shadow-sm">
                <div class="text-secondary small text-uppercase fw-bold mb-1"><i class="bi bi-clock-history text-danger me-1"></i> Pending Verification</div>
                <div class="fs-4 fw-bold text-danger" id="stat-pending-orders">{{ number_format($stats['pending_orders']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-secondary bg-dark text-white rounded-4 p-3 shadow-sm">
                <div class="text-secondary small text-uppercase fw-bold mb-1"><i class="bi bi-chat-left-dots text-primary me-1"></i> Open Tickets</div>
                <div class="fs-4 fw-bold text-primary" id="stat-open-inquiries">{{ number_format($stats['open_inquiries']) }}</div>
            </div>
        </div>
        <div class="col-6 col-lg">
            <div class="card border-secondary bg-dark text-white rounded-4 p-3 shadow-sm">
                <div class="text-secondary small text-uppercase fw-bold mb-1"><i class="bi bi-cloud-arrow-down text-success me-1"></i> Total Downloads</div>
                <div class="fs-4 fw-bold text-success" id="stat-total-downloads">{{ number_format($stats['total_downloads']) }}</div>
            </div>
        </div>
    </div>

    <!-- Main Live Stream Grid -->
    <div class="row g-4">
        <!-- Left: Real-time Chronological Stream -->
        <div class="col-lg-7">
            <div class="card border-secondary rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-white mb-0"><i class="bi bi-broadcast text-danger me-2"></i> Chronological Activity Stream</h6>
                    <span class="text-secondary extra-small" id="lastUpdatedTime">Updated just now</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush" id="liveTimelineContainer">
                        @forelse($timeline as $item)
                            <a href="{{ $item['url'] }}" class="list-group-item bg-dark text-white border-bottom border-secondary p-3 text-decoration-none list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi {{ $item['icon'] }} text-{{ $item['color'] }} fs-5"></i>
                                        <span class="fw-bold text-white">{{ $item['title'] }}</span>
                                    </div>
                                    <span class="badge bg-{{ $item['color'] }} bg-opacity-25 text-{{ $item['color'] }} border border-{{ $item['color'] }}-subtle px-2 py-1 small">
                                        {{ $item['type'] }}
                                    </span>
                                </div>
                                <div class="small text-secondary mb-1 ps-4 ms-2">{!! $item['description'] !!}</div>
                                <div class="extra-small text-muted text-end">{{ $item['time_ago'] }}</div>
                            </a>
                        @empty
                            <div class="p-5 text-center text-secondary small">No activity logged yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Recent Orders & Inquiries Cards -->
        <div class="col-lg-5">
            <!-- Recent Orders Card -->
            <div class="card border-secondary rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-white mb-0"><i class="bi bi-cart-check text-success me-2"></i> Payment Proof Submissions</h6>
                    <span class="badge bg-success bg-opacity-25 text-success">{{ $recentOrders->count() }} Orders</span>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentOrders as $order)
                            <div class="list-group-item bg-dark text-white border-bottom border-secondary p-3">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold text-warning">#{{ $order->order_number }} &bull; ${{ number_format($order->total_amount, 2) }}</div>
                                    <span class="badge {{ $order->payment_status === 'paid' ? 'bg-success' : ($order->payment_status === 'pending' ? 'bg-warning text-dark' : 'bg-danger') }}">
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </div>
                                <div class="small text-secondary mb-1">
                                    Buyer: <strong class="text-white">{{ $order->user->name ?? 'Guest' }}</strong>
                                    @if($order->transaction_id) | UTR: <code class="text-info">{{ $order->transaction_id }}</code> @endif
                                </div>
                                <div class="extra-small text-muted text-end">{{ $order->created_at->diffForHumans() }}</div>
                            </div>
                        @empty
                            <div class="p-4 text-center text-secondary small">No recent orders recorded.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Support Inquiries Card -->
            <div class="card border-secondary rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-3 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold text-white mb-0"><i class="bi bi-chat-square-dots text-info me-2"></i> Recent Customer Tickets</h6>
                    <a href="{{ route('superadmin.inquiries.index') }}" class="btn btn-xs btn-outline-info">Manage</a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentInquiries as $inq)
                            <a href="{{ route('superadmin.inquiries.show', $inq->id) }}" class="list-group-item bg-dark text-white border-bottom border-secondary p-3 text-decoration-none list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="fw-bold text-white">{{ Str::limit($inq->subject, 30) }}</div>
                                    <span class="badge {{ $inq->status === 'open' ? 'bg-warning text-dark' : 'bg-success' }}">{{ ucfirst($inq->status) }}</span>
                                </div>
                                <div class="small text-secondary mb-1">From: <strong class="text-white">{{ $inq->name }}</strong></div>
                                <div class="extra-small text-muted text-end">{{ $inq->created_at->diffForHumans() }}</div>
                            </a>
                        @empty
                            <div class="p-4 text-center text-secondary small">No support inquiries found.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- AJAX Auto-refresh Polling Script -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const refreshBtn = document.getElementById('manualRefreshBtn');
    const timelineContainer = document.getElementById('liveTimelineContainer');
    const lastUpdated = document.getElementById('lastUpdatedTime');

    function fetchActivityFeed() {
        fetch('{{ route("superadmin.activities.index") }}', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update stats
                document.getElementById('stat-total-users').innerText = Number(data.stats.total_users).toLocaleString();
                document.getElementById('stat-total-admins').innerText = Number(data.stats.total_admins).toLocaleString();
                document.getElementById('stat-pending-orders').innerText = Number(data.stats.pending_orders).toLocaleString();
                document.getElementById('stat-open-inquiries').innerText = Number(data.stats.open_inquiries).toLocaleString();
                document.getElementById('stat-total-downloads').innerText = Number(data.stats.total_downloads).toLocaleString();

                // Re-render Timeline stream
                if (data.timeline && data.timeline.length > 0) {
                    let html = '';
                    data.timeline.forEach(item => {
                        html += `
                            <a href="${item.url}" class="list-group-item bg-dark text-white border-bottom border-secondary p-3 text-decoration-none list-group-item-action">
                                <div class="d-flex justify-content-between align-items-start mb-1">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi ${item.icon} text-${item.color} fs-5"></i>
                                        <span class="fw-bold text-white">${item.title}</span>
                                    </div>
                                    <span class="badge bg-${item.color} bg-opacity-25 text-${item.color} border border-${item.color}-subtle px-2 py-1 small">
                                        ${item.type}
                                    </span>
                                </div>
                                <div class="small text-secondary mb-1 ps-4 ms-2">${item.description}</div>
                                <div class="extra-small text-muted text-end">${item.time_ago}</div>
                            </a>
                        `;
                    });
                    timelineContainer.innerHTML = html;
                }

                if (lastUpdated) {
                    const now = new Date();
                    lastUpdated.innerText = 'Updated at ' + now.toLocaleTimeString();
                }
            }
        })
        .catch(err => console.log('Activity feed update error:', err));
    }

    if (refreshBtn) {
        refreshBtn.addEventListener('click', function () {
            this.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Fetching...';
            fetchActivityFeed();
            setTimeout(() => {
                this.innerHTML = '<i class="bi bi-arrow-clockwise me-1"></i> Refresh Now';
            }, 800);
        });
    }

    // Auto poll every 8 seconds
    setInterval(fetchActivityFeed, 8000);
});
</script>
@endpush
@endsection
