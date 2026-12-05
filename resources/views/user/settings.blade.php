@extends('layouts.userapp')

@section('content')
<!-- Include Custom CSS -->
@push('styles')
<link href="{{ asset('css/settings.css') }}" rel="stylesheet">
@endpush

<div class="container-fluid py-4 settings-page-container">
    <div class="row g-4">
        
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Settings Content -->
        <div class="col-lg-9 col-xl-10">
            
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-gear-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold">Settings</h2>
                        <p class="text-body-secondary mb-0 small">Manage your essential account preferences.</p>
                    </div>
                </div>
            </div>

            <!-- Global Auto-Save Indicator (UI Only) -->
            <div class="d-flex justify-content-end mb-3 align-items-center d-none" id="saveIndicator">
                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-2 fw-medium d-flex align-items-center gap-2 transition-all fade-in">
                    <i class="bi bi-check-circle-fill"></i> Preferences saved
                </span>
            </div>

            <!-- Inner Layout -->
            <div class="row g-4">
                
                <!-- LEFT COLUMN: Main Settings Sections -->
                <div class="col-xl-8 col-lg-7 d-flex flex-column gap-4">
                    
                    <!-- Section 1: Appearance -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                            <h5 class="fw-bold mb-0 fs-6"><i class="bi bi-palette me-2 text-primary"></i> Appearance</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-4">
                                    <label class="theme-selector w-100 cursor-pointer">
                                        <input type="radio" name="theme" value="system" class="d-none trigger-save" {{ ($user->theme_preference ?? 'system') == 'system' ? 'checked' : '' }}>
                                        <div class="theme-card border rounded-3 p-3 text-center transition-all">
                                            <i class="bi bi-laptop fs-3 mb-2 d-block"></i>
                                            <span class="small fw-medium">System</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="theme-selector w-100 cursor-pointer">
                                        <input type="radio" name="theme" value="light" class="d-none trigger-save" {{ ($user->theme_preference ?? '') == 'light' ? 'checked' : '' }}>
                                        <div class="theme-card border rounded-3 p-3 text-center transition-all bg-white text-dark">
                                            <i class="bi bi-sun-fill fs-3 mb-2 d-block text-warning"></i>
                                            <span class="small fw-medium">Light</span>
                                        </div>
                                    </label>
                                </div>
                                <div class="col-4">
                                    <label class="theme-selector w-100 cursor-pointer">
                                        <input type="radio" name="theme" value="dark" class="d-none trigger-save" {{ ($user->theme_preference ?? '') == 'dark' ? 'checked' : '' }}>
                                        <div class="theme-card border rounded-3 p-3 text-center transition-all bg-dark text-white border-dark">
                                            <i class="bi bi-moon-stars-fill fs-3 mb-2 d-block text-info"></i>
                                            <span class="small fw-medium">Dark</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Regional Settings -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                            <h5 class="fw-bold mb-0 fs-6"><i class="bi bi-globe me-2 text-primary"></i> Regional</h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select custom-input trigger-save" id="languagePref">
                                            <option value="en" {{ ($user->language_preference ?? 'en') == 'en' ? 'selected' : '' }}>English</option>
                                            <option value="hi" {{ ($user->language_preference ?? '') == 'hi' ? 'selected' : '' }}>Hindi</option>
                                            <option value="es" {{ ($user->language_preference ?? '') == 'es' ? 'selected' : '' }}>Spanish</option>
                                        </select>
                                        <label for="languagePref">Language</label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <select class="form-select custom-input trigger-save" id="timezonePref">
                                            <option value="IST" selected>IST (Indian Standard Time)</option>
                                            <option value="UTC">UTC (Coordinated Universal Time)</option>
                                            <option value="EST">EST (Eastern Standard Time)</option>
                                        </select>
                                        <label for="timezonePref">Timezone</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Notification Preferences -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                            <h5 class="fw-bold mb-0 fs-6"><i class="bi bi-bell me-2 text-primary"></i> Notifications</h5>
                        </div>
                        <div class="card-body p-4 d-flex flex-column gap-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-medium mb-0 small">Email Notifications</h6>
                                    <small class="text-body-secondary" style="font-size: 0.75rem;">Receive general updates via email.</small>
                                </div>
                                <div class="form-check form-switch mb-0 fs-5">
                                    <input class="form-check-input cursor-pointer trigger-save" type="checkbox" id="emailNotif" {{ ($user->email_notifications ?? true) ? 'checked' : '' }}>
                                </div>
                            </div>
                            <hr class="border-secondary-subtle my-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-medium mb-0 small">Order & Purchase Updates</h6>
                                    <small class="text-body-secondary" style="font-size: 0.75rem;">Get notified when you buy or sell.</small>
                                </div>
                                <div class="form-check form-switch mb-0 fs-5">
                                    <input class="form-check-input cursor-pointer trigger-save" type="checkbox" checked>
                                </div>
                            </div>
                            <hr class="border-secondary-subtle my-1">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-medium mb-0 small">Security Alerts</h6>
                                    <small class="text-body-secondary" style="font-size: 0.75rem;">Important account security notices.</small>
                                </div>
                                <div class="form-check form-switch mb-0 fs-5">
                                    <input class="form-check-input cursor-pointer trigger-save" type="checkbox" checked disabled>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Section 4: Danger Zone -->
                    <div class="card border border-danger-subtle shadow-sm rounded-4 danger-zone-card mb-4">
                        <div class="card-header bg-danger bg-opacity-10 border-bottom border-danger-subtle p-4 pb-3">
                            <h5 class="fw-bold text-danger mb-0 fs-6"><i class="bi bi-exclamation-triangle-fill me-2"></i> Danger Zone</h5>
                        </div>
                        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                            <div>
                                <h6 class="fw-bold mb-1">Delete Account</h6>
                                <p class="text-body-secondary small mb-0">Permanently delete your account and all data.</p>
                            </div>
                            <button type="button" class="btn btn-outline-danger px-4 fw-medium rounded-3 text-nowrap" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                                <i class="bi bi-trash3-fill me-1"></i> Request Account Deletion
                            </button>
                        </div>
                    </div>

                    <!-- Delete Account Confirmation Modal -->
                    <div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow rounded-4">
                                <div class="modal-header border-bottom p-4">
                                    <h5 class="modal-title fw-bold text-danger" id="deleteAccountModalLabel">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Request Account Deletion
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body p-4">
                                    <p class="small text-body-secondary mb-3">Submitting this request will raise an official account deletion ticket with SuperAdmin. Once processed, your account data and purchases will be permanently removed.</p>
                                    <form action="{{ route('support.store') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="target_type" value="superadmin">
                                        <input type="hidden" name="subject" value="Account Deletion Request">
                                        <div class="mb-3">
                                            <label class="form-label fw-medium small">Reason for leaving (Optional)</label>
                                            <textarea name="message" class="form-control" rows="3" placeholder="Please let us know why you want to delete your account..." required>I am requesting permanent deletion of my account and data.</textarea>
                                        </div>
                                        <div class="d-flex justify-content-end gap-2 mt-4">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-danger rounded-pill px-4 fw-bold">Confirm Deletion Request</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- RIGHT COLUMN: Sticky Sidebar Widgets -->
                <div class="col-xl-4 col-lg-5">
                    <div class="sticky-sidebar">
                        
                        <!-- Account Status -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-body p-4 d-flex align-items-center gap-3">
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 50px; height: 50px;">
                                    <i class="bi bi-person-check-fill fs-4"></i>
                                </div>
                                <div>
                                    <h6 class="fw-bold mb-0">Account Active</h6>
                                    <span class="small text-body-secondary">All systems operational.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="card border-0 shadow-sm rounded-4 mb-4">
                            <div class="card-header bg-transparent border-bottom border-secondary-subtle p-4 pb-3">
                                <h6 class="fw-bold mb-0"><i class="bi bi-lightning-charge-fill text-primary me-2"></i> Quick Actions</h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="list-group list-group-flush border-0">
                                    <a href="{{ route('profile.password.edit') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 rounded-3 mb-1">
                                        <i class="bi bi-person text-body-secondary fs-5"></i>
                                        <span class="fw-medium">Edit Profile</span>
                                    </a>
                                    <a href="{{ route('profile.password.edit') }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 py-3 border-0 rounded-3 mb-1">
                                        <i class="bi bi-shield-lock text-body-secondary fs-5"></i>
                                        <span class="fw-medium">Change Password</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

@push('scripts')
<script src="{{ asset('js/settings.js') }}"></script>
@endpush
@endsection