@extends('layouts.superadminapp')

@section('title', 'Seller Accounts Management')

@section('content')
<div class="container-fluid py-2">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Seller Accounts Management</h1>
            <p class="text-secondary small mb-0">Approve, manage, or revoke seller accounts on the platform.</p>
        </div>
        <button type="button" class="btn btn-warning fw-bold px-4 shadow" data-bs-toggle="modal" data-bs-target="#createAdminModal">
            <i class="bi bi-person-plus-fill me-1"></i> Create Seller Account
        </button>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('warning'))
    <div class="alert alert-warning alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Tab Navigation --}}
    <ul class="nav nav-pills mb-3 gap-2">
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $tab === 'all' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.admins.index', ['tab' => 'all'] + request()->except('tab')) }}">
                All <span class="badge bg-dark ms-1">{{ $pendingCount + $activeCount + $suspendedCount }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $tab === 'pending' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.admins.index', ['tab' => 'pending'] + request()->except('tab')) }}">
                Pending
                @if($pendingCount > 0)
                <span class="badge bg-danger ms-1">{{ $pendingCount }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $tab === 'active' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.admins.index', ['tab' => 'active'] + request()->except('tab')) }}">
                Active <span class="badge bg-dark ms-1">{{ $activeCount }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $tab === 'suspended' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.admins.index', ['tab' => 'suspended'] + request()->except('tab')) }}">
                Suspended <span class="badge bg-dark ms-1">{{ $suspendedCount }}</span>
            </a>
        </li>
    </ul>

    <div class="card border-secondary rounded-4 overflow-hidden">
        <div class="card-header bg-transparent border-bottom border-secondary p-4">
            <form action="{{ route('superadmin.admins.index') }}" method="GET" class="row g-3 align-items-center">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" class="form-control bg-dark text-white border-secondary"
                               placeholder="Search by name, email, or username..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-warning fw-bold w-100"><i class="bi bi-funnel me-1"></i> Filter</button>
                    @if(request('search'))
                        <a href="{{ route('superadmin.admins.index', ['tab' => $tab]) }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
                    @endif
                </div>
            </form>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Seller</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th>Joined</th>
                            <th>Projects</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $adm)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                         style="width:38px;height:38px;background:linear-gradient(135deg,#6366f1,#8b5cf6);font-size:0.9rem;flex-shrink:0;">
                                        {{ strtoupper(substr($adm->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-white small">{{ $adm->name }}</div>
                                        <code class="text-info small">@{{ $adm->username }}</code>
                                    </div>
                                </div>
                            </td>
                            <td class="small text-secondary">{{ $adm->email }}</td>
                            <td>
                                @if($adm->status === 'active')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        <i class="bi bi-patch-check-fill me-1"></i>Active
                                    </span>
                                @elseif($adm->status === 'pending')
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2 py-1">
                                        <i class="bi bi-hourglass-split me-1"></i>Pending
                                    </span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">
                                        <i class="bi bi-slash-circle me-1"></i>Suspended
                                    </span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $adm->created_at?->format('M d, Y') }}</td>
                            <td class="small text-white fw-semibold">{{ $adm->projects()->count() }}</td>
                            <td class="text-end pe-4">
                                <div class="d-flex justify-content-end gap-1 flex-wrap">

                                    {{-- Approve (if pending) --}}
                                    @if($adm->status === 'pending')
                                    <form action="{{ route('superadmin.admins.approve', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success fw-semibold" title="Approve this seller">
                                            <i class="bi bi-check-circle-fill me-1"></i>Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('superadmin.admins.reject', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-danger fw-semibold" title="Reject this seller"
                                                onclick="return confirm('Reject {{ $adm->name }}\'s application?')">
                                            <i class="bi bi-x-circle-fill me-1"></i>Reject
                                        </button>
                                    </form>
                                    @endif

                                    {{-- Suspend/Reactivate & Block Scammer --}}
                                    @if($adm->status === 'active')
                                    <form action="{{ route('superadmin.admins.toggle-block', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Block Scammer Seller & Draft Projects"
                                                onclick="return confirm('Block & Suspend {{ $adm->name }}? All their uploaded projects will be hidden from the marketplace.')">
                                            <i class="bi bi-shield-x me-1"></i> Block Scammer
                                        </button>
                                    </form>
                                    @endif
                                    @if($adm->status === 'suspended')
                                    <form action="{{ route('superadmin.admins.toggle-block', $adm->id) }}" method="POST" class="d-inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Reactivate this seller">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Unblock
                                        </button>
                                    </form>
                                    @endif

                                    <a href="{{ route('superadmin.admins.show', $adm->id) }}" class="btn btn-sm btn-outline-info" title="View projects">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal" data-bs-target="#editAdminModal{{ $adm->id }}" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    <form action="{{ route('superadmin.admins.destroy', $adm->id) }}" method="POST" class="d-inline ajax-delete-form">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                    </form>
                                </div>

                                {{-- Edit Modal --}}
                                <div class="modal fade text-start" id="editAdminModal{{ $adm->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content bg-dark text-white border-secondary">
                                            <form action="{{ route('superadmin.admins.update', $adm->id) }}" method="POST">
                                                @csrf @method('PUT')
                                                <div class="modal-header border-secondary">
                                                    <h5 class="modal-title fw-bold">Edit Seller: {{ $adm->name }}</h5>
                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Full Name</label>
                                                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="{{ $adm->name }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Username</label>
                                                        <input type="text" name="username" class="form-control bg-dark text-white border-secondary" value="{{ $adm->username }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Email Address</label>
                                                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" value="{{ $adm->email }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">Account Status</label>
                                                        <select name="status" class="form-select bg-dark text-white border-secondary">
                                                            <option value="pending" {{ $adm->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="active" {{ $adm->status === 'active' ? 'selected' : '' }}>Active</option>
                                                            <option value="suspended" {{ $adm->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                                        </select>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-semibold">New Password <span class="text-muted fw-normal">(Optional)</span></label>
                                                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" placeholder="Leave blank to keep existing">
                                                    </div>
                                                </div>
                                                <div class="modal-footer border-secondary">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-warning fw-bold">Save Changes</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-people display-6 opacity-25 d-block mb-2"></i>
                                No sellers found in this category.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-transparent border-secondary py-3">
            {{ $admins->links() }}
        </div>
    </div>
</div>

{{-- Modal Create Admin --}}
<div class="modal fade" id="createAdminModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <form action="{{ route('superadmin.admins.store') }}" method="POST">
                @csrf
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold">Create New Seller Account</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary small mb-3">
                        <i class="bi bi-info-circle me-1"></i> Accounts created here are automatically <strong class="text-success">Active</strong>.
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Full Name</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" placeholder="e.g. Alex Developer" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control bg-dark text-white border-secondary" placeholder="e.g. alexdev" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" placeholder="alex@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" placeholder="Minimum 8 characters" required>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning fw-bold">Create Seller Account</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
