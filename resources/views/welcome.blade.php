<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BreakdownHelp - 24/7 Location-Based Roadside Assistance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        :root {
            --brand-red: #c81e1e;
            --brand-red-dark: #9b1c1c;
            --dark-bg: #1e1e1e;
            --services-bg: #736363;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #222;
        }
        /* Top Utility Bar (Clean without Search Bar) */
        .top-utility-bar {
            background-color: #181818;
            color: #e5e7eb;
            font-size: 0.85rem;
            padding: 8px 0;
        }
        .top-utility-bar a {
            color: #e5e7eb;
            text-decoration: none;
            transition: color 0.2s;
        }
        .top-utility-bar a:hover {
            color: #f87171;
        }
        /* Main Navbar */
        .main-navbar {
            background-color: #edf5f7;
            border-bottom: 2px solid #dce7ea;
        }
        .brand-logo {
            font-weight: 900;
            letter-spacing: 0.5px;
            color: #111 !important;
            font-size: 1.35rem;
        }
        .main-navbar .nav-link {
            font-weight: 700;
            color: #1f2937 !important;
            padding: 8px 16px !important;
        }
        .main-navbar .nav-link:hover {
            color: var(--brand-red) !important;
        }
        /* Hero Section */
        .hero-section {
            background-color: var(--dark-bg);
            color: #ffffff;
            padding: 55px 0 35px 0;
        }
        .hero-title {
            font-weight: 900;
            font-size: 2.5rem;
            line-height: 1.2;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .hero-tagline-box {
            background-color: rgba(185, 55, 55, 0.45);
            border-left: 4px solid var(--brand-red);
            padding: 18px 20px;
            margin: 24px 0 30px 0;
            font-weight: 600;
            font-size: 0.95rem;
            line-height: 1.6;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        .btn-get-help {
            background-color: var(--brand-red);
            color: #fff;
            font-weight: 800;
            font-size: 1.2rem;
            padding: 14px 42px;
            border-radius: 6px;
            border: none;
            letter-spacing: 0.8px;
            transition: all 0.25s ease;
        }
        .btn-get-help:hover {
            background-color: var(--brand-red-dark);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(200, 30, 30, 0.4);
        }
        .hero-media-box {
            background: linear-gradient(135deg, #b91c1c 0%, #7f1d1d 100%);
            border-radius: 8px;
            min-height: 310px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }
        .emergency-badge-bottom {
            font-weight: 800;
            letter-spacing: 1px;
            font-size: 0.95rem;
            color: #f3f4f6;
        }
        /* Services Section */
        .services-section {
            background-color: var(--services-bg);
            padding: 55px 0 65px 0;
        }
        .services-heading {
            color: #f3f4f6;
            font-weight: 800;
            font-size: 1.85rem;
            margin-bottom: 28px;
        }
        .service-card {
            background-color: #ffffff;
            border-radius: 16px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.25);
        }
        .service-card-title {
            font-weight: 800;
            font-size: 1.3rem;
            color: #111827;
            margin-bottom: 16px;
        }
        .vehicle-mini-pill {
            background-color: #e5e7eb;
            border-radius: 10px;
            padding: 14px 8px;
            text-align: center;
            font-weight: 700;
            color: #111827;
            text-decoration: none;
            display: block;
            transition: all 0.2s;
            border: 1px solid #d1d5db;
        }
        .vehicle-mini-pill:hover {
            background-color: var(--brand-red);
            color: #ffffff;
            border-color: var(--brand-red);
        }
        /* Expanded Clean Footer */
        .main-footer {
            background-color: #161618;
            color: #d1d5db;
            padding-top: 60px;
            padding-bottom: 25px;
        }
        .footer-title {
            color: #ffffff;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 18px;
            letter-spacing: 0.4px;
        }
        .footer-link {
            color: #9ca3af;
            text-decoration: none;
            display: block;
            margin-bottom: 10px;
            font-size: 0.92rem;
            transition: color 0.2s;
        }
        .footer-link:hover {
            color: #ffffff;
        }
        .social-icon-btn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #27272a;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .social-icon-btn:hover {
            background-color: var(--brand-red);
            color: #ffffff;
            transform: translateY(-2px);
        }
        .footer-bottom {
            border-top: 1px solid #2e2e32;
            margin-top: 40px;
            padding-top: 20px;
            font-size: 0.88rem;
            color: #9ca3af;
        }
    </style>
</head>
<body>

    <!-- 1. TOP UTILITY BAR (Search Bar Removed) -->
    <div class="top-utility-bar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <span class="text-secondary"><i class="bi bi-shield-check text-success me-1"></i> Island-Wide Roadside Assistance Network</span>
            </div>
            <div class="d-flex align-items-center gap-4">
                <span><i class="bi bi-telephone-fill text-danger me-1"></i> Call (+94) 77 000 0000</span>
                <a href="#contactFooter">Contact</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="fw-bold text-warning">
                        <i class="bi bi-speedometer2 me-1"></i> My Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="fw-semibold">Sign in</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- 2. MAIN NAVIGATION BAR -->
    <nav class="navbar navbar-expand-lg main-navbar sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-logo" href="{{ route('home') }}">
                <span class="text-danger">BREAKDOWN</span>HELP
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="mainNav">
                <ul class="navbar-nav align-items-lg-center gap-2">
                    <li class="nav-item"><a class="nav-link" href="#overview">Overview</a></li>
                    <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/troubleshoot') }}">Troubleshoot Guides</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ url('/chatbot') }}">AI Assistant</a></li>

                    @auth
                        <!--<li class="nav-item ms-lg-2">
                            <a href="{{ route('dashboard') }}" class="btn btn-danger btn-sm fw-bold px-3 py-2 shadow-sm">
                                <i class="bi bi-speedometer2 me-1"></i> My Dashboard
                            </a>-->
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle fs-5 text-danger"></i>
                                <span>{{ Auth::user()->full_name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                <li>
                                    <a class="dropdown-item fw-semibold" href="{{ route('dashboard') }}">
                                        <i class="bi bi-grid-1x2 me-2 text-primary"></i> Dashboard & Requests
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST" class="mb-0">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item ms-lg-2">
                            <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm fw-bold px-3 py-2">Sign in</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- 3. HERO BANNER SECTION -->
    <section id="overview" class="hero-section">
        <div class="container">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row align-items-center g-4">
                <!-- Left Column -->
                <div class="col-lg-5">
                    <h1 class="hero-title">
                        LOCATION BASED -<br>
                        BREAKDOWN<br>
                        ASSISTANCE
                    </h1>
                    <div class="hero-tagline-box">
                        GET HELP IN EVERY BREAKDOWN SITUATION TO MAKE YOURSELF COMFORT, SAFETY AND PROVIDE REALTIME SOLUTIONS TO FIX YOUR VEHICLES
                    </div>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('requests.create') }}" class="btn btn-get-help shadow">
                            GET HELP
                        </a>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-outline-light fw-bold px-4 py-3">
                                Join as Provider
                            </a>
                        @endguest
                    </div>
                </div>

                <!-- Right Column -->
                <div class="col-lg-7">
                    <div class="hero-media-box text-center">
                        <i class="bi bi-geo-alt-fill text-warning" style="font-size: 4rem;"></i>
                        <h3 class="fw-bold mt-2">Real-Time GPS Roadside Rescue</h3>
                        <p class="text-light opacity-75 mb-3 px-md-4">
                            Instant connection to verified Mechanics & Tow Trucks within 15 km of your live breakdown location across Sri Lanka.
                        </p>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            <span class="badge bg-dark px-3 py-2"><i class="bi bi-tools text-danger me-1"></i> On-Site Repair</span>
                            <span class="badge bg-dark px-3 py-2"><i class="bi bi-truck text-warning me-1"></i> Flatbed Towing</span>
                            <span class="badge bg-dark px-3 py-2"><i class="bi bi-robot text-info me-1"></i> AI Diagnostics</span>
                        </div>
                    </div>
                    <div class="text-end mt-3">
                        <span class="emergency-badge-bottom">
                            <i class="bi bi-clock-fill text-danger me-1"></i> 24/7 EMERGENCY SERVICE
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. SERVICES SECTION -->
    <section id="services" class="services-section">
        <div class="container">
            <h2 class="services-heading">Services</h2>
            <div class="row g-4">

                <!-- Card 1: Troubleshoot Guides -->
                <div class="col-md-6">
                    <div class="service-card">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h3 class="service-card-title mb-0">Troubleshoot Guides</h3>
                                <a href="{{ url('/troubleshoot') }}" class="btn btn-sm btn-outline-dark fw-semibold">View All →</a>
                            </div>
                            <p class="text-muted small mb-3">
                                Step-by-step roadside self-fix notes & video tutorials categorized by vehicle type:
                            </p>
                        </div>
                        <div class="row g-2">
                            <div class="col-3">
                                <a href="{{ url('/troubleshoot?category=Bike') }}" class="vehicle-mini-pill">
                                    <i class="bi bi-bicycle fs-3 d-block mb-1 text-danger"></i>
                                    Bike
                                </a>
                            </div>
                            <div class="col-3">
                                <a href="{{ url('/troubleshoot?category=Three-Wheeler') }}" class="vehicle-mini-pill">
                                    <i class="bi bi-car-front fs-3 d-block mb-1 text-warning"></i>
                                    3-Wheel
                                </a>
                            </div>
                            <div class="col-3">
                                <a href="{{ url('/troubleshoot?category=Car') }}" class="vehicle-mini-pill">
                                    <i class="bi bi-car-front-fill fs-3 d-block mb-1 text-primary"></i>
                                    Car / Van
                                </a>
                            </div>
                            <div class="col-3">
                                <a href="{{ url('/troubleshoot?category=Lorry') }}" class="vehicle-mini-pill">
                                    <i class="bi bi-truck fs-3 d-block mb-1 text-success"></i>
                                    Lorry
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Find a Mechanic -->
                <div class="col-md-6">
                    <a href="{{ route('requests.create', ['service_type' => 'mechanic']) }}" class="text-decoration-none">
                        <div class="service-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="service-card-title">Find a Mechanic</h3>
                                    <p class="text-muted small mb-3">
                                        Request an expert mobile mechanic for engine, battery, brake, or puncture repairs at your spot.
                                    </p>
                                    <span class="btn btn-primary btn-sm fw-bold">Request Mechanic →</span>
                                </div>
                                <div class="text-center ps-3">
                                    <i class="bi bi-person-badge-fill text-primary" style="font-size: 5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 3: Hire a Tow Service -->
                <div class="col-md-6">
                    <a href="{{ route('requests.create', ['service_type' => 'tow_service']) }}" class="text-decoration-none">
                        <div class="service-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="service-card-title">Hire a Tow Service</h3>
                                    <p class="text-muted small mb-3">
                                        Safe, fast flatbed and wheel-lift towing recovery to your preferred garage or home.
                                    </p>
                                    <span class="btn btn-warning text-dark btn-sm fw-bold">Book Tow Truck →</span>
                                </div>
                                <div class="text-center ps-3">
                                    <i class="bi bi-truck-flatbed text-dark" style="font-size: 5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Card 4: AI Chatbot -->
                <div class="col-md-6">
                    <a href="{{ url('/chatbot') }}" class="text-decoration-none">
                        <div class="service-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3 class="service-card-title">AI Chatbot</h3>
                                    <p class="text-muted small mb-3">
                                        Describe dashboard warning lights or strange vehicle noises for instant AI troubleshooting.
                                    </p>
                                    <span class="btn btn-info text-dark btn-sm fw-bold">Start AI Diagnosis →</span>
                                </div>
                                <div class="text-center ps-3">
                                    <i class="bi bi-robot text-info" style="font-size: 5rem;"></i>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. HOW IT WORKS SECTION -->
    <section id="howItWorks" class="py-5 bg-white">
        <div class="container text-center">
            <h2 class="fw-bold mb-2">How BreakdownHelp Works</h2>
            <p class="text-muted mb-5">Fast roadside recovery in 3 simple steps</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="p-4 border rounded-4 h-100">
                        <div class="badge bg-danger rounded-circle p-3 mb-3 fs-5">1</div>
                        <h5 class="fw-bold">Pin Your GPS Location</h5>
                        <p class="text-muted small mb-0">Share your exact breakdown coordinates automatically using our interactive map.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border rounded-4 h-100">
                        <div class="badge bg-danger rounded-circle p-3 mb-3 fs-5">2</div>
                        <h5 class="fw-bold">Connect or Self-Fix</h5>
                        <p class="text-muted small mb-0">Choose a verified nearby Mechanic/Tow Truck or follow our free Troubleshoot Guides.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-4 border rounded-4 h-100">
                        <div class="badge bg-danger rounded-circle p-3 mb-3 fs-5">3</div>
                        <h5 class="fw-bold">Safe Recovery & Rating</h5>
                        <p class="text-muted small mb-0">Track arrival in real time, complete secure payment, and rate your service experience.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. EXPANDED READABLE FOOTER (Social Icons, Static Newsletter & Copyrights) -->
    <footer id="contactFooter" class="main-footer">
        <div class="container">
            <div class="row g-4">

                <!-- Column 1: Brand & Social Media -->
                <div class="col-lg-4 col-md-6">
                    <h4 class="fw-bold mb-3">
                        <span class="text-danger">BREAKDOWN</span><span class="text-white">HELP</span>
                    </h4>
                    <p class="small text-secondary lh-lg mb-4">
                        Your trusted 24/7 location-based vehicle breakdown assistance platform. Connecting stranded drivers with verified mechanics, tow services, and instant self-fix roadside guides.
                    </p>
                    <div class="d-flex gap-2">
                        <a href="#contactFooter" class="social-icon-btn" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        <a href="#contactFooter" class="social-icon-btn" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                        <a href="#contactFooter" class="social-icon-btn" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        <a href="#contactFooter" class="social-icon-btn" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>

                <!-- Column 2: Quick Navigation -->
                <div class="col-lg-2 col-md-6">
                    <h6 class="footer-title">Quick Links</h6>
                    <a href="#overview" class="footer-link">Home Overview</a>
                    <a href="#services" class="footer-link">Our Services</a>
                    <a href="{{ url('/troubleshoot') }}" class="footer-link">Troubleshoot Guides</a>
                    <a href="{{ url('/chatbot') }}" class="footer-link">AI Assistant</a>
                    <a href="{{ route('register') }}" class="footer-link">Partner Registration</a>
                </div>

                <!-- Column 3: Contact & Support -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">24/7 Support Desk</h6>
                    <p class="small text-secondary mb-2">
                        <i class="bi bi-geo-alt-fill text-danger me-2"></i> No. 45, Galle Road, Moratuwa, Sri Lanka
                    </p>
                    <p class="small text-secondary mb-2">
                        <i class="bi bi-telephone-fill text-danger me-2"></i> +94 77 000 0000
                    </p>
                    <p class="small text-secondary mb-2">
                        <i class="bi bi-whatsapp text-success me-2"></i> +94 77 000 0000 (WhatsApp)
                    </p>
                    <p class="small text-secondary mb-0">
                        <i class="bi bi-envelope-fill text-danger me-2"></i> support@breakdownhelp.lk
                    </p>
                </div>

                <!-- Column 4: Static Newsletter & Safety Tips -->
                <div class="col-lg-3 col-md-6">
                    <h6 class="footer-title">Roadside Safety Newsletter</h6>
                    <p class="small text-secondary mb-3">
                        Subscribe to receive seasonal vehicle maintenance checklists and emergency driving tips.
                    </p>
                    <div class="input-group mb-2">
                        <input type="email" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Enter your email...">
                        <button type="button" class="btn btn-danger btn-sm fw-bold px-3" onclick="alert('Thank you for subscribing to BreakdownHelp updates!')">
                            Subscribe
                        </button>
                    </div>
                    <small class="text-secondary d-block" style="font-size: 0.78rem;">
                        We respect your privacy. No spam, only helpful road safety alerts.
                    </small>
                </div>

            </div>

            <!-- Copyrights Bottom Bar -->
            <div class="footer-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    © 2026 <strong>BreakdownHelp</strong>. All Rights Reserved.
                </div>
                <div class="d-flex gap-3">
                    <span>Privacy Policy</span>
                    <span>•</span>
                    <span>Terms of Service</span>
                    <span>•</span>
                    <span>24/7 Emergency Dispatch</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>