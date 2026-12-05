@extends('layouts.app')

@section('title', $project->title . ' - Project Details')
@section('meta_description', $project->short_description)

@section('content')
<!-- Hero Header -->
<section class="bg-subtle py-4 border-bottom">
    <div class="container container-xl">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('marketplace.index') }}" class="text-decoration-none">Marketplace</a></li>
                <li class="breadcrumb-item"><a href="{{ route('marketplace.index', ['category' => $project->category?->slug]) }}" class="text-decoration-none">{{ $project->category?->name }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($project->title, 30) }}</li>
            </ol>
        </nav>

        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 mb-2 fw-semibold border border-primary-subtle">
                    <i class="bi bi-tag me-1"></i> {{ $project->project_type }}
                </span>
                <h1 class="h2 fw-bold text-body-emphasis mb-2">{{ $project->title }}</h1>
                <p class="lead text-secondary fs-6 mb-3">{{ $project->short_description }}</p>
                <div class="d-flex flex-wrap align-items-center gap-3 text-secondary small">
                    <div><i class="bi bi-cpu text-primary me-1"></i> <strong>Tech:</strong> {{ $project->technology }}</div>
                    <div><i class="bi bi-patch-check text-success me-1"></i> <strong>Version:</strong> 1.0.0</div>
                    <div><i class="bi bi-shield-check text-info me-1"></i> <strong>Verified Code</strong></div>
                </div>
                @if($project->admin)
                <div class="d-flex align-items-center gap-2 mt-3">
                    <a href="{{ route('seller.show', $project->admin->id) }}" class="d-flex align-items-center gap-2 text-decoration-none text-body-secondary seller-credit-link" title="View all projects by {{ $project->admin->name }}">
                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-primary text-white fw-bold" style="width: 28px; height: 28px; font-size: 0.75rem;">
                            {{ strtoupper(substr($project->admin->name, 0, 1)) }}
                        </div>
                        <span class="small">By <strong class="text-body-emphasis">{{ $project->admin->name }}</strong></span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle small">Verified Seller</span>
                    </a>
                </div>
                @endif
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="card border-0 shadow-sm p-4 text-start bg-main rounded-3 border">
                    <div class="mb-3">
                        <div class="text-muted extra-small text-uppercase fw-bold">One-Time License</div>
                        <div class="d-flex align-items-baseline gap-2 mt-1">
                            @if($project->is_discounted)
                                <span class="display-6 fw-bold text-success">${{ number_format($project->discount_price, 2) }}</span>
                                <span class="h5 text-body-secondary text-decoration-line-through">${{ number_format($project->price, 2) }}</span>
                            @else
                                <span class="display-6 fw-bold text-body-emphasis">${{ number_format($project->price, 2) }}</span>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-column gap-2 mb-3">
                        @if($hasPurchased)
                            @php
                                $paidOrderItem = auth('web')->user()->orders()
                                    ->where('payment_status', 'paid')
                                    ->whereHas('items', function ($q) use ($project) {
                                        $q->where('project_id', $project->id);
                                    })
                                    ->first()?->items()->where('project_id', $project->id)->first();
                            @endphp
                            @if($paidOrderItem)
                                <a href="{{ route('download.file', $paidOrderItem->id) }}" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                                    <i class="bi bi-cloud-arrow-down-fill me-2"></i> Download Source Code
                                </a>
                            @else
                                <a href="{{ route('downloads') }}" class="btn btn-success btn-lg w-100 fw-bold shadow-sm">
                                    <i class="bi bi-box-seam me-2"></i> View in My Downloads
                                </a>
                            @endif
                        @else
                            <a href="{{ route('checkout.show', $project->slug) }}" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm">
                                <i class="bi bi-lightning-charge-fill me-2"></i> Pay & Download (${{ number_format($project->effective_price, 2) }})
                            </a>
                        @endif

                        @auth('web')
                            <button type="button" class="btn btn-outline-danger w-100 fw-semibold btn-wishlist-toggle {{ auth('web')->user()->hasWishlisted($project->id) ? 'text-danger' : 'text-secondary' }}" data-wishlist-toggle="{{ route('wishlist.toggle', $project->id) }}">
                                <i class="bi {{ auth('web')->user()->hasWishlisted($project->id) ? 'bi-heart-fill' : 'bi-heart' }} me-2"></i>
                                Save to Wishlist
                            </button>
                        @endauth
                    </div>

                    <div class="small text-secondary text-center border-top pt-2">
                        <i class="bi bi-lock-fill text-muted me-1"></i> Instant Full Source Code Access
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Product Details Section -->
<section class="py-5">
    <div class="container container-xl">
        <div class="row g-4">
            <!-- Left Main Content -->
            <div class="col-lg-8">
                <!-- Screenshots / Media Carousel -->
                <div class="card border shadow-sm rounded-3 overflow-hidden mb-4">
                    <div class="card-header bg-main border-bottom py-3">
                        <h5 class="h6 fw-bold mb-0"><i class="bi bi-image me-2"></i>Project Screenshots & Preview</h5>
                    </div>
                    <div class="card-body p-0">
                        <img src="{{ $project->thumbnail_url }}" class="w-100 object-fit-cover" style="max-height: 400px;" alt="{{ $project->title }}">

                        @if(!empty($project->gallery_images) && is_array($project->gallery_images))
                            <div class="d-flex gap-2 p-3 overflow-x-auto bg-subtle border-top">
                                @foreach($project->gallery_images as $img)
                                    <img src="{{ str_starts_with($img, 'http') ? $img : asset('storage/' . $img) }}" class="rounded border" style="height: 70px; width: 110px; object-fit: cover;" alt="Screenshot">
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Description & Features Tabs -->
                <div class="card border shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-main border-bottom p-0">
                        <ul class="nav nav-tabs border-0 px-3 pt-2" id="projectTab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active fw-bold py-3" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button"><i class="bi bi-file-text me-1"></i> Overview</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link fw-bold py-3" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button"><i class="bi bi-check-circle me-1"></i> Key Features</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link fw-bold py-3" id="req-tab" data-bs-toggle="tab" data-bs-target="#req" type="button"><i class="bi bi-gear me-1"></i> Requirements & Setup</button>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body p-4">
                        <div class="tab-content" id="projectTabContent">
                            <!-- Overview -->
                            <div class="tab-pane fade show active" id="overview" role="tabpanel">
                                <h3 class="h5 fw-bold mb-3">Project Description</h3>
                                <div class="lh-lg text-secondary">
                                    {!! nl2br(e($project->description)) !!}
                                </div>
                            </div>

                            <!-- Features -->
                            <div class="tab-pane fade" id="features" role="tabpanel">
                                <h3 class="h5 fw-bold mb-3">Core Features Included</h3>
                                @if(!empty($project->features) && is_array($project->features))
                                    <div class="row g-3">
                                        @foreach($project->features as $feature)
                                            <div class="col-md-6">
                                                <div class="p-3 border rounded bg-subtle d-flex align-items-start gap-2">
                                                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                                    <div>
                                                        <span class="fw-semibold text-body-emphasis">{{ $feature }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted">Clean modular code structure, responsive design, and production ready architecture.</p>
                                @endif
                            </div>

                            <!-- Requirements -->
                            <div class="tab-pane fade" id="req" role="tabpanel">
                                <h3 class="h5 fw-bold mb-3">System Requirements & Prerequisites</h3>
                                <p class="text-secondary">{{ $project->requirements ?? 'Standard web server environment (PHP 8.2+, MySQL 8.0+, Composer).' }}</p>

                                <h4 class="h6 fw-bold mt-4 mb-2">Installation Instructions</h4>
                                <ol class="text-secondary lh-lg mb-0">
                                    <li>Extract the downloaded <code>.zip</code> package archive.</li>
                                    <li>Import the database file into your MySQL database server.</li>
                                    <li>Configure your environment credentials (e.g. <code>.env</code> file).</li>
                                    <li>Run project start commands or upload to your web hosting provider.</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- FAQ Accordion -->
                <div class="card border shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-main border-bottom py-3">
                        <h5 class="h6 fw-bold mb-0"><i class="bi bi-question-circle me-2"></i>Frequently Asked Questions</h5>
                    </div>
                    <div class="card-body p-3">
                        <div class="accordion accordion-flush" id="faqAccordion">
                            <div class="accordion-item border-bottom">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Do I get full source code?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small">
                                        Yes, you receive 100% complete, unencrypted source code, database SQL file, and documentation files immediately upon purchase.
                                    </div>
                                </div>
                            </div>
                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed fw-semibold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Can I use this for my college final-year submission?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body text-secondary small">
                                        Absolutely! All our projects are crafted specifically for college projects, mini projects, final-year submissions, and developer learning.
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Sidebar Meta -->
            <div class="col-lg-4">

                {{-- =============================================
                     SELLER PROFILE CARD
                     ============================================= --}}
                @if($project->admin)
                <div class="card border shadow-sm rounded-4 mb-4 overflow-hidden">
                    <div class="card-header border-bottom py-3 px-4" style="background: linear-gradient(135deg, #0f172a, #1e293b);">
                        <h5 class="h6 fw-bold mb-0 text-white"><i class="bi bi-person-badge me-2 text-primary"></i>About the Seller</h5>
                    </div>
                    <div class="card-body p-4">
                        {{-- Seller Avatar + Name --}}
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <a href="{{ route('seller.show', $project->admin->id) }}" class="text-decoration-none flex-shrink-0">
                                <div class="d-flex align-items-center justify-content-center rounded-circle fw-bold text-white shadow-sm"
                                     style="width: 52px; height: 52px; background: linear-gradient(135deg, #0d6efd, #6610f2); font-size: 1.25rem;">
                                    {{ strtoupper(substr($project->admin->name, 0, 1)) }}
                                </div>
                            </a>
                            <div>
                                <a href="{{ route('seller.show', $project->admin->id) }}" class="fw-bold text-body-emphasis text-decoration-none fs-6 d-block seller-name-link">
                                    {{ $project->admin->name }}
                                </a>
                                <div class="d-flex align-items-center gap-1 mt-1">
                                    <span class="badge bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">
                                        <i class="bi bi-patch-check-fill me-1"></i>Verified Seller
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <div class="text-center px-3 py-2 rounded-3 flex-fill border" style="background: var(--bs-body-bg);">
                                <div class="fw-bold text-body-emphasis">
                                    {{ $project->admin->projects()->where('approval_status','approved')->where('status','published')->count() }}
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem;">Projects</div>
                            </div>
                            <div class="text-center px-3 py-2 rounded-3 flex-fill border" style="background: var(--bs-body-bg);">
                                <div class="fw-bold text-body-emphasis">
                                    {{ $project->admin->projects()->whereHas('orderItems')->count() }}
                                </div>
                                <div class="text-muted" style="font-size: 0.72rem;">Sold</div>
                            </div>
                        </div>

                        {{-- Contact Email — ONLY visible after purchase --}}
                        @if($hasPurchased)
                        <div class="alert alert-success border-success-subtle rounded-3 py-3 px-3 mb-3" style="background: rgba(25,135,84,0.08);">
                            <div class="fw-semibold small text-success mb-1">
                                <i class="bi bi-envelope-check-fill me-1"></i> Seller Support Email
                            </div>
                            <a href="mailto:{{ $project->admin->email }}" class="text-body-emphasis fw-bold text-decoration-none d-flex align-items-center gap-1">
                                <i class="bi bi-envelope me-1 text-success"></i>
                                {{ $project->admin->email }}
                            </a>
                            <div class="text-muted mt-1" style="font-size: 0.72rem;">
                                <i class="bi bi-info-circle me-1"></i>Unlocked after your purchase
                            </div>
                        </div>
                        @else
                        <div class="rounded-3 border border-dashed p-3 mb-3 text-center" style="border-style: dashed !important; background: var(--bs-body-bg);">
                            <i class="bi bi-lock-fill text-muted d-block mb-1 fs-5"></i>
                            <div class="text-muted small fw-semibold">Seller contact email</div>
                            <div class="text-muted" style="font-size: 0.72rem;">Unlocked after purchasing this project</div>
                        </div>
                        @endif

                        <a href="{{ route('seller.show', $project->admin->id) }}" class="btn btn-outline-primary w-100 fw-semibold btn-sm">
                            <i class="bi bi-grid-3x3-gap me-1"></i> View All Seller Projects
                        </a>
                    </div>
                </div>
                @endif

                {{-- Project Info Card --}}
                <div class="card border shadow-sm rounded-3 mb-4">
                    <div class="card-header bg-main border-bottom py-3">
                        <h5 class="h6 fw-bold mb-0"><i class="bi bi-info-circle me-2"></i>Project Information</h5>
                    </div>
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted"><i class="bi bi-folder me-2"></i>Category</span>
                            <span class="fw-semibold">{{ $project->category?->name }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted"><i class="bi bi-cpu me-2"></i>Technology</span>
                            <span class="fw-semibold">{{ $project->technology }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted"><i class="bi bi-file-earmark-zip me-2"></i>Includes</span>
                            <span class="fw-semibold">ZIP Source, Database SQL, Docs</span>
                        </li>
                        @if($project->demo_url)
                        <li class="list-group-item d-flex justify-content-between py-3">
                            <span class="text-muted"><i class="bi bi-globe me-2"></i>Live Demo</span>
                            <a href="{{ $project->demo_url }}" target="_blank" class="fw-semibold text-decoration-none">Open Live Demo <i class="bi bi-box-arrow-up-right ms-1"></i></a>
                        </li>
                        @endif
                    </ul>
                </div>

                <!-- Trust Card -->
                <div class="card border-0 bg-primary bg-opacity-10 text-primary p-4 rounded-3 border border-primary-subtle">
                    <h5 class="h6 fw-bold mb-2"><i class="bi bi-shield-lock-fill me-2"></i>Buyer Guarantee</h5>
                    <p class="small mb-0">Every project asset is scanned, tested for syntax correctness, and prepared for instant download.</p>
                </div>
            </div>
        </div>

        <!-- Related Projects -->
        @if($relatedProjects->count() > 0)
        <div class="mt-5 pt-4 border-top">
            <h3 class="h5 fw-bold mb-4">Related Projects You Might Like</h3>
            <div class="row g-4">
                @foreach($relatedProjects as $rel)
                <div class="col-md-4">
                    <div class="card h-100 border shadow-sm hover-lift rounded-3">
                        <img src="{{ $rel->thumbnail_url }}" class="card-img-top object-fit-cover" style="height: 150px;" alt="{{ $rel->title }}">
                        <div class="card-body p-3 d-flex flex-column">
                            <h4 class="h6 fw-bold text-truncate mb-2">
                                <a href="{{ route('projects.show', $rel->slug) }}" class="text-decoration-none text-body-emphasis">{{ $rel->title }}</a>
                            </h4>
                            <div class="mt-auto d-flex align-items-center justify-content-between pt-2 border-top">
                                <span class="fw-bold text-body-emphasis">${{ number_format($rel->effective_price, 2) }}</span>
                                <a href="{{ route('projects.show', $rel->slug) }}" class="btn btn-sm btn-outline-primary">View</a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
