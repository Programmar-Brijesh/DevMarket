@extends('layouts.superadminapp')

@section('title', 'Marketplace Customers Management')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Marketplace Customers & User Accounts</h1>
            <p class="text-secondary small mb-0">View registered user accounts, order history totals, download statistics, and access control.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-secondary rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom border-secondary p-4">
            <form action="{{ route('superadmin.users.index') }}" method="GET" class="row g-3 align-items-center">
                <div class="col-md-8">
                    <input type="text" name="search" class="form-control bg-dark text-white border-secondary" placeholder="Search customer by name or email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-bold w-100"><i class="bi bi-search me-1"></i> Search Users</button>
                    @if(request('search'))
                        <a href="{{ route('superadmin.users.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr class="text-secondary small">
                            <th class="ps-4">Customer Name</th>
                            <th>Email Address</th>
                            <th>Status</th>
                            <th>Total Orders</th>
                            <th>Total Downloads</th>
                            <th>Joined Date</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4 fw-bold text-white">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="avatar bg-info text-dark rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                            {{ strtoupper(substr($user->name, 0, 2)) }}
                                        </div>
                                        <span>{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="small text-secondary">{{ $user->email }}</td>
                                <td>
                                    @if($user->status === 'suspended')
                                        <span class="badge bg-danger text-white px-3 py-1">Blocked / Banned</span>
                                    @else
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-1">Active</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-success bg-opacity-25 text-success border border-success-subtle px-3 py-1">{{ $user->orders_count }} Orders</span></td>
                                <td><span class="badge bg-primary bg-opacity-25 text-primary border border-primary-subtle px-3 py-1">{{ $user->downloads_count }} DLs</span></td>
                                <td class="extra-small text-secondary">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</td>
                                <td class="pe-4 text-end">
                                    <form action="{{ route('superadmin.users.toggle-block', $user->id) }}" method="POST" class="d-inline me-2">
                                        @csrf
                                        @method('PATCH')
                                        @if($user->status === 'suspended')
                                            <button type="submit" class="btn btn-sm btn-outline-success"><i class="bi bi-unlock-fill me-1"></i> Unblock</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-outline-warning"><i class="bi bi-shield-x me-1"></i> Block Scammer</button>
                                        @endif
                                    </form>
                                    <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" class="d-inline ajax-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete User Account"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-secondary">No registered customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($users->hasPages())
            <div class="card-footer bg-transparent border-top border-secondary py-3">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
