@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Customer Download Logs</h1>
            <p class="text-body-secondary small mb-0">Audit trail of all digital project ZIP downloads, IP addresses, and timestamps.</p>
        </div>
        <div>
            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 fs-6 fw-bold">
                <i class="bi bi-cloud-arrow-down-fill me-1"></i> Total Downloads: {{ number_format($totalDownloadsCount) }}
            </span>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom p-4">
            <form action="{{ route('admin.downloads.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-search text-body-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by customer, project, or IP address..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold w-100"><i class="bi bi-funnel me-1"></i> Filter Logs</button>
                    @if(request('search'))
                        <a href="{{ route('admin.downloads.index') }}" class="btn btn-outline-secondary" title="Reset Search"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="ps-4">Customer</th>
                            <th>Downloaded Project</th>
                            <th>IP Address</th>
                            <th>Download Timestamp</th>
                            <th class="text-end pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($downloads as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-body-emphasis">{{ $log->user?->name ?? 'User' }}</div>
                                    <div class="extra-small text-body-secondary">{{ $log->user?->email }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-body-emphasis small">
                                        <i class="bi bi-file-earmark-zip text-warning me-1"></i>
                                        {{ $log->orderItem?->project?->title ?? 'Source Archive' }}
                                    </div>
                                </td>
                                <td><code class="text-primary bg-subtle px-2 py-1 rounded">{{ $log->ip_address ?? '127.0.0.1' }}</code></td>
                                <td class="text-body-secondary small">{{ $log->downloaded_at ? \Carbon\Carbon::parse($log->downloaded_at)->format('M d, Y H:i:s') : 'N/A' }}</td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check-circle me-1"></i> Completed
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-body-secondary">
                                    <i class="bi bi-cloud-arrow-down display-4 d-block mb-3 text-muted"></i>
                                    No download activity recorded yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent py-3">
            {{ $downloads->links() }}
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
