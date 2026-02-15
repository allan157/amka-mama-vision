@extends('frontend.layouts.app')

@section('meta_title', 'Women Empowerment Kenya | Amka Mama Vision')
@section('meta_description', 'Amka Mama Vision empowers Kenyan women through vocational training, agribusiness, and rights advocacy. Join us in building sustainable livelihoods.')

@section('content')
<!-- Hero Section with Video Background Effect -->
<section class="hero-section">
    <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel">
        <div class="carousel-inner h-100">
            <!-- Slide 1: Tailoring -->
            <div class="carousel-item active h-100">
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-tailoring.jpg') }}');">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-8 text-white hero-content">
                                <span class="badge bg-white text-red px-4 py-2 mb-4 rounded-pill fs-6">
                                    <i class="fas fa-tshirt me-2"></i>Vocational Training
                                </span>
                                <h1 class="display-3 fw-bold mb-4">When a Woman Rises, <br>a Community Flourishes</h1>
                                <p class="lead mb-4 fs-4">Empowering Kenyan women through skills, dignity, and sustainable opportunities.</p>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="{{ route('registration.create') }}" class="btn btn-red btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-user-plus me-2"></i>Join the Movement
                                    </a>
                                    <a href="#impact" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-play-circle me-2"></i>See Our Impact
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 2: Agribusiness -->
            <div class="carousel-item h-100">
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-farming.jpg') }}');">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-8 text-white hero-content">
                                <span class="badge bg-white text-red px-4 py-2 mb-4 rounded-pill fs-6">
                                    <i class="fas fa-seedling me-2"></i>Agribusiness
                                </span>
                                <h1 class="display-3 fw-bold mb-4">Cultivating Prosperity, <br>Sustaining Communities</h1>
                                <p class="lead mb-4 fs-4">Training women in climate-smart farming for food security and income.</p>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="{{ route('programmes') }}#agribusiness" class="btn btn-red btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-leaf me-2"></i>Learn More
                                    </a>
                                    <a href="{{ route('registration.create') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-arrow-right me-2"></i>Apply Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Slide 3: Teen Mothers Support -->
            <div class="carousel-item h-100">
                <div class="hero-slide" style="background-image: url('{{ asset('images/hero-teen-mothers.jpg') }}');">
                    <div class="container h-100">
                        <div class="row h-100 align-items-center">
                            <div class="col-lg-8 text-white hero-content">
                                <span class="badge bg-white text-red px-4 py-2 mb-4 rounded-pill fs-6">
                                    <i class="fas fa-heart me-2"></i>Teenage Mothers Support
                                </span>
                                <h1 class="display-3 fw-bold mb-4">A Second Chance, <br>A Brighter Future</h1>
                                <p class="lead mb-4 fs-4">Holistic support for young mothers to rebuild their lives with dignity.</p>
                                <div class="d-flex gap-3 flex-wrap">
                                    <a href="{{ route('programmes') }}#teen-mothers" class="btn btn-red btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-hands-helping me-2"></i>Get Support
                                    </a>
                                    <a href="#stories" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                                        <i class="fas fa-star me-2"></i>Read Stories
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Carousel Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bg-red rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon bg-red rounded-circle p-3" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
        
        <!-- Carousel Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
    </div>
</section>

<!-- Impact Stats Strip -->
<section class="bg-red-gradient py-5" id="impact">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="text-center text-white">
                    <i class="fas fa-users fa-3x mb-3 opacity-75"></i>
                    <div class="h2 fw-bold mb-1 counter">{{ $stats['trained'] }}+</div>
                    <p class="mb-0 opacity-75">Women Empowered</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center text-white">
                    <i class="fas fa-child fa-3x mb-3 opacity-75"></i>
                    <div class="h2 fw-bold mb-1 counter">{{ $stats['teen_mothers'] }}+</div>
                    <p class="mb-0 opacity-75">Teen Mothers Supported</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center text-white">
                    <i class="fas fa-store fa-3x mb-3 opacity-75"></i>
                    <div class="h2 fw-bold mb-1 counter">{{ $stats['enterprises'] }}+</div>
                    <p class="mb-0 opacity-75">Women-Led Businesses</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="text-center text-white">
                    <i class="fas fa-map-marked-alt fa-3x mb-3 opacity-75"></i>
                    <div class="h2 fw-bold mb-1 counter">{{ $stats['communities'] }}+</div>
                    <p class="mb-0 opacity-75">Communities Reached</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Welcome Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <img src="{{ asset('images/welcome-image.jpg') }}" alt="Amka Mama Vision women" class="img-fluid rounded-4 shadow-lg">
                    <div class="position-absolute bottom-0 end-0 bg-white p-4 rounded-4 shadow-lg" style="transform: translate(20px, 20px);">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo" height="50" class="me-3">
                            <div>
                                <h5 class="fw-bold text-red mb-1">Since 2015</h5>
                                <p class="small text-muted mb-0">Transforming lives daily</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge-red px-4 py-2 rounded-pill mb-4 d-inline-block">
                    <i class="fas fa-heart text-red me-2"></i>Welcome to Amka Mama Vision
                </span>
                <h2 class="display-5 fw-bold mb-4">We Believe Every Woman <br>Has the Power to Rise</h2>
                <p class="lead text-muted mb-4">Across Kenya, millions of women face systemic barriers, yet within every challenge lies extraordinary resilience. We bridge the gap between potential and opportunity.</p>
                
                <div class="row g-4 mt-4">
                    <div class="col-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="icon-circle" style="width: 50px; height: 50px;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-1">Skills Training</h6>
                                <p class="small text-muted">Marketable vocational skills</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="icon-circle" style="width: 50px; height: 50px;">
                                    <i class="fas fa-hand-holding-heart"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-1">Mentorship</h6>
                                <p class="small text-muted">Ongoing support & guidance</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="icon-circle" style="width: 50px; height: 50px;">
                                    <i class="fas fa-seedling"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-1">Sustainable Farming</h6>
                                <p class="small text-muted">Climate-smart agriculture</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <div class="icon-circle" style="width: 50px; height: 50px;">
                                    <i class="fas fa-gavel"></i>
                                </div>
                            </div>
                            <div class="ms-3">
                                <h6 class="fw-bold mb-1">Rights Advocacy</h6>
                                <p class="small text-muted">Legal awareness & protection</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="{{ route('about') }}" class="btn btn-red rounded-pill px-5 py-3">
                        Learn Our Story <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission Pillars -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-red px-4 py-2 rounded-pill mb-4 d-inline-block">
                <i class="fas fa-bullseye text-red me-2"></i>Our Mission
            </span>
            <h2 class="display-5 fw-bold mb-3">How We Empower Women</h2>
            <p class="lead text-muted col-lg-8 mx-auto">Three interconnected pillars creating sustainable change</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-hover p-5 text-center bg-white">
                    <div class="icon-circle mb-4">
                        <i class="fas fa-tshirt fa-3x"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Vocational Tailoring</h3>
                    <p class="text-muted mb-4">Comprehensive 9-month training in garment production, pattern making, and fashion entrepreneurship.</p>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">450+ Graduates</span>
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Startup Kit</span>
                    </div>
                    <a href="{{ route('programmes') }}#tailoring" class="btn btn-outline-red rounded-pill px-4">
                        Learn More <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-hover p-5 text-center bg-white">
                    <div class="icon-circle mb-4">
                        <i class="fas fa-seedling fa-3x"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Agribusiness</h3>
                    <p class="text-muted mb-4">Climate-smart farming techniques, value addition, and market access for women farmers.</p>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">12 Cooperatives</span>
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Market Links</span>
                    </div>
                    <a href="{{ route('programmes') }}#agribusiness" class="btn btn-outline-red rounded-pill px-4">
                        Learn More <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-hover p-5 text-center bg-white">
                    <div class="icon-circle mb-4">
                        <i class="fas fa-hands-helping fa-3x"></i>
                    </div>
                    <h3 class="h4 fw-bold mb-3">Teen Mothers Support</h3>
                    <p class="text-muted mb-4">Holistic care, counselling, education, and economic empowerment for young mothers.</p>
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">800+ Supported</span>
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Childcare</span>
                    </div>
                    <a href="{{ route('programmes') }}#teen-mothers" class="btn btn-outline-red rounded-pill px-4">
                        Learn More <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Programmes -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-8" data-aos="fade-right">
                <span class="badge-red px-4 py-2 rounded-pill mb-4 d-inline-block">
                    <i class="fas fa-star text-red me-2"></i>Featured Programmes
                </span>
                <h2 class="display-5 fw-bold mb-3">Pathways to Economic Independence</h2>
                <p class="lead text-muted">Comprehensive programmes designed for real-world impact</p>
            </div>
            <div class="col-md-4 text-md-end" data-aos="fade-left">
                <a href="{{ route('programmes') }}" class="btn btn-outline-red rounded-pill px-4 py-2">
                    View All <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="programme-card">
                    <img src="{{ asset('images/programme-tailoring.jpg') }}" alt="Tailoring programme">
                    <div class="programme-overlay">
                        <h4 class="fw-bold mb-2">Tailoring & Fashion</h4>
                        <p class="small mb-3">9-month comprehensive training with startup toolkit</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-white text-red px-3 py-2">Next intake: March 2026</span>
                            <a href="{{ route('registration.create') }}" class="btn btn-sm btn-red rounded-pill">
                                Apply <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="programme-card">
                    <img src="{{ asset('images/programme-farming.jpg') }}" alt="Agribusiness programme">
                    <div class="programme-overlay">
                        <h4 class="fw-bold mb-2">Agribusiness</h4>
                        <p class="small mb-3">Climate-smart farming and market access training</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-white text-success px-3 py-2">12 active cooperatives</span>
                            <a href="{{ route('registration.create') }}" class="btn btn-sm btn-red rounded-pill">
                                Join <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="programme-card">
                    <img src="{{ asset('images/programme-teen.jpg') }}" alt="Teen mothers support">
                    <div class="programme-overlay">
                        <h4 class="fw-bold mb-2">Teenage Mothers</h4>
                        <p class="small mb-3">Holistic support, counselling, and skills training</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-white text-danger px-3 py-2">800+ young mothers</span>
                            <a href="{{ route('registration.create') }}" class="btn btn-sm btn-red rounded-pill">
                                Get help <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories -->
<section class="section-padding bg-light" id="stories">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-red px-4 py-2 rounded-pill mb-4 d-inline-block">
                <i class="fas fa-quote-right text-red me-2"></i>Success Stories
            </span>
            <h2 class="display-5 fw-bold mb-3">Women Who Have Risen</h2>
            <p class="lead text-muted col-lg-8 mx-auto">Real stories of transformation from our community</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-hover bg-white p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ asset('images/story-grace.jpg') }}" alt="Grace" class="rounded-circle me-3" style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h5 class="fw-bold mb-1">Grace A.</h5>
                            <p class="small text-muted mb-0">Kisumu County</p>
                        </div>
                    </div>
                    <p class="text-muted mb-3">"After my husband passed, I didn't know how I would feed my three children. The agribusiness training changed everything. I now grow tomatoes commercially and employ two other women."</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Agribusiness</span>
                        <span class="text-red"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-hover bg-white p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ asset('images/story-amina.jpg') }}" alt="Amina" class="rounded-circle me-3" style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h5 class="fw-bold mb-1">Amina M.</h5>
                            <p class="small text-muted mb-0">Mombasa</p>
                        </div>
                    </div>
                    <p class="text-muted mb-3">"I became a mother at 16 and thought my life was over. Amka Mama didn't judge me—they taught me tailoring, helped me open a small shop, and now I'm saving to become a fashion designer."</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Tailoring</span>
                        <span class="text-red"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-hover bg-white p-4">
                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ asset('images/story-jane.jpg') }}" alt="Jane" class="rounded-circle me-3" style="width: 70px; height: 70px; object-fit: cover;">
                        <div>
                            <h5 class="fw-bold mb-1">Jane N.</h5>
                            <p class="small text-muted mb-0">Nairobi</p>
                        </div>
                    </div>
                    <p class="text-muted mb-3">"After escaping a difficult marriage, I joined the tailoring programme. Today, I run a cooperative of 15 women and we supply uniforms to three schools in Kibera. My children are back in school."</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-red bg-opacity-10 text-red px-3 py-2">Cooperative</span>
                        <span class="text-red"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="{{ route('impact') }}" class="btn btn-red rounded-pill px-5 py-3">
                Read More Stories <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="section-padding bg-red-gradient text-white position-relative overflow-hidden">
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-10">
        <i class="fas fa-quote-right fa-10x position-absolute bottom-0 end-0"></i>
    </div>
    <div class="container position-relative">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold mb-4">Join the Movement for Women's Empowerment</h2>
                <p class="lead mb-5">Whether you're a donor, partner, or volunteer, your support enables us to reach more women with life-changing opportunities.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="#" class="btn btn-light btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-heart text-red me-2"></i>Donate Now
                    </a>
                    <a href="#" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-handshake me-2"></i>Partner With Us
                    </a>
                    <a href="{{ route('registration.create') }}" class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill">
                        <i class="fas fa-hands-helping me-2"></i>Volunteer
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="text-center mb-4">
            <p class="text-muted mb-0">Trusted by leading organizations</p>
        </div>
        <div class="row justify-content-center align-items-center g-4">
            <div class="col-4 col-md-2">
                <img src="{{ asset('images/partner-unwomen.png') }}" alt="UN Women" class="img-fluid grayscale opacity-50 hover-opacity-100 transition" style="filter: grayscale(100%); transition: all 0.3s;">
            </div>
            <div class="col-4 col-md-2">
                <img src="{{ asset('images/partner-fida.png') }}" alt="FIDA Kenya" class="img-fluid grayscale opacity-50 hover-opacity-100 transition" style="filter: grayscale(100%);">
            </div>
            <div class="col-4 col-md-2">
                <img src="{{ asset('images/partner-greenbelt.png') }}" alt="Green Belt Movement" class="img-fluid grayscale opacity-50 hover-opacity-100 transition" style="filter: grayscale(100%);">
            </div>
            <div class="col-4 col-md-2">
                <img src="{{ asset('images/partner-usaid.png') }}" alt="USAID" class="img-fluid grayscale opacity-50 hover-opacity-100 transition" style="filter: grayscale(100%);">
            </div>
            <div class="col-4 col-md-2">
                <img src="{{ asset('images/partner-safaricom.png') }}" alt="Safaricom" class="img-fluid grayscale opacity-50 hover-opacity-100 transition" style="filter: grayscale(100%);">
            </div>
        </div>
    </div>
</section>

<!-- Newsletter -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="card border-0 shadow-lg rounded-4">
                    <div class="card-body p-5 text-center">
                        <div class="icon-circle mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-envelope-open-text fa-3x"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-3">Stay Connected</h3>
                        <p class="text-muted mb-4">Subscribe to our newsletter for updates on programmes and impact stories.</p>
                        <form class="d-flex gap-2">
                            <input type="email" class="form-control form-control-lg rounded-pill" placeholder="Your email address">
                            <button type="submit" class="btn btn-red rounded-pill px-4">
                                Subscribe
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Counter animation
    function animateCounter(element) {
        const target = parseInt(element.innerText.replace(/[+,]/g, ''));
        let current = 0;
        const increment = target / 50;
        const timer = setInterval(() => {
            current += increment;
            if (current >= target) {
                element.innerText = target + '+';
                clearInterval(timer);
            } else {
                element.innerText = Math.ceil(current) + '+';
            }
        }, 30);
    }

    // Trigger counters when they come into view
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const counters = entry.target.querySelectorAll('.counter');
                counters.forEach(counter => animateCounter(counter));
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    // Observe the stats strip
    const statsStrip = document.querySelector('.bg-red-gradient');
    if (statsStrip) {
        observer.observe(statsStrip);
    }
    
    // Initialize carousel with longer interval
    var heroCarousel = new bootstrap.Carousel(document.getElementById('heroCarousel'), {
        interval: 6000,
        pause: 'hover',
        wrap: true
    });
    
    // Grayscale hover effect
    document.querySelectorAll('.grayscale').forEach(img => {
        img.addEventListener('mouseenter', function() {
            this.style.filter = 'grayscale(0%)';
            this.style.opacity = '1';
        });
        img.addEventListener('mouseleave', function() {
            this.style.filter = 'grayscale(100%)';
            this.style.opacity = '0.5';
        });
    });
</script>
@endpush
@endsection