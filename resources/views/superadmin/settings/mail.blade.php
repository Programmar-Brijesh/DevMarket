@extends('layouts.superadminapp')

@section('title', 'SMTP Email Integration & Configurator')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">SMTP Email Credentials & Integration</h1>
            <p class="text-secondary small mb-0">Configure your email server (Mailtrap, Gmail, Amazon SES, SendGrid) to dispatch receipts & notifications.</p>
        </div>
        <button type="button" class="btn btn-info fw-bold px-4 shadow" data-bs-toggle="modal" data-bs-target="#testMailModal">
            <i class="bi bi-send-check-fill me-1"></i> Send Test Email
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-secondary rounded-4 p-4">
                <form action="{{ route('superadmin.mail-settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4">
                        <i class="bi bi-envelope-at text-info me-2"></i>SMTP Server Configuration
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Mail Driver / Protocol</label>
                            <select name="mail_mailer" class="form-select bg-dark text-white border-secondary">
                                <option value="smtp" {{ $mailConfig['mail_mailer'] === 'smtp' ? 'selected' : '' }}>SMTP (Default)</option>
                                <option value="sendmail" {{ $mailConfig['mail_mailer'] === 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                <option value="log" {{ $mailConfig['mail_mailer'] === 'log' ? 'selected' : '' }}>Log (Testing output to storage log)</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">Encryption Scheme</label>
                            <select name="mail_encryption" class="form-select bg-dark text-white border-secondary">
                                <option value="tls" {{ $mailConfig['mail_encryption'] === 'tls' ? 'selected' : '' }}>TLS (Recommended)</option>
                                <option value="ssl" {{ $mailConfig['mail_encryption'] === 'ssl' ? 'selected' : '' }}>SSL</option>
                                <option value="null" {{ $mailConfig['mail_encryption'] === 'null' ? 'selected' : '' }}>None</option>
                            </select>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label text-secondary small fw-bold">SMTP Host Server</label>
                            <input type="text" name="mail_host" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_host', $mailConfig['mail_host']) }}" placeholder="e.g. smtp.mailtrap.io or smtp.gmail.com" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-secondary small fw-bold">SMTP Port</label>
                            <input type="number" name="mail_port" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_port', $mailConfig['mail_port']) }}" placeholder="587" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">SMTP Username</label>
                            <input type="text" name="mail_username" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_username', $mailConfig['mail_username']) }}" placeholder="Username or API Key">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">SMTP Password</label>
                            <input type="password" name="mail_password" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_password', $mailConfig['mail_password']) }}" placeholder="••••••••••••">
                        </div>
                    </div>

                    <h5 class="h6 fw-bold text-white border-bottom border-secondary pb-3 mb-4">
                        <i class="bi bi-person-lines-fill text-warning me-2"></i>Default Sender Identity
                    </h5>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">From Email Address</label>
                            <input type="email" name="mail_from_address" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_from_address', $mailConfig['mail_from_address']) }}" placeholder="noreply@projecthub.com" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label text-secondary small fw-bold">From Display Name</label>
                            <input type="text" name="mail_from_name" class="form-control bg-dark text-white border-secondary" value="{{ old('mail_from_name', $mailConfig['mail_from_name']) }}" placeholder="ProjectHub Marketplace" required>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-warning fw-bold px-5 shadow">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Save SMTP Credentials
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-secondary p-4 mb-4">
                <h5 class="h6 fw-bold text-white mb-3"><i class="bi bi-info-circle text-info me-2"></i>Email Events Active</h5>
                <ul class="list-group list-group-flush border-0">
                    <li class="list-group-item bg-transparent text-secondary border-secondary ps-0 py-2 d-flex align-items-center justify-content-between">
                        <span class="small">Order Confirmation Receipts</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                    </li>
                    <li class="list-group-item bg-transparent text-secondary border-secondary ps-0 py-2 d-flex align-items-center justify-content-between">
                        <span class="small">SMTP Test Verification</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Modal Send Test Email -->
<div class="modal fade" id="testMailModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white border-secondary">
            <form action="{{ route('superadmin.mail-settings.test') }}" method="POST">
                @csrf
                <div class="modal-header border-secondary">
                    <h5 class="modal-title fw-bold"><i class="bi bi-send-check text-info me-2"></i>Send Test Verification Email</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Recipient Email Address</label>
                        <input type="email" name="recipient_email" class="form-control bg-dark text-white border-secondary" placeholder="your-email@example.com" value="{{ Auth::guard('superadmin')->user()->email }}" required>
                        <div class="form-text text-secondary">A test email will be sent immediately to verify your SMTP host settings.</div>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-info fw-bold">Send Test Email</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
