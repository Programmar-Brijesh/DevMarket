@extends('layouts.app')

@section('title', 'Checkout - ' . $project->title)

@section('content')
<div class="bg-subtle py-4 border-bottom">
    <div class="container container-xl">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('marketplace.index') }}" class="text-decoration-none">Marketplace</a></li>
                <li class="breadcrumb-item"><a href="{{ route('projects.show', $project->slug) }}" class="text-decoration-none">{{ Str::limit($project->title, 25) }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">Checkout</li>
            </ol>
        </nav>
        <h1 class="h3 fw-bold text-body-emphasis mb-1">Secure Checkout & Project Download</h1>
        <p class="text-body-secondary small mb-0">Complete your payment using Razorpay to instantly unlock the full source code and project assets.</p>
    </div>
</div>

<div class="py-5">
    <div class="container container-xl">
        <!-- Status Toast / Alert Box -->
        <div id="checkoutAlertBox" class="alert d-none shadow-sm rounded-3 mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i id="checkoutAlertIcon" class="bi me-2 fs-5"></i>
                <div id="checkoutAlertMessage" class="small fw-semibold"></div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left Side: Order & License Summary -->
            <div class="col-lg-5">
                <div class="card border shadow-sm rounded-4 overflow-hidden mb-4">
                    <div class="card-header bg-main border-bottom py-3 px-4">
                        <h2 class="h6 fw-bold mb-0 text-body-emphasis"><i class="bi bi-bag-check-fill me-2 text-primary"></i>Order Summary</h2>
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center gap-3 pb-3 border-bottom mb-3">
                            <img src="{{ $project->thumbnail_url }}" class="rounded-3 object-fit-cover border shadow-sm" style="width: 84px; height: 64px;" alt="{{ $project->title }}">
                            <div>
                                <h3 class="h6 fw-bold text-body-emphasis mb-1">{{ $project->title }}</h3>
                                <div class="text-body-secondary extra-small"><i class="bi bi-cpu me-1 text-primary"></i> {{ $project->technology }}</div>
                                <div class="text-body-secondary extra-small"><i class="bi bi-person-fill me-1 text-secondary"></i> Seller: {{ $project->admin?->name ?? 'Verified Seller' }}</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom mb-2">
                            <span class="text-body-secondary small">License Type:</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold border border-primary-subtle">Standard Developer License</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom mb-3">
                            <span class="text-body-secondary small">Delivery:</span>
                            <span class="text-success fw-bold small"><i class="bi bi-lightning-charge-fill me-1"></i> Instant ZIP Download</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="text-body-secondary fw-semibold">Total Payable Amount:</span>
                            <div>
                                <span class="h3 fw-extrabold text-primary mb-0">${{ number_format($project->effective_price, 2) }}</span>
                            </div>
                        </div>

                        <div class="p-3 border rounded-3 bg-subtle small text-body-secondary">
                            <div class="fw-bold text-body-emphasis mb-1"><i class="bi bi-shield-check me-1 text-success"></i> 100% Buyer Guarantee</div>
                            <div>Complete source code, database SQL schema, and documentation are unlocked immediately once payment succeeds.</div>
                        </div>
                    </div>
                </div>

                <!-- Accepted Methods Card -->
                <div class="card border shadow-sm rounded-4 p-4 text-center bg-subtle">
                    <div class="extra-small fw-bold text-uppercase text-body-secondary mb-2">Supported Payment Channels</div>
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 text-secondary">
                        <span class="badge bg-body border text-body-secondary px-2 py-1"><i class="bi bi-credit-card me-1 text-primary"></i> Cards (Visa, MC, RuPay)</span>
                        <span class="badge bg-body border text-body-secondary px-2 py-1"><i class="bi bi-qr-code me-1 text-success"></i> UPI / QR</span>
                        <span class="badge bg-body border text-body-secondary px-2 py-1"><i class="bi bi-bank me-1 text-info"></i> NetBanking</span>
                        <span class="badge bg-body border text-body-secondary px-2 py-1"><i class="bi bi-wallet2 me-1 text-warning"></i> Wallets</span>
                    </div>
                    <div class="extra-small text-muted mt-2">
                        <i class="bi bi-lock-fill me-1"></i> 256-bit SSL encrypted & powered by Razorpay
                    </div>
                </div>
            </div>

            <!-- Right Side: Razorpay Instant Checkout & Alternative Manual UPI -->
            <div class="col-lg-7">
                <!-- Razorpay Primary Checkout Box -->
                <div class="card border shadow-sm rounded-4 overflow-hidden mb-4 border-primary border-opacity-50">
                    <div class="card-header border-bottom py-3 px-4 d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, rgba(13, 110, 253, 0.08), rgba(102, 16, 242, 0.08));">
                        <div>
                            <span class="badge bg-success text-white px-2 py-1 mb-1 small fw-semibold"><i class="bi bi-stars me-1"></i> Recommended</span>
                            <h2 class="h6 fw-bold mb-0 text-body-emphasis">Instant Online Payment (Razorpay)</h2>
                        </div>
                        <img src="https://razorpay.com/assets/razorpay-glyph.svg" alt="Razorpay" style="height: 28px; width: auto;" onerror="this.style.display='none'">
                    </div>
                    <div class="card-body p-4">
                        <div class="text-secondary small mb-4">
                            Pay securely with Razorpay checkout. Payment is verified automatically in real-time, and you will be redirected immediately to download your project.
                        </div>

                        <div class="d-flex flex-column gap-3">
                            <div class="p-3 border rounded-3 bg-body-tertiary">
                                <div class="row g-2 small text-secondary">
                                    <div class="col-sm-6">
                                        <i class="bi bi-person-circle me-1 text-primary"></i> <strong>Buyer:</strong> {{ auth()->user()->name }}
                                    </div>
                                    <div class="col-sm-6">
                                        <i class="bi bi-envelope me-1 text-primary"></i> <strong>Email:</strong> {{ auth()->user()->email }}
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="razorpayPayBtn" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm py-3 d-flex align-items-center justify-content-center gap-2" onclick="initiateRazorpayPayment()">
                                <span id="razorpayBtnSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
                                <i id="razorpayBtnIcon" class="bi bi-lightning-charge-fill fs-5"></i>
                                <span id="razorpayBtnText">Pay ${{ number_format($project->effective_price, 2) }} with Razorpay & Download</span>
                            </button>
                        </div>

                        <div class="d-flex align-items-center justify-content-center gap-3 text-muted extra-small mt-3">
                            <div><i class="bi bi-shield-fill-check text-success me-1"></i> PCI-DSS Compliant</div>
                            <div>•</div>
                            <div><i class="bi bi-arrow-repeat text-primary me-1"></i> Instant Access</div>
                            <div>•</div>
                            <div><i class="bi bi-receipt text-info me-1"></i> Tax Invoice</div>
                        </div>
                    </div>
                </div>

                <!-- Alternative Manual UPI QR Proof Submission Accordion -->
                <div class="accordion shadow-sm rounded-4" id="manualUpiAccordion">
                    <div class="accordion-item border rounded-4 overflow-hidden">
                        <h2 class="accordion-header" id="headingManual">
                            <button class="accordion-button collapsed fw-semibold text-body-secondary py-3 px-4 bg-main" type="button" data-bs-toggle="collapse" data-bs-target="#collapseManual" aria-expanded="false" aria-controls="collapseManual">
                                <i class="bi bi-qr-code-scan me-2 text-secondary"></i>
                                <span>Alternative: Pay via Manual Seller UPI QR Code & Upload Proof</span>
                            </button>
                        </h2>
                        <div id="collapseManual" class="accordion-collapse collapse" aria-labelledby="headingManual" data-bs-parent="#manualUpiAccordion">
                            <div class="accordion-body p-4 bg-body">
                                <p class="small text-body-secondary mb-3">If you prefer manual UPI app transfer, scan the QR code below and upload your payment receipt screenshot. (Requires seller verification before download unlocks).</p>

                                @if($project->admin?->upi_qr_code_url)
                                    <div class="text-center mb-3">
                                        <div class="bg-white p-2 rounded-3 shadow-sm border d-inline-block">
                                            <img src="{{ $project->admin->upi_qr_code_url }}" alt="Seller UPI QR Code" class="img-fluid rounded" style="max-width: 180px; height: auto;">
                                        </div>
                                        <div class="extra-small text-muted mt-1">UPI ID: <strong>{{ $project->admin?->upi_id ?? 'projecthub@upi' }}</strong></div>
                                    </div>
                                @endif

                                <form action="{{ route('checkout.process', $project->slug) }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="mb-3">
                                        <label class="form-label text-body-emphasis fw-bold small">Transaction Reference / UTR ID <span class="text-danger">*</span></label>
                                        <input type="text" name="transaction_id" class="form-control" placeholder="12-digit UTR from payment receipt" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-body-emphasis fw-bold small">Payment App <span class="text-danger">*</span></label>
                                        <select name="payment_app" class="form-select" required>
                                            <option value="" disabled selected>-- Select Payment App --</option>
                                            <option value="Google Pay">Google Pay (GPay)</option>
                                            <option value="PhonePe">PhonePe</option>
                                            <option value="Paytm">Paytm</option>
                                            <option value="BHIM UPI">BHIM UPI</option>
                                            <option value="Amazon Pay">Amazon Pay</option>
                                            <option value="Bank Transfer">Bank IMPS / NEFT</option>
                                        </select>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-body-emphasis fw-bold small">Upload Receipt Screenshot <span class="text-danger">*</span></label>
                                        <input type="file" name="payment_screenshot" class="form-control" accept="image/*" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label text-body-emphasis fw-bold small">Optional Note</label>
                                        <textarea name="buyer_note" class="form-control" rows="2" placeholder="Note for seller..."></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-outline-secondary w-100 fw-semibold">
                                        <i class="bi bi-send-check me-1"></i> Submit Manual Payment Proof
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Razorpay Standard Web Checkout Script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const projectSlug = "{{ $project->slug }}";
const projectId = {{ $project->id }};
const csrfToken = "{{ csrf_token() }}";
const createOrderUrl = "{{ route('checkout.razorpay.create-order') }}";
const verifyPaymentUrl = "{{ route('checkout.razorpay.verify') }}";

function showAlert(message, type = 'info') {
    const alertBox = document.getElementById('checkoutAlertBox');
    const alertMsg = document.getElementById('checkoutAlertMessage');
    const alertIcon = document.getElementById('checkoutAlertIcon');

    alertBox.className = `alert alert-${type} shadow-sm rounded-3 mb-4`;
    alertMsg.textContent = message;

    if (type === 'success') {
        alertIcon.className = 'bi bi-check-circle-fill me-2 fs-5 text-success';
    } else if (type === 'danger') {
        alertIcon.className = 'bi bi-exclamation-triangle-fill me-2 fs-5 text-danger';
    } else if (type === 'warning') {
        alertIcon.className = 'bi bi-exclamation-circle-fill me-2 fs-5 text-warning';
    } else {
        alertIcon.className = 'bi bi-info-circle-fill me-2 fs-5 text-info';
    }

    alertBox.classList.remove('d-none');
    alertBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function setPayButtonLoading(isLoading, customText = null) {
    const btn = document.getElementById('razorpayPayBtn');
    const spinner = document.getElementById('razorpayBtnSpinner');
    const icon = document.getElementById('razorpayBtnIcon');
    const text = document.getElementById('razorpayBtnText');

    if (isLoading) {
        btn.disabled = true;
        spinner.classList.remove('d-none');
        icon.classList.add('d-none');
        text.textContent = customText || 'Opening Razorpay Checkout...';
    } else {
        btn.disabled = false;
        spinner.classList.add('d-none');
        icon.classList.remove('d-none');
        text.textContent = customText || 'Pay ${{ number_format($project->effective_price, 2) }} with Razorpay & Download';
    }
}

async function initiateRazorpayPayment() {
    setPayButtonLoading(true, 'Creating Secure Order...');

    try {
        const response = await fetch(createOrderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                slug: projectSlug,
                project_id: projectId
            })
        });

        const data = await response.json();

        if (!response.ok || !data.success) {
            throw new Error(data.message || 'Unable to create payment order. Please try again.');
        }

        const options = {
            key: data.key_id,
            amount: data.amount,
            currency: data.currency || 'INR',
            name: "ProjectHub",
            description: "Purchase: {{ addslashes($project->title) }}",
            image: "{{ $project->thumbnail_url }}",
            order_id: data.order_id,
            handler: function (razorpayResponse) {
                verifyRazorpaySignature(razorpayResponse);
            },
            prefill: {
                name: "{{ auth()->user()->name ?? '' }}",
                email: "{{ auth()->user()->email ?? '' }}",
                contact: "{{ auth()->user()->phone ?? '' }}"
            },
            theme: {
                color: "#0d6efd"
            },
            modal: {
                ondismiss: function () {
                    setPayButtonLoading(false);
                    showAlert('Payment window closed. You can retry payment whenever you are ready.', 'warning');
                }
            }
        };

        const rzp = new Razorpay(options);

        rzp.on('payment.failed', function (failResponse) {
            setPayButtonLoading(false);
            const errorMsg = failResponse.error ? (failResponse.error.description || failResponse.error.reason) : 'Payment failed.';
            showAlert('Payment Failed: ' + errorMsg, 'danger');
        });

        setPayButtonLoading(false, 'Waiting for Payment in Razorpay Modal...');
        rzp.open();

    } catch (err) {
        setPayButtonLoading(false);
        showAlert(err.message || 'An unexpected error occurred.', 'danger');
    }
}

async function verifyRazorpaySignature(razorpayResponse) {
    setPayButtonLoading(true, 'Verifying Payment Signature & Unlocking Download...');
    showAlert('Payment received! Verifying cryptographic signature...', 'info');

    try {
        const response = await fetch(verifyPaymentUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                razorpay_payment_id: razorpayResponse.razorpay_payment_id,
                razorpay_order_id: razorpayResponse.razorpay_order_id,
                razorpay_signature: razorpayResponse.razorpay_signature,
                slug: projectSlug,
                project_id: projectId
            })
        });

        const result = await response.json();

        if (response.ok && result.success) {
            showAlert('Payment Verified! Redirecting to your Project Download...', 'success');
            setTimeout(() => {
                window.location.href = result.redirect_url;
            }, 800);
        } else {
            setPayButtonLoading(false);
            showAlert(result.message || 'Payment signature verification failed. Please contact support.', 'danger');
        }
    } catch (err) {
        setPayButtonLoading(false);
        showAlert('Verification request failed: ' + err.message, 'danger');
    }
}
</script>
@endsection
