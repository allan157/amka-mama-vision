<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Amka Mama Vision') - Women Empowerment Kenya</title>
    <meta name="description" content="@yield('meta_description', 'Amka Mama Vision empowers Kenyan women through vocational training, agribusiness, and rights advocacy. Join us in building sustainable livelihoods.')">
    <meta name="keywords" content="@yield('meta_keywords', 'women empowerment Kenya, vocational training for mothers, agribusiness for women, women\'s rights advocacy Kenya')">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #E63946;  /* Vibrant red from your logo */
            --primary-dark: #C53030; /* Darker red for gradients */
            --primary-light: #FCA5A5; /* Light red for backgrounds */
            --success: #10B981;
            --info: #3B82F6;
            --warning: #F59E0B;
            --danger: #EF4444;
            --dark: #1F2937;
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1F2937;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* Red Theme Styles */
        .bg-red {
            background-color: var(--primary) !important;
        }
        
        .bg-red-gradient {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        }
        
        .text-red {
            color: var(--primary) !important;
        }
        
        .btn-red {
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-red:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(230, 57, 70, 0.3);
        }
        
        .btn-outline-red {
            background: transparent;
            border: 2px solid var(--primary);
            color: var(--primary);
            border-radius: 50px;
            padding: 10px 28px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-red:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
        }

        .navbar {
            padding: 20px 0;
            transition: all 0.3s;
        }

        .navbar.scrolled {
            background: white;
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            padding: 10px 0;
        }

        .navbar-dark .navbar-nav .nav-link {
            color: white;
            font-weight: 500;
            padding: 8px 20px;
            transition: color 0.3s;
        }

        .navbar-dark .navbar-nav .nav-link:hover {
            color: var(--primary);
        }

        .navbar-light .navbar-nav .nav-link {
            color: #1F2937;
        }

        .navbar-light .navbar-nav .nav-link:hover {
            color: var(--primary);
        }

        .section-padding {
            padding: 100px 0;
        }

        /* Hero Section */
        .hero-section {
            height: 100vh;
            min-height: 700px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-slide {
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }
        
        .hero-slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(230, 57, 70, 0.6) 0%, rgba(197, 48, 48, 0.6) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }

        /* Cards */
        .card-hover {
            transition: all 0.3s ease;
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 30px 50px rgba(230, 57, 70, 0.15);
        }

        /* Icon Circles */
        .icon-circle {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            transition: all 0.3s ease;
            background: rgba(230, 57, 70, 0.1);
            color: var(--primary);
        }

        .card:hover .icon-circle {
            background: var(--primary);
            color: white;
            transform: scale(1.1) rotate(5deg);
        }

        /* Stats Cards */
        .stats-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border-bottom: 4px solid var(--primary);
        }

        .stats-number {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 10px;
        }

        /* Footer */
        footer {
            background: #1a1a2e;
            color: white;
            padding: 60px 0 20px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .social-links a {
            display: inline-block;
            width: 40px;
            height: 40px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            text-align: center;
            line-height: 40px;
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }

        .social-links a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        /* Animations */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }

        .float-animation {
            animation: float 4s ease-in-out infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse-animation {
            animation: pulse 2s ease-in-out infinite;
        }

        /* Programme Cards */
        .programme-card {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 400px;
            cursor: pointer;
        }

        .programme-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .programme-card:hover img {
            transform: scale(1.1);
        }

        .programme-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 40px 20px 20px;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            color: white;
            transform: translateY(20px);
            transition: transform 0.3s ease;
        }

        .programme-card:hover .programme-overlay {
            transform: translateY(0);
        }

        /* Badge */
        .badge-red {
            background: rgba(230, 57, 70, 0.1);
            color: var(--primary);
            font-weight: 500;
            padding: 8px 16px;
            border-radius: 50px;
        }

        @media (max-width: 768px) {
            .section-padding {
                padding: 60px 0;
            }
            .hero-section {
                height: 80vh;
            }
            .stats-number {
                font-size: 2.5rem;
            }
        }

        /* Donate and Join buttons */
        .donate-btn {
            background: white;
            color: var(--primary) !important;
            border: 2px solid white;
            transition: all 0.3s ease;
        }

        .donate-btn i {
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .donate-btn:hover {
            background: transparent;
            color: white !important;
            border-color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.2);
        }

        .donate-btn:hover i {
            color: white !important;
        }

        .join-btn {
            background: transparent;
            color: white !important;
            border: 2px solid white;
            transition: all 0.3s ease;
        }

        .join-btn:hover {
            background: white;
            color: var(--primary) !important;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,255,255,0.2);
        }

        .join-btn:hover i {
            color: var(--primary) !important;
        }

        /* Scrolled navbar button styles */
        .navbar.scrolled .donate-btn {
            background: var(--primary);
            color: white !important;
            border-color: var(--primary);
        }

        .navbar.scrolled .donate-btn i {
            color: white !important;
        }

        .navbar.scrolled .donate-btn:hover {
            background: transparent;
            color: var(--primary) !important;
            border-color: var(--primary);
        }

        .navbar.scrolled .donate-btn:hover i {
            color: var(--primary) !important;
        }

        .navbar.scrolled .join-btn {
            background: transparent;
            color: var(--primary) !important;
            border-color: var(--primary);
        }

        .navbar.scrolled .join-btn:hover {
            background: var(--primary);
            color: white !important;
            border-color: var(--primary);
        }

        .navbar.scrolled .join-btn:hover i {
            color: white !important;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Amka Mama Vision" height="60">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('programmes') ? 'active' : '' }}" href="{{ route('programmes') }}">Programmes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('impact') ? 'active' : '' }}" href="{{ route('impact') }}">Impact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-light text-red fw-bold px-4 py-2 rounded-pill donate-btn" href="#">
                            <i class="fas fa-heart me-2 text-red"></i>Donate
                        </a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-outline-light fw-bold px-4 py-2 rounded-pill join-btn" href="{{ route('registration.create') }}">
                            <i class="fas fa-user-plus me-2"></i>Join Us
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <img src="{{ asset('images/logo-white.png') }}" alt="Amka Mama Vision" height="60" class="mb-3">
                    <p class="text-white-50">Empowering Kenyan women through vocational training, agribusiness, and rights advocacy. When a woman rises, a community flourishes.</p>
                    <div class="social-links mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('about') }}">About Us</a></li>
                        <li><a href="{{ route('programmes') }}">Programmes</a></li>
                        <li><a href="{{ route('impact') }}">Impact</a></li>
                        <li><a href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-3">Our Programmes</h5>
                    <ul class="footer-links">
                        <li><a href="{{ route('programmes') }}#tailoring">Vocational Tailoring</a></li>
                        <li><a href="{{ route('programmes') }}#agribusiness">Agribusiness</a></li>
                        <li><a href="{{ route('programmes') }}#teen-mothers">Teenage Mothers Support</a></li>
                        <li><a href="{{ route('programmes') }}#advocacy">Rights Advocacy</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-3">Contact Info</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i> Nairobi, Kenya</li>
                        <li><i class="fas fa-phone me-2"></i> +254 700 000 000</li>
                        <li><i class="fas fa-envelope me-2"></i> info@amkamamavision.co.ke</li>
                        <li><i class="fas fa-clock me-2"></i> Mon-Fri: 8:00 AM - 5:00 PM</li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-white-50">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0 text-white-50">&copy; {{ date('Y') }} Amka Mama Vision. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="#" class="text-white-50 me-3">Privacy Policy</a>
                    <a href="#" class="text-white-50">Terms of Use</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            var navbar = document.getElementById('mainNavbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
                navbar.classList.remove('navbar-dark');
                navbar.classList.add('navbar-light');
            } else {
                navbar.classList.remove('scrolled');
                navbar.classList.remove('navbar-light');
                navbar.classList.add('navbar-dark');
            }
        });

        // Flash messages auto-hide
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    </script>

    @stack('scripts')
</body>
</html>