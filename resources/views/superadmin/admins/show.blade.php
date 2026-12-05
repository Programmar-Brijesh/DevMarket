@extends('layouts.superadminapp')

@section('title', 'Admin Details & Projects - ' . $admin->name)

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <a href="{{ route('superadmin.admins.index') }}" class="btn btn-sm btn-outline-secondary mb-2 fw-bold">
                <i class="bi bi-arrow-left me-1"></i> Back to Admins List
            </a>
            <h1 class="h3 fw-bold text-white mb-1"><i class="bi bi-person-badge text-warning me-2"></i>{{ $admin->name }}</h1>
            <p class="text-secondary small mb-0">Admin Profile Details & Uploaded Marketplace Projects.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Admin Overview Card -->
    <div class="card border-secondary p-4 mb-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar bg-warning text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 60px; height: 60px;">
                        {{ strtoupper(substr($admin->name, 0, 2)) }}
                    </div>
                    <div>
                        <h5 class="fw-bold text-white mb-1">{{ $admin->name }}</h5>
                        <div class="text-secondary small mb-1"><i class="bi bi-envelope me-1"></i>{{ $admin->email }}</div>
                        <div><code class="text-warning bg-dark px-2 py-1 rounded">@ {{ $admin->username }}</code></div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-md-end border-start-md border-secondary">
                <div class="row g-3 text-center">
                    <div class="col-6">
                        <div class="extra-small text-uppercase text-secondary fw-bold">Uploaded Projects</div>
                        <div class="fs-3 fw-bold text-warning">{{ $projects->total() }}</div>
                    </div>
                    <div class="col-6">
                        <div class="extra-small text-uppercase text-secondary fw-bold">Account Created</div>
                        <div class="fs-6 fw-bold text-white mt-1">{{ $admin->created_at ? $admin->created_at->format('M d, Y') : 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Uploaded Projects by this Admin Table -->
    <div class="card border-secondary overflow-hidden">
        <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
            <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-box-seam text-info me-2"></i>Projects Uploaded by {{ $admin->name }}</h5>
            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle px-3 py-1">{{ $projects->total() }} Projects Total</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Project Details</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Approval Status</th>
                            <th>Visibility</th>
                            <th class="pe-4 text-end">SuperAdmin Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $project->thumbnail_url }}" class="rounded object-fit-cover border border-secondary shadow-sm" style="width: 54px; height: 42px;" alt="{{ $project->title }}">
                                        <div>
                                            <div class="fw-bold text-white fs-6">{{ $project->title }}</div>
                                            <div class="text-secondary extra-small"><i class="bi bi-code-slash me-1"></i>{{ $project->technology }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-dark border text-info">{{ $project->category?->name }}</span></td>
                                <td class="fw-bold text-success">${{ number_format($project->effective_price, 2) }}</td>
                                <td>
                                    @if(($project->approval_status ?? 'approved') === 'approved')
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                    @elseif($project->approval_status === 'rejected')
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger-subtle px-3 py-1"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning-subtle px-3 py-1"><i class="bi bi-clock-history me-1"></i> Pending Approval</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('superadmin.projects.toggle-status', $project->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $project->status === 'published' ? 'btn-outline-success' : 'btn-outline-secondary' }} px-3" title="Toggle Draft / Published">
                                            <i class="bi {{ $project->status === 'published' ? 'bi-globe' : 'bi-eye-slash' }} me-1"></i> {{ ucfirst($project->status) }}
                                        </button>
                                    </form>
                                </td>
                                <td class="pe-4 text-end">
                                    <div class="d-inline-flex gap-2">
                                        @if(($project->approval_status ?? 'approved') !== 'approved')
                                            <form action="{{ route('superadmin.projects.approve', $project->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success fw-bold px-3">
                                                    <i class="bi bi-check-lg me-1"></i> Approve
                                                </button>
                                            </form>
                                        @endif

                                        @if(($project->approval_status ?? 'approved') !== 'rejected')
                                            <form action="{{ route('superadmin.projects.reject', $project->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-warning fw-bold px-2" title="Reject Submission">
                                                    <i class="bi bi-x-lg"></i> Reject
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('superadmin.projects.destroy', $project->id) }}" method="POST" class="d-inline ajax-delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Project">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    <i class="bi bi-box-seam display-4 d-block mb-3 text-muted"></i>
                                    This admin has not uploaded any projects yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($projects->hasPages())
            <div class="card-footer bg-transparent border-top border-secondary py-3">
                {{ $projects->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
