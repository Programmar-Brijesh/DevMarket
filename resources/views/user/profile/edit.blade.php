@extends('layouts.userapp')

@section('content')
<!-- Include Custom CSS -->
@push('styles')
<link href="{{ asset('css/profile-edit.css') }}" rel="stylesheet">
@endpush

<div class="container-fluid py-4 profile-edit-container">
    <div class="row g-4">
        
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Edit Profile Content -->
        <div class="col-lg-9 col-xl-10">
            
            <!-- Profile Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="avatar-header position-relative shadow-sm rounded-circle">
                        <img src="{{ old('avatar', $user->avatar_url ?? asset('images/default-avatar.png')) }}" alt="User Avatar" id="headerAvatarPreview" class="rounded-circle object-fit-cover w-100 h-100">
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold d-flex align-items-center gap-2">
                            Edit Profile
                            @if($user->is_verified ?? true)
                                <i class="bi bi-patch-check-fill text-primary" data-bs-toggle="tooltip" title="Verified Account"></i>
                            @endif
                        </h2>
                        <p class="text-body-secondary mb-0 small">Update your personal information and public profile settings.</p>
                    </div>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="{{ route('profile.show') }}" class="btn btn-outline-secondary px-4 fw-medium rounded-3">Cancel</a>
                    <button type="submit" form="editProfileForm" class="btn btn-primary px-4 fw-medium rounded-3 shadow-sm d-flex align-items-center gap-2">
                        <i class="bi bi-cloud-arrow-up"></i> Save Changes
                    </button>
                </div>
            </div>

            <!-- Inner Layout for Form and Right Widgets -->
            <div class="row g-4">
                
                <!-- LEFT COLUMN: Form Sections -->
                <div class="col-xl-8 col-lg-7">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="editProfileForm" class="needs-validation" novalidate>
                        @csrf
                        @method('PUT')

                        <!-- Hidden Avatar Input -->
                        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/png, image/jpeg, image/webp">
                        <input type="hidden" name="remove_avatar" id="removeAvatarFlag" value="0">

                        <!-- 1. Personal Information -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                                <h5 class="fw-bold mb-0"><i class="bi bi-person-badge me-2 text-primary"></i> Personal Information</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="name" class="form-control profile-input @error('name') is-invalid @enderror" id="name" placeholder="John Doe" value="{{ old('name', $user->name ?? '') }}" required>
                                            <label for="name">Full Name</label>
                                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" name="username" class="form-control profile-input @error('username') is-invalid @enderror" id="username" placeholder="johndoe" value="{{ old('username', $user->username ?? '') }}" required>
                                            <label for="username">Username</label>
                                            @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control profile-input bg-body-tertiary" id="email" placeholder="name@example.com" value="{{ old('email', $user->email ?? '') }}" readonly>
                                            <label for="email">Email Address <i class="bi bi-lock-fill ms-1 text-muted"></i></label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" name="phone" class="form-control profile-input @error('phone') is-invalid @enderror" id="phone" placeholder="+1 (555) 000-0000" value="{{ old('phone', $user->phone ?? '') }}">
                                            <label for="phone">Phone Number</label>
                                            @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Bottom Action Buttons -->
                        <div class="d-flex justify-content-end gap-3 mb-5">
                            <button type="reset" class="btn btn-light px-4 py-2 fw-medium rounded-3 border">Reset Changes</button>
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-medium rounded-3 shadow-sm btn-save-profile">Save Profile</button>
                        </div>
                    </form>
                </div>

                <!-- RIGHT COLUMN: Sticky Sidebar Widgets -->
                <div class="col-xl-4 col-lg-5">
                    <div class="sticky-sidebar">
                        
                        <!-- Profile Summary / Avatar Card -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4 text-center overflow-hidden">
                            <div class="card-header bg-primary bg-opacity-10 border-0 pt-5 pb-0"></div>
                            <div class="card-body px-4 pb-4 position-relative pt-0">
                                <div class="avatar-edit-wrapper mx-auto mb-3">
                                    <img src="{{ old('avatar', $user->avatar_url ?? asset('images/default-avatar.png')) }}" alt="User Avatar" id="sidebarAvatarPreview" class="rounded-circle border border-4 border-body shadow-sm object-fit-cover w-100 h-100 bg-body">
                                    
                                    <!-- Avatar Hover Overlay -->
                                    <div class="avatar-overlay rounded-circle d-flex flex-column align-items-center justify-content-center bg-dark bg-opacity-50 transition-all cursor-pointer" onclick="document.getElementById('avatarInput').click()">
                                        <i class="bi bi-camera-fill text-white fs-4"></i>
                                        <span class="text-white small fw-medium mt-1">Change</span>
                                    </div>
                                </div>
                                <h5 class="fw-bold mb-1">
                                    {{ $user->name ?? 'Your Name' }}
                                    @if($user->is_verified ?? true)
                                        <i class="bi bi-patch-check-fill text-primary ms-1 fs-6" data-bs-toggle="tooltip" title="Verified Account"></i>
                                    @endif
                                </h5>
                                <p class="text-body-secondary small mb-3">{{ $user->email ?? 'email@example.com' }}</p>
                                
                                <div class="d-flex justify-content-center gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-medium" onclick="document.getElementById('avatarInput').click()">Upload Photo</button>
                                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 fw-medium" id="btnRemovePhoto">Remove</button>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Tips -->
                        <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10">
                            <div class="card-body p-4">
                                <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-lightbulb-fill me-2"></i> Quick Tips</h6>
                                <ul class="list-unstyled small text-body-secondary mb-0 d-flex flex-column gap-2">
                                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success"></i> Use a professional, high-resolution photo.</li>
                                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success"></i> Keep your details up to date.</li>
                                    <li class="d-flex gap-2"><i class="bi bi-check-circle-fill text-success"></i> A verified phone number helps secure your account.</li>
                                </ul>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/profile-edit.js') }}"></script>
@endpush
@endsection