@extends('layouts.userapp')

@push('styles')
<link href="{{ asset('css/support.css') }}" rel="stylesheet">
<link href="{{ asset('css/chat.css') }}" rel="stylesheet">
@endpush

@section('content')
<div class="container-fluid py-4 support-page-container">
    <div class="row g-4">
        <!-- Main Left Sidebar -->
        <div class="col-lg-3 col-xl-2 d-none d-lg-block">
            @include('partials.usersidebar')
        </div>

        <!-- Main Support Content -->
        <div class="col-lg-9 col-xl-10">
            <!-- Header Bar -->
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom border-secondary-subtle gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="header-icon-wrapper bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 48px; height: 48px;">
                        <i class="bi bi-chat-dots-fill fs-4"></i>
                    </div>
                    <div>
                        <h2 class="h4 mb-1 fw-bold">Support Chat Workspace</h2>
                        <p class="text-body-secondary mb-0 small">Direct 3-way conversation between you, sellers, and superadmin.</p>
                    </div>
                </div>
                <div>
                    <button type="button" class="btn btn-primary px-4 py-2 fw-medium rounded-pill shadow-sm d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#createTicketModal">
                        <i class="bi bi-plus-lg"></i> Raise New Ticket
                    </button>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-4 mb-4 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- 2-COLUMN DEDICATED SUPPORT CHAT WORKSPACE -->
            <div class="card chat-hub-card border-0 shadow-sm mb-4">
                <div class="row chat-hub-row g-0">
                    <!-- LEFT SIDEBAR: Ticket List -->
                    <div class="col-md-5 col-lg-4 chat-sidebar-col">
                        <div class="chat-sidebar-header">
                            <form action="{{ route('support') }}" method="GET" class="position-relative">
                                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                                <input type="text" name="search" class="form-control chat-ticket-search" placeholder="Search ticket # or subject..." value="{{ request('search') }}">
                            </form>
                        </div>
                        <div class="chat-sidebar-tickets">
                            @forelse($inquiries as $t)
                                @php
                                    $isActive = ($selectedInquiry && $selectedInquiry->id === $t->id);
                                    $lastMsg = $t->last_message_preview;
                                @endphp
                                <a href="{{ route('support', ['inquiry' => $t->id]) }}" class="chat-ticket-item {{ $isActive ? 'active' : '' }}">
                                    <div class="d-flex justify-content-between align-items-start mb-1">
                                        <div class="chat-ticket-title">{{ $t->subject }}</div>
                                        <div>
                                            @if($t->status === 'open')
                                                <span class="badge bg-warning text-dark extra-small rounded-pill">Open</span>
                                            @elseif($t->status === 'replied')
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
                                        <span>
                                            <i class="bi bi-person me-1"></i>
                                            {{ $t->target_type === 'admin' ? ($t->admin ? $t->admin->name : 'Seller') : 'SuperAdmin' }}
                                        </span>
                                        <span>{{ \Carbon\Carbon::parse($lastMsg->created_at)->diffForHumans() }}</span>
                                    </div>
                                </a>
                            @empty
                                <div class="p-4 text-center text-muted small">
                                    <i class="bi bi-chat-left-text fs-2 d-block mb-2 opacity-50"></i>
                                    No support tickets found. Click "Raise New Ticket" to start.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- RIGHT MAIN AREA: Active Ticket Chat Window -->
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
                                        Target: <strong>{{ ucfirst($selectedInquiry->target_type) }}</strong>
                                        @if($selectedInquiry->admin) &bull; Seller: {{ $selectedInquiry->admin->name }} @endif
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

                            <!-- Chat Scrollable Body -->
                            <div class="chat-main-body" id="customerChatThread">
                                @foreach($selectedInquiry->conversation as $msg)
                                    @php
                                        $isMe = ($msg->sender_type === 'user');
                                    @endphp
                                    <div class="chat-msg-row {{ $isMe ? 'chat-msg-right' : 'chat-msg-left' }}">
                                        <div class="chat-avatar {{ $isMe ? 'bg-primary text-white' : ($msg->sender_type === 'admin' ? 'bg-info text-dark' : 'bg-warning text-dark') }}">
                                            {{ strtoupper(substr($msg->sender_name, 0, 1)) }}
                                        </div>
                                        <div class="d-flex flex-column">
                                            <div class="chat-meta">
                                                <span class="fw-semibold">{{ $msg->sender_name }}</span>
                                                @if($msg->sender_type === 'user')
                                                    <span class="badge bg-primary-subtle text-primary extra-small">You</span>
                                                @elseif($msg->sender_type === 'admin')
                                                    <span class="badge bg-info-subtle text-info-emphasis extra-small">Seller</span>
                                                @else
                                                    <span class="badge bg-warning-subtle text-warning-emphasis extra-small">SuperAdmin</span>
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

                            <!-- Sticky Chat Composer Footer -->
                            <div class="chat-composer-footer">
                                <form action="{{ route('support.reply', $selectedInquiry->id) }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="message" class="form-control rounded-start-pill ps-4 py-2" placeholder="Type a message to reply..." required>
                                        <button type="submit" class="btn btn-primary rounded-end-pill px-4 fw-medium">
                                            <i class="bi bi-send-fill me-1"></i> Send
                                        </button>
                                    </div>
                                </form>
                            </div>
                        @else
                            <!-- Empty Selection State -->
                            <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted p-4">
                                <i class="bi bi-chat-dots fs-1 mb-3 opacity-50 text-primary"></i>
                                <h5>No Ticket Selected</h5>
                                <p class="small text-center max-w-400">Select a support ticket from the sidebar to view its conversation thread or raise a new ticket above.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- MODAL: Raise New Support Ticket -->
            <div class="modal fade" id="createTicketModal" tabindex="-1" aria-labelledby="createTicketModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content border-0 shadow rounded-4">
                        <div class="modal-header border-bottom p-4">
                            <h5 class="modal-title fw-bold" id="createTicketModalLabel"><i class="bi bi-ticket-detailed me-2 text-primary"></i> Raise New Support Ticket</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body p-4">
                            <form action="{{ route('support.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-medium small">Send Inquiry To</label>
                                        <select name="target_type" class="form-select custom-input" id="modalTargetTypeSelect" required>
                                            <option value="superadmin" selected>Platform Support (SuperAdmin)</option>
                                            <option value="admin">Specific Seller (Admin)</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 d-none" id="modalSellerSelectWrapper">
                                        <label class="form-label fw-medium small">Select Seller</label>
                                        <select name="admin_id" class="form-select custom-input">
                                            <option value="" disabled selected>Choose Seller...</option>
                                            @foreach($sellers as $s)
                                                <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->username }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-medium small">Related Project (Optional)</label>
                                        <select name="project_id" class="form-select custom-input">
                                            <option value="">None / General Inquiry</option>
                                            @foreach($projects as $p)
                                                <option value="{{ $p->id }}">{{ $p->title }} (${{ number_format($p->effective_price, 2) }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-medium small">Subject</label>
                                        <input type="text" name="subject" class="form-control custom-input" placeholder="Brief summary of your issue" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-medium small">Message</label>
                                        <textarea name="message" class="form-control custom-input" placeholder="Describe your issue or question in detail..." style="height: 140px" required></textarea>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-end gap-2 mt-4">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary px-5 py-2 fw-medium rounded-pill shadow-sm d-flex align-items-center gap-2">
                                        <i class="bi bi-send-fill"></i> Submit Ticket
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const targetSelect = document.getElementById('modalTargetTypeSelect');
                    const sellerWrapper = document.getElementById('modalSellerSelectWrapper');
                    if (targetSelect && sellerWrapper) {
                        targetSelect.addEventListener('change', function () {
                            if (this.value === 'admin') {
                                sellerWrapper.classList.remove('d-none');
                            } else {
                                sellerWrapper.classList.add('d-none');
                            }
                        });
                    }

                    const chatThread = document.getElementById('customerChatThread');
                    if (chatThread) {
                        chatThread.scrollTop = chatThread.scrollHeight;
                    }

                    @if($selectedInquiry)
                        const inquiryId = {{ $selectedInquiry->id }};
                        const fetchUrl = "{{ route('support.fetch-messages', $selectedInquiry->id) }}";
                        const markSeenUrl = "{{ route('support.mark-seen', $selectedInquiry->id) }}";

                        // Mark seen on page view
                        fetch(markSeenUrl, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'X-Requested-With': 'XMLHttpRequest',
                                'Accept': 'application/json'
                            }
                        }).then(() => {
                            const redDot = document.getElementById('supportRedDot');
                            const dropdownRedDot = document.getElementById('dropdownSupportRedDot');
                            if (redDot) redDot.classList.add('d-none');
                            if (dropdownRedDot) dropdownRedDot.classList.add('d-none');
                        }).catch(() => {});

                        let lastMsgCount = {{ count($selectedInquiry->conversation) }};

                        // Poll for new messages every 3.5 seconds
                        setInterval(function () {
                            fetch(fetchUrl, {
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json'
                                }
                            })
                            .then(res => res.json())
                            .then(data => {
                                if (data.success && data.conversation) {
                                    if (data.conversation.length !== lastMsgCount) {
                                        lastMsgCount = data.conversation.length;
                                        let html = '';
                                        data.conversation.forEach(msg => {
                                            const isMe = msg.is_me;
                                            const avatarBg = isMe ? 'bg-primary text-white' : (msg.sender_type === 'admin' ? 'bg-info text-dark' : 'bg-warning text-dark');
                                            const badge = isMe ? '<span class="badge bg-primary-subtle text-primary extra-small">You</span>' : (msg.sender_type === 'admin' ? '<span class="badge bg-info-subtle text-info-emphasis extra-small">Seller</span>' : '<span class="badge bg-warning-subtle text-warning-emphasis extra-small">SuperAdmin</span>');
                                            const alignClass = isMe ? 'chat-msg-right' : 'chat-msg-left';
                                            const initial = msg.sender_name ? msg.sender_name.charAt(0).toUpperCase() : 'U';

                                            html += `
                                                <div class="chat-msg-row ${alignClass}">
                                                    <div class="chat-avatar ${avatarBg}">
                                                        ${initial}
                                                    </div>
                                                    <div class="d-flex flex-column">
                                                        <div class="chat-meta">
                                                            <span class="fw-semibold">${msg.sender_name}</span>
                                                            ${badge}
                                                            <span class="chat-time text-muted ms-1">${msg.created_at}</span>
                                                        </div>
                                                        <div class="chat-bubble">
                                                            ${msg.message}
                                                        </div>
                                                    </div>
                                                </div>
                                            `;
                                        });
                                        chatThread.innerHTML = html;
                                        chatThread.scrollTop = chatThread.scrollHeight;
                                    }
                                }
                            })
                            .catch(() => {});
                        }, 3500);
                    @endif
                });
            </script>
        </div>
    </div>
</div>
@endsection