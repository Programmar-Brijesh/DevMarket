@extends('layouts.userapp')

@section('content')
<!-- Dashboard Layout Wrapper -->
<div class="dashboard-wrapper bg-body-tertiary min-vh-100">
    <div class="d-flex w-100">

        <!-- Inject Sidebar Component -->
        @include('partials.usersidebar')

        <!-- Main Content -->
        <main class="dashboard-main flex-grow-1 p-3 p-lg-5 overflow-x-hidden">

            <!-- Mobile Menu Toggle -->
            <button class="btn btn-outline-secondary d-lg-none mb-4 d-flex align-items-center shadow-sm bg-body" id="mobileMenuToggle">
                <i class="bi bi-list fs-5 me-2"></i> Navigation Menu
            </button>

            <!-- Welcome Header Card -->
            <div class="card border-0 shadow-sm rounded-4 bg-primary bg-opacity-10 mb-4 border-start border-4 border-primary">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="rounded-circle shadow-sm object-fit-cover border border-2 border-primary" width="64" height="64">
                            <div>
                                <h1 class="h4 mb-1 fw-bold text-body-emphasis d-flex align-items-center gap-2">
                                    Welcome back, {{ Auth::user()->name }}! 👋
                                    @if(Auth::user()->hasVerifiedEmail())
                                        <i class="bi bi-patch-check-fill text-primary fs-5" data-bs-toggle="tooltip" title="Verified Account"></i>
                                    @endif
                                </h1>
                                <p class="text-body-secondary mb-0 small">Access your purchased source code, order history, and developer tools.</p>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('marketplace.index') }}" class="btn btn-primary fw-bold shadow-sm px-4">
                                <i class="bi bi-shop me-2"></i> Explore Marketplace
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Overview Cards -->
            <div class="row g-4 mb-4">
                <div class="col-6 col-md-3">
                    <a href="{{ route('downloads') }}" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none hover-transform">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Downloads</span>
                                <div class="bg-success bg-opacity-10 text-success rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-cloud-arrow-down-fill fs-5"></i>
                                </div>
                            </div>
                            <h2 class="display-6 fw-bold mb-0 text-body-emphasis">{{ $totalPurchased }}</h2>
                            <span class="extra-small text-success fw-semibold"><i class="bi bi-check-circle me-1"></i> Ready to download</span>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="{{ route('user.orders.index') }}" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none hover-transform">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Total Orders</span>
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-receipt-cutoff fs-5"></i>
                                </div>
                            </div>
                            <h2 class="display-6 fw-bold mb-0 text-body-emphasis">{{ $totalOrders }}</h2>
                            <span class="extra-small text-primary fw-semibold"><i class="bi bi-arrow-right-short"></i> View history</span>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="{{ route('wishlist.index') }}" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none hover-transform">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Wishlist</span>
                                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-heart-fill fs-5"></i>
                                </div>
                            </div>
                            <h2 class="display-6 fw-bold mb-0 text-body-emphasis">{{ $totalWishlisted }}</h2>
                            <span class="extra-small text-danger fw-semibold"><i class="bi bi-heart me-1"></i> Saved projects</span>
                        </div>
                    </a>
                </div>

                <div class="col-6 col-md-3">
                    <a href="{{ route('settings') }}" class="card border-0 shadow-sm rounded-4 h-100 text-decoration-none hover-transform">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <span class="text-body-secondary small fw-medium">Settings</span>
                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-gear-fill fs-5"></i>
                                </div>
                            </div>
                            <h2 class="display-6 fw-bold mb-0 text-body-emphasis"><i class="bi bi-sliders"></i></h2>
                            <span class="extra-small text-body-secondary fw-semibold">Manage preferences</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- Main Dashboard Grid -->
            <div class="row g-4 mb-5">
                <!-- Recent Purchased Projects Section -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                        <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-box-seam text-primary me-2"></i>My Recent Purchased Projects</h3>
                            <a href="{{ route('downloads') }}" class="text-decoration-none small text-primary fw-semibold">View All Downloads <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="card-body p-4">
                            @forelse($recentPurchases as $item)
                                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3 pb-3 mb-3 border-bottom last-border-0">
                                    <div class="d-flex align-items-center gap-3">
                                        <img src="{{ $item->project->thumbnail_url }}" class="rounded border object-fit-cover" style="width: 70px; height: 50px;" alt="{{ $item->project->title }}">
                                        <div>
                                            <h4 class="h6 fw-bold mb-1">
                                                <a href="{{ route('projects.show', $item->project->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                                    {{ $item->project->title }}
                                                </a>
                                            </h4>
                                            <div class="extra-small text-body-secondary">
                                                <span class="badge bg-subtle text-primary border me-1">{{ $item->project->category?->name }}</span>
                                                Purchased {{ $item->created_at->format('M d, Y') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ route('download.file', $item->id) }}" class="btn btn-sm btn-success fw-bold px-3">
                                            <i class="bi bi-download me-1"></i> Download ZIP
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox text-muted display-4 d-block mb-3"></i>
                                    <h4 class="h6 fw-bold text-body-emphasis mb-1">No Projects Purchased Yet</h4>
                                    <p class="text-body-secondary small mb-3">Browse our collection of Laravel boilerplates, Flutter mobile apps, and starter kits.</p>
                                    <a href="{{ route('marketplace.index') }}" class="btn btn-primary btn-sm fw-bold">Explore Marketplace</a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Marketplace Categories Grid -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-folder2-open text-primary me-2"></i>Explore Categories</h3>
                            <a href="{{ route('marketplace.index') }}" class="text-decoration-none small text-primary fw-semibold">View Catalog <i class="bi bi-arrow-right"></i></a>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                @foreach($categories as $cat)
                                    <div class="col-sm-6">
                                        <a href="{{ route('marketplace.index', ['category' => $cat->slug]) }}" class="card border text-decoration-none p-3 hover-transform rounded-3 bg-subtle">
                                            <div class="d-flex align-items-center justify-content-between">
                                                <div class="d-flex align-items-center gap-3">
                                                    <i class="bi {{ $cat->icon ?? 'bi-folder' }} fs-4 text-primary"></i>
                                                    <div>
                                                        <div class="fw-bold text-body-emphasis mb-0">{{ $cat->name }}</div>
                                                        <div class="extra-small text-body-secondary">{{ $cat->projects_count }} Available</div>
                                                    </div>
                                                </div>
                                                <i class="bi bi-chevron-right text-muted"></i>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Sidebar Column -->
                <div class="col-lg-4">
                    <!-- Quick Navigation Links -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i>Quick Shortcuts</h3>
                        </div>
                        <div class="card-body p-3">
                            <div class="list-group list-group-flush border-0">
                                <a href="{{ route('marketplace.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded p-2"><i class="bi bi-shop"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">Project Marketplace</div>
                                        <div class="extra-small text-body-secondary">Find original source code</div>
                                    </div>
                                </a>
                                <a href="{{ route('wishlist.index') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-danger bg-opacity-10 text-danger rounded p-2"><i class="bi bi-heart"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">My Wishlist</div>
                                        <div class="extra-small text-body-secondary">Saved projects</div>
                                    </div>
                                </a>
                                <a href="{{ route('support') }}" class="list-group-item list-group-item-action border-0 rounded-3 d-flex align-items-center gap-3 py-3">
                                    <div class="bg-info bg-opacity-10 text-info rounded p-2"><i class="bi bi-life-preserver"></i></div>
                                    <div>
                                        <div class="fw-bold text-body-emphasis">Help & Support</div>
                                        <div class="extra-small text-body-secondary">Get installation assistance</div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recommended Marketplace Picks -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-transparent border-bottom p-4">
                            <h3 class="h6 fw-bold text-body-emphasis mb-0"><i class="bi bi-star text-warning me-2"></i>Top Featured Projects</h3>
                        </div>
                        <div class="card-body p-3">
                            @foreach($featuredProjects as $feat)
                                <div class="d-flex align-items-center gap-3 py-2 border-bottom last-border-0">
                                    <img src="{{ $feat->thumbnail_url }}" class="rounded border object-fit-cover" style="width: 55px; height: 42px;" alt="{{ $feat->title }}">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <h4 class="small fw-bold mb-0 text-truncate">
                                            <a href="{{ route('projects.show', $feat->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                                {{ $feat->title }}
                                            </a>
                                        </h4>
                                        <div class="extra-small text-success fw-bold">${{ number_format($feat->effective_price, 2) }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<style>
    .hover-transform {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-transform:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08) !important;
    }
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection