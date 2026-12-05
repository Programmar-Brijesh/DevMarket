@extends('layouts.app')

@section('title', 'Verify Email | DevMarket')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100 py-5">
    <div class="card shadow-sm border-0 w-100" style="max-width: 500px;">
        <div class="card-body p-5 text-center">
            
            <i class="bi bi-envelope-check-fill text-primary display-1 mb-4"></i>
            
            <h2 class="fw-bold text-primary-dark mb-3">Verify Your Email</h2>
            
            <p class="text-secondary mb-4">
                We've sent a verification link to your email address. Please click the link to activate your account and gain access to the marketplace.
            </p>

            @if (session('status'))
                <div class="alert alert-success fw-medium small mb-4">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger fw-medium small mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <hr class="text-secondary opacity-25 my-4">

            <p class="small text-secondary mb-3">Didn't receive the email? Request a new one below.</p>

            <form method="POST" action="{{ route('verification.send') }}">
                @csrf
                <div class="mb-3 text-start">
                    <label for="email" class="form-label small fw-semibold">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control bg-light @error('email') is-invalid @enderror" 
                           value="{{ old('email', $email ?? '') }}" required placeholder="name@example.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary w-100 fw-bold">
                    Resend Verification Email
                </button>
            </form>
            
            <div class="mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none small fw-semibold text-secondary">
                    <i class="bi bi-arrow-left me-1"></i> Back to Login
                </a>
            </div>
            
        </div>
    </div>
</div>
@endsection