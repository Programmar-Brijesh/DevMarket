@extends('layouts.userapp')

@section('content')
<div class="dashboard-wrapper bg-body-tertiary min-vh-100">
    <div class="d-flex w-100">
        <!-- Sidebar Component -->
        @include('partials.usersidebar')

        <!-- Main Content -->
        <main class="dashboard-main flex-grow-1 p-3 p-lg-5 overflow-x-hidden">
            <!-- Mobile Toggle -->
            <button class="btn btn-outline-secondary d-lg-none mb-4 d-flex align-items-center shadow-sm bg-body" id="mobileMenuToggle">
                <i class="bi bi-list fs-5 me-2"></i> Navigation Menu
            </button>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                <div>
                    <h1 class="h4 fw-bold text-body-emphasis mb-1">Notifications Inbox</h1>
                    <p class="text-body-secondary small mb-0">Updates on your digital purchases, order receipts, and account security alerts.</p>
                </div>
                <div class="d-flex gap-2">
                    <form action="{{ route('notifications.mark-all-read') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-sm fw-bold">
                            <i class="bi bi-check-all me-1"></i> Mark All as Read
                        </button>
                    </form>
                    <form action="{{ route('notifications.clear-all') }}" method="POST" class="d-inline" onsubmit="return confirm('Clear all notifications?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-bold">
                            <i class="bi bi-trash me-1"></i> Clear All
                        </button>
                    </form>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="list-group list-group-flush border-0">
                        @forelse($notifications as $notif)
                            <div class="list-group-item p-4 {{ $notif->read_at ? 'bg-body' : 'bg-primary bg-opacity-10' }} d-flex justify-content-between align-items-start border-bottom">
                                <div class="d-flex gap-3">
                                    <div class="rounded-circle p-2 fs-5 {{ $notif->type === 'success' ? 'bg-success bg-opacity-10 text-success' : ($notif->type === 'warning' ? 'bg-warning bg-opacity-10 text-warning' : 'bg-primary bg-opacity-10 text-primary') }}">
                                        <i class="bi {{ $notif->type === 'success' ? 'bi-check-circle-fill' : ($notif->type === 'warning' ? 'bi-shield-exclamation' : 'bi-bell-fill') }}"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-body-emphasis mb-1">{{ $notif->title }}</h6>
                                        <p class="text-body-secondary small mb-2">{{ $notif->message }}</p>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="extra-small text-body-secondary"><i class="bi bi-clock me-1"></i>{{ $notif->created_at ? $notif->created_at->diffForHumans() : 'Just now' }}</span>
                                            @if($notif->action_url)
                                                <a href="{{ $notif->action_url }}" class="btn btn-sm btn-link p-0 extra-small fw-bold text-primary text-decoration-none">View Asset <i class="bi bi-arrow-right"></i></a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    @if(!$notif->read_at)
                                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-light border text-primary rounded-circle" title="Mark as Read">
                                                <i class="bi bi-check2"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-body-secondary">
                                <i class="bi bi-bell-slash display-4 d-block mb-3 text-muted"></i>
                                You have no notifications in your inbox.
                            </div>
                        @endforelse
                    </div>
                </div>
                @if($notifications->hasPages())
                    <div class="card-footer bg-transparent py-3">
                        {{ $notifications->links() }}
                    </div>
                @endif
            </div>
        </main>
    </div>
</div>

<style>
    .extra-small {
        font-size: 0.75rem;
    }
</style>
@endsection
