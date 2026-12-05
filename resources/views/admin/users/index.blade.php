@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Registered Users Directory</h1>
            <p class="text-body-secondary small mb-0">View registered developers, buyers, verification status, and purchase activity.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom p-4">
            <form action="{{ route('admin.users.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-search text-body-secondary"></i></span>
                        <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Search by name, email, or username..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary fw-bold w-100"><i class="bi bi-funnel me-1"></i> Filter Users</button>
                    @if(request('search'))
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary" title="Reset Search"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-body-tertiary">
                        <tr>
                            <th class="ps-4">User</th>
                            <th>Email & Verification</th>
                            <th>Orders Placed</th>
                            <th>Wishlist Items</th>
                            <th>Joined Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $user->avatar_url }}" class="rounded-circle border shadow-sm object-fit-cover" style="width: 44px; height: 44px;" alt="{{ $user->name }}">
                                        <div>
                                            <div class="fw-bold text-body-emphasis fs-6">{{ $user->name }}</div>
                                            <div class="extra-small text-body-secondary">@<span>{{ $user->username ?? 'user' }}</span></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-body-emphasis small">{{ $user->email }}</div>
                                    @if($user->hasVerifiedEmail())
                                        <span class="badge bg-success-subtle text-success border border-success-subtle extra-small"><i class="bi bi-check-circle me-1"></i> Verified</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle extra-small"><i class="bi bi-exclamation-triangle me-1"></i> Unverified</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-subtle text-primary border fs-6">{{ $user->orders_count }} Orders</span></td>
                                <td><span class="badge bg-subtle text-danger border fs-6">{{ $user->wishlists_count }} Saved</span></td>
                                <td class="text-body-secondary small">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-sm btn-outline-primary me-1" title="View Profile Details"><i class="bi bi-eye"></i></a>
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="d-inline ajax-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete User"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-body-secondary">
                                    <i class="bi bi-people display-4 d-block mb-3 text-muted"></i>
                                    No users found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent py-3">
            {{ $users->links() }}
        </div>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
