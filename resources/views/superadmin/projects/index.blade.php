@extends('layouts.superadminapp')

@section('title', 'Project Submissions & Verification Control')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Project Submissions & Verification Control</h1>
            <p class="text-secondary small mb-0">Review, verify, approve, publish, draft, or delete project uploads submitted by platform administrators.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Filters Bar -->
    <div class="card border-secondary p-3 mb-4">
        <form action="{{ route('superadmin.projects.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search project title or tech..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="approval_status" class="form-select bg-dark text-white border-secondary">
                    <option value="">-- All Approval Statuses --</option>
                    <option value="pending" {{ request('approval_status') === 'pending' ? 'selected' : '' }}>Pending Review</option>
                    <option value="approved" {{ request('approval_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('approval_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="admin_id" class="form-select bg-dark text-white border-secondary">
                    <option value="">-- All Uploading Admins --</option>
                    @foreach($admins as $adm)
                        <option value="{{ $adm->id }}" {{ request('admin_id') == $adm->id ? 'selected' : '' }}>{{ $adm->name }} (@ {{ $adm->username }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-info fw-bold w-100"><i class="bi bi-filter me-1"></i> Filter</button>
                <a href="{{ route('superadmin.projects.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-circle"></i></a>
            </div>
        </form>
    </div>

    <!-- Projects Table -->
    <div class="card border-secondary overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Project Details</th>
                            <th>Uploader Admin</th>
                            <th>Price</th>
                            <th>Approval Status</th>
                            <th>Marketplace Status</th>
                            <th class="pe-4 text-end">SuperAdmin Verification Actions</th>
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
                                            <div class="text-secondary extra-small"><i class="bi bi-tag-fill me-1"></i>{{ $project->category?->name }} • {{ $project->technology }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($project->admin)
                                        <a href="{{ route('superadmin.admins.show', $project->admin->id) }}" class="text-info fw-semibold text-decoration-none">
                                            <i class="bi bi-person-circle me-1"></i>{{ $project->admin->name }}
                                        </a>
                                    @else
                                        <span class="badge bg-secondary">System Root</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-success">${{ number_format($project->effective_price, 2) }}</td>
                                <td>
                                    @if(($project->approval_status ?? 'approved') === 'approved')
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-1"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                    @elseif($project->approval_status === 'rejected')
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger-subtle px-3 py-1"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning-subtle px-3 py-1"><i class="bi bi-clock-history me-1"></i> Pending Review</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('superadmin.projects.toggle-status', $project->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $project->status === 'published' ? 'btn-outline-success' : 'btn-outline-secondary' }} px-3" title="Click to toggle Draft / Published">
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
                                    <i class="bi bi-folder-x display-4 d-block mb-3 text-muted"></i>
                                    No project submissions found.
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
