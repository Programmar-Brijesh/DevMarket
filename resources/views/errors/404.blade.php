@extends('layouts.app')

@section('title', '404 - Page Not Found')

@section('content')
<div class="py-5 bg-subtle min-vh-75 d-flex align-items-center">
    <div class="container container-xl text-center py-5">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="display-1 fw-extrabold text-primary mb-3" style="font-size: 6rem; letter-spacing: -2px;">
                    4<i class="bi bi-exclamation-circle text-warning mx-1"></i>4
                </div>
                <h1 class="h3 fw-bold text-body-emphasis mb-3">Oops! Page Not Found</h1>
                <p class="text-body-secondary lead fs-6 mb-4">
                    The project resource, page, or link you are looking for does not exist, has been moved, or is temporarily unavailable.
                </p>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-primary btn-lg fw-bold px-4 shadow-sm">
                        <i class="bi bi-house-door-fill me-2"></i> Return to Homepage
                    </a>
                    <a href="{{ route('marketplace.index') }}" class="btn btn-outline-secondary btn-lg fw-semibold px-4">
                        <i class="bi bi-grid-3x3-gap-fill me-2"></i> Browse Marketplace
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
