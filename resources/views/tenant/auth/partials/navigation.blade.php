@include('tenant.auth.partials.header')

@auth('tenant')
<nav class="navbar navbar-expand-lg fixed-top shadow-sm py-2 px-lg-4" 
     style="background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(10px); border-bottom: 1px solid rgba(0,0,0,0.05);">
    <div class="container-fluid">
        
        <button class="navbar-toggler border-0 shadow-none p-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#tenantNav"
            aria-controls="tenantNav">
            <i class="bi bi-list fs-2 text-dark"></i>
        </button>

        <a class="navbar-brand d-flex align-items-center" href="#">
            <div class="logo-container bg-white rounded-circle shadow-sm d-flex align-items-center justify-content-center me-2" style="width: 45px; height: 45px;">
                <img src="{{ asset('images/Logo/logo.png') }}" alt="Logo" width="35">
            </div>
            <span class="fw-bold fs-4 text-dark tracking-tight d-none d-sm-inline">Dorm<span class="text-info">Hub</span></span>
        </a>

        <div class="collapse navbar-collapse justify-content-center" id="navbarMain">
            <ul class="navbar-nav nav-custom-pills gap-2">
                @php
                    $navItems = [
                        ['route' => 'homepage', 'label' => 'Home', 'icon' => 'house-door-fill'],
                        ['route' => 'dorm.map', 'label' => 'Explore Map', 'icon' => 'geo-alt-fill'],
                        ['route' => 'dormitories', 'label' => 'Dormitories', 'icon' => 'building'],
                        ['route' => 'tenant.message', 'label' => 'Messages', 'icon' => 'chat-left-dots-fill']
                    ];
                @endphp

                @foreach($navItems as $item)
                <li class="nav-item">
                    <a class="nav-link px-3 py-2 rounded-pill d-flex align-items-center {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                       href="{{ route($item['route'], ['tenant_id' => session('tenant_id')]) }}">
                        <i class="bi bi-{{ $item['icon'] }} me-2"></i>
                        <span>{{ $item['label'] }}</span>
                    </a>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="d-flex align-items-center gap-3 ms-auto">
            
            <div class="dropdown">
                <button class="btn btn-light rounded-circle position-relative p-0 d-flex align-items-center justify-content-center shadow-sm" 
                    style="width: 40px; height: 40px;" type="button" id="notificationDropdown" data-bs-toggle="dropdown">
                    <i class="bi bi-bell text-dark fs-5"></i>
                    @if ($unread_count > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-danger border border-white p-1">
                            <span class="visually-hidden">unread messages</span>
                        </span>
                    @endif
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-3 animate__animated animate__fadeInUp" 
                    style="width: 320px; overflow: hidden;">
                    <li class="px-3 py-3 bg-light border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">Notifications</h6>
                            <span class="badge bg-info-subtle text-info rounded-pill">{{ $unread_count }} New</span>
                        </div>
                    </li>
                    
                    <div class="notification-scroll" style="max-height: 350px; overflow-y: auto;">
                        @forelse($notifications as $notif)
                            <li>
                                <a href="{{ route('view.notifications.tenant', ['tenant_id' => session('tenant_id')]) }}" 
                                   class="dropdown-item p-3 border-bottom d-flex gap-3 {{ $loop->first ? 'bg-light-subtle' : '' }}">
                                    <div class="notif-icon bg-info-subtle text-info rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-info-circle-fill"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark small mb-0">{{ $notif->title }}</div>
                                        <p class="text-muted small mb-0 lh-sm">{{ Str::limit($notif->message, 60) }}</p>
                                    </div>
                                </a>
                            </li>
                        @empty
                            <li class="p-4 text-center">
                                <i class="bi bi-bell-slash fs-2 text-muted opacity-25 d-block mb-2"></i>
                                <span class="text-muted small">All caught up!</span>
                            </li>
                        @endforelse
                    </div>

                    <li class="p-2 text-center bg-white">
                        <a href="{{ route('view.notifications.tenant', ['tenant_id' => session('tenant_id')]) }}"
                            class="btn btn-link text-info text-decoration-none fw-bold btn-sm">View All Notifications</a>
                    </li>
                </ul>
            </div>

            <div class="dropdown">
                <a class="profile-trigger d-flex align-items-center gap-2 text-decoration-none"
                    href="#" id="userDropdown" data-bs-toggle="dropdown">
                    <div class="avatar-wrapper rounded-circle p-1 shadow-sm bg-white">
                        <img src="{{ asset('storage/' . session('profilePicUrl')) }}"
                             alt="Avatar" width="38" height="38" class="rounded-circle object-fit-cover">
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-4 mt-3 animate__animated animate__fadeIn">
                    <li class="px-3 py-2 border-bottom mb-2">
                        <span class="d-block small text-muted">Signed in as</span>
                        <span class="fw-bold text-dark">{{ session('tenant_name') ?? 'Tenant User' }}</span>
                    </li>
                    <li><a href="{{ route('tenant.update', ['tenant_id' => session('tenant_id')]) }}" class="dropdown-item py-2 px-3"><i class="bi bi-person me-2"></i>My Profile</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('tenant.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 px-3 text-danger fw-bold"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-start border-0 shadow" tabindex="-1" id="tenantNav" style="width: 280px; border-radius: 0 25px 25px 0;">
    <div class="offcanvas-header bg-info-subtle p-4">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/Logo/logo.png') }}" alt="Logo" width="50" class="me-3">
            <span class="fw-bold fs-5 text-info">DormHub</span>
        </div>
        <button type="button" class="btn-close shadow-none" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-4">
        <div class="d-flex flex-column gap-3">
            @foreach($navItems as $item)
                <a class="nav-link-mobile p-3 rounded-4 {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                   href="{{ route($item['route'], ['tenant_id' => session('tenant_id')]) }}">
                    <i class="bi bi-{{ $item['icon'] }} me-3 fs-5"></i>
                    <span class="fw-semibold">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="content-wrapper-spacing" style="padding-top: 100px;">
    @yield('content')
</div>

<style>
    /* Navbar Pills Styling */
    .nav-custom-pills .nav-link {
        color: #555;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        font-size: 0.95rem;
    }
    .nav-custom-pills .nav-link:hover {
        background: rgba(13, 202, 240, 0.1);
        color: #0dcaf0;
    }
    .nav-custom-pills .nav-link.active {
        background: #0dcaf0;
        color: white !important;
        box-shadow: 0 4px 15px rgba(13, 202, 240, 0.3);
    }

    /* Mobile Nav Link */
    .nav-link-mobile {
        text-decoration: none;
        color: #666;
        display: flex;
        align-items: center;
        transition: 0.3s;
    }
    .nav-link-mobile.active {
        background: #0dcaf0;
        color: white;
        box-shadow: 0 10px 20px rgba(13, 202, 240, 0.2);
    }

    /* Notification Styling */
    .notification-scroll::-webkit-scrollbar { width: 4px; }
    .notification-scroll::-webkit-scrollbar-thumb { background: #eee; border-radius: 10px; }
    
    .avatar-wrapper { transition: 0.3s; border: 2px solid transparent; }
    .profile-trigger:hover .avatar-wrapper { border-color: #0dcaf0; transform: scale(1.05); }

    @media (max-width: 991.98px) {
        .content-wrapper-spacing { padding-top: 85px !important; }
    }
</style>
@endauth