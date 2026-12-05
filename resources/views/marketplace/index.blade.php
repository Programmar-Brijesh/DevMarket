@extends('layouts.app')

@section('title', 'Marketplace - Browse Original Technical Projects')
@section('meta_description', 'Explore production-ready Laravel projects, Flutter apps, Python ML scripts, Java applications, and UI starter kits.')

@section('content')
<div class="bg-subtle py-4 border-bottom">
    <div class="container container-xl">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1 text-body-emphasis">Project Marketplace</h1>
                <p class="text-secondary small mb-0">Browse original source code, boilerplates, and final-year student project kits.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-primary bg-opacity-10 text-primary fs-6 px-3 py-2 border border-primary-subtle">
                    <i class="bi bi-box-seam me-1"></i> {{ $projects->total() }} Projects Available
                </span>
            </div>
        </div>
    </div>
</div>

<div class="py-5">
    <div class="container container-xl">
        <div class="row g-4">
            <!-- Left Filter Sidebar -->
            <div class="col-lg-3">
                <div class="card border shadow-sm rounded-3 sticky-top" style="top: 90px; z-index: 10;">
                    <div class="card-header bg-main border-bottom py-3 d-flex justify-content-between align-items-center">
                        <h5 class="card-title h6 fw-bold mb-0"><i class="bi bi-funnel me-2"></i>Filter Projects</h5>
                        <a href="{{ route('marketplace.index') }}" class="text-decoration-none small text-muted">Reset</a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('marketplace.index') }}" method="GET" id="filterForm">
                            <!-- Search -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Keyword Search</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-subtle"><i class="bi bi-search"></i></span>
                                    <input type="text" name="search" class="form-control" placeholder="Search title, tech..." value="{{ request('search') }}">
                                </div>
                            </div>

                            <!-- Category Filter -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Category</label>
                                <select name="category" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                            {{ $cat->name }} ({{ $cat->projects_count }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Technology Filter -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Technology</label>
                                <select name="tech" class="form-select" onchange="this.form.submit()">
                                    <option value="">All Technologies</option>
                                    @foreach($technologies as $tech)
                                        <option value="{{ $tech }}" {{ request('tech') == $tech ? 'selected' : '' }}>
                                            {{ $tech }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Sort Order -->
                            <div class="mb-4">
                                <label class="form-label small fw-semibold">Sort By</label>
                                <select name="sort" class="form-select" onchange="this.form.submit()">
                                    <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Newest Releases</option>
                                    <option value="featured" {{ request('sort') == 'featured' ? 'selected' : '' }}>Featured First</option>
                                    <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                                    <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary w-100 fw-semibold">
                                <i class="bi bi-filter me-1"></i> Apply Filters
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Projects Grid -->
            <div class="col-lg-9">
                @if($projects->count() > 0)
                    <div class="row g-4">
                        @foreach($projects as $project)
                            <div class="col-md-6 col-xl-4">
                                <div class="card h-100 border shadow-sm hover-lift rounded-3 overflow-hidden d-flex flex-column">
                                    <div class="position-relative">
                                        <img src="{{ $project->thumbnail_url }}" class="card-img-top object-fit-cover" style="height: 180px;" alt="{{ $project->title }}">
                                        @auth('web')
                                            <span class="position-absolute top-0 start-0 m-2">
                                                <button type="button" class="btn btn-sm btn-light rounded-circle shadow-sm btn-wishlist-toggle {{ auth('web')->user()->hasWishlisted($project->id) ? 'text-danger' : 'text-secondary' }}" data-wishlist-toggle="{{ route('wishlist.toggle', $project->id) }}" title="Save to Wishlist">
                                                    <i class="bi {{ auth('web')->user()->hasWishlisted($project->id) ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                                </button>
                                            </span>
                                        @endauth
                                        @if($project->featured)
                                            <span class="position-absolute top-0 end-0 m-2 badge bg-warning text-dark px-2 py-1 fw-bold shadow-sm">
                                                <i class="bi bi-star-fill me-1"></i> Featured
                                            </span>
                                        @endif
                                        <span class="position-absolute bottom-0 start-0 m-2 badge bg-dark bg-opacity-75 text-white px-2 py-1">
                                            {{ $project->category?->name ?? 'Project' }}
                                        </span>
                                    </div>
                                    <div class="card-body d-flex flex-column p-3">
                                        <div class="text-muted extra-small mb-1"><i class="bi bi-cpu me-1"></i> {{ $project->technology }}</div>
                                        <h2 class="card-title h6 fw-bold text-truncate-2 mb-2">
                                            <a href="{{ route('projects.show', $project->slug) }}" class="text-decoration-none text-body-emphasis hover-primary">
                                                {{ $project->title }}
                                            </a>
                                        </h2>
                                        <p class="text-body-secondary small text-truncate-3 mb-3 flex-grow-1">
                                            {{ Str::limit($project->short_description, 90) }}
                                        </p>

                                        <div class="pt-2 border-top d-flex align-items-center justify-content-between">
                                            <div>
                                                @if($project->is_discounted)
                                                    <span class="h5 fw-bold text-success mb-0">${{ number_format($project->discount_price, 2) }}</span>
                                                    <span class="small text-body-secondary text-decoration-line-through ms-1">${{ number_format($project->price, 2) }}</span>
                                                @else
                                                    <span class="h5 fw-bold text-body-emphasis mb-0">${{ number_format($project->price, 2) }}</span>
                                                @endif
                                            </div>
                                            <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-sm btn-outline-primary fw-semibold px-3">
                                                View <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination Links -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $projects->links() }}
                    </div>
                @else
                    <div class="card border p-5 text-center bg-subtle rounded-3">
                        <i class="bi bi-search text-secondary display-4 mb-3"></i>
                        <h3 class="h5 fw-bold">No Projects Found</h3>
                        <p class="text-secondary small mb-3">No matching projects match your selected filters or search terms.</p>
                        <div>
                            <a href="{{ route('marketplace.index') }}" class="btn btn-primary btn-sm">Clear Filters</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
