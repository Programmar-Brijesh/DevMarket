@extends('layouts.adminapp')

@section('title', 'UPI Payment Setup - Seller Studio')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h1 class="h3 fw-extrabold text-body-emphasis mb-1">Seller UPI Payment Setup</h1>
        <p class="text-body-secondary small mb-0">Configure your UPI QR Code and UPI ID to receive direct payments from buyers.</p>
    </div>
</div>

<div class="row g-4">
    <!-- QR Code & Setup Form -->
    <div class="col-lg-7">
        <div class="card border shadow-sm rounded-3">
            <div class="card-header bg-main border-bottom py-3">
                <h2 class="h6 fw-bold mb-0 text-body-emphasis"><i class="bi bi-qr-code-scan me-2 text-primary"></i>UPI QR Code & Receiver Credentials</h2>
            </div>
            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success rounded-3 mb-4 small" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger rounded-3 mb-4 small">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.payment-setup.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label text-body-emphasis fw-bold small">Seller UPI ID <span class="text-danger">*</span></label>
                        <input type="text" name="upi_id" class="form-control form-control-lg @error('upi_id') is-invalid @enderror" placeholder="e.g. yourname@upi or 9876543210@paytm" value="{{ old('upi_id', $admin->upi_id) }}" required>
                        <div class="form-text extra-small">Buyers will see this UPI ID on checkout for direct money transfers.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-body-emphasis fw-bold small">Account / UPI Holder Name <span class="text-danger">*</span></label>
                        <input type="text" name="upi_name" class="form-control form-control-lg @error('upi_name') is-invalid @enderror" placeholder="e.g. Brijesh Verma" value="{{ old('upi_name', $admin->upi_name) }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-body-emphasis fw-bold small">Upload UPI QR Code Image (Photo)</label>
                        <input type="file" name="upi_qr_code" class="form-control @error('upi_qr_code') is-invalid @enderror" accept="image/*" onchange="previewQr(event)">
                        <div class="form-text extra-small">Upload a clear photo of your GPay, PhonePe, or Paytm QR Code image (PNG, JPG, WEBP, max 4MB).</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-body-emphasis fw-bold small">Payment Notes / Instructions for Buyer (Optional)</label>
                        <textarea name="payment_instructions" class="form-control" rows="3" placeholder="e.g. Please mention your email in the UPI payment remark or transfer exact amount...">{{ old('payment_instructions', $admin->payment_instructions) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                        <i class="bi bi-floppy-fill me-2"></i> Save Payment Setup
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Preview Card -->
    <div class="col-lg-5">
        <div class="card border shadow-sm rounded-3">
            <div class="card-header bg-main border-bottom py-3">
                <h2 class="h6 fw-bold mb-0 text-body-emphasis"><i class="bi bi-eye-fill me-2 text-info"></i>Buyer Checkout Preview</h2>
            </div>
            <div class="card-body p-4 text-center">
                <div class="text-body-secondary extra-small mb-3">This is how your UPI QR Code and payment details will appear to buyers at checkout:</div>

                <div class="p-3 border rounded-4 bg-subtle d-inline-block shadow-sm mb-3">
                    <img id="qrPreview" src="{{ $admin->upi_qr_code_url ?? 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=sample@upi' }}" alt="UPI QR Preview" class="img-fluid rounded" style="max-width: 200px; height: auto;">
                </div>

                <div class="h6 fw-bold text-body-emphasis mb-1">{{ $admin->upi_name ?? 'Seller Name' }}</div>
                <div class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 fs-6 mb-3">
                    <i class="bi bi-qr-code me-1"></i> {{ $admin->upi_id ?? 'seller@upi' }}
                </div>

                @if($admin->payment_instructions)
                    <div class="alert alert-info border-0 bg-info bg-opacity-10 text-info-emphasis small text-start rounded-3">
                        <i class="bi bi-info-circle me-1"></i> {{ $admin->payment_instructions }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
function previewQr(event) {
    const input = event.target;
    const preview = document.getElementById('qrPreview');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
