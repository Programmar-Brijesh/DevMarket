@extends('layouts.superadminapp')

@section('title', 'Platform System Settings & Site Branding')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Platform System Settings</h1>
            <p class="text-secondary small mb-0">Configure site branding, logos, platform name, currency, commission rates, and marketplace maintenance mode.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 border-0 bg-success bg-opacity-10 text-success" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4 border-0 bg-danger bg-opacity-10 text-danger" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> <strong>Validation Errors:</strong>
            <ul class="mb-0 mt-1 small">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-secondary rounded-4 p-4 shadow-sm">
                <form action="{{ route('superadmin.settings.platform.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- =============================================
                         SECTION 1: SITE BRANDING
                         ============================================= -->
                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4 d-flex align-items-center gap-2">
                        <i class="bi bi-palette-fill text-warning fs-5"></i>
                        <span>Site Branding & Identity</span>
                    </h5>

                    <!-- General Branding: Site Name & Browser Title -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Platform Site Name <span class="text-danger">*</span></label>
                            <input type="text" name="site_name" class="form-control bg-dark text-white border-secondary @error('site_name') is-invalid @enderror" value="{{ old('site_name', $settings['site_name']) }}" placeholder="e.g. DevMarket" required>
                            <div class="form-text extra-small text-secondary">Central platform name used across all headers, footers, and emails.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Browser / Meta Title</label>
                            <input type="text" name="site_title" class="form-control bg-dark text-white border-secondary @error('site_title') is-invalid @enderror" value="{{ old('site_title', $settings['site_title']) }}" placeholder="e.g. DevMarket | Premium Digital Assets">
                            <div class="form-text extra-small text-secondary">Custom title tag displayed in browser tabs and search engines.</div>
                        </div>
                    </div>

                    <!-- Brand Assets: Logo, Dark Logo, Favicon, Login Logo -->
                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold text-uppercase mb-3">Brand Logos & Graphics</label>
                        
                        <div class="row g-3">
                            <!-- 1. Main Site Logo -->
                            <div class="col-md-6">
                                <div class="p-3 bg-dark bg-opacity-50 border border-secondary rounded-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small text-white">Main Site Logo</span>
                                            @if($settings['site_logo'])
                                                <span class="badge bg-success-subtle text-success border border-success-subtle extra-small">Custom Active</span>
                                            @else
                                                <span class="badge bg-secondary extra-small">Default Active</span>
                                            @endif
                                        </div>

                                        <!-- Preview Box -->
                                        <div class="p-2 mb-3 bg-body border border-secondary rounded-3 text-center d-flex align-items-center justify-content-center" style="min-height: 80px; max-height: 90px; overflow: hidden;">
                                            <img src="{{ $settings['site_logo_url'] }}" alt="Main Logo Preview" class="img-fluid" style="max-height: 60px; width: auto; object-fit: contain;">
                                        </div>

                                        <input type="file" name="site_logo" class="form-control form-control-sm bg-dark text-white border-secondary @error('site_logo') is-invalid @enderror" accept="image/*">
                                        <div class="extra-small text-secondary mt-1">PNG, JPG, WEBP, SVG (Max 4MB). Used on main headers & footers.</div>
                                    </div>

                                    @if($settings['site_logo'])
                                        <div class="form-check mt-3 pt-2 border-top border-secondary">
                                            <input class="form-check-input" type="checkbox" name="remove_site_logo" id="removeSiteLogo" value="1">
                                            <label class="form-check-label extra-small text-danger fw-semibold" for="removeSiteLogo">
                                                Reset to Default Logo
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- 2. Dark Background Logo (Optional) -->
                            <div class="col-md-6">
                                <div class="p-3 bg-dark bg-opacity-50 border border-secondary rounded-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small text-white">Dark Mode / Portal Logo</span>
                                            @if($settings['site_dark_logo'])
                                                <span class="badge bg-success-subtle text-success border border-success-subtle extra-small">Custom Active</span>
                                            @else
                                                <span class="badge bg-secondary extra-small">Inherited</span>
                                            @endif
                                        </div>

                                        <!-- Preview Box (Dark Canvas) -->
                                        <div class="p-2 mb-3 bg-black border border-secondary rounded-3 text-center d-flex align-items-center justify-content-center" style="min-height: 80px; max-height: 90px; overflow: hidden;">
                                            <img src="{{ $settings['site_dark_logo_url'] }}" alt="Dark Logo Preview" class="img-fluid" style="max-height: 60px; width: auto; object-fit: contain;">
                                        </div>

                                        <input type="file" name="site_dark_logo" class="form-control form-control-sm bg-dark text-white border-secondary @error('site_dark_logo') is-invalid @enderror" accept="image/*">
                                        <div class="extra-small text-secondary mt-1">Optional. Used on dark sidebars, dark theme & SuperAdmin headers.</div>
                                    </div>

                                    @if($settings['site_dark_logo'])
                                        <div class="form-check mt-3 pt-2 border-top border-secondary">
                                            <input class="form-check-input" type="checkbox" name="remove_site_dark_logo" id="removeSiteDarkLogo" value="1">
                                            <label class="form-check-label extra-small text-danger fw-semibold" for="removeSiteDarkLogo">
                                                Reset to Main Logo
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- 3. Favicon -->
                            <div class="col-md-6">
                                <div class="p-3 bg-dark bg-opacity-50 border border-secondary rounded-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small text-white">Browser Favicon</span>
                                            @if($settings['site_favicon'])
                                                <span class="badge bg-success-subtle text-success border border-success-subtle extra-small">Custom Active</span>
                                            @else
                                                <span class="badge bg-secondary extra-small">Default</span>
                                            @endif
                                        </div>

                                        <!-- Preview Box -->
                                        <div class="p-2 mb-3 bg-body border border-secondary rounded-3 text-center d-flex align-items-center justify-content-center" style="min-height: 80px; max-height: 90px;">
                                            <img src="{{ $settings['site_favicon_url'] }}" alt="Favicon Preview" style="width: 36px; height: 36px; object-fit: contain;">
                                        </div>

                                        <input type="file" name="site_favicon" class="form-control form-control-sm bg-dark text-white border-secondary @error('site_favicon') is-invalid @enderror" accept=".ico,.png,.jpg,.jpeg,.svg">
                                        <div class="extra-small text-secondary mt-1">ICO, PNG, SVG (Max 2MB). Displayed in browser tabs.</div>
                                    </div>

                                    @if($settings['site_favicon'])
                                        <div class="form-check mt-3 pt-2 border-top border-secondary">
                                            <input class="form-check-input" type="checkbox" name="remove_site_favicon" id="removeSiteFavicon" value="1">
                                            <label class="form-check-label extra-small text-danger fw-semibold" for="removeSiteFavicon">
                                                Reset to Default Favicon
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- 4. Login Page Logo (Optional) -->
                            <div class="col-md-6">
                                <div class="p-3 bg-dark bg-opacity-50 border border-secondary rounded-3 h-100 d-flex flex-column justify-content-between">
                                    <div>
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="fw-bold small text-white">Login & Auth Pages Logo</span>
                                            @if($settings['login_logo'])
                                                <span class="badge bg-success-subtle text-success border border-success-subtle extra-small">Custom Active</span>
                                            @else
                                                <span class="badge bg-secondary extra-small">Inherited</span>
                                            @endif
                                        </div>

                                        <!-- Preview Box -->
                                        <div class="p-2 mb-3 bg-body border border-secondary rounded-3 text-center d-flex align-items-center justify-content-center" style="min-height: 80px; max-height: 90px; overflow: hidden;">
                                            <img src="{{ $settings['login_logo_url'] }}" alt="Login Logo Preview" class="img-fluid" style="max-height: 60px; width: auto; object-fit: contain;">
                                        </div>

                                        <input type="file" name="login_logo" class="form-control form-control-sm bg-dark text-white border-secondary @error('login_logo') is-invalid @enderror" accept="image/*">
                                        <div class="extra-small text-secondary mt-1">Optional. Used on customer, admin & superadmin login screens.</div>
                                    </div>

                                    @if($settings['login_logo'])
                                        <div class="form-check mt-3 pt-2 border-top border-secondary">
                                            <input class="form-check-input" type="checkbox" name="remove_login_logo" id="removeLoginLogo" value="1">
                                            <label class="form-check-label extra-small text-danger fw-semibold" for="removeLoginLogo">
                                                Reset to Main Logo
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- =============================================
                         SECTION 2: COMMUNICATIONS & SUPPORT
                         ============================================= -->
                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4 d-flex align-items-center gap-2 mt-5">
                        <i class="bi bi-envelope-check-fill text-info fs-5"></i>
                        <span>Platform Communications & Support</span>
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-12">
                            <label class="form-label text-secondary small fw-bold">Support & Inquiries Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="site_email" class="form-control bg-dark text-white border-secondary @error('site_email') is-invalid @enderror" value="{{ old('site_email', $settings['site_email']) }}" required>
                            <div class="form-text extra-small text-secondary">Email displayed to customers for support and inquiry escalation.</div>
                        </div>
                    </div>

                    <!-- =============================================
                         SECTION 3: CURRENCY & COMMISSION
                         ============================================= -->
                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4 d-flex align-items-center gap-2 mt-5">
                        <i class="bi bi-currency-exchange text-success fs-5"></i>
                        <span>Currency & Commission Settings</span>
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Currency Symbol <span class="text-danger">*</span></label>
                            <input type="text" name="currency_symbol" class="form-control bg-dark text-white border-secondary @error('currency_symbol') is-invalid @enderror" value="{{ old('currency_symbol', $settings['currency_symbol']) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Currency Code <span class="text-danger">*</span></label>
                            <input type="text" name="currency_code" class="form-control bg-dark text-white border-secondary @error('currency_code') is-invalid @enderror" value="{{ old('currency_code', $settings['currency_code']) }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">Platform Commission Rate (%) <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="commission_rate" class="form-control bg-dark text-white border-secondary @error('commission_rate') is-invalid @enderror" value="{{ old('commission_rate', $settings['commission_rate']) }}" required>
                        </div>
                    </div>

                    <!-- =============================================
                         SECTION 4: MARKETPLACE MAINTENANCE
                         ============================================= -->
                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4 d-flex align-items-center gap-2 mt-5">
                        <i class="bi bi-shield-exclamation text-danger fs-5"></i>
                        <span>Marketplace Maintenance</span>
                    </h5>

                    <div class="form-check form-switch p-3 bg-dark rounded-3 border border-secondary mb-4">
                        <input class="form-check-input ms-0 me-2" type="checkbox" name="maintenance_mode" id="maintCheck" value="1" {{ $settings['maintenance_mode'] === '1' ? 'checked' : '' }}>
                        <label class="form-check-label fw-bold text-white" for="maintCheck">Enable Marketplace Maintenance Mode</label>
                        <div class="extra-small text-secondary mt-1">When enabled, public store visitors will see a maintenance notice page while staff and superadmin retain access.</div>
                    </div>

                    <div class="d-flex justify-content-end pt-3 border-top border-secondary">
                        <button type="submit" class="btn btn-warning fw-bold px-5 py-2-5 shadow">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save Platform Settings & Branding
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Active Branding Summary Card -->
            <div class="card border-secondary p-4 mb-4 shadow-sm">
                <h5 class="h6 fw-bold text-white mb-3 d-flex align-items-center gap-2">
                    <i class="bi bi-eye-fill text-warning"></i>
                    <span>Live Branding Summary</span>
                </h5>

                <ul class="list-group list-group-flush small bg-transparent">
                    <li class="list-group-item bg-transparent text-secondary px-0 d-flex justify-content-between align-items-center border-secondary">
                        <span>Site Name:</span>
                        <strong class="text-white">{{ $settings['site_name'] }}</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary px-0 d-flex justify-content-between align-items-center border-secondary">
                        <span>Currency:</span>
                        <strong class="text-white">{{ $settings['currency_symbol'] }} ({{ $settings['currency_code'] }})</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary px-0 d-flex justify-content-between align-items-center border-secondary">
                        <span>Commission:</span>
                        <strong class="text-white">{{ $settings['commission_rate'] }}%</strong>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary px-0 d-flex justify-content-between align-items-center border-secondary">
                        <span>Maintenance:</span>
                        @if($settings['maintenance_mode'] === '1')
                            <span class="badge bg-danger">Enabled</span>
                        @else
                            <span class="badge bg-success">Disabled (Live)</span>
                        @endif
                    </li>
                </ul>
            </div>

            <div class="card border-secondary p-4 mb-4 shadow-sm">
                <h5 class="h6 fw-bold text-white mb-3"><i class="bi bi-info-circle text-info me-2"></i>SuperAdmin Control Quick Links</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('superadmin.mail-settings.index') }}" class="btn btn-outline-info text-start fw-bold">
                        <i class="bi bi-envelope-at me-2"></i> SMTP Credentials & Test Email
                    </a>
                    <a href="{{ route('superadmin.system.index') }}" class="btn btn-outline-danger text-start fw-bold">
                        <i class="bi bi-cpu me-2"></i> System Cache Operations
                    </a>
                    <a href="{{ route('home') }}" target="_blank" class="btn btn-outline-success text-start fw-bold">
                        <i class="bi bi-box-arrow-up-right me-2"></i> View Live Public Storefront
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
