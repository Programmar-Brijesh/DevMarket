<footer class="site-footer bg-body border-top mt-auto pt-5">
    <div class="container container-xl">
        
        <!-- Pre Footer / Newsletter -->
        <div class="row mb-5 align-items-center bg-primary rounded-4 p-4 p-md-5 text-white mx-0 shadow-sm">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h3 class="fw-bold mb-1">Join our developer community</h3>
                <p class="mb-0 text-white-50">Get early access to premium source codes, API guides, and exclusive discounts.</p>
            </div>
            <div class="col-lg-6">
                <form class="newsletter-form d-flex flex-column flex-sm-row gap-2" action="#" method="POST">
                    @csrf
                    <label for="newsletterEmail" class="visually-hidden">Email address</label>
                    <input type="email" id="newsletterEmail" class="form-control form-control-lg shadow-none border-0 bg-white text-dark" placeholder="Enter your email address" required>
                    <button class="btn btn-dark btn-lg px-4 fw-bold" type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <!-- Main Footer Links -->
        <div class="row g-4 mb-4">
            
            <!-- Brand & About -->
            <div class="col-12 col-lg-4 pe-lg-5">
                <a class="d-flex align-items-center gap-2 fw-bold text-decoration-none fs-4 text-primary mb-3" href="{{ url('/') }}">
                    <img src="{{ $siteLogo ?? \App\Models\Setting::logoUrl('main') }}" alt="{{ $siteName ?? 'DevMarket' }}" height="32" class="img-fluid" style="max-height: 34px; width: auto; object-fit: contain;">
                    <span>{{ $siteName ?? 'DevMarket' }}</span>
                </a>
                <p class="text-muted mb-4">The premier marketplace for production-ready code, UI templates, and developer assets. Build faster with curated digital products.</p>
                <div class="d-flex gap-3 social-icons">
                    <a href="#" class="btn-icon bg-body-tertiary rounded-circle text-body border d-flex align-items-center justify-content-center transition-all shadow-sm" style="width:38px; height:38px; text-decoration:none;" aria-label="GitHub"><i class="bi bi-github"></i></a>
                    <a href="#" class="btn-icon bg-body-tertiary rounded-circle text-body border d-flex align-items-center justify-content-center transition-all shadow-sm" style="width:38px; height:38px; text-decoration:none;" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="btn-icon bg-body-tertiary rounded-circle text-body border d-flex align-items-center justify-content-center transition-all shadow-sm" style="width:38px; height:38px; text-decoration:none;" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="#" class="btn-icon bg-body-tertiary rounded-circle text-body border d-flex align-items-center justify-content-center transition-all shadow-sm" style="width:38px; height:38px; text-decoration:none;" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="btn-icon bg-body-tertiary rounded-circle text-body border d-flex align-items-center justify-content-center transition-all shadow-sm" style="width:38px; height:38px; text-decoration:none;" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            <!-- Columns -->
            <div class="col-6 col-sm-4 col-lg-2">
                <h5 class="text-body fw-bold mb-3 fs-6">Marketplace</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Latest Projects</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Popular Projects</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Bundles</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Categories</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Student Offers</a></li>
                </ul>
            </div>

            <div class="col-6 col-sm-4 col-lg-2">
                <h5 class="text-body fw-bold mb-3 fs-6">Resources</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Blog</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Tutorials</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Installation Guides</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Release Notes</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Developer Docs</a></li>
                </ul>
            </div>

            <div class="col-6 col-sm-4 col-lg-2 mt-4 mt-sm-0">
                <h5 class="text-body fw-bold mb-3 fs-6">Support</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Help Center</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">FAQ</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Documentation</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Refund Policy</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Contact Us</a></li>
                </ul>
            </div>
            
            <div class="col-6 col-sm-12 col-lg-2 mt-4 mt-lg-0">
                <h5 class="text-body fw-bold mb-3 fs-6">Company</h5>
                <ul class="list-unstyled mb-0 d-flex flex-column gap-2">
                    <li><a href="#" class="text-muted text-decoration-none transition-all">About Us</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Our Story</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Careers</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Privacy Policy</a></li>
                    <li><a href="#" class="text-muted text-decoration-none transition-all">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center py-4 border-top mt-3">
            <p class="mb-3 mb-md-0 text-muted small">
                &copy; {{ date('Y') }} {{ $siteName ?? 'DevMarket' }} Inc. All rights reserved.
            </p>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-stripe fs-4 text-muted" title="Stripe"></i>
                <i class="bi bi-credit-card-fill fs-4 text-muted" title="Visa/Mastercard"></i>
                <i class="bi bi-paypal fs-4 text-muted" title="PayPal"></i>
                <span class="badge bg-body-tertiary text-body border px-2 py-1 fw-medium shadow-sm">UPI</span>
                <span class="badge bg-body-tertiary text-body border px-2 py-1 fw-medium shadow-sm">Razorpay</span>
            </div>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button id="backToTop" class="btn btn-primary rounded-circle shadow-lg position-fixed d-none align-items-center justify-content-center" aria-label="Scroll back to top" style="bottom: 30px; right: 30px; width: 45px; height: 45px; z-index: 1050;">
    <i class="bi bi-arrow-up text-white"></i>
</button>