@extends('layouts.superadminapp')

@section('title', 'Audit Inquiry #' . $inquiry->id)

@push('styles')
<link href="{{ asset('css/chat.css') }}" rel="stylesheet">
<style>
    .superadmin-chat .chat-container {
        background-color: #121212;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }
    .superadmin-chat .chat-msg-left .chat-bubble {
        background-color: #1e1e1e;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.12);
    }
    .superadmin-chat .chat-msg-right .chat-bubble {
        background: linear-gradient(135deg, #ffc107 0%, #d39e00 100%);
        color: #000000;
        font-weight: 500;
    }
    .superadmin-chat .chat-composer-box {
        background-color: #181818;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
    }
</style>
@endpush

@section('content')
<div class="container-fluid py-2 max-w-900 mx-auto superadmin-chat">
    <!-- Back Header -->
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route('superadmin.inquiries.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-2">
                <i class="bi bi-arrow-left me-1"></i> Back to Master Inquiries
            </a>
            <h1 class="h3 fw-bold text-white mb-1">Audit Inquiry #INQ-{{ $inquiry->id }}</h1>
            <p class="text-secondary small mb-0">Platform Master Inspection & Anti-Scam Controls</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Inquiry Chat Thread (Left Column) -->
        <div class="col-lg-8">
            <div class="card border-secondary rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-transparent border-bottom border-secondary p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold text-white mb-1">{{ $inquiry->subject }}</h5>
                        <span class="text-secondary extra-small">
                            Ticket #INQ-{{ $inquiry->id }} &bull; Target: {{ strtoupper($inquiry->target_type) }}
                        </span>
                    </div>
                    <span class="badge {{ $inquiry->status === 'open' ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2 rounded-pill">
                        {{ ucfirst($inquiry->status) }}
                    </span>
                </div>

                <!-- Two-Sided Chat Thread -->
                <div class="card-body p-0 chat-container">
                    <div class="chat-thread-box" id="superAdminChatThread">
                        @foreach($inquiry->conversation as $msg)
                            @php
                                $isMe = ($msg->sender_type === 'superadmin');
                            @endphp
                            <div class="chat-msg-row {{ $isMe ? 'chat-msg-right' : 'chat-msg-left' }}">
                                <div class="chat-avatar {{ $isMe ? 'bg-warning text-dark' : ($msg->sender_type === 'admin' ? 'bg-info text-dark' : 'bg-secondary text-white') }}">
                                    {{ strtoupper(substr($msg->sender_name, 0, 1)) }}
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="chat-meta text-white">
                                        <span class="fw-semibold">{{ $msg->sender_name }}</span>
                                        @if($msg->sender_type === 'superadmin')
                                            <span class="badge bg-warning text-dark extra-small">SuperAdmin</span>
                                        @elseif($msg->sender_type === 'admin')
                                            <span class="badge bg-info text-dark extra-small">Seller Admin</span>
                                        @else
                                            <span class="badge bg-secondary text-white extra-small">Customer</span>
                                        @endif
                                        <span class="chat-time text-secondary ms-1">{{ \Carbon\Carbon::parse($msg->created_at)->format('M d, h:i A') }}</span>
                                    </div>
                                    <div class="chat-bubble">
                                        {{ $msg->message }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- SuperAdmin Master Reply Composer -->
                    <div class="chat-composer-box">
                        <form action="{{ route('superadmin.inquiries.reply', $inquiry->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="reply" class="form-control bg-dark text-white border-secondary" rows="3" placeholder="Write a master response or platform intervention..." required></textarea>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary extra-small">
                                    <i class="bi bi-shield-check text-warning me-1"></i> Dispatches an official master response to the customer.
                                </span>
                                <button type="submit" class="btn btn-warning fw-bold px-4">
                                    <i class="bi bi-send-fill me-1"></i> Dispatch Master Reply
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Anti-Scam Instant Action Controls -->
        <div class="col-lg-4">
            <div class="card border-danger border-opacity-50 bg-dark text-white rounded-4 mb-4">
                <div class="card-header bg-danger bg-opacity-10 border-bottom border-danger border-opacity-25 p-3">
                    <h6 class="fw-bold text-danger mb-0"><i class="bi bi-shield-exclamation me-1"></i> 1-Click Anti-Scam Controls</h6>
                </div>
                <div class="card-body p-3">
                    <p class="extra-small text-secondary mb-3">If this inquiry reports fraud, spam, or abuse, you can instantly suspend the offender here.</p>

                    <!-- Block Sender (User) -->
                    @if($inquiry->user)
                        <div class="p-3 border border-secondary rounded-3 mb-3 bg-body-tertiary text-white">
                            <div class="extra-small text-secondary text-uppercase fw-bold mb-1">Sender Customer</div>
                            <div class="fw-bold mb-2">{{ $inquiry->user->name }}</div>
                            <form action="{{ route('superadmin.users.toggle-block', $inquiry->user->id) }}" method="POST">
                                @csrf @method('PATCH')
                                @if($inquiry->user->status === 'suspended')
                                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-unlock-fill me-1"></i> Unblock Customer</button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Block & suspend customer {{ $inquiry->user->name }}?')">
                                        <i class="bi bi-slash-circle me-1"></i> Block Scammer Customer
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endif

                    <!-- Block Target Seller (Admin) -->
                    @if($inquiry->admin)
                        <div class="p-3 border border-secondary rounded-3 mb-3 bg-body-tertiary text-white">
                            <div class="extra-small text-secondary text-uppercase fw-bold mb-1">Target Seller Admin</div>
                            <div class="fw-bold mb-2">{{ $inquiry->admin->name }}</div>
                            <form action="{{ route('superadmin.admins.toggle-block', $inquiry->admin->id) }}" method="POST">
                                @csrf @method('PATCH')
                                @if($inquiry->admin->status === 'suspended')
                                    <button type="submit" class="btn btn-sm btn-success w-100"><i class="bi bi-unlock-fill me-1"></i> Unblock Seller</button>
                                @else
                                    <button type="submit" class="btn btn-sm btn-danger w-100" onclick="return confirm('Block & suspend seller {{ $inquiry->admin->name }}? All their projects will be unlisted.')">
                                        <i class="bi bi-shield-x me-1"></i> Block Scammer Seller
                                    </button>
                                @endif
                            </form>
                        </div>
                    @endif

                    <div class="text-secondary extra-small">
                        <i class="bi bi-info-circle me-1"></i> Blocking an account immediately revokes login access and invalidates active web sessions.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatBox = document.getElementById('superAdminChatThread');
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    });
</script>
@endsection
