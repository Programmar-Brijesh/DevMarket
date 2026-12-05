@extends('layouts.userapp')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')
<div class="dashboard-wrapper bg-body-tertiary min-vh-100">
    <div class="d-flex w-100">
        <!-- Inject Sidebar Component -->
        @include('partials.usersidebar')

        <!-- Main Content -->
        <main class="dashboard-main flex-grow-1 p-3 p-lg-5 overflow-x-hidden">
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Hero Profile Banner Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden position-relative">
                <div class="bg-primary bg-gradient p-4 p-md-5 position-relative" style="min-height: 140px; background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);">
                    <div class="position-absolute bottom-0 end-0 p-3 opacity-25 d-none d-md-block">
                        <i class="bi bi-person-badge-fill display-1 text-white"></i>
                    </div>
                </div>
                <div class="card-body p-4 position-relative z-1 pt-0">
                    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-end gap-4" style="margin-top: -50px;">
                        <!-- Avatar -->
                        <div class="position-relative">
                            <img src="{{ $user->avatar_url ?? asset('images/default-avatar.png') }}" alt="{{ $user->name }}" class="rounded-circle border border-4 border-body shadow object-fit-cover bg-body" width="110" height="110">
                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 m-1 shadow" title="Edit Avatar">
                                <i class="bi bi-camera-fill"></i>
                            </a>
                        </div>

                        <!-- User Info -->
                        <div class="flex-grow-1 text-center text-md-start">
                            <h2 class="h4 mb-1 fw-bold text-body-emphasis d-flex align-items-center justify-content-center justify-content-md-start gap-2">
                                {{ $user->name }}
                                @if($user->hasVerifiedEmail())
                                    <i class="bi bi-patch-check-fill text-primary fs-5" data-bs-toggle="tooltip" title="Verified Account"></i>
                                @endif
                            </h2>
                            <p class="text-body-secondary mb-2 small"><i class="bi bi-envelope me-1"></i> {{ $user->email }} • <span class="badge bg-subtle text-primary border">@<span>{{ $user->username ?? 'user' }}</span></span></p>
                            
                            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-2">
                                @if($user->hasVerifiedEmail())
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill small">
                                        <i class="bi bi-shield-check me-1"></i> Verified Account
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-3 py-2 rounded-pill small">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i> Unverified Email
                                    </span>
                                @endif
                                <span class="badge bg-body-tertiary text-body-secondary border px-3 py-2 rounded-pill small">
                                    <i class="bi bi-calendar3 me-1"></i> Member since {{ $user->created_at ? $user->created_at->format('M Y') : '2026' }}
                                </span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('profile.edit') }}" class="btn btn-primary fw-semibold px-3 shadow-sm">
                                <i class="bi bi-pencil-square me-1"></i> Edit Profile
                            </a>
                            <a href="{{ route('profile.password.edit') }}" class="btn btn-outline-secondary fw-semibold px-3">
                                <i class="bi bi-shield-lock me-1"></i> Security
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Completion Card -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-bold text-body-emphasis small"><i class="bi bi-speedometer2 text-primary me-2"></i>Profile Strength</span>
                        <span class="fw-bold text-primary small">{{ $profileCompletion ?? 80 }}%</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $profileCompletion ?? 80 }}%;"></div>
                    </div>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="row g-4 mb-4">
                <div class="col-4">
                    <a href="{{ route('downloads') }}" class="card border-0 shadow-sm rounded-4 text-center p-3 text-decoration-none hover-transform">
                        <div class="fs-3 fw-bold text-primary">{{ $totalPurchased ?? 0 }}</div>
                        <div class="text-body-secondary extra-small fw-medium">Purchased Assets</div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="{{ route('user.orders.index') }}" class="card border-0 shadow-sm rounded-4 text-center p-3 text-decoration-none hover-transform">
                        <div class="fs-3 fw-bold text-success">{{ $totalOrders ?? 0 }}</div>
                        <div class="text-body-secondary extra-small fw-medium">Completed Orders</div>
                    </a>
                </div>
                <div class="col-4">
                    <a href="{{ route('wishlist.index') }}" class="card border-0 shadow-sm rounded-4 text-center p-3 text-decoration-none hover-transform">
                        <div class="fs-3 fw-bold text-danger">{{ $totalWishlisted ?? 0 }}</div>
                        <div class="text-body-secondary extra-small fw-medium">Wishlist Saved</div>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column: Details -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-person-lines-fill text-primary me-2"></i>Account Details</h3>
                            <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-primary">Edit Details</a>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Full Name</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1">{{ $user->name }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Email Address</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1">{{ $user->email }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Username</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1">{{ $user->username ? '@' . $user->username : 'Not set' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Phone Number</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1">{{ $user->phone ?? 'Not set' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Theme Preference</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1 text-capitalize">{{ $user->theme_preference ?? 'System' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary extra-small fw-semibold text-uppercase">Joined Date</label>
                                    <div class="fw-bold text-body-emphasis fs-6 mt-1">{{ $user->created_at ? $user->created_at->format('M d, Y') : 'N/A' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Shortcuts -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-shield-check text-success me-2"></i>Account Management</h3>
                        </div>
                        <div class="card-body p-3">
                            <div class="list-group list-group-flush border-0">
                                <a href="{{ route('profile.edit') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2"><i class="bi bi-person-gear"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">Edit Profile Info</div>
                                        <div class="extra-small text-body-secondary">Name, phone, avatar</div>
                                    </div>
                                </a>
                                <a href="{{ route('profile.password.edit') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-warning bg-opacity-10 text-warning rounded p-2"><i class="bi bi-key"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">Change Password</div>
                                        <div class="extra-small text-body-secondary">Update account password</div>
                                    </div>
                                </a>
                                <a href="{{ route('settings') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-info bg-opacity-10 text-info rounded p-2"><i class="bi bi-sliders"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">Preferences</div>
                                        <div class="extra-small text-body-secondary">Theme & notifications</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
    .hover-transform {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-transform:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important;
    }
</style>
@endsection