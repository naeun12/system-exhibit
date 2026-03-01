@include('landlord.auth.partials.header')
<div class="col-md-2 sidebar-enhanced p-3" id="sidebarMenu">
    <div class="brand-wrapper mb-4 px-2">
        <a class="navbar-brand d-flex align-items-center text-dark">
            <img src="{{ asset('images/Logo/logo.png') }}" alt="Logo" width="40" class="me-2 rounded-circle shadow-sm">
            <span class="logo-text fw-bold fs-4 tracking-tight">Dorm<span class="text-primary">Hub</span></span>
        </a>
    </div>

    <nav class="nav flex-column gap-1">
        <small class="text-uppercase text-muted fw-bold x-small mb-2 px-2">Main Menu</small>
        
        <a href="{{ route('landlord.dashboard', ['landlordId' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('landlord.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('landlord.dormanagement', ['landlordId' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('landlord.dormanagement') ? 'active' : '' }}">
            <i class="bi bi-building-add"></i>
            <span>Dorm Management</span>
        </a>

        <a href="{{ route('landlordRoomManagement', ['landlordId' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('landlordRoomManagement') ? 'active' : '' }}">
            <i class="bi bi-door-closed"></i>
            <span>Manage Rooms</span>
        </a>

        <div class="nav-item-dropdown">
            <a class="nav-link-custom justify-content-between {{ request()->routeIs('booking.*', 'reservation.*') ? 'active' : '' }}" 
               data-bs-toggle="collapse" href="#bookingMenu" role="button">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Approvals</span>
                </div>
                <i class="bi bi-chevron-down small-icon"></i>
            </a>
            <div class="collapse {{ request()->routeIs('booking.*', 'reservation.*') ? 'show' : '' }} ms-3" id="bookingMenu">
                <a href="{{ route('booking.index', ['landlord_id' => session('landlord_id')]) }}" 
                   class="nav-sub-link {{ request()->routeIs('booking.index') ? 'active' : '' }}">Bookings</a>
                <a href="{{ route('reservation.index', ['landlord_id' => session('landlord_id')]) }}" 
                   class="nav-sub-link {{ request()->routeIs('reservation.index') ? 'active' : '' }}">Reservations</a>
            </div>
        </div>

        <hr class="my-3 opacity-10">
        <small class="text-uppercase text-muted fw-bold x-small mb-2 px-2">Communication</small>

        <a href="{{ route('all.tenants.index', ['landlord_id' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('all.tenants.index') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Tenants</span>
        </a>

        <a href="{{ route('message.landlord', ['landlord_id' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('message.landlord') ? 'active' : '' }}">
            <i class="bi bi-chat-left-text"></i>
            <span>Messages</span>
            <span class="badge rounded-pill bg-danger ms-auto">3</span>
        </a>

        <a href="{{ route('notifications.landlord', ['landlord_id' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('notifications.landlord') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span>Notifications</span>
        </a>

        <hr class="my-3 opacity-10">
        
        <a href="{{ route('payment.landlord', ['landlord_id' => session('landlord_id')]) }}"
           class="nav-link-custom {{ request()->routeIs('payment.landlord') ? 'active' : '' }}">
            <i class="bi bi-shield-check"></i>
            <span>Verification</span>
        </a>
    </nav>
</div>
{{-- Highlight CSS --}}
<style>
/* Sidebar Container */
.sidebar-enhanced {
    background: #ffffff;
    min-height: 100vh;
    border-right: 1px solid #f0f0f0;
    font-family: 'Inter', sans-serif;
}

/* Custom Nav Links */
.nav-link-custom {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    color: #64748b;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s ease;
    font-weight: 500;
}

.nav-link-custom i {
    font-size: 1.2rem;
    color: #94a3b8;
    transition: color 0.3s ease;
}

/* Hover State */
.nav-link-custom:hover {
    background-color: #f8fafc;
    color: #0d6efd;
}

.nav-link-custom:hover i {
    color: #0d6efd;
}

/* Active State */
.nav-link-custom.active {
    background-color: #eef2ff;
    color: #4f46e5;
}

.nav-link-custom.active i {
    color: #4f46e5;
}

/* Sub-menu Links */
.nav-sub-link {
    display: block;
    padding: 8px 16px 8px 40px;
    color: #64748b;
    text-decoration: none;
    font-size: 0.9rem;
    border-left: 2px solid #e2e8f0;
    transition: all 0.2s;
}

.nav-sub-link:hover, .nav-sub-link.active {
    color: #4f46e5;
    border-left-color: #4f46e5;
}

/* Utilities */
.x-small {
    font-size: 0.7rem;
    letter-spacing: 0.05rem;
}

.small-icon {
    font-size: 0.8rem;
}

.tracking-tight {
    letter-spacing: -0.025em;
}
</style>