@extends('layouts.app')

@section('title', $seller->name . ' – Seller Profile')
@section('meta_description', 'Browse all digital projects uploaded by ' . $seller->name . ' on the marketplace.')

@section('content')

{{-- Seller Hero Banner --}}
<section class="py-5 border-bottom" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 60%, rgba(99,102,241,0.08) 100%);">
    <div class="container container-xl">
        <div class="row align-items-center g-4">
            <div class="col-auto">
                <div class="position-relative d-inline-block">
                    @if($seller->avatar_url)
                        <img src="{{ $seller->avatar_url }}" alt="{{ $seller->name }}"
                             class="rounded-circle object-fit-cover shadow border border-3 border-primary"
                             style="width: 100px; height: 100px;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded-circle text-white fw-bold shadow"
                             style="width: 100px; height: 100px; background: linear-gradient(135deg, #6366f1, #8b5cf6); font-size: 2.5rem;">
                            {{ $seller->avatar_initial }}
                        </div>
                    @endif
                    <span class="position-absolute bottom-0 end-0 d-flex align-items-center justify-content-center rounded-circle bg-success border border-2 border-dark"
                          style="width:26px;height:26px;" title="Verified Seller">
                        <i class="bi bi-check-lg text-white" style="font-size:0.65rem;"></i>
                    </span>
                </div>
            </div>

            <div class="col">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h1 class="h3 fw-bold text-white mb-0">{{ $seller->name }}</h1>
                    <span class="badge bg-primary bg-opacity-20 text-primary border border-primary border-opacity-25 px-3 py-1 fw-semibold">
                        <i class="bi bi-patch-check-fill me-1"></i> Verified Seller
                    </span>
                    @if($seller->headline)
                    <span class="badge bg-info bg-opacity-20 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                        {{ $seller->headline }}
                    </span>
                    @endif
                </div>
                <p class="text-secondary mb-2">
                    <i class="bi bi-at text-muted me-1"></i>{{ $seller->username }}
                    &nbsp;&bull;&nbsp;
                    <i class="bi bi-calendar3 text-muted me-1"></i> Member since {{ $seller->created_at->format('M Y') }}
                    @if($seller->location)
                        &nbsp;&bull;&nbsp;
                        <i class="bi bi-geo-alt-fill text-danger me-1"></i> {{ $seller->location }}
                    @endif
                    @if($seller->phone)
                        &nbsp;&bull;&nbsp;
                        <i class="bi bi-telephone-fill text-success me-1"></i> {{ $seller->phone }}
                    @endif
                </p>

                @if($seller->bio)
                <p class="text-white-50 mb-3 small" style="max-width: 520px;">{{ $seller->bio }}</p>
                @endif

                {{-- Social Links --}}
                <div class="d-flex flex-wrap gap-2 mb-3">
                    @if($seller->website)
                    <a href="{{ $seller->website }}" target="_blank" class="btn btn-sm btn-outline-light fw-semibold px-3">
                        <i class="bi bi-globe2 me-1"></i> Website
                    </a>
                    @endif
                    @if($seller->github)
                    <a href="https://github.com/{{ $seller->github }}" target="_blank" class="btn btn-sm btn-outline-light fw-semibold px-3">
                        <i class="bi bi-github me-1"></i> GitHub
                    </a>
                    @endif
                    @if($seller->twitter)
                    <a href="https://twitter.com/{{ $seller->twitter }}" target="_blank" class="btn btn-sm btn-outline-info fw-semibold px-3">
                        <i class="bi bi-twitter-x me-1"></i> Twitter
                    </a>
                    @endif
                    @if($seller->linkedin)
                    <a href="https://linkedin.com/in/{{ $seller->linkedin }}" target="_blank" class="btn btn-sm btn-outline-primary fw-semibold px-3">
                        <i class="bi bi-linkedin me-1"></i> LinkedIn
                    </a>
                    @endif
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <div class="px-3 py-2 rounded-3 border border-white border-opacity-10 text-white" style="background: rgba(255,255,255,0.06); backdrop-filter: blur(8px);">
                        <span class="fw-bold">{{ $projects->total() }}</span>
                        <span class="text-secondary ms-1 small">Projects</span>
                    </div>
                    <div class="px-3 py-2 rounded-3 border border-white border-opacity-10 text-white" style="background: rgba(255,255,255,0.06); backdrop-filter: blur(8px);">
                        <span class="fw-bold">{{ $seller->projects()->whereHas('orderItems')->count() }}</span>
                        <span class="text-secondary ms-1 small">Sold</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-auto mt-3 mt-lg-0">
                <a href="mailto:{{ $seller->email }}" class="btn btn-outline-light btn-lg fw-semibold px-4">
                    <i class="bi bi-envelope me-2"></i> Contact Seller
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Projects Grid --}}
<section class="py-5">
    <div class="container container-xl">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="h4 fw-bold mb-1">Projects by {{ $seller->name }}</h2>
                <p class="text-body-secondary small mb-0">{{ $projects->total() }} approved digital assets available</p>
            </div>
            <a href="{{ route('marketplace.index') }}" class="btn btn-outline-secondary btn-sm fw-semibold">
                <i class="bi bi-grid-3x3-gap me-1"></i> Browse All
            </a>
        </div>

        @if($projects->count() > 0)
            <div class="row g-4">
                @foreach($projects as $project)
                <div class="col-sm-6 col-xl-4">
                    <div class="card h-100 border shadow-sm hover-lift rounded-4 overflow-hidden">
                        <div class="position-relative overflow-hidden" style="height: 190px;">
                            <img src="{{ $project->thumbnail_url }}"
                                 class="card-img-top w-100 h-100 object-fit-cover"
                                 alt="{{ $project->title }}"
                                 style="transition: transform 0.35s ease;">
                            <div class="position-absolute top-0 end-0 p-2">
                                <span class="badge bg-dark bg-opacity-75 text-white border border-white border-opacity-20 small">
                                    {{ $project->project_type }}
                                </span>
                            </div>
                            @if($project->is_discounted)
                            <div class="position-absolute top-0 start-0 p-2">
                                <span class="badge bg-danger fw-bold small">SALE</span>
                            </div>
                            @endif
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle small fw-semibold">
                                    {{ $project->category?->name }}
                                </span>
                            </div>
                            <h3 class="h6 fw-bold text-body-emphasis mb-1 text-truncate">{{ $project->title }}</h3>
                            <p class="text-body-secondary small mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $project->short_description }}
                            </p>
                            <div class="d-flex align-items-center gap-1 mb-3 text-body-secondary small">
                                <i class="bi bi-cpu text-primary"></i>
                                <span>{{ $project->technology }}</span>
                            </div>
                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between gap-2">
                                <div>
                                    @if($project->is_discounted)
                                        <span class="fw-bold text-success fs-5">${{ number_format($project->effective_price, 2) }}</span>
                                        <span class="text-body-secondary text-decoration-line-through small ms-1">${{ number_format($project->price, 2) }}</span>
                                    @else
                                        <span class="fw-bold text-body-emphasis fs-5">${{ number_format($project->price, 2) }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-primary btn-sm fw-semibold px-3">
                                    View <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if($projects->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $projects->links() }}
            </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="bi bi-folder2-open display-3 text-muted opacity-50"></i>
                <h3 class="h5 fw-bold mt-3 mb-2">No Projects Yet</h3>
                <p class="text-body-secondary">This seller has not published any projects yet.</p>
                <a href="{{ route('marketplace.index') }}" class="btn btn-primary fw-semibold px-4 mt-2">Browse Marketplace</a>
            </div>
        @endif
    </div>
</section>

@endsection
