@extends('layouts.superadminapp')

@section('title', 'Master Support Chat & Audit Control Center')

@push('styles')
<link href="{{ asset('css/chat.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-2 superadmin-chat">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
        <div>
            <h1 class="h4 fw-bold text-white mb-1">Master Support Chat & Audit Control Center</h1>
            <p class="text-secondary small mb-0">Inspect 3-party ticket chat threads, intervene as SuperAdmin, or execute 1-click anti-scam blocks.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Target Filter Tabs -->
    <ul class="nav nav-pills mb-3 gap-2">
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $target === 'all' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.inquiries.index', ['target' => 'all'] + request()->except('target')) }}">
                All Platform Tickets <span class="badge bg-dark ms-1">{{ $totalCount }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $target === 'superadmin' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.inquiries.index', ['target' => 'superadmin'] + request()->except('target')) }}">
                Platform Support (SuperAdmin) <span class="badge bg-dark ms-1">{{ $superadminCount }}</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link fw-semibold {{ $target === 'seller' ? 'active bg-warning text-dark' : 'text-secondary border border-secondary' }}"
               href="{{ route('superadmin.inquiries.index', ['target' => 'seller'] + request()->except('target')) }}">
                User &rarr; Seller Inquiries <span class="badge bg-dark ms-1">{{ $sellerCount }}</span>
            </a>
        </li>
    </ul>

    <!-- 2-COLUMN SUPERADMIN CHAT WORKSPACE -->
    <div class="card chat-hub-card border-secondary mb-4">
        <div class="row chat-hub-row g-0">
            <!-- LEFT SIDEBAR: Ticket Selector -->
            <div class="col-md-5 col-lg-4 chat-sidebar-col">
                <div class="chat-sidebar-header">
                    <form action="{{ route('superadmin.inquiries.index') }}" method="GET" class="position-relative">
                        <input type="hidden" name="target" value="{{ $target }}">
                        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-secondary"></i>
                        <input type="text" name="search" class="form-control bg-dark text-white border-secondary chat-ticket-search" placeholder="Search ticket, name, email..." value="{{ request('search') }}">
                    </form>
                </div>
                <div class="chat-sidebar-tickets">
                    @forelse($inquiries as $inq)
                        @php
                            $isActive = ($selectedInquiry && $selectedInquiry->id === $inq->id);
                            $lastMsg = $inq->last_message_preview;
                        @endphp
                        <a href="{{ route('superadmin.inquiries.index', ['inquiry' => $inq->id, 'target' => $target]) }}" class="chat-ticket-item {{ $isActive ? 'active' : '' }}">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div class="chat-ticket-title text-white">{{ $inq->subject }}</div>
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
                            <div class="chat-ticket-preview text-secondary">
                                <strong>{{ $lastMsg->sender_name }}:</strong> {{ $lastMsg->message }}
                            </div>
                            <div class="d-flex justify-content-between align-items-center extra-small text-secondary">
                                <span>
                                    <i class="bi bi-person me-1"></i> {{ $inq->name }}
                                    @if($inq->target_type === 'admin') (Seller: {{ $inq->admin->name ?? 'Seller' }}) @endif
                                </span>
                                <span>{{ \Carbon\Carbon::parse($lastMsg->created_at)->diffForHumans() }}</span>
                            </div>
                        </a>
                    @empty
                        <div class="p-4 text-center text-secondary small">
                            <i class="bi bi-chat-left-dots fs-1 d-block mb-2 opacity-50"></i>
                            No platform inquiries found.
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- RIGHT MAIN AREA: Audit & Master Chat Window -->
            <div class="col-md-7 col-lg-8 chat-main-col">
                @if($selectedInquiry)
                    <!-- Chat Header with Anti-Scam Dropdown -->
                    <div class="chat-main-header">
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <h5 class="fw-bold mb-0 text-white">{{ $selectedInquiry->subject }}</h5>
                                <span class="badge bg-warning text-dark extra-small">#INQ-{{ $selectedInquiry->id }}</span>
                            </div>
                            <div class="extra-small text-secondary mt-1">
                                Customer: <strong class="text-white">{{ $selectedInquiry->name }}</strong> ({{ $selectedInquiry->email }})
                                &bull; Target: <strong class="text-white">{{ strtoupper($selectedInquiry->target_type) }}</strong>
                                @if($selectedInquiry->admin) &bull; Seller: <strong class="text-white">{{ $selectedInquiry->admin->name }}</strong> @endif
                                @if($selectedInquiry->project) &bull; Project: <span class="text-warning">{{ $selectedInquiry->project->title }}</span> @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <!-- 1-Click Anti Scam Quick Actions Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-sm btn-outline-danger dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-shield-exclamation me-1"></i> Anti-Scam Actions
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end bg-dark border-secondary p-2">
                                    @if($selectedInquiry->user)
                                        <li>
                                            <form action="{{ route('superadmin.users.toggle-block', $selectedInquiry->user->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="dropdown-item text-danger small rounded py-1">
                                                    <i class="bi bi-person-x me-1"></i> Block Customer: {{ $selectedInquiry->user->name }}
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                    @if($selectedInquiry->admin)
                                        <li>
                                            <form action="{{ route('superadmin.admins.toggle-block', $selectedInquiry->admin->id) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="dropdown-item text-danger small rounded py-1">
                                                    <i class="bi bi-shield-x me-1"></i> Block Seller Admin: {{ $selectedInquiry->admin->name }}
                                                </button>
                                            </form>
                                        </li>
                                    @endif
                                </ul>
                            </div>
                            <span class="badge {{ $selectedInquiry->status === 'open' ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2 rounded-pill">
                                {{ ucfirst($selectedInquiry->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Scrollable Dark Chat Body -->
                    <div class="chat-main-body" id="superAdminChatThread">
                        @foreach($selectedInquiry->conversation as $msg)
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
                                            <span class="badge bg-warning text-dark extra-small">SuperAdmin Master</span>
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

                    <!-- Master Reply Composer -->
                    <div class="chat-composer-footer">
                        <form action="{{ route('superadmin.inquiries.reply', $selectedInquiry->id) }}" method="POST">
                            @csrf
                            <div class="input-group">
                                <input type="text" name="reply" class="form-control bg-dark text-white border-secondary rounded-start-pill ps-4 py-2" placeholder="Write a SuperAdmin master reply or intervention..." required>
                                <button type="submit" class="btn btn-warning rounded-end-pill px-4 fw-bold">
                                    <i class="bi bi-send-fill me-1"></i> Dispatch Master Reply
                                </button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-secondary p-4">
                        <i class="bi bi-shield-check fs-1 mb-3 opacity-50 text-warning"></i>
                        <h5 class="text-white">No Inquiry Selected</h5>
                        <p class="small text-center max-w-400">Select an inquiry from the sidebar list to inspect the full 3-party chat thread.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chatThread = document.getElementById('superAdminChatThread');
        if (chatThread) {
            chatThread.scrollTop = chatThread.scrollHeight;
        }
    });
</script>
@endsection
