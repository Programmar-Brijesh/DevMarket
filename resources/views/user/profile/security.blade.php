@extends('layouts.userapp')

@push('styles')
<link href="{{ asset('css/security.css') }}" rel="stylesheet">
@endpush

@section('content')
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
                        <i class="bi bi-shield-shaded fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold text-body-emphasis">Account Security & Privacy</h2>
                        <p class="text-body-secondary mb-0 small">Manage your password, verification status, active sessions, and security score.</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- Inner Layout -->
            <div class="row g-4">
                
                <!-- LEFT COLUMN: Security Settings -->
                <div class="col-xl-8 col-lg-7">
                    
                    <!-- Section 1: Password Security -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h6 class="fw-bold text-body-emphasis mb-1 d-flex align-items-center gap-2">
                                    Password Security
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-2 py-1 small fw-medium">
                                        <i class="bi bi-check-circle-fill me-1"></i> Active
                                    </span>
                                </h6>
                                <p class="text-body-secondary small mb-0">Protect your account with a strong, complex password.</p>
                            </div>
                            <a href="{{ route('profile.password.edit') }}" class="btn btn-primary px-4 fw-medium rounded-3 shadow-sm text-nowrap transition-all">
                                <i class="bi bi-key me-1"></i> Change Password
                            </a>
                        </div>
                    </div>

                    <!-- Section 2: Email Verification -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h6 class="fw-bold text-body-emphasis mb-1">Email Verification</h6>
                                <p class="text-body-secondary small mb-0">Registered Email: <span class="fw-semibold text-body-emphasis">{{ auth()->user()->email }}</span></p>
                            </div>
                            <div>
                                @if(auth()->user()->hasVerifiedEmail())
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-2 fw-medium d-flex align-items-center gap-2">
                                        <i class="bi bi-patch-check-fill fs-6"></i> Verified Email
                                    </span>
                                @else
                                    <a href="{{ route('verification.notice') }}" class="btn btn-warning px-4 fw-medium rounded-3 shadow-sm text-nowrap">
                                        <i class="bi bi-exclamation-triangle me-1"></i> Verify Email Now
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Active Session -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold text-body-emphasis mb-0 fs-6"><i class="bi bi-laptop me-2 text-primary"></i> Current Active Session</h5>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2 py-1 small">Secure</span>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="device-icon-wrapper bg-success bg-opacity-10 text-success rounded-circle d-flex justify-content-center align-items-center flex-shrink-0" style="width: 48px; height: 48px;">
                                    <i class="bi bi-display fs-5"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 fw-bold text-body-emphasis d-flex align-items-center gap-2">
                                        Current Web Browser Session
                                        <span class="badge bg-success text-white rounded-pill px-2 py-1" style="font-size: 0.65rem;">Active Now</span>
                                    </h6>
                                    <p class="text-body-secondary small mb-0">IP Address: {{ request()->ip() }} • Status: Verified Encrypted Session</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Two Factor Authentication -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h6 class="fw-bold text-body-emphasis mb-1 d-flex align-items-center gap-2">
                                    Two-Factor Authentication (2FA)
                                    <span class="badge bg-subtle text-secondary border rounded-pill px-2 py-1 small fw-medium">Coming Soon</span>
                                </h6>
                                <p class="text-body-secondary small mb-0">Add an extra layer of security using authenticator apps.</p>
                            </div>
                            <button class="btn btn-outline-secondary px-4 fw-medium rounded-3" disabled>
                                Enable 2FA
                            </button>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: Security Score Sidebar -->
                <div class="col-xl-4 col-lg-5">
                    <div class="sticky-sidebar">
                        
                        <!-- Security Score Card -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4 text-center overflow-hidden">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 text-start text-body-emphasis">Security Health Score</h6>
                                
                                <div class="d-flex align-items-center justify-content-center my-3">
                                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center p-4" style="width: 100px; height: 100px;">
                                        <span class="display-6 fw-bold">100%</span>
                                    </div>
                                </div>
                                
                                <h6 class="fw-bold mb-1 text-success"><i class="bi bi-shield-check me-1"></i> Account Protected</h6>
                                <p class="small text-body-secondary mb-0">Your password and email security checks are in good standing.</p>
                            </div>
                        </div>

                        <!-- Security Checklist -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4">
                                <h6 class="fw-bold text-body-emphasis mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-list-check text-primary fs-5"></i> Security Checklist
                                </h6>
                                <ul class="list-unstyled small text-body-secondary mb-0 d-flex flex-column gap-3">
                                    <li class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-success fs-6"></i> 
                                            <span class="text-body-emphasis fw-medium">Password Set</span>
                                        </div>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi {{ auth()->user()->hasVerifiedEmail() ? 'bi-check-circle-fill text-success' : 'bi-exclamation-triangle-fill text-warning' }} fs-6"></i> 
                                            <span class="text-body-emphasis fw-medium">Verified Email</span>
                                        </div>
                                    </li>
                                    <li class="d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-check-circle-fill text-success fs-6"></i> 
                                            <span class="text-body-emphasis fw-medium">Session Encrypted</span>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <!-- Security Tips -->
                        <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-lightbulb-fill me-2"></i> Best Practices</h6>
                                <ul class="list-unstyled small text-body-secondary mb-0 d-flex flex-column gap-2">
                                    <li class="d-flex gap-2"><i class="bi bi-arrow-right-short text-primary"></i> Never share your login credentials.</li>
                                    <li class="d-flex gap-2"><i class="bi bi-arrow-right-short text-primary"></i> Update your password every few months.</li>
                                    <li class="d-flex gap-2"><i class="bi bi-arrow-right-short text-primary"></i> Keep your email inbox secure.</li>
                                </ul>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection