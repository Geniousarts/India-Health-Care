<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
     @php
    $template = App\Models\SiteSetting::select(     
        'site_title','logo'        
         )->find(1);
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | {{ $template->site_title }} </title>
    <meta name="description" content="@yield('meta_description', 'Find the best doctors, hospitals and healthcare services. Book appointments online.')">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --mp-primary: #00478d;
            --mp-primary-rgb: 0,71,141;
            --mp-primary-dark: #003063;
            --mp-secondary: #006a6a;
            --mp-secondary-light: #87f4f4;
            --mp-bg: #f6faff;`
            --mp-surface: #ffffff;
            --mp-surface-low: #f0f4fa;
            --mp-surface-high: #e4e8ef;
            --mp-on-surface: #171c20;
            --mp-on-surface-variant: #424752;
            --mp-outline: #c2c6d4;
        }

        body {
            font-family: 'Manrope', sans-serif;
            background: var(--mp-bg);
            color: var(--mp-on-surface);
            overflow-x: hidden;
        }

        h1,h2,h3,h4,h5,h6,.ff-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        ::selection {
            background: rgba(0,71,141,0.12);
            color: var(--mp-primary-dark);
        }

        a {
            transition: color 0.2s ease;
        }

        /* Theme Colors */
        .text-primary { color: var(--mp-primary) !important; }
        .bg-primary { background-color: var(--mp-primary) !important; }
        .btn-primary {
            --bs-btn-bg: var(--mp-primary);
            --bs-btn-border-color: var(--mp-primary);
            --bs-btn-hover-bg: #003a73;
            --bs-btn-hover-border-color: #003a73;
        }
        .btn-outline-primary {
            --bs-btn-color: var(--mp-primary);
            --bs-btn-border-color: var(--mp-primary);
            --bs-btn-hover-bg: var(--mp-primary);
            --bs-btn-hover-border-color: var(--mp-primary);
        }
        .text-secondary { color: var(--mp-secondary) !important; }
        .bg-secondary { background-color: var(--mp-secondary) !important; }
        .bg-surface { background-color: var(--mp-surface) !important; }
        .bg-surface-low { background-color: var(--mp-surface-low) !important; }
        .text-on-surface { color: var(--mp-on-surface) !important; }
        .text-on-surface-variant { color: var(--mp-on-surface-variant) !important; }
        .border-outline { border-color: var(--mp-outline) !important; }

        /* Gradients */
        .gradient-text {
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .gradient-bg {
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-primary-dark)) !important;
        }
        .gradient-bg-secondary {
            background: linear-gradient(135deg, var(--mp-secondary), #004f50) !important;
        }
        .section-divider {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, var(--mp-primary), var(--mp-secondary));
            border-radius: 9999px;
            margin: 0 auto 1.5rem;
        }

        /* Navbar Premium */
        .navbar-premium {
            background: rgba(255,255,255,0.82);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid rgba(194,198,212,0.2);
            transition: background 0.3s ease;
        }
        .navbar-premium.scrolled {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 8px 32px rgba(0,94,184,0.08);
        }
        .navbar .nav-link {
            color: var(--mp-on-surface-variant);
            font-weight: 600;
            font-size: 0.875rem;
            padding: 0.5rem 0.75rem;
        }
        .navbar .nav-link:hover,
        .navbar .nav-link.active {
            color: var(--mp-primary) !important;
        }
        .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            font-size: 1.5rem;
        }

        /* Cards */
        .card {
            border-color: var(--mp-outline);
            background: var(--mp-surface);
            box-shadow: 0 4px 20px rgba(0,94,184,0.05);
            border-radius: 0.75rem;
        }
        .card-premium {
            border: 1px solid rgba(194,198,212,0.3);
            border-radius: 0.75rem;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .card-premium:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,94,184,0.08);
        }

        /* Form Controls */
        .form-control, .form-select {
            border-color: var(--mp-outline);
            padding: 0.625rem 0.875rem;
            border-radius: 0.5rem;
            background: var(--mp-surface-low);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--mp-primary);
            box-shadow: 0 0 0 3px rgba(0,71,141,0.1);
        }

        /* Stats */
        .stat-item {
            text-align: center;
            padding: 1.5rem;
            border-right: 1px solid rgba(194,198,212,0.15);
        }
        .stat-item:last-child { border-right: none; }
        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--mp-primary);
            line-height: 1.1;
        }
        .stat-label {
            font-size: 0.8125rem;
            color: var(--mp-on-surface-variant);
            font-weight: 600;
            margin-top: 0.25rem;
        }

        /* Badge */
        .badge-specialty {
            background-color: var(--mp-surface-low);
            color: var(--mp-primary);
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Rating Stars */
        .rating-stars .bi-star-fill { color: #ffc107; }
        .rating-stars .bi-star { color: #ffc107; }

        /* Footer */
        .footer-premium {
            background: linear-gradient(180deg, var(--mp-surface-high), #d8dce3);
            border-top: 1px solid rgba(194,198,212,0.2);
            padding-top: 3rem;
            padding-bottom: 3rem;
        }
        .footer-premium h6 {
            font-weight: 700;
            font-size: 0.8125rem;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--mp-primary);
        }
        .footer-premium a {
            color: var(--mp-on-surface-variant);
            text-decoration: none;
            font-size: 0.875rem;
            transition: color 0.2s ease;
        }
        .footer-premium a:hover {
            color: var(--mp-primary);
        }

        /* Process Timeline */
        .process-step { text-align: center; position: relative; }
        .process-step .step-number {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-primary-dark));
            color: white;
            border-radius: 9999px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 800;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0 auto 1rem;
            position: relative;
            z-index: 1;
        }
        .process-step .step-connector {
            position: absolute;
            top: 32px;
            left: 60%;
            right: -40%;
            height: 2px;
            background: linear-gradient(90deg, var(--mp-primary), rgba(0,71,141,0.1));
            z-index: 0;
        }

        /* Testimonials */
        .testimonial-card {
            background: var(--mp-surface);
            border-radius: 0.75rem;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(0,94,184,0.05);
            border: 1px solid var(--mp-outline);
            position: relative;
        }
        .testimonial-card::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: 20px;
            font-size: 5rem;
            color: rgba(0,71,141,0.08);
            font-family: Georgia, serif;
            line-height: 1;
        }

        /* Animations */
        @keyframes float {
            0%, 100% { transform: translateY(0) scale(1); }
            50% { transform: translateY(-20px) scale(1.05); }
        }
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.5s ease;
        }
        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 32px rgba(0,94,184,0.08);
        }

        /* Category Card */
        .category-card {
            text-align: center;
            padding: 2rem 1rem;
            background: white;
            border-radius: 16px;
            border: 1px solid rgba(194,198,212,0.3);
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 32px rgba(0,94,184,0.08);
            border-color: var(--mp-primary);
        }
        .category-card:hover .category-icon {
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-primary-dark));
            color: white !important;
        }
        .category-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 1.8rem;
            color: white;
        }

        /* Doctor/Hospital Cards */
        .doctor-card .doctor-img,
        .hospital-card .hospital-img {
            width: 100%;
            height: 280px;
            object-fit: cover;
        }
        .card-img-top {
            border-radius: 0;
        }

        /* Page Header */
        .page-header {
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
            padding: 3rem 0;
        }

        /* Feature Box */
        .feature-box {
            text-align: center;
            padding: 2rem;
        }
        .feature-icon {
            width: 72px;
            height: 72px;
            background: linear-gradient(135deg, var(--mp-primary), var(--mp-secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }

        /* Insurance Partners */
        .insurance-logo {
            filter: grayscale(100%);
            opacity: 0.4;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .insurance-logo:hover {
            filter: grayscale(0);
            opacity: 1;
        }

        @media (max-width: 767.98px) {
            .stat-item {
                border-right: none;
                border-bottom: 1px solid rgba(194,198,212,0.15);
            }
            .stat-item:last-child { border-bottom: none; }
            .process-step .step-connector { display: none; }
        }
    </style>
    @yield('style')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-premium fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold ff-heading fs-4" href="{{ route('home') }}">
                <span class="gradient-text">{{ $template->site_title }} </span>
            </a>

            <div class="d-flex align-items-center gap-2 d-lg-none">
                <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
            </div>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Find Hospitals</a>
                        <ul class="dropdown-menu border shadow-sm rounded-3 p-2">
                            <li><a class="dropdown-item rounded-2" href="{{ route('front.hospitals.index') }}"><i class="bi bi-building me-2 text-primary"></i>Nearby Hospitals</a></li>
                            <li><a class="dropdown-item rounded-2" href="{{ route('front.hospitals.index') }}"><i class="bi bi-star me-2 text-primary"></i>Top Rated</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('front.doctors.index') ? 'active' : '' }}" href="{{ route('front.doctors.index') }}">Find Doctors</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Services</a>
                        <ul class="dropdown-menu border shadow-sm rounded-3 p-2">
                            <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-robot me-2 text-primary"></i>Advanced Diagnostics</a></li>
                            <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-heart-pulse me-2 text-primary"></i>Surgical Excellence</a></li>
                            <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-chat-dots me-2 text-primary"></i>Mental Wellness</a></li>
                            <li><a class="dropdown-item rounded-2" href="#"><i class="bi bi-house-heart me-2 text-primary"></i>Telehealth & Home Care</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('blogs.index') ? 'active' : '' }}" href="{{ route('blogs.index') }}">Blog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 d-none d-lg-flex">
                    <form action="{{ route('front.doctors.index') }}" method="GET" class="d-flex">
                        <input type="search" name="search" class="form-control form-control-sm me-2" placeholder="Search doctors..." style="border-radius: 20px;">
                    </form>
                    <a href="#" class="btn btn-outline-primary btn-sm fw-semibold rounded-pill px-3">Login</a>
                    <a href="#" class="btn btn-primary btn-sm fw-semibold rounded-pill px-3"><i class="bi bi-calendar-check me-1"></i>Book Now</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    @yield('content')

    <!-- Footer -->
    <footer class="footer-premium">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h4 class="mb-4">
                        <span class="gradient-text">MediPrecise</span>
                    </h4>
                    <p class="text-on-surface-variant mb-4">Your trusted platform for finding the best healthcare professionals. Connect with world-class specialists and state-of-the-art hospitals.</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h6 class="mb-4">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                        <li class="mb-2"><a href="{{ route('front.hospitals.index') }}">Hospitals</a></li>
                        <li class="mb-2"><a href="{{ route('front.doctors.index') }}">Doctors</a></li>
                        <li class="mb-2"><a href="{{ route('blogs.index') }}">Blog</a></li>
                        <li class="mb-2"><a href="#">About Us</a></li>
                    </ul>
                </div>
                <div class="col-lg-2">
                    <h6 class="mb-4">Services</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Cardiology</a></li>
                        <li class="mb-2"><a href="#">Dermatology</a></li>
                        <li class="mb-2"><a href="#">Neurology</a></li>
                        <li class="mb-2"><a href="#">Orthopedics</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h6 class="mb-4">Contact Us</h6>
                    <ul class="list-unstyled text-on-surface-variant">
                        <li class="mb-2"><i class="bi bi-geo-alt me-2"></i>123 Medical Street, City</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i>+1 234 567 890</li>
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i>info@mediprecise.com</li>
                        <li class="mb-2"><i class="bi bi-clock me-2"></i>24/7 Emergency Support</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(194,198,212,0.3);">
            <div class="row">
                <div class="col-md-6">
                    <p class="text-on-surface-variant mb-0">&copy; 2026 MediPrecise. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="me-3">Privacy Policy</a>
                    <a href="#" class="me-3">Terms of Service</a>
                    <a href="#">FAQ</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        .social-icon {
            width: 40px;
            height: 40px;
            background: var(--mp-surface-low);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--mp-on-surface-variant);
            transition: all 0.3s;
        }
        .social-icon:hover {
            background: var(--mp-primary);
            color: white;
            transform: translateY(-3px);
        }
    </style>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar-premium');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
    @yield('script')
</body>
</html>