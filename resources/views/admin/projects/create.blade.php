@extends('layouts.adminapp')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/project-create.css') }}">
<style>
    /* Embedded Wizard Stepper Fallback Styling */
    .wizard-stepper-container {
        padding-top: 1rem;
        padding-bottom: 1rem;
        border-radius: 1rem;
    }
    .wizard-stepper {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .wizard-stepper .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: pointer;
        z-index: 2;
    }
    .wizard-stepper .step-icon {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background-color: var(--bs-body-bg, #1e293b);
        border: 2px solid var(--bs-border-color, #475569);
        color: var(--bs-secondary-color, #94a3b8);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        transition: all 0.3s ease;
    }
    .wizard-stepper .step-label {
        margin-top: 0.5rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--bs-secondary-color, #94a3b8);
    }
    .wizard-stepper .step.active .step-icon {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #ffffff;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.25);
    }
    .wizard-stepper .step.active .step-label {
        color: var(--bs-body-color, #f8fafc);
        font-weight: 700;
    }
    .wizard-stepper .step.completed .step-icon {
        background-color: #198754;
        border-color: #198754;
        color: #ffffff;
    }
    .upload-zone {
        border: 2px dashed var(--bs-border-color, #475569);
        background-color: var(--bs-tertiary-bg, rgba(255,255,255,0.03));
        border-radius: 0.75rem;
        transition: all 0.25s ease;
        cursor: pointer;
        min-height: 150px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .upload-zone:hover {
        border-color: #0d6efd;
        background-color: rgba(13, 110, 253, 0.08);
    }
    .file-input-hidden {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 5;
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-4">
    
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1 small text-body-secondary fw-medium">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.projects.index') }}" class="text-decoration-none">Projects</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Upload Project</li>
                </ol>
            </nav>
            <h2 class="h3 fw-bold mb-0 text-body-emphasis">Upload New Project</h2>
        </div>
        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
            <i class="bi bi-arrow-left me-1"></i> Back to List
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10 col-xxl-9">
            
            <!-- Sticky Stepper Header -->
            <div class="card border-0 shadow-sm rounded-4 mb-4 wizard-stepper-container bg-body sticky-top z-3">
                <div class="card-body py-3 px-4">
                    <div class="wizard-stepper position-relative">
                        <div class="stepper-line position-absolute top-50 start-0 translate-middle-y w-100 bg-secondary-subtle" style="height: 3px; z-index: 1;">
                            <div class="stepper-progress bg-primary" style="width: 0%; height: 100%; transition: width 0.4s ease;"></div>
                        </div>
                        
                        <div class="step active" data-step="1">
                            <div class="step-icon">1</div>
                            <div class="step-label d-none d-md-block">Basic Info</div>
                        </div>
                        <div class="step" data-step="2">
                            <div class="step-icon">2</div>
                            <div class="step-label d-none d-md-block">Pricing</div>
                        </div>
                        <div class="step" data-step="3">
                            <div class="step-icon">3</div>
                            <div class="step-label d-none d-md-block">Media & Files</div>
                        </div>
                        <div class="step" data-step="4">
                            <div class="step-icon">4</div>
                            <div class="step-label d-none d-md-block">Requirements</div>
                        </div>
                        <div class="step" data-step="5">
                            <div class="step-icon">5</div>
                            <div class="step-label d-none d-md-block">Features</div>
                        </div>
                        <div class="step" data-step="6">
                            <div class="step-icon"><i class="bi bi-check-lg"></i></div>
                            <div class="step-label d-none d-md-block">Preview</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data" id="projectForm" class="needs-validation">
                @csrf
                
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-4 p-md-5">

                        <!-- STEP 1: Basic Information -->
                        <div class="wizard-step active" id="step-1">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-info-circle text-primary me-2"></i>Basic Information</h4>
                            <p class="text-secondary small mb-4">Enter project title, technology stack, and full summary.</p>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Project Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg bg-body text-body-emphasis" id="title" name="title" placeholder="e.g. Modern SaaS Multi-Vendor Platform">
                                    <div class="invalid-feedback">Please enter a project title.</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">URL Slug (Auto-Generated)</label>
                                    <input type="text" class="form-control form-control-lg bg-body-tertiary text-body-emphasis" id="slug" name="slug" readonly tabindex="-1">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">Category <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg bg-body text-body-emphasis" id="category_id" name="category_id">
                                        <option value="" selected disabled>Select Category...</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">Technology Stack <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg bg-body text-body-emphasis" id="technology" name="technology" placeholder="e.g. Laravel 11, Vue.js, Tailwind">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">Project Type <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg bg-body text-body-emphasis" id="project_type" name="project_type">
                                        <option value="" selected disabled>Select Type...</option>
                                        <option value="Full Application">Full Application</option>
                                        <option value="Source Code">Source Code</option>
                                        <option value="UI Kit">UI Kit / Template</option>
                                        <option value="Plugin">Plugin / Package</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-body-emphasis small">Short Summary <span class="text-danger">*</span></label>
                                    <textarea class="form-control bg-body text-body-emphasis" id="short_description" name="short_description" rows="2" maxlength="150" placeholder="Brief tagline or quick summary for cards..."></textarea>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-bold text-body-emphasis small">Full Detailed Description <span class="text-danger">*</span></label>
                                    <textarea class="form-control bg-body text-body-emphasis" id="description" name="description" rows="6" placeholder="Detailed product overview, modules, documentation..."></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 2: Pricing -->
                        <div class="wizard-step d-none" id="step-2">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-currency-dollar text-success me-2"></i>Pricing & Visibility</h4>
                            <p class="text-secondary small mb-4">Set pricing, discounts, and initial publishing status.</p>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Regular Price ($) <span class="text-danger">*</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-body-tertiary">$</span>
                                        <input type="number" step="0.01" class="form-control bg-body text-body-emphasis border-start-0" id="price" name="price" placeholder="49.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Discount Price ($) <span class="text-muted">(Optional)</span></label>
                                    <div class="input-group input-group-lg">
                                        <span class="input-group-text bg-body-tertiary">$</span>
                                        <input type="number" step="0.01" class="form-control bg-body text-body-emphasis border-start-0" id="discount_price" name="discount_price" placeholder="29.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="card border bg-body-tertiary shadow-none h-100 p-3 rounded-3">
                                        <div class="form-check form-switch fs-5 mb-0 d-flex align-items-center gap-3">
                                            <input class="form-check-input mt-0" type="checkbox" role="switch" id="featured" name="featured" value="1">
                                            <label class="form-check-label fs-6 fw-bold text-body-emphasis" for="featured">Highlight as Featured Project</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Publish Status <span class="text-danger">*</span></label>
                                    <select class="form-select form-select-lg bg-body text-body-emphasis" id="status" name="status">
                                        <option value="published" selected>Published (Request SuperAdmin Verification)</option>
                                        <option value="draft">Draft (Keep Hidden)</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 3: Upload Files -->
                        <div class="wizard-step d-none" id="step-3">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-file-earmark-zip text-warning me-2"></i>Media & Digital Assets</h4>
                            <p class="text-secondary small mb-4">Upload cover image thumbnail, source code ZIP archive, and optional docs.</p>

                            <div class="row g-4">
                                
                                <!-- Thumbnail -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Thumbnail Cover Image <span class="text-muted">(Optional)</span></label>
                                    <div class="upload-zone position-relative text-center rounded-3 p-4" id="thumb-dropzone">
                                        <input type="file" class="file-input-hidden" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp">
                                        <div class="upload-message" id="thumb-message">
                                            <i class="bi bi-image fs-1 text-primary mb-2"></i>
                                            <p class="mb-0 fw-bold text-body-emphasis">Click or Drag Thumbnail Image</p>
                                            <span class="small text-secondary">PNG, JPG, WEBP (Max 5MB)</span>
                                        </div>
                                        <img src="" id="thumb-preview" class="d-none w-100 h-100 object-fit-cover rounded-3 position-absolute top-0 start-0">
                                    </div>
                                </div>

                                <!-- Gallery -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Gallery Screenshots <span class="text-muted">(Optional)</span></label>
                                    <div class="upload-zone position-relative text-center rounded-3 p-4" id="gallery-dropzone">
                                        <input type="file" class="file-input-hidden" id="gallery" name="gallery_images[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                                        <div class="upload-message">
                                            <i class="bi bi-images fs-1 text-info mb-2"></i>
                                            <p class="mb-0 fw-bold text-body-emphasis">Upload Gallery Screenshots</p>
                                            <span class="small text-secondary">Select multiple images</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Project Source File -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Source Code Archive (.ZIP, .RAR) <span class="text-muted">(Optional)</span></label>
                                    <div class="upload-zone position-relative text-center rounded-3 p-4" id="source-dropzone">
                                        <input type="file" class="file-input-hidden" id="project_file" name="project_file" accept=".zip,.rar,.7z">
                                        <div class="upload-message" id="source-message">
                                            <i class="bi bi-file-earmark-zip fs-1 text-warning mb-2"></i>
                                            <p class="mb-0 fw-bold text-body-emphasis">Upload Source Code (.ZIP)</p>
                                            <span class="small text-secondary">Max 100MB</span>
                                        </div>
                                        <div id="source-preview" class="d-none position-absolute top-50 start-50 translate-middle w-100 px-3">
                                            <i class="bi bi-check-circle-fill fs-3 text-success mb-1"></i>
                                            <p class="mb-0 fw-bold text-truncate text-body-emphasis" id="source-filename"></p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Documentation PDF -->
                                <div class="col-md-6">
                                    <label class="form-label fw-bold text-body-emphasis small">Documentation PDF / Manual <span class="text-muted">(Optional)</span></label>
                                    <div class="upload-zone position-relative text-center rounded-3 p-4">
                                        <input type="file" class="file-input-hidden" id="documentation" name="documentation" accept=".pdf,.docx,.zip">
                                        <div class="upload-message" id="doc-message">
                                            <i class="bi bi-file-earmark-pdf fs-1 text-danger mb-2"></i>
                                            <p class="mb-0 fw-bold text-body-emphasis">Upload User Manual (.PDF)</p>
                                            <span class="small text-secondary">Optional file</span>
                                        </div>
                                        <div id="doc-preview" class="d-none position-absolute top-50 start-50 translate-middle w-100 px-3">
                                            <i class="bi bi-check-circle-fill fs-3 text-success mb-1"></i>
                                            <p class="mb-0 fw-bold text-truncate text-body-emphasis" id="doc-filename"></p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- STEP 4: Project Details -->
                        <div class="wizard-step d-none" id="step-4">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-link-45deg text-info me-2"></i>Demos & Requirements</h4>
                            <p class="text-secondary small mb-4">Provide live links and system requirements.</p>

                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-body-emphasis small">System Requirements <span class="text-muted">(Optional)</span></label>
                                    <textarea class="form-control bg-body text-body-emphasis" id="requirements" name="requirements" rows="3" placeholder="e.g. PHP >= 8.2, MySQL 8.0, Node.js 18+"></textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">Live Demo URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-body-tertiary"><i class="bi bi-globe"></i></span>
                                        <input type="url" class="form-control bg-body text-body-emphasis" id="demo_url" name="demo_url" placeholder="https://demo.example.com">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">GitHub Repo URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-body-tertiary"><i class="bi bi-github"></i></span>
                                        <input type="url" class="form-control bg-body text-body-emphasis" id="github_url" name="github_url" placeholder="https://github.com/...">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label fw-bold text-body-emphasis small">Video Demo URL</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-body-tertiary"><i class="bi bi-youtube"></i></span>
                                        <input type="url" class="form-control bg-body text-body-emphasis" id="video_url" name="video_url" placeholder="https://youtube.com/watch?v=...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- STEP 5: Features -->
                        <div class="wizard-step d-none" id="step-5">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-list-stars text-warning me-2"></i>Key Features</h4>
                            <p class="text-secondary small mb-4">Add key bullet features to showcase in the marketplace overview.</p>
                            
                            <div id="features-container" class="d-flex flex-column gap-3 mb-4">
                                <div class="feature-row input-group">
                                    <span class="input-group-text bg-body-tertiary border-end-0"><i class="bi bi-check-circle-fill text-success"></i></span>
                                    <input type="text" name="features[]" class="form-control bg-body text-body-emphasis" placeholder="e.g. Complete Multi-Vendor Admin Dashboard & Analytics">
                                    <button class="btn btn-outline-danger remove-feature-btn" type="button"><i class="bi bi-trash"></i></button>
                                </div>
                            </div>
                            
                            <button type="button" class="btn btn-outline-primary fw-bold px-4" id="add-feature-btn">
                                <i class="bi bi-plus-lg me-1"></i> Add Another Feature Line
                            </button>
                        </div>

                        <!-- STEP 6: Preview -->
                        <div class="wizard-step d-none" id="step-6">
                            <h4 class="fw-bold mb-1 text-body-emphasis"><i class="bi bi-eye text-primary me-2"></i>Review & Submit</h4>
                            <p class="text-secondary small mb-4">Review how your project will appear in the marketplace before submitting.</p>
                            
                            <div class="card border overflow-hidden shadow-sm rounded-4 bg-body-tertiary">
                                <div class="row g-0">
                                    <div class="col-md-5 position-relative bg-dark d-flex align-items-center justify-content-center min-h-250">
                                        <img src="" id="prev-thumbnail" class="w-100 h-100 object-fit-cover d-none" alt="Preview Thumbnail">
                                        <div id="prev-thumb-placeholder" class="text-center p-4 text-secondary">
                                            <i class="bi bi-image fs-1 mb-2"></i>
                                            <p class="mb-0 small fw-bold">Thumbnail Cover Preview</p>
                                        </div>
                                    </div>
                                    <div class="col-md-7">
                                        <div class="card-body p-4 h-100 d-flex flex-column">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <div>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill me-1" id="prev-category">Category</span>
                                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill" id="prev-tech">Tech</span>
                                                </div>
                                                <div class="text-end">
                                                    <h4 class="fw-bold text-success mb-0" id="prev-price">$0.00</h4>
                                                </div>
                                            </div>
                                            <h4 class="fw-bold mt-2 mb-1 text-body-emphasis" id="prev-title">Project Title</h4>
                                            <p class="text-secondary small mb-3" id="prev-desc">Short summary will appear here...</p>
                                            
                                            <div class="mt-auto">
                                                <h6 class="fw-bold small text-body-emphasis">Highlights:</h6>
                                                <ul class="list-unstyled small text-secondary mb-0" id="prev-features-list">
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="alert alert-info mt-4 rounded-3 border-0 bg-primary bg-opacity-10 text-primary d-flex align-items-center">
                                <i class="bi bi-info-circle-fill fs-4 me-3"></i>
                                <div>
                                    <strong>Submission Note:</strong> Uploaded projects will be submitted to the SuperAdmin verification queue. Once approved, your project will automatically be live on the marketplace.
                                </div>
                            </div>
                        </div>

                    </div>
                    
                    <!-- Navigation Footer -->
                    <div class="card-footer bg-transparent border-top p-4 d-flex justify-content-between align-items-center">
                        <button type="button" class="btn btn-outline-secondary fw-semibold px-4 d-none" id="btn-prev">
                            <i class="bi bi-arrow-left me-1"></i> Previous Step
                        </button>
                        <div class="ms-auto d-flex gap-2">
                            <button type="button" class="btn btn-primary fw-bold px-5" id="btn-next">
                                Next Step <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                            
                            <button type="submit" class="btn btn-success fw-bold px-5 d-none btn-submit">
                                Submit Project <i class="bi bi-rocket-takeoff ms-1"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/admin/project-create.js') }}"></script>
<script>
    // Embedded inline backup trigger for Wizard Stepper
    if (typeof window.initWizardStepper === 'function') {
        window.initWizardStepper();
    }
</script>
@endpush