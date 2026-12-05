@extends('layouts.superadminapp')

@section('title', 'Master Download Audit Logs')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Master Download Audit Logs</h1>
            <p class="text-secondary small mb-0">System audit log of all source code ZIP packages downloaded by customers.</p>
        </div>
    </div>

    <div class="card border-secondary rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom border-secondary p-4">
            <form action="{{ route('superadmin.downloads.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search by customer name, email, project title, or IP address..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-bold w-100"><i class="bi bi-search me-1"></i> Filter Logs</button>
                    @if(request('search'))
                        <a href="{{ route('superadmin.downloads.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Downloaded Project</th>
                            <th>Customer Name</th>
                            <th>Customer Email</th>
                            <th>IP Address</th>
                            <th class="pe-4 text-end">Downloaded Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($downloads as $dl)
                            <tr>
                                <td class="ps-4 fw-bold text-white">
                                    <div class="d-flex align-items-center gap-2">
                                        <i class="bi bi-file-earmark-zip-fill text-warning fs-5"></i>
                                        <span>{{ $dl->orderItem?->project_title ?? 'ZIP Source Code Package' }}</span>
                                    </div>
                                </td>
                                <td>{{ $dl->user?->name ?? 'Deleted User' }}</td>
                                <td class="small text-secondary">{{ $dl->user?->email ?? 'N/A' }}</td>
                                <td><code class="text-info bg-dark px-2 py-1 rounded">{{ $dl->ip_address }}</code></td>
                                <td class="pe-4 text-end extra-small text-secondary">{{ $dl->downloaded_at ? $dl->downloaded_at->format('M d, Y h:i A') : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-secondary">No download logs recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($downloads->hasPages())
            <div class="card-footer bg-transparent border-top border-secondary py-3">
                {{ $downloads->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
