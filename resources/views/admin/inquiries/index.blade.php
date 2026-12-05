@extends('layouts.adminapp')

@push('styles')
<link href="{{ asset('css/chat.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4 admin-chat">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Customer Support Chat Hub</h1>
            <p class="text-muted small mb-0">Direct 3-way support ticket chat with buyers and platform superadmin.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- 2-COLUMN DEDICATED CHAT WORKSPACE -->
    <div class="card chat-hub-card border-0 shadow-sm mb-4">
        <div class="row chat-hub-row g-0">
            <!-- LEFT SIDEBAR: Ticket List -->
            <div class="col-md-5 col-lg-4 chat-sidebar-col">
                <div class="chat-sidebar-header">
                    <form action="{{ route('admin.inquiries.index') }}" method="GET" class="position-relative">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                        <input type="text" name="search" class="form-control chat-ticket-search" placeholder="Search customer, subject..." value="{{ request('search') }}">
                    </form>
                </div>
                <div class="chat-sidebar-tickets">
                    @forelse($inquiries as $inq)
                        @php
                            $isActive = ($selectedInquiry && $selectedInquiry->id === $inq->id);
                            $lastMsg = $inq->last_message_preview;
                        @endphp
                        <a href="{{ route('admin.inquiries.index', ['inquiry' => $inq->id]) }}" class="chat-ticket-item {{ $isActive ? 'active' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="chat-ticket-title">{{ $inq->subject }}</div>
                                <div>
                                    @if($inq->status === 'open')
                                        <span class="badge bg-warning text-dark extra-small rounded-pill">Open</span>
                                    @elseif($inq->status === 'replied')
                                        <span class="badge bg-success extra-small rounded-pill">Replied</span>
                                    @else
                                        <span class="badge bg-secondary extra-small rounded-pill">Closed</span>
                                    @endif
                                </div>
                            </div>
                            <div class="chat-ticket-preview">
                                <strong class="text-body-secondary">{{ $lastMsg->sender_name }}:</strong> {{ $lastMsg->message }}
                            </div>
                            <div class="d-flex justify-content-between align-items-center extra-small text-muted">
                                <span><i class="bi bi-person me-1"></i> {{ $inq->name }}</span>
                                <span>{{ \Carbon\Carbon::parse($lastMsg->created_at)->diffForHumans() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            <i class="bi bi-chat-left-dots fs-1 d-block mb-2 opacity-50"></i>
                            No customer inquiries found.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- RIGHT MAIN AREA: Selected Chat Thread -->
            <div class="col-md-7 col-lg-8 chat-main-col">
                @if($selectedInquiry)
                    <!-- Chat Header -->
                    <div class="chat-main-header">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="fw-bold mb-0 text-body">{{ $selectedInquiry->subject }}</h5>
                                <span class="badge bg-primary bg-opacity-10 text-primary extra-small">#INQ-{{ $selectedInquiry->id }}</span>
                            </div>
                            <div class="extra-small text-muted mt-1">
                                Customer: <strong>{{ $selectedInquiry->name }}</strong> ({{ $selectedInquiry->email }})
                                @if($selectedInquiry->project) &bull; Project: <a href="{{ route('projects.show', $selectedInquiry->project->slug) }}" target="_blank" class="text-primary text-decoration-none">{{ $selectedInquiry->project->title }}</a> @endif
                            </div>
                        </div>
                        <div>
                            @if($selectedInquiry->status === 'open')
                                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill"><i class="bi bi-clock me-1"></i> Open</span>
                            @elseif($selectedInquiry->status === 'replied')
                                <span class="badge bg-success px-3 py-2 rounded-pill"><i class="bi bi-check-circle me-1"></i> Replied</span>
                            @else
                                <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="bi bi-x-circle me-1"></i> Closed</span>
                            @endif
                        </div>
                    </div>

                    <!-- Scrollable Chat Body -->
                    <div class="chat-main-body" id="sellerChatThread">
                        @foreach($selectedInquiry->conversation as $msg)
                            @php
                                $isMe = ($msg->sender_type === 'admin');
                            @endphp
                            <div class="chat-msg-row {{ $isMe ? 'chat-msg-right' : 'chat-msg-left' }}">
                                <div class="chat-avatar {{ $isMe ? 'bg-primary text-white' : ($msg->sender_type === 'superadmin' ? 'bg-warning text-dark' : 'bg-secondary text-white') }}">
                                    {{ strtoupper(substr($msg->sender_name, 0, 1)) }}
                                </div>
                                <div class="d-flex flex-column">
                                    <div class="chat-meta">
                                        <span class="fw-semibold">{{ $msg->sender_name }}</span>
                                        @if($msg->sender_type === 'admin')
                                            <span class="badge bg-primary-subtle text-primary extra-small">Seller (You)</span>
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

                    <!-- Sticky Reply Composer -->
                    <div class="chat-composer-footer">
                        <form action="{{ route('admin.inquiries.reply', $selectedInquiry->id) }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="reply" class="form-control rounded-start-pill ps-4 py-2" placeholder="Type a response to the customer..." required>
                                <button type="submit" class="btn btn-primary rounded-end-pill px-4 fw-medium">
                                    <i class="bi bi-send-fill me-1"></i> Send Reply
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted p-4">
                        <i class="bi bi-chat-left-dots fs-1 mb-3 opacity-50 text-primary"></i>
                        <h5>No Inquiry Selected</h5>
                        <p class="small text-center max-w-400">Select a customer inquiry from the left sidebar to start chatting.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatThread = document.getElementById('sellerChatThread');
        if (chatThread) {
            chatThread.scrollTop = chatThread.scrollHeight;
        }
    });
</script>
@endsection
