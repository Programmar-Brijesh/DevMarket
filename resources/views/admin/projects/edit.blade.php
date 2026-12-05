@extends('layouts.adminapp')

@section('content')
<div class="container-fluid py-4">
    
    <!-- Page Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-body-secondary fw-medium">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-primary">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}" class="text-decoration-none text-primary">Projects</a></li>
                    <li class="breadcrumb-item active text-body-emphasis" aria-current="page">Edit Project</li>
                </ol>
            </nav>
            <h1 class="h4 fw-bold mb-0 text-body-emphasis d-flex align-items-center gap-2">
                <i class="bi bi-pencil-square text-primary"></i> Edit Project: {{ $project->title }}
            </h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.show', $project->slug) }}" target="_blank" class="btn btn-outline-info btn-sm fw-bold px-3">
                <i class="bi bi-eye me-1"></i> Preview Live
            </a>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Catalog
            </a>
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
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Please fix the following errors:</h6>
            <ul class="mb-0 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Core Content -->
            <div class="col-lg-8">
                
                <!-- Card 1: Basic Information -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Basic Information</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Project Title <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-lg bg-body text-body-emphasis @error('title') is-invalid @enderror" value="{{ old('title', $project->title) }}" required>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">Category <span class="text-danger">*</span></label>
                                <select name="category_id" class="form-select bg-body text-body-emphasis" required>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category_id', $project->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">Technology Stack <span class="text-danger">*</span></label>
                                <input type="text" name="technology" class="form-control bg-body text-body-emphasis" value="{{ old('technology', $project->technology) }}" placeholder="e.g. Laravel 12, Vue.js, Tailwind" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">Project Type <span class="text-danger">*</span></label>
                                <input type="text" name="project_type" class="form-control bg-body text-body-emphasis" value="{{ old('project_type', $project->project_type) }}" placeholder="e.g. Full SaaS Application" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Short Summary <span class="text-danger">*</span></label>
                            <textarea name="short_description" class="form-control bg-body text-body-emphasis" rows="2" required>{{ old('short_description', $project->short_description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Full Detailed Description <span class="text-danger">*</span></label>
                            <textarea name="description" class="form-control bg-body text-body-emphasis" rows="8" required>{{ old('description', $project->description) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Features & Tags -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-list-stars text-warning me-2"></i>Key Features & Tags</h5>
                    </div>
                    <div class="card-body p-4">
                        <!-- Tags -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-body-emphasis small">Project Tags (Comma Separated)</label>
                            <input type="text" name="tags" class="form-control bg-body text-body-emphasis" value="{{ old('tags', is_array($project->tags) ? implode(', ', $project->tags) : $project->tags) }}" placeholder="Laravel, SaaS, Bootstrap 5, Dark Mode">
                            <div class="form-text text-body-secondary">Separate tags with commas for search indexing.</div>
                        </div>

                        <!-- Dynamic Features -->
                        <label class="form-label fw-bold text-body-emphasis small">Bullet Features List</label>
                        <div id="featuresContainer" class="d-flex flex-column gap-2 mb-3">
                            @php
                                $features = old('features', $project->features ?? []);
                            @endphp
                            @forelse($features as $feat)
                                <div class="input-group feature-row">
                                    <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-check-circle-fill text-success"></i></span>
                                    <input type="text" name="features[]" class="form-control bg-body text-body-emphasis" value="{{ $feat }}">
                                    <button type="button" class="btn btn-outline-danger btn-remove-feature"><i class="bi bi-trash"></i></button>
                                </div>
                            @empty
                                <div class="input-group feature-row">
                                    <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-check-circle-fill text-success"></i></span>
                                    <input type="text" name="features[]" class="form-control bg-body text-body-emphasis" placeholder="e.g. Complete User Auth & Admin Panel">
                                    <button type="button" class="btn btn-outline-danger btn-remove-feature"><i class="bi bi-trash"></i></button>
                                </div>
                            @endforelse
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold" id="btnAddFeature">
                            <i class="bi bi-plus-circle me-1"></i> Add Feature Line
                        </button>
                    </div>
                </div>

                <!-- Card 3: Live Demos & External Links -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-link-45deg text-info me-2"></i>External Demos & Links</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">Live Demo URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary"><i class="bi bi-globe"></i></span>
                                    <input type="url" name="demo_url" class="form-control bg-body text-body-emphasis" value="{{ old('demo_url', $project->demo_url) }}" placeholder="https://demo.example.com">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">GitHub Repo URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary"><i class="bi bi-github"></i></span>
                                    <input type="url" name="github_url" class="form-control bg-body text-body-emphasis" value="{{ old('github_url', $project->github_url) }}" placeholder="https://github.com/...">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-bold text-body-emphasis small">Video Walkthrough URL</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-body-tertiary"><i class="bi bi-youtube"></i></span>
                                    <input type="url" name="video_url" class="form-control bg-body text-body-emphasis" value="{{ old('video_url', $project->video_url) }}" placeholder="https://youtube.com/watch?v=...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Right Sidebar Column: Pricing, Status & Files -->
            <div class="col-lg-4">
                
                <!-- Pricing & Visibility Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-currency-dollar text-success me-2"></i>Pricing & Visibility</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Regular Price ($) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">$</span>
                                <input type="number" step="0.01" name="price" class="form-control bg-body text-body-emphasis" value="{{ old('price', $project->price) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Discount / Sale Price ($)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary">$</span>
                                <input type="number" step="0.01" name="discount_price" class="form-control bg-body text-body-emphasis" value="{{ old('discount_price', $project->discount_price) }}">
                            </div>
                            <div class="form-text text-body-secondary">Leave blank if no discount.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold text-body-emphasis small">Publish Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-select bg-body text-body-emphasis" required>
                                <option value="published" {{ old('status', $project->status) == 'published' ? 'selected' : '' }}>Published (Live in Store)</option>
                                <option value="draft" {{ old('status', $project->status) == 'draft' ? 'selected' : '' }}>Draft (Hidden)</option>
                            </select>
                        </div>

                        <div class="form-check form-switch p-3 bg-body-tertiary rounded-3 border mb-0">
                            <input class="form-check-input ms-0 me-2" type="checkbox" name="featured" id="featuredCheck" value="1" {{ old('featured', $project->featured) ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold text-body-emphasis" for="featuredCheck">Highlight on Homepage</label>
                        </div>
                    </div>
                </div>

                <!-- Digital Assets & Uploads Card -->
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-transparent border-bottom p-4">
                        <h5 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-file-earmark-zip text-warning me-2"></i>Digital Assets Upload</h5>
                    </div>
                    <div class="card-body p-4">
                        
                        <!-- Thumbnail Image -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-body-emphasis small">Thumbnail Cover Image</label>
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <img src="{{ $project->thumbnail_url }}" id="thumbPreview" class="rounded border object-fit-cover shadow-sm bg-body" style="width: 80px; height: 60px;" alt="Current Thumbnail">
                                <div class="extra-small text-body-secondary">Current Cover Image</div>
                            </div>
                            <input type="file" name="thumbnail" id="thumbInput" class="form-control bg-body text-body-emphasis" accept="image/*">
                        </div>

                        <!-- Project Source Archive -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-body-emphasis small">Project Source Code (.ZIP)</label>
                            <div class="extra-small text-success fw-bold mb-2">
                                <i class="bi bi-file-earmark-zip-fill me-1"></i> File stored in private storage
                            </div>
                            <input type="file" name="project_file" class="form-control bg-body text-body-emphasis" accept=".zip,.rar,.7z">
                            <div class="form-text text-body-secondary">Upload a new ZIP file only if replacing current archive.</div>
                        </div>

                        <!-- Documentation PDF -->
                        <div>
                            <label class="form-label fw-bold text-body-emphasis small">Documentation PDF / Manual</label>
                            @if($project->documentation)
                                <div class="extra-small text-info fw-bold mb-2"><i class="bi bi-file-earmark-pdf-fill me-1"></i> Documentation attached</div>
                            @endif
                            <input type="file" name="documentation" class="form-control bg-body text-body-emphasis" accept=".pdf,.docx,.zip">
                        </div>
                    </div>
                </div>

                <!-- Sticky Save Action Bar -->
                <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 border-start border-4 border-primary">
                    <div class="card-body p-4 text-center">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm mb-2">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save & Update Project
                        </button>
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary w-100 fw-semibold">Cancel Changes</a>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Dynamic feature lines adder
    const container = document.getElementById("featuresContainer");
    const btnAdd = document.getElementById("btnAddFeature");

    if (btnAdd && container) {
        btnAdd.addEventListener("click", function () {
            const div = document.createElement("div");
            div.className = "input-group feature-row mt-2";
            div.innerHTML = `
                <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-check-circle-fill text-success"></i></span>
                <input type="text" name="features[]" class="form-control bg-body text-body-emphasis" placeholder="e.g. High Performance Query Caching">
                <button type="button" class="btn btn-outline-danger btn-remove-feature"><i class="bi bi-trash"></i></button>
            `;
            container.appendChild(div);
        });

        container.addEventListener("click", function (e) {
            if (e.target.closest(".btn-remove-feature")) {
                const row = e.target.closest(".feature-row");
                if (container.querySelectorAll(".feature-row").length > 1) {
                    row.remove();
                } else {
                    row.querySelector("input").value = "";
                }
            }
        });
    }

    // Thumbnail live preview
    const thumbInput = document.getElementById("thumbInput");
    const thumbPreview = document.getElementById("thumbPreview");
    if (thumbInput && thumbPreview) {
        thumbInput.addEventListener("change", function () {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    thumbPreview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    }
});
</script>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
