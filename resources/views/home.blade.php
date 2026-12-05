@extends('layouts.app')

@section('title', 'Premium Developer Assets & Source Code')
@section('meta_description', 'Accelerate your development with production-ready Laravel projects, Flutter apps, APIs, and UI templates.')

@push('styles')
    <link href="{{ asset('css/home.css') }}" rel="stylesheet">
@endpush

@section('content')

<!-- 1. Hero Section -->
<section class="hero-section position-relative py-5 bg-subtle">
    <div class="container container-xl position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 hero-content fade-up">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill bg-primary bg-opacity-10 text-primary fw-semibold small mb-4 border border-primary-subtle">
                    <span class="spinner-grow spinner-grow-sm text-primary" role="status"></span>
                    Verified Source Code Marketplace
                </div>
                <h1 class="display-4 fw-bold mb-4 text-body-emphasis">
                    Ship products faster with <span class="text-primary">premium source code</span>.
                </h1>
                <p class="lead text-secondary mb-5 pe-lg-4">
                    The ultimate marketplace for developers. Buy production-ready Laravel scripts, Flutter apps, Java APIs, and UI templates to launch your next startup in days, not months.
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3">
                    <a href="{{ route('marketplace.index') }}" class="btn btn-primary btn-lg fw-bold px-4 shadow-sm">
                        Browse All Assets <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                    <a href="#featured-projects" class="btn btn-outline-secondary btn-lg fw-bold px-4 bg-main">
                        View Featured Projects
                    </a>
                </div>
                
                <!-- Trust Badges -->
                <div class="d-flex align-items-center gap-4 mt-5 pt-3 border-top">
                    <div class="small text-secondary fw-semibold">Trusted by developers at:</div>
                    <div class="d-flex gap-3 opacity-50 fs-4">
                        <i class="bi bi-microsoft" title="Microsoft"></i>
                        <i class="bi bi-github" title="GitHub"></i>
                        <i class="bi bi-stripe" title="Stripe"></i>
                        <i class="bi bi-amazon" title="Amazon"></i>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6 d-none d-lg-block fade-up delay-1">
                <!-- Abstract Hero Graphic / UI Mockup -->
                <div class="position-relative hero-illustration rounded-4 shadow-lg bg-main border p-3">
                    <div class="d-flex gap-2 mb-3 px-2 border-bottom pb-3">
                        <div class="circle bg-danger rounded-circle" style="width:12px; height:12px;"></div>
                        <div class="circle bg-warning rounded-circle" style="width:12px; height:12px;"></div>
                        <div class="circle bg-success rounded-circle" style="width:12px; height:12px;"></div>
                    </div>
                    <div class="row g-3">
                        @if($heroProject)
                            <div class="col-12">
                                <div class="bg-subtle rounded-3 p-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold fs-6">{{ $heroProject->title }}</div>
                                        <div class="text-secondary small">{{ $heroProject->technology }}</div>
                                    </div>
                                    <span class="badge bg-success text-white px-3 py-2 fs-6">${{ number_format($heroProject->price, 2) }}</span>
                                </div>
                            </div>
                        @endif
                        <div class="col-12">
                            <div class="bg-subtle rounded-3 p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold fs-6">Instant Source Code Access</div>
                                    <div class="text-secondary small">Laravel & Flutter Production Packages</div>
                                </div>
                                <span class="badge bg-primary text-white px-2 py-1">Verified</span>
                            </div>
                        </div>
                    </div>
                    <div class="position-absolute bottom-0 end-0 translate-middle-y me-n4 shadow bg-main rounded-4 p-3 border text-center z-2 bounce-anim">
                        <i class="bi bi-shield-check text-success fs-1"></i>
                        <div class="fw-bold mt-2">Verified Code</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Trusted Statistics -->
<section class="stats-section py-5 border-bottom bg-main">
    <div class="container container-xl">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3 fade-up">
                <div class="fs-2 fw-bold text-primary counter" data-target="{{ max($totalProjectsCount, 12) }}">{{ $totalProjectsCount }}</div>
                <div class="text-secondary fw-medium">Projects Available</div>
            </div>
            <div class="col-6 col-md-3 fade-up delay-1">
                <div class="fs-2 fw-bold text-primary counter" data-target="{{ max($totalCustomersCount, 50) }}">{{ $totalCustomersCount }}</div>
                <div class="text-secondary fw-medium">Happy Customers</div>
            </div>
            <div class="col-6 col-md-3 fade-up delay-2">
                <div class="fs-2 fw-bold text-primary">{{ max($totalDownloadsCount, 24) }}+</div>
                <div class="text-secondary fw-medium">ZIP Downloads</div>
            </div>
            <div class="col-6 col-md-3 fade-up delay-3">
                <div class="fs-2 fw-bold text-primary counter" data-target="{{ max($totalTechStacksCount, 4) }}">{{ $totalTechStacksCount }}</div>
                <div class="text-secondary fw-medium">Tech Categories</div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Browse Categories -->
<section class="categories-section py-5 bg-subtle">
    <div class="container container-xl">
        <div class="d-flex justify-content-between align-items-end mb-4 fade-up">
            <div>
                <h2 class="fw-bold mb-1">Browse by Category</h2>
                <p class="text-secondary mb-0">Find exactly what you need to build your next project.</p>
            </div>
            <a href="{{ route('marketplace.index') }}" class="btn btn-link text-decoration-none d-none d-md-inline-block fw-semibold">View All <i class="bi bi-arrow-right"></i></a>
        </div>
        
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-3 fade-up delay-1">
            @foreach($categories as $category)
            <div class="col">
                <a href="{{ route('marketplace.index', ['category' => $category->id]) }}" class="card category-card h-100 border-0 shadow-sm text-decoration-none text-center p-3 transition-all">
                    <div class="card-body p-0">
                        <i class="bi {{ $category->icon ?? 'bi-folder' }} fs-2 text-primary mb-2"></i>
                        <h6 class="card-title text-body-emphasis fw-bold mb-1">{{ $category->name }}</h6>
                        <small class="text-secondary">{{ $category->projects_count }} Assets</small>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- 4. Featured Projects -->
<section id="featured-projects" class="featured-section py-5 bg-main">
    <div class="container container-xl">
        <div class="text-center mb-5 fade-up">
            <h2 class="fw-bold">Featured Production-Ready Projects</h2>
            <p class="text-secondary max-w-700 mx-auto">Hand-picked premium source code designed to save you hundreds of hours of development time.</p>
        </div>
        
        <div class="row g-4 mb-4">
            @forelse($featuredProjects as $project)
                <div class="col-12 col-md-6 col-lg-4 fade-up">
                    <div class="card project-card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
                        @if($project->sale_price)
                            <div class="position-absolute top-0 end-0 m-3 z-1">
                                <span class="badge bg-danger px-2 py-1 rounded-3">SALE</span>
                            </div>
                        @endif
                        <a href="{{ route('projects.show', $project->slug) }}" class="text-decoration-none">
                            <div class="card-img-top bg-subtle aspect-ratio-16-9 d-flex align-items-center justify-content-center border-bottom position-relative" style="min-height: 200px; overflow: hidden;">
                                <img src="{{ $project->thumbnail_url }}" class="w-100 h-100 object-fit-cover" alt="{{ $project->title }}">
                                <div class="project-overlay d-flex align-items-center justify-content-center gap-2">
                                    <span class="btn btn-light rounded-pill fw-bold shadow-sm"><i class="bi bi-eye me-1"></i> View Details</span>
                                </div>
                            </div>
                        </a>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">{{ $project->category?->name ?? 'General' }}</span>
                                <div class="text-warning small fw-bold">
                                    <i class="bi bi-star-fill"></i> 4.9 (45)
                                </div>
                            </div>
                            <h5 class="card-title fw-bold mb-2">
                                <a href="{{ route('projects.show', $project->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                    {{ $project->title }}
                                </a>
                            </h5>
                            <p class="card-text text-secondary small flex-grow-1">{{ Str::limit($project->short_description, 90) }}</p>
                            
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                                <div>
                                    <span class="fs-5 fw-bold text-body-emphasis">${{ number_format($project->effective_price, 2) }}</span>
                                    @if($project->sale_price)
                                        <del class="text-secondary small ms-1">${{ number_format($project->price, 2) }}</del>
                                    @endif
                                </div>
                                <div class="d-flex gap-2">
                                    @auth('web')
                                        <button type="button" class="btn btn-icon border rounded-circle btn-wishlist-toggle {{ auth('web')->user()->hasWishlisted($project->id) ? 'text-danger' : 'text-secondary' }}" data-wishlist-toggle="{{ route('wishlist.toggle', $project->id) }}" title="Save to Wishlist">
                                            <i class="bi {{ auth('web')->user()->hasWishlisted($project->id) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                        </button>
                                    @endauth
                                    <a href="{{ route('checkout.show', $project->slug) }}" class="btn btn-primary rounded-circle btn-icon shadow-sm" title="Get Project"><i class="bi bi-download"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5 text-secondary">
                    <i class="bi bi-box-seam display-4 d-block mb-3 text-muted"></i>
                    No published projects available at the moment.
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-2 fade-up">
            <a href="{{ route('marketplace.index') }}" class="btn btn-outline-primary fw-bold px-4 rounded-pill">Explore Marketplace</a>
        </div>
    </div>
</section>

<!-- 5 & 6. Why Choose Us / Marketplace Features -->
<section class="features-section py-5 bg-subtle">
    <div class="container container-xl">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5 fade-up">
                <h2 class="fw-bold mb-4">Why buy from DevMarket instead of starting from scratch?</h2>
                <p class="text-secondary mb-4">We maintain strict quality control. Every project uploaded to our marketplace undergoes a rigorous code review process to ensure it is secure, performant, and production-ready.</p>
                
                <ul class="list-unstyled d-flex flex-column gap-3 mb-4">
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="fw-semibold text-body-emphasis">100% Original Source Code</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="fw-semibold text-body-emphasis">Lifetime Access & Free Updates</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="fw-semibold text-body-emphasis">Comprehensive Documentation</span>
                    </li>
                    <li class="d-flex align-items-center gap-3">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="fw-semibold text-body-emphasis">Premium Developer Support</span>
                    </li>
                </ul>
            </div>
            
            <div class="col-lg-7">
                <div class="row g-4">
                    <!-- Feature Cards -->
                    <div class="col-sm-6 fade-up delay-1">
                        <div class="card border-0 shadow-sm h-100 rounded-4 p-3 bg-main">
                            <div class="card-body">
                                <div class="icon-box bg-primary-subtle text-primary rounded-3 d-inline-flex align-items-center justify-content-center p-3 mb-3">
                                    <i class="bi bi-cloud-arrow-down fs-4"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Instant Download</h6>
                                <p class="text-secondary small mb-0">Get immediate access to your files immediately after secure checkout.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 fade-up delay-2">
                        <div class="card border-0 shadow-sm h-100 rounded-4 p-3 bg-main">
                            <div class="card-body">
                                <div class="icon-box bg-success bg-opacity-10 text-success rounded-3 d-inline-flex align-items-center justify-content-center p-3 mb-3">
                                    <i class="bi bi-shield-lock fs-4"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Secure Payment</h6>
                                <p class="text-secondary small mb-0">Enterprise-grade encryption and secure processing via Stripe & PayPal.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 fade-up delay-3">
                        <div class="card border-0 shadow-sm h-100 rounded-4 p-3 bg-main">
                            <div class="card-body">
                                <div class="icon-box bg-warning bg-opacity-10 text-warning rounded-3 d-inline-flex align-items-center justify-content-center p-3 mb-3">
                                    <i class="bi bi-journal-code fs-4"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Easy Installation</h6>
                                <p class="text-secondary small mb-0">Step-by-step installation guides and video tutorials for beginners.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 fade-up delay-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4 p-3 bg-main">
                            <div class="card-body">
                                <div class="icon-box bg-info bg-opacity-10 text-info rounded-3 d-inline-flex align-items-center justify-content-center p-3 mb-3">
                                    <i class="bi bi-award fs-4"></i>
                                </div>
                                <h6 class="fw-bold mb-2">Professional Quality</h6>
                                <p class="text-secondary small mb-0">Coded using best practices, PSR standards, and responsive methodologies.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 8. Student Benefits Section -->
<section class="student-section bg-primary text-white position-relative">
    <div class="container container-xl position-relative z-1">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7 fade-up">
                <h2 class="fw-bold mb-3 text-white student-title">Final Year Projects &amp; Student Bundles</h2>
                <p class="student-lead lead mb-4">Struggling with your university assignment? We provide complete, well-documented projects tailored for students at highly affordable pricing.</p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-check-circle text-info flex-shrink-0"></i><span>Affordable Pricing</span></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-check-circle text-info flex-shrink-0"></i><span>Assignment Ready</span></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-check-circle text-info flex-shrink-0"></i><span>Database Schemas</span></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-center gap-2"><i class="bi bi-check-circle text-info flex-shrink-0"></i><span>PPT Presentations</span></div>
                    </div>
                </div>
                <a href="{{ route('marketplace.index') }}" class="btn btn-light btn-lg fw-bold text-primary px-4">View Student Offers</a>
            </div>
            <div class="col-lg-5 fade-up delay-1 text-center">
                <div class="student-illustration mx-auto">
                    <i class="bi bi-mortarboard-fill student-illustration-icon" aria-hidden="true"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 9. Technologies Section -->
<section id="technologies" class="technologies-section py-5 bg-main border-bottom">
    <div class="container container-xl text-center">
        <p class="text-secondary fw-semibold small text-uppercase letter-spacing-1 mb-4 fade-up">Powered by Industry Leading Tech Stacks</p>
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 gap-md-5 opacity-75 tech-logos fade-up delay-1">
            <h4 class="fw-bold m-0"><i class="bi bi-filetype-tsx text-primary"></i> React</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-code-square text-danger"></i> Laravel</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-filetype-php text-indigo"></i> PHP</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-phone text-info"></i> Flutter</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-cup-hot text-warning"></i> Java</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-database text-secondary"></i> MySQL</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-bootstrap text-purple"></i> Bootstrap</h4>
            <h4 class="fw-bold m-0"><i class="bi bi-filetype-py text-primary"></i> Python</h4>
        </div>
    </div>
</section>

<!-- 10. FAQ Section -->
<section class="faq-section py-5 bg-main">
    <div class="container container-xl">
        <div class="row justify-content-center">
            <div class="col-lg-8 fade-up">
                <div class="text-center mb-5">
                    <h2 class="fw-bold">Frequently Asked Questions</h2>
                    <p class="text-secondary">Everything you need to know about our marketplace and licenses.</p>
                </div>
                
                <div class="accordion accordion-flush" id="faqAccordion">
                    <div class="accordion-item border-0 bg-transparent mb-3 shadow-sm rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold bg-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Do I get the complete source code?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body bg-subtle text-secondary pt-0 border-0">
                                Yes. Once your payment is processed, you will instantly receive a zip file containing the full, unencrypted, original source code, along with database schemas and documentation.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item border-0 bg-transparent mb-3 shadow-sm rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold bg-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Is it a one-time payment or subscription?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body bg-subtle text-secondary pt-0 border-0">
                                All individual projects and templates are a strict one-time payment. You get lifetime access to the version you bought, plus free minor bug fix updates for 6 months.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border-0 bg-transparent mb-3 shadow-sm rounded-3 overflow-hidden">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold bg-subtle" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Do you provide technical support?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body bg-subtle text-secondary pt-0 border-0">
                                Yes, every purchase comes with 6 months of premium technical support from the author. Support covers bug fixes and installation help, but does not cover custom feature development.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 11. CTA Banner -->
<section class="cta-banner-section py-5 bg-subtle">
    <div class="container container-xl fade-up">
        <div class="bg-primary text-white rounded-4 p-4 p-md-5 text-center shadow-lg position-relative overflow-hidden">
            <div class="position-relative z-1">
                <h2 class="display-6 fw-bold mb-3">Ready to build your next project?</h2>
                <p class="lead mb-4 text-white-50 max-w-700 mx-auto">Join thousands of developers launching successful startups with our premium code base.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="#featured-projects" class="btn btn-light btn-lg fw-bold text-primary px-5 rounded-pill shadow-sm">Browse Marketplace</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
    <script src="{{ asset('js/home.js') }}"></script>
@endpush