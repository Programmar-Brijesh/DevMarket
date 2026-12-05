@extends('layouts.superadminapp')

@section('title', 'Categories Management')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Marketplace Categories Management</h1>
            <p class="text-secondary small mb-0">Create, edit, and organize product categories across the marketplace.</p>
        </div>
        <button type="button" class="btn btn-warning fw-bold px-4 shadow" data-bs-toggle="modal" data-bs-target="#createCategoryModal">
            <i class="bi bi-plus-lg me-1"></i> Add Category
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-secondary rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom border-secondary p-4">
            <form action="{{ route('superadmin.categories.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search category by name or description..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-bold w-100"><i class="bi bi-search me-1"></i> Search</button>
                    @if(request('search'))
                        <a href="{{ route('superadmin.categories.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Icon & Name</th>
                            <th>Slug Handle</th>
                            <th>Description</th>
                            <th>Total Assets</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr>
                                <td class="ps-4 fw-bold text-white">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="rounded-circle p-2 bg-dark text-info border border-secondary fs-5">
                                            <i class="bi {{ $cat->icon ?? 'bi-folder' }}"></i>
                                        </div>
                                        <span>{{ $cat->name }}</span>
                                    </div>
                                </td>
                                <td><code class="text-warning bg-dark px-2 py-1 rounded">{{ $cat->slug }}</code></td>
                                <td class="small text-secondary">{{ Str::limit($cat->description, 50) ?: 'N/A' }}</td>
                                <td><span class="badge bg-primary bg-opacity-25 text-primary border border-primary-subtle px-3 py-1">{{ $cat->projects_count }} Assets</span></td>
                                <td class="pe-4 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $cat->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('superadmin.categories.destroy', $cat->id) }}" method="POST" class="d-inline ajax-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Category"><i class="bi bi-trash"></i></button>
                                    </form>

                                    <!-- Edit Category Modal -->
                                    <div class="modal fade text-start" id="editCategoryModal{{ $cat->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content bg-dark text-white border-secondary">
                                                <form action="{{ route('superadmin.categories.update', $cat->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header border-secondary">
                                                        <h5 class="modal-title fw-bold">Edit Category</h5>
                                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Category Name</label>
                                                            <input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="{{ $cat->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Bootstrap Icon Class</label>
                                                            <input type="text" name="icon" class="form-control bg-dark text-white border-secondary" value="{{ $cat->icon }}" placeholder="bi-code-slash">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label fw-semibold">Description</label>
                                                            <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3">{{ $cat->description }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer border-secondary">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-warning fw-bold">Update Category</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-secondary">No categories created yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($categories->hasPages())
            <div class="card-footer bg-transparent border-top border-secondary py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Create Category -->
<div class="modal fade" id="createCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <form action="{{ route('superadmin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold">Create New Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="e.g. Laravel Scripts" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bootstrap Icon Class</label>
                        <input type="text" name="icon" class="form-control bg-dark text-white border-secondary" placeholder="bi-code-slash">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3" placeholder="Category description..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning fw-bold">Create Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
