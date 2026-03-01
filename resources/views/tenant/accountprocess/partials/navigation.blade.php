@include('tenant.accountprocess.partials.header')
<header class="sticky-top">
    <nav class="navbar navbar-expand-lg bg-white shadow-sm py-3">
        <div class="container navigation-style">
            <a class="navbar-brand d-flex align-items-center gap-2 text-black" href="{{ route('landingpage') }}">
                <img src="{{ asset('images/Logo/logo.png') }}" alt="DormHub Logo" width="55" class="d-inline-block align-text-top">
                <span class="fw-bold fs-4 logo-text" style="letter-spacing: -1px; color: #333;">DormHub</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileNav" aria-controls="mobileNav" aria-label="Toggle navigation">
                <i class="bi bi-list fs-1 text-primary"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav align-items-center gap-2">
                    <li class="nav-item">
                        <a class="nav-link custom-nav-link fw-semibold px-3" href="{{ route('landingpage') }}">
                            Home
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle custom-nav-link fw-semibold px-3"
                            href="#" id="aboutUsDropdownDesktop"
                            role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            About Us
                        </a>
                        <ul class="dropdown-menu dropdown-menu-center border-0 shadow-lg mt-3 animate__animated animate__fadeInUp"
                            style="border-radius: 15px; min-width: 180px;"
                            aria-labelledby="aboutUsDropdownDesktop">
                            <li>
                                <a class="dropdown-item py-2 px-4 rounded-3 mb-1" href="{{ route('landingpage') }}">
                                    <i class="bi bi-building-fill text-primary me-2"></i> Company Info
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2 px-4 rounded-3" href="{{ route('landingpage') }}" onclick="showOurTeam()">
                                    <i class="bi bi-people-fill text-primary me-2"></i> Our Team
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link custom-nav-link fw-semibold px-3" href="{{ route('landingpage') }}">
                            Contact Us
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link custom-nav-link fw-semibold px-3" href="{{ route('landingpage') }}">
                            FAQs
                        </a>
                    </li>
                </ul>
            </div>

            <div class="d-none d-lg-flex gap-2 ms-3">
                <a href="{{route('login-tenant')}}" class="btn btn-outline-secondary fw-bold px-4 rounded-pill shadow-sm disabled">Tenant</a>
                <a href="{{ route('landlord-Login') }}" class="btn btn-primary fw-bold px-4 rounded-pill shadow-sm" style="background: #1fb6ff; border: none;">Landlord</a>
            </div>
        </div>
    </nav>

    <div class="offcanvas offcanvas-start border-0 shadow" tabindex="-1" id="mobileNav" aria-labelledby="mobileNavLabel" style="border-top-right-radius: 25px; border-bottom-right-radius: 25px;">
        <div class="offcanvas-header p-4">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/Logo/logo.png') }}" alt="Logo" width="50">
                <span class="fw-bold fs-4">DormHub</span>
            </div>
            <button type="button" class="btn-close text-reset shadow-none" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body px-4 py-0">
            <ul class="navbar-nav gap-2">
                <li class="nav-item">
                    <a class="nav-link fs-5 fw-semibold p-3 text-dark rounded-4" href="{{ route('landingpage') }}">
                        <i class="bi bi-house-door-fill text-primary me-3"></i> Home
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fs-5 fw-semibold p-3 text-dark rounded-4" href="#"
                        id="aboutUsDropdownMobile" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside"
                        aria-expanded="false">
                        <i class="bi bi-info-circle-fill text-primary me-3"></i> About Us
                    </a>
                    <ul class="dropdown-menu border-0 bg-white ms-4" aria-labelledby="aboutUsDropdownMobile">
                        <li>
                            <a class="dropdown-item p-3 fw-medium" href="{{ route('landingpage') }}">
                                Company Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item p-3 fw-medium" href="{{ route('landingpage') }}" onclick="showOurTeam()">
                                Our Team
                            </a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5 fw-semibold p-3 text-dark rounded-4" href="{{ route('landingpage') }}">
                        <i class="bi bi-telephone-fill text-primary me-3"></i> Contact
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fs-5 fw-semibold p-3 text-dark rounded-4" href="{{ route('landingpage') }}">
                        <i class="bi bi-question-circle-fill text-primary me-3"></i> FAQs
                    </a>
                </li>
            </ul>
        </div>
        <div class="offcanvas-footer p-4 d-flex flex-column gap-3">
             <a href="{{route('login-tenant')}}" class="btn btn-outline-secondary fw-bold w-100 py-3 rounded-4 disabled">Login as Tenant</a>
             <a href="{{ route('landlord-Login') }}" class="btn btn-primary fw-bold w-100 py-3 rounded-4">Login as Landlord</a>
        </div>
    </div>
</header>

<style>
.custom-nav-link {
    color: #444;
    transition: all 0.3s ease;
    position: relative;
}
.custom-nav-link:hover {
    color: #1fb6ff !important;
}
.custom-nav-link::after {
    content: '';
    position: absolute;
    width: 0;
    height: 2px;
    bottom: 5px;
    left: 50%;
    background-color: #4edce2;
    transition: all 0.3s ease;
    transform: translateX(-50%);
}
.custom-nav-link:hover::after {
    width: 60%;
}
.navbar-toggler:focus {
    box-shadow: none;
}
.dropdown-item:hover {
    background-color: #f0faff;
    color: #1fb6ff;
}
.logo-text {
    font-family: 'Poppins', sans-serif;
}
</style>