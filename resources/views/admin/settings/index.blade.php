@extends('layouts.adminapp')

@section('title', 'Seller Profile & Settings')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">Seller Profile & Account Settings</h1>
            <p class="text-body-secondary small mb-0">Update your seller brand name, contact email address, and account password.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the following issues:</h6>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Seller Profile Details -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-person-badge text-primary me-2"></i>Seller Brand Identity</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-body-emphasis small">Seller / Brand Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control bg-body text-body-emphasis" value="{{ old('name', Auth::guard('admin')->user()->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-body-emphasis small">Account Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control bg-body text-body-emphasis" value="{{ old('email', Auth::guard('admin')->user()->email) }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Password Change -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-key text-warning me-2"></i>Change Security Password</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-body-emphasis small">New Password <span class="text-muted">(Optional)</span></label>
                                <input type="password" name="password" class="form-control bg-body text-body-emphasis" placeholder="Leave blank to keep current">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-body-emphasis small">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control bg-body text-body-emphasis" placeholder="Confirm new password">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary fw-bold px-5 shadow-sm">
                        <i class="bi bi-cloud-arrow-up-fill me-1"></i> Update Seller Profile
                    </button>
                </div>
            </form>
        </div>

        <!-- Right Column: Seller Quick Info -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom p-4">
                    <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-info-circle text-info me-2"></i>Seller Studio Info</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <span class="small fw-semibold text-body-emphasis">Seller Status</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Verified Seller</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom">
                        <span class="small fw-semibold text-body-emphasis">SuperAdmin Verification</span>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Enforced</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small fw-semibold text-body-emphasis">Asset Upload Quota</span>
                        <span class="badge bg-info-subtle text-info border">Unlimited</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
