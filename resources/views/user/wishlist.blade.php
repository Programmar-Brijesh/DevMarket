@extends('layouts.userapp')

@section('content')
<div class="container-fluid py-4 downloads-page-container">
    <div class="row g-4">
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Wishlist Content -->
        <div class="col-lg-9 col-xl-10">
            <!-- Page Header -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-danger bg-opacity-10 text-danger rounded-circle d-flex align-items-center justify-content-center shadow-sm">
                        <i class="bi bi-heart-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold">My Wishlist</h2>
                        <p class="text-body-secondary mb-0 small">Saved projects you want to review or purchase later.</p>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($wishlists->count() > 0)
                <div class="row g-4">
                    @foreach($wishlists as $wish)
                        @php $project = $wish->project; @endphp
                        <div class="col-md-6 col-xl-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                                <div class="position-relative">
                                    <img src="{{ $project->thumbnail_url }}" class="card-img-top object-fit-cover" style="height: 160px;" alt="{{ $project->title }}">
                                    <span class="position-absolute top-0 end-0 m-2">
                                        <button type="button" class="btn btn-sm btn-light rounded-circle shadow-sm btn-wishlist-toggle text-danger" data-wishlist-toggle="{{ route('wishlist.toggle', $project->id) }}" title="Remove from Wishlist">
                                            <i class="bi bi-heart-fill"></i>
                                        </button>
                                    </span>
                                </div>
                                <div class="card-body p-4 d-flex flex-column">
                                    <div class="badge bg-subtle text-primary border me-auto mb-2">{{ $project->category?->name }}</div>
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="{{ route('projects.show', $project->slug) }}" class="text-body-emphasis text-decoration-none hover-primary">
                                            {{ $project->title }}
                                        </a>
                                    </h3>
                                    <p class="text-secondary small text-truncate-2 mb-3">{{ $project->short_description }}</p>

                                    <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                        <div class="fw-bold text-body-emphasis">${{ number_format($project->effective_price, 2) }}</div>
                                        <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-primary btn-sm fw-bold px-3">
                                            View Details <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="d-flex justify-content-center mt-4">
                    {{ $wishlists->links() }}
                </div>
            @else
                <div class="card border-0 shadow-sm rounded-4 p-5 text-center bg-body-tertiary">
                    <i class="bi bi-heart text-muted display-4 mb-3"></i>
                    <h3 class="h5 fw-bold">Your Wishlist is Empty</h3>
                    <p class="text-body-secondary small mb-4">Browse our marketplace and click the heart icon to save your favorite projects.</p>
                    <div>
                        <a href="{{ route('marketplace.index') }}" class="btn btn-primary fw-semibold px-4">
                            <i class="bi bi-shop me-2"></i> Explore Projects
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
