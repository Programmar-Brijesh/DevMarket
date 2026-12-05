@extends('layouts.superadminapp')

@section('title', 'System & Operations Control')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">System & Operations Control Center</h1>
            <p class="text-secondary small mb-0">Root system diagnostics, application cache clearing, and operational parameters.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Cache & Maintenance Controls -->
        <div class="col-lg-6">
            <div class="card border-secondary mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-4">
                    <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-lightning-charge text-warning me-2"></i>Cache & Performance Maintenance</h5>
                </div>
                <div class="card-body p-4">
                    <p class="text-secondary small mb-4">Flush application view cache, route cache, and system memory to apply updates instantly.</p>
                    <form action="{{ route('superadmin.system.clear-cache') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning fw-bold px-4 py-2">
                            <i class="bi bi-trash3-fill me-2"></i> Flush & Clear Application Cache
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Environment & System Diagnostics -->
        <div class="col-lg-6">
            <div class="card border-secondary mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-4">
                    <h5 class="h6 fw-bold text-white mb-0"><i class="bi bi-info-square text-info me-2"></i>Environment Diagnostics</h5>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary">
                        <span class="small fw-semibold text-secondary">PHP Version</span>
                        <span class="badge bg-dark text-info border border-secondary">{{ $systemInfo['php_version'] }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary">
                        <span class="small fw-semibold text-secondary">Laravel Version</span>
                        <span class="badge bg-dark text-primary border border-secondary">{{ $systemInfo['laravel_version'] }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-3 border-bottom border-secondary">
                        <span class="small fw-semibold text-secondary">Server OS</span>
                        <span class="badge bg-dark text-success border border-secondary">{{ $systemInfo['server_os'] }}</span>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="small fw-semibold text-secondary">Database Driver</span>
                        <span class="badge bg-dark text-warning border border-secondary">{{ $systemInfo['database_driver'] }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
