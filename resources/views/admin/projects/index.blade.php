@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Project Marketplace Catalog</h1>
            <p class="text-body-secondary small mb-0">Publish, update, and manage developer templates, web apps, and code assets.</p>
        </div>
        <div>
            <a href="{{ route('admin.projects.create') }}" class="btn btn-primary fw-bold px-4 shadow-sm">
                <i class="bi bi-plus-lg me-1"></i> Add New Project
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom p-4">
            <form action="{{ route('admin.projects.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-search text-body-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search title, technology..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <select name="category_id" class="form-select" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if(request('search') || request('category_id'))
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary" title="Reset Filters"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="ps-4">Project Details</th>
                            <th>Category</th>
                            <th>Pricing</th>
                            <th>Approval Status</th>
                            <th>Visibility</th>
                            <th>Featured</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $project->thumbnail_url }}" class="rounded object-fit-cover border shadow-sm" style="width: 54px; height: 42px;" alt="{{ $project->title }}">
                                        <div>
                                            <div class="fw-bold text-body-emphasis fs-6">{{ $project->title }}</div>
                                            <div class="text-body-secondary extra-small"><i class="bi bi-code-slash me-1"></i> {{ $project->technology }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-subtle text-primary border">{{ $project->category?->name }}</span></td>
                                <td>
                                    <div class="fw-bold text-body-emphasis">${{ number_format($project->effective_price, 2) }}</div>
                                    @if($project->is_discounted)
                                        <div class="text-body-secondary extra-small text-decoration-line-through">${{ number_format($project->price, 2) }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if(($project->approval_status ?? 'approved') === 'approved')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-check-circle-fill me-1"></i> Approved</span>
                                    @elseif($project->approval_status === 'rejected')
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger-subtle"><i class="bi bi-x-circle-fill me-1"></i> Rejected</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle"><i class="bi bi-clock-history me-1"></i> Pending Approval</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project->status === 'published')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Published</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border">Draft</span>
                                    @endif
                                </td>
                                <td>
                                    @if($project->featured)
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning-subtle"><i class="bi bi-star-fill me-1"></i> Featured</span>
                                    @else
                                        <span class="text-body-secondary small">Standard</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn btn-sm btn-outline-info me-1" title="View Public Page"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary me-1" title="Edit Project"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline ajax-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Project"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-body-secondary">
                                    <i class="bi bi-box-seam display-4 d-block mb-3 text-muted"></i>
                                    No projects found matching your criteria.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent py-3">
            {{ $projects->links() }}
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
