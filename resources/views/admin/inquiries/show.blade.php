@extends('layouts.adminapp')

@push('styles')
<link href="{{ asset('css/chat.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4 max-w-900 mx-auto admin-chat">
    <!-- Back Header -->
    <div class="mb-4">
        <a href="{{ route('admin.inquiries.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill mb-2">
            <i class="bi bi-arrow-left me-1"></i> Back to Inquiries
        </a>
        <h1 class="h3 fw-bold mb-1">Inquiry #INQ-{{ $inquiry->id }}</h1>
        <p class="text-muted small mb-0">Customer Support Ticket & Chat History</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row g-4">
        <!-- Main Chat Box (Left Column) -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <!-- Header -->
                <div class="card-header bg-transparent border-bottom p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="fw-bold mb-1 text-body">{{ $inquiry->subject }}</h5>
                        <span class="text-muted extra-small">
                            Ticket #INQ-{{ $inquiry->id }} &bull; Opened {{ $inquiry->created_at->format('M d, Y h:i A') }}
                        </span>
                    </div>
                    <div>
                        @if($inquiry->status === 'open')
                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-clock me-1"></i> Open</span>
                        @elseif($inquiry->status === 'replied')
                            <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle me-1"></i> Replied</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="bi bi-x-circle me-1"></i> Closed</span>
                        @endif
                    </div>
                </div>

                <!-- Two-Sided Chat Thread Container -->
                <div class="card-body p-0 chat-container">
                    <div class="chat-thread-box" id="adminChatThread">
                        @foreach($inquiry->conversation as $msg)
                            @php
                                $isMe = ($msg->sender_type === 'admin' || $msg->sender_type === 'superadmin');
                            @endphp
                            <div class="chat-msg-row {{ $isMe ? 'chat-msg-right' : 'chat-msg-left' }}">
                                <div class="chat-avatar {{ $isMe ? 'bg-primary text-white' : 'bg-secondary text-white' }}">
                                    {{ strtoupper(substr($msg->sender_name, 0, 1)) }}
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="chat-meta">
                                        <span class="fw-semibold">{{ $msg->sender_name }}</span>
                                        @if($msg->sender_type === 'admin')
                                            <span class="badge bg-primary-subtle text-primary extra-small">Seller</span>
                                        @elseif($msg->sender_type === 'superadmin')
                                            <span class="badge bg-warning-subtle text-warning-emphasis extra-small">SuperAdmin</span>
                                        @else
                                            <span class="badge bg-light text-dark border extra-small">Customer</span>
                                        @endif
                                        <span class="chat-time text-muted ms-1">{{ \Carbon\Carbon::parse($msg->created_at)->format('M d, h:i A') }}</span>
                                    </div>
                                    <div class="chat-bubble">
                                        {{ $msg->message }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Chat Composer Bar -->
                    <div class="chat-composer-box">
                        <form action="{{ route('admin.inquiries.reply', $inquiry->id) }}" method="POST">
                            @csrf
                            <div class="mb-2">
                                <textarea name="reply" class="form-control" rows="3" placeholder="Type your response to the customer..." required></textarea>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-muted extra-small">
                                    <i class="bi bi-info-circle me-1"></i> Submitting a reply notifies the customer via in-app notification.
                                </span>
                                <button type="submit" class="btn btn-primary px-4 fw-medium rounded-pill shadow-sm">
                                    <i class="bi bi-send-fill me-1"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Info (Right Column) -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-header bg-transparent border-bottom p-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-person-lines-fill text-primary me-1"></i> Customer & Context Info</h6>
                </div>
                <div class="card-body p-3">
                    <div class="mb-3">
                        <span class="text-muted extra-small d-block text-uppercase fw-bold">Customer Name</span>
                        <span class="fw-medium text-body">{{ $inquiry->name }}</span>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted extra-small d-block text-uppercase fw-bold">Customer Email</span>
                        <span class="fw-medium text-body">{{ $inquiry->email }}</span>
                    </div>
                    @if($inquiry->project)
                        <div class="mb-3">
                            <span class="text-muted extra-small d-block text-uppercase fw-bold">Related Project</span>
                            <a href="{{ route('projects.show', $inquiry->project->slug) }}" target="_blank" class="fw-medium text-primary text-decoration-none">
                                {{ $inquiry->project->title }} <i class="bi bi-box-arrow-up-right extra-small"></i>
                            </a>
                        </div>
                    @endif
                    <div>
                        <span class="text-muted extra-small d-block text-uppercase fw-bold">Ticket Created</span>
                        <span class="fw-medium text-body">{{ $inquiry->created_at->format('F d, Y h:i A') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatBox = document.getElementById('adminChatThread');
        if (chatBox) {
            chatBox.scrollTop = chatBox.scrollHeight;
        }
    });
</script>
@endsection
