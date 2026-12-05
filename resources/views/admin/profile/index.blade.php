@extends('layouts.adminapp')

@section('title', 'My Seller Profile')

@section('content')
<div class="container-fluid py-2">

    {{-- Page Header --}}
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-body-emphasis mb-1">My Admin & Seller Profile</h1>
            <p class="text-body-secondary small mb-0">Manage your profile details, avatar picture, contact info, and public seller showcase.</p>
        </div>
        <a href="{{ route('seller.show', auth('admin')->id()) }}" target="_blank" class="btn btn-outline-primary btn-sm fw-semibold px-3">
            <i class="bi bi-eye me-1"></i> Preview Public Profile
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <div class="row g-4">
        {{-- LEFT: Profile Preview Card --}}
        <div class="col-lg-4">
            <div class="card border rounded-4 overflow-hidden h-100 shadow-sm">
                <div class="card-header py-3 px-4 border-bottom" style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                    <h6 class="mb-0 fw-bold text-white"><i class="bi bi-eye me-2 text-primary"></i>Live Profile Card</h6>
                </div>
                <div class="card-body p-4">
                    {{-- Avatar Display --}}
                    <div class="text-center mb-4">
                        @if($admin->avatar_url)
                            <img id="preview-avatar-img" src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}" class="rounded-circle object-fit-cover shadow border border-3 border-primary mb-3" style="width: 100px; height: 100px;">
                        @else
                            <div id="preview-avatar-fallback" class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white mb-3 shadow"
                                 style="width:100px;height:100px;background:linear-gradient(135deg,#6366f1,#8b5cf6);font-size:2.5rem;">
                                {{ $admin->avatar_initial }}
                            </div>
                        @endif
                        <h5 class="fw-bold text-body-emphasis mb-1">{{ $admin->name }}</h5>
                        <code class="text-primary small d-block mb-2">@ {{ $admin->username }}</code>
                        
                        @if($admin->headline)
                            <div class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-1 mb-2 fw-semibold">
                                {{ $admin->headline }}
                            </div>
                        @endif

                        <div class="mt-2">
                            <span class="badge bg-success-subtle text-success border border-success-subtle small">
                                <i class="bi bi-patch-check-fill me-1"></i>Verified Seller
                            </span>
                        </div>
                    </div>

                    @if($admin->location || $admin->phone)
                    <div class="d-flex flex-column gap-2 small text-body-secondary mb-3 border-top border-bottom py-2">
                        @if($admin->location)
                            <div><i class="bi bi-geo-alt-fill text-danger me-2"></i>{{ $admin->location }}</div>
                        @endif
                        @if($admin->phone)
                            <div><i class="bi bi-telephone-fill text-success me-2"></i>{{ $admin->phone }}</div>
                        @endif
                    </div>
                    @endif

                    @if($admin->bio)
                        <p class="text-body-secondary small text-center mb-3">{{ $admin->bio }}</p>
                    @else
                        <p class="text-body-secondary fst-italic text-center small mb-3">No bio added yet. Tell buyers about yourself!</p>
                    @endif

                    <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
                        @if($admin->website)
                        <a href="{{ $admin->website }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="Website">
                            <i class="bi bi-globe2"></i>
                        </a>
                        @endif
                        @if($admin->github)
                        <a href="https://github.com/{{ $admin->github }}" target="_blank" class="btn btn-outline-secondary btn-sm" title="GitHub">
                            <i class="bi bi-github"></i>
                        </a>
                        @endif
                        @if($admin->twitter)
                        <a href="https://twitter.com/{{ $admin->twitter }}" target="_blank" class="btn btn-outline-info btn-sm" title="Twitter">
                            <i class="bi bi-twitter-x"></i>
                        </a>
                        @endif
                        @if($admin->linkedin)
                        <a href="https://linkedin.com/in/{{ $admin->linkedin }}" target="_blank" class="btn btn-outline-primary btn-sm" title="LinkedIn">
                            <i class="bi bi-linkedin"></i>
                        </a>
                        @endif
                    </div>

                    <hr class="border-secondary">

                    <div class="d-flex justify-content-around text-center">
                        <div>
                            <div class="fw-bold text-body-emphasis fs-5">{{ $admin->projects()->where('approval_status','approved')->where('status','published')->count() }}</div>
                            <div class="text-body-secondary small">Projects</div>
                        </div>
                        <div>
                            <div class="fw-bold text-body-emphasis fs-5">{{ $admin->projects()->whereHas('orderItems')->count() }}</div>
                            <div class="text-body-secondary small">Sold</div>
                        </div>
                        <div>
                            <div class="fw-bold text-body-emphasis fs-5">{{ $admin->created_at->format('M Y') }}</div>
                            <div class="text-body-secondary small">Joined</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT: Edit Profile Form --}}
        <div class="col-lg-8">
            <div class="card border rounded-4 overflow-hidden shadow-sm">
                <div class="card-header py-3 px-4 border-bottom bg-body-tertiary">
                    <h6 class="mb-0 fw-bold text-body-emphasis"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Profile Details</h6>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Avatar Upload Section --}}
                        <div class="mb-4 p-3 border rounded-3 bg-body-tertiary">
                            <label class="form-label fw-semibold text-body-emphasis mb-2">
                                <i class="bi bi-image text-primary me-1"></i>Profile Avatar Photo
                            </label>
                            <div class="d-flex align-items-center gap-3">
                                <div class="position-relative">
                                    @if($admin->avatar_url)
                                        <img id="avatar-input-preview" src="{{ $admin->avatar_url }}" alt="Avatar" class="rounded-circle object-fit-cover border border-2 border-primary" style="width:64px;height:64px;">
                                    @else
                                        <div id="avatar-input-preview-fallback" class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white" style="width:64px;height:64px;background:linear-gradient(135deg,#6366f1,#8b5cf6);font-size:1.5rem;">
                                            {{ $admin->avatar_initial }}
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <input type="file" name="avatar" id="avatar_file_input" class="form-control @error('avatar') is-invalid @enderror" accept="image/*">
                                    <div class="form-text small">Upload JPEG, PNG, WEBP, or SVG image (max 2MB).</div>
                                    @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>

                        {{-- Basic Details --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="profile_name" class="form-label fw-semibold text-body-emphasis">
                                    <i class="bi bi-person text-primary me-1"></i>Display Name
                                </label>
                                <input type="text" id="profile_name" name="name"
                                       value="{{ old('name', $admin->name) }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="profile_headline" class="form-label fw-semibold text-body-emphasis">
                                    <i class="bi bi-card-heading text-primary me-1"></i>Headline / Title
                                </label>
                                <input type="text" id="profile_headline" name="headline"
                                       value="{{ old('headline', $admin->headline) }}"
                                       class="form-control @error('headline') is-invalid @enderror"
                                       placeholder="e.g. Senior Full-Stack Developer">
                                @error('headline')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Contact & Location --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="profile_phone" class="form-label fw-semibold text-body-emphasis">
                                    <i class="bi bi-telephone text-primary me-1"></i>Contact Number
                                </label>
                                <input type="text" id="profile_phone" name="phone"
                                       value="{{ old('phone', $admin->phone) }}"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       placeholder="+1 (555) 000-0000">
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="profile_location" class="form-label fw-semibold text-body-emphasis">
                                    <i class="bi bi-geo-alt text-primary me-1"></i>Location / Country
                                </label>
                                <input type="text" id="profile_location" name="location"
                                       value="{{ old('location', $admin->location) }}"
                                       class="form-control @error('location') is-invalid @enderror"
                                       placeholder="e.g. San Francisco, USA">
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Bio --}}
                        <div class="mb-4">
                            <label for="profile_bio" class="form-label fw-semibold text-body-emphasis">
                                <i class="bi bi-person-lines-fill text-primary me-1"></i>Bio / About Yourself
                            </label>
                            <textarea id="profile_bio" name="bio" rows="4"
                                      class="form-control @error('bio') is-invalid @enderror"
                                      placeholder="Tell buyers about yourself, your expertise, tech stack, and what kinds of projects you build..."
                                      maxlength="1000">{{ old('bio', $admin->bio) }}</textarea>
                            <div class="d-flex justify-content-between mt-1">
                                @error('bio')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                                <span class="text-body-secondary small ms-auto" id="bio-char-count">{{ strlen($admin->bio ?? '') }}/1000</span>
                            </div>
                        </div>

                        {{-- Website --}}
                        <div class="mb-4">
                            <label for="profile_website" class="form-label fw-semibold text-body-emphasis">
                                <i class="bi bi-globe2 text-primary me-1"></i>Website URL
                            </label>
                            <div class="input-group">
                                <span class="input-group-text text-body-secondary"><i class="bi bi-link-45deg"></i></span>
                                <input type="url" id="profile_website" name="website"
                                       value="{{ old('website', $admin->website) }}"
                                       class="form-control @error('website') is-invalid @enderror"
                                       placeholder="https://yourwebsite.com">
                                @error('website')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        {{-- Social Links --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-body-emphasis mb-3">
                                <i class="bi bi-share text-primary me-1"></i>Social Profiles
                            </label>
                            <div class="row g-3">
                                <div class="col-sm-4">
                                    <label for="profile_github" class="form-label small text-body-secondary mb-1">
                                        <i class="bi bi-github me-1"></i>GitHub Username
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text text-body-secondary">@</span>
                                        <input type="text" id="profile_github" name="github"
                                               value="{{ old('github', $admin->github) }}"
                                               class="form-control @error('github') is-invalid @enderror"
                                               placeholder="username">
                                        @error('github')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label for="profile_twitter" class="form-label small text-body-secondary mb-1">
                                        <i class="bi bi-twitter-x me-1"></i>Twitter / X
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text text-body-secondary">@</span>
                                        <input type="text" id="profile_twitter" name="twitter"
                                               value="{{ old('twitter', $admin->twitter) }}"
                                               class="form-control @error('twitter') is-invalid @enderror"
                                               placeholder="handle">
                                        @error('twitter')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <label for="profile_linkedin" class="form-label small text-body-secondary mb-1">
                                        <i class="bi bi-linkedin me-1"></i>LinkedIn
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text text-body-secondary">/in/</span>
                                        <input type="text" id="profile_linkedin" name="linkedin"
                                               value="{{ old('linkedin', $admin->linkedin) }}"
                                               class="form-control @error('linkedin') is-invalid @enderror"
                                               placeholder="username">
                                        @error('linkedin')<div class="invalid-feedback small">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                            <a href="{{ route('admin.profile.index') }}" class="btn btn-outline-secondary fw-semibold px-4">Reset Changes</a>
                            <button type="submit" class="btn btn-primary fw-bold px-5">
                                <i class="bi bi-save me-1"></i> Save Profile Details
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Account Credentials Quick Link --}}
            <div class="card border rounded-4 mt-4 p-4 shadow-sm bg-body-tertiary">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary" style="width:44px;height:44px;">
                            <i class="bi bi-shield-lock-fill fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-body-emphasis">Security & Password</div>
                            <div class="text-body-secondary small">Update your email address or account password.</div>
                        </div>
                    </div>
                    <a href="{{ route('admin.settings.index') }}" class="btn btn-outline-primary btn-sm fw-semibold flex-shrink-0">
                        <i class="bi bi-arrow-right me-1"></i>Account Settings
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Character counter for bio
        const bioArea = document.getElementById('profile_bio');
        const counter = document.getElementById('bio-char-count');
        if (bioArea && counter) {
            bioArea.addEventListener('input', () => {
                counter.textContent = bioArea.value.length + '/1000';
            });
        }

        // Image file preview
        const avatarInput = document.getElementById('avatar_file_input');
        if (avatarInput) {
            avatarInput.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = (event) => {
                        const previewImg = document.getElementById('preview-avatar-img');
                        const previewFallback = document.getElementById('preview-avatar-fallback');
                        const inputPreviewImg = document.getElementById('avatar-input-preview');
                        const inputPreviewFallback = document.getElementById('avatar-input-preview-fallback');

                        if (previewImg) {
                            previewImg.src = event.target.result;
                        }
                        if (inputPreviewImg) {
                            inputPreviewImg.src = event.target.result;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush
