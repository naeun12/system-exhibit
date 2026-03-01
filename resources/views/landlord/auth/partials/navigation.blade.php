@if (session('landlord_logged_in'))
    <header class="bg-white dashboard-header py-2 px-4 d-flex justify-content-between align-items-center">
        
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-md-none rounded-circle shadow-sm" type="button" id="sidebarToggle">
                <i class="bi bi-list fs-4"></i>
            </button>
            <div class="header-title-wrapper">
                <h4 class="mb-0 fw-bold text-dark fs-5">{{ $headerName }}</h4>
                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb mb-0" style="font-size: 0.75rem;">
                        <li class="breadcrumb-item"><a href="#" class="text-decoration-none text-muted">DormHub</a></li>
                        <li class="breadcrumb-item active text-primary" aria-current="page">{{ $headerName }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
            
            <div class="dropdown">
                <button class="btn btn-icon position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell fs-5 text-secondary"></i>
                    @if ($unread_count > 0)
                        <span class="notification-dot"></span>
                    @endif
                </button>

                <ul class="dropdown-menu dropdown-menu-end notification-card shadow-lg border-0 mt-3" aria-labelledby="notificationDropdown">
                    <li class="px-3 py-2 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Notifications</span>
                        <span class="badge bg-primary-soft text-primary rounded-pill">{{ $unread_count }} New</span>
                    </li>
                    <li><hr class="dropdown-divider opacity-50"></li>
                    
                    <div class="notification-scroll">
                        @forelse($notifications as $notif)
                            <li>
                                <a href="{{ route('notifications.landlord', ['landlord_id' => session('landlord_id')]) }}" class="dropdown-item px-3 py-2">
                                    <div class="d-flex gap-3">
                                        <div class="icon-circle bg-light-primary">
                                            <i class="bi bi-megaphone text-primary"></i>
                                        </div>
                                        <div class="text-wrap">
                                            <div class="fw-bold text-dark small">{{ $notif->title }}</div>
                                            <div class="text-muted extra-small">{{ Str::limit($notif->message, 45) }}</div>
                                        </div>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="p-4 text-center">
                                <i class="bi bi-mailbox text-muted fs-2"></i>
                                <p class="text-muted small mb-0 mt-2">All caught up!</p>
                            </li>
                        @endforelse
                    </div>

                    <li><hr class="dropdown-divider opacity-50"></li>
                    <li class="text-center">
                        <a href="{{ route('notifications.landlord', ['landlord_id' => session('landlord_id')]) }}" class="dropdown-item py-2 text-primary fw-semibold small">
                            View All Notifications
                        </a>
                    </li>
                </ul>
            </div>

            <div class="vr mx-1 d-none d-md-block opacity-25"></div>

            <div class="dropdown">
                <a class="d-flex align-items-center gap-2 text-decoration-none" href="#" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="text-end d-none d-md-block">
                        <p class="mb-0 text-dark fw-bold small">Landlord Panel</p>
                        <p class="mb-0 text-muted extra-small">Verified Host</p>
                    </div>
                    <div class="avatar-wrapper">
                        <img src="{{ asset(session('landlord_avatar')) }}" alt="Avatar" class="avatar-img shadow-sm border border-2 border-white">
                        <span class="status-indicator"></span>
                    </div>
                </a>

                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3" aria-labelledby="userDropdown">
                    <li class="px-3 py-2 d-md-none border-bottom mb-2">
                        <p class="mb-0 fw-bold">Landlord Panel</p>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ route('landlord.account.update', ['landlordId' => session('landlord_id')]) }}">
                        <i class="bi bi-person me-2"></i> Account Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>
@endif
<style>
/* Header Styles */
.dashboard-header {
    height: 70px;
    border-bottom: 1px solid #edf2f7;
}

/* Notification Styling */
.btn-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}
.btn-icon:hover {
    background-color: #f8fafc;
}

.notification-dot {
    position: absolute;
    top: 10px;
    right: 10px;
    width: 8px;
    height: 8px;
    background-color: #ef4444;
    border: 2px solid white;
    border-radius: 50%;
}

.notification-card {
    width: 320px;
    border-radius: 12px;
}

.notification-scroll {
    max-height: 280px;
    overflow-y: auto;
}

/* Avatar & Profile */
.avatar-img {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    object-fit: cover;
}

.avatar-wrapper {
    position: relative;
}

.status-indicator {
    position: absolute;
    bottom: -2px;
    right: -2px;
    width: 12px;
    height: 12px;
    background-color: #22c55e;
    border: 2px solid white;
    border-radius: 50%;
}

/* Utility Helpers */
.bg-primary-soft { background-color: #eef2ff; }
.bg-light-primary { background-color: #f1f5f9; width: 35px; height: 35px; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.extra-small { font-size: 0.7rem; }
.text-wrap { white-space: normal; }

/* Custom Scrollbar */
.notification-scroll::-webkit-scrollbar { width: 4px; }
.notification-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>