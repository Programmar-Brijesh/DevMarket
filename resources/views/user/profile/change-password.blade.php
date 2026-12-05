@extends('layouts.userapp')

@section('content')
<!-- Include Custom CSS -->
@push('styles')
<link href="{{ asset('css/change-password.css') }}" rel="stylesheet">
@endpush

<div class="container-fluid py-4 security-page-container">
    <div class="row g-4">

        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Security Content -->
        <div class="col-lg-9 col-xl-10">

            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-shield-lock-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold">Change Password</h2>
                        <p class="text-body-secondary mb-0 small">Keep your account secure by updating your password regularly.</p>
                    </div>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary px-4 fw-medium rounded-3">Cancel</a>
                    <button type="submit" form="changePasswordForm" class="btn btn-primary px-4 fw-medium rounded-3 shadow-sm d-flex align-items-center gap-2 btn-save">
                        <i class="bi bi-shield-check"></i> Save Password
                    </button>
                </div>
            </div>

            <!-- Success Alert -->
            @if(session('success'))
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-4 d-flex align-items-center p-3 mb-4 shadow-sm fade show" role="alert">
                <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                <div>
                    <h6 class="mb-0 fw-bold">Success!</h6>
                    <span class="small">{{ session('success') }}</span>
                </div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <!-- Inner Layout -->
            <div class="row g-4">

                <!-- LEFT COLUMN: Form & Requirements -->
                <div class="col-xl-8 col-lg-7">
                    <form action="{{ route('profile.password.update') }}" method="POST" id="changePasswordForm" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Password Form Card -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-key-fill me-2 text-primary"></i> Update Password</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-4">

                                    <!-- Current Password -->
                                    <div class="col-12">
                                        <div class="form-floating position-relative password-container">
                                            <input type="password" name="current_password" class="form-control custom-input pe-5 @error('current_password') is-invalid @enderror" id="current_password" placeholder="Current Password" required>
                                            <label for="current_password">Current Password</label>
                                            <button type="button" class="btn btn-link text-muted position-absolute top-50 end-0 translate-middle-y text-decoration-none toggle-password" tabindex="-1">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr class="text-secondary-subtle my-2">
                                    </div>

                                    <!-- New Password -->
                                    <div class="col-12">
                                        <div class="form-floating position-relative password-container mb-2">
                                            <input type="password" name="password" class="form-control custom-input pe-5 @error('password') is-invalid @enderror" id="password" placeholder="New Password" required>
                                            <label for="password">New Password</label>
                                            <button type="button" class="btn btn-link text-muted position-absolute top-50 end-0 translate-middle-y text-decoration-none toggle-password" tabindex="-1">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>

                                        <!-- Live Password Strength -->
                                        <div class="password-strength-wrapper px-1 mt-2">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <span class="small text-body-secondary fw-medium">Password Strength</span>
                                                <span class="small fw-bold transition-all" id="strength-text">None</span>
                                            </div>
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar transition-all" id="strength-bar" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="col-12">
                                        <div class="form-floating position-relative password-container">
                                            <input type="password" name="password_confirmation" class="form-control custom-input pe-5" id="password_confirmation" placeholder="Confirm Password" required>
                                            <label for="password_confirmation">Confirm Password</label>
                                            <button type="button" class="btn btn-link text-muted position-absolute top-50 end-0 translate-middle-y text-decoration-none toggle-password" tabindex="-1">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                        <div class="invalid-feedback mt-1" id="matchError" style="display: none;">
                                            Passwords do not match.
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Password Requirements Checklist -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-body-tertiary">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3">Password Requirements</h6>
                                <div class="row g-2">
                                    <div class="col-md-6 d-flex align-items-center gap-2 req-item text-muted" id="req-length">
                                        <i class="bi bi-circle transition-all"></i> <span class="small fw-medium">Minimum 8 characters</span>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center gap-2 req-item text-muted" id="req-upper">
                                        <i class="bi bi-circle transition-all"></i> <span class="small fw-medium">One Uppercase Letter</span>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center gap-2 req-item text-muted" id="req-lower">
                                        <i class="bi bi-circle transition-all"></i> <span class="small fw-medium">One Lowercase Letter</span>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center gap-2 req-item text-muted" id="req-number">
                                        <i class="bi bi-circle transition-all"></i> <span class="small fw-medium">One Number</span>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-center gap-2 req-item text-muted" id="req-special">
                                        <i class="bi bi-circle transition-all"></i> <span class="small fw-medium">One Special Character</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Action Button -->
                        <div class="d-flex justify-content-end mb-5">
                            <button type="submit" class="btn btn-primary px-5 py-3 fw-medium rounded-3 shadow-sm btn-save w-100 w-md-auto d-flex align-items-center justify-content-center gap-2" id="submitBtn" disabled>
                                <i class="bi bi-check2-circle fs-5"></i> Update Password
                            </button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT COLUMN: Sticky Sidebar Widgets -->
                <div class="col-xl-4 col-lg-5">
                    <div class="sticky-sidebar">

                        <!-- Security Tips -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 text-primary d-flex align-items-center gap-2">
                                    <i class="bi bi-lightbulb-fill"></i> Security Tips
                                </h6>
                                <ul class="list-unstyled small text-body-secondary mb-0 d-flex flex-column gap-3">
                                    <li class="d-flex gap-3 align-items-start">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span><strong>Use a unique password</strong> that you don't use on any other website.</span>
                                    </li>
                                    <li class="d-flex gap-3 align-items-start">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span><strong>Never share your password</strong> with anyone, including our support team.</span>
                                    </li>
                                    <li class="d-flex gap-3 align-items-start">
                                        <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                        <span><strong>Change it regularly</strong> to prevent unauthorized access to your account.</span>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Two Factor Authentication Card -->
                        <div class="card border-0 shadow-sm rounded-4 position-relative overflow-hidden">
                            <div class="card-body p-4 text-center">
                                <div class="badge bg-secondary bg-opacity-25 text-secondary rounded-pill px-3 py-1 mb-3 fw-medium small border border-secondary-subtle">Coming Soon</div>
                                <div class="display-5 text-primary mb-3">
                                    <i class="bi bi-phone-vibrate"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Two-Factor Authentication</h6>
                                <p class="small text-body-secondary mb-0">Add an extra layer of security to your account using 2FA via SMS or Authenticator App.</p>
                            </div>
                            <!-- Subtle disabled overlay -->
                            <div class="position-absolute inset-0 bg-body bg-opacity-25" style="pointer-events: none;"></div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/change-password.js') }}"></script>
@endpush
@endsection