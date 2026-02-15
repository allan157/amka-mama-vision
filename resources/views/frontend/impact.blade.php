@extends('frontend.layouts.app')

@section('title', 'Our Impact - Amka Mama Vision')

@section('content')
<!-- Hero Section -->
<section class="impact-hero d-flex align-items-center">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <div class="hero-badge" data-aos="fade-up">
                    <i class="fas fa-chart-line me-2"></i>Measuring Change
                </div>
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">
                    Our Impact
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">
                    Real numbers, real stories, real change in the lives of Kenyan women
                </p>
                <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Impact</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Key Impact Stats -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Impact at a Glance</span>
            <h2 class="display-5 fw-bold mb-3">Making a Difference Since 2015</h2>
            <p class="lead text-muted">Every number represents a woman whose life has been transformed</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 col-6" data-aos="zoom-in">
                <div class="impact-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number counter">15,000+</div>
                    <div class="stat-label">Women Served</div>
                    <div class="stat-description">Direct beneficiaries</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="50">
                <div class="impact-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="stat-number counter">20+</div>
                    <div class="stat-label">Counties</div>
                    <div class="stat-description">Across Kenya</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="impact-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="stat-number counter">850+</div>
                    <div class="stat-label">Girls in School</div>
                    <div class="stat-description">Scholarship recipients</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="150">
                <div class="impact-stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="stat-number counter">1,500+</div>
                    <div class="stat-label">Businesses Started</div>
                    <div class="stat-description">Women entrepreneurs</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Year Over Year Growth -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <span class="story-badge">Our Growth</span>
                <h2 class="display-5 fw-bold mb-4">Year Over Year <span class="text-primary">Impact</span></h2>
                <p class="text-muted mb-4">Since our founding in 2015, we've consistently expanded our reach and deepened our impact across Kenya. Each year, more women gain access to opportunities that transform their lives.</p>
                
                <div class="growth-card mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="growth-year">2024</span>
                        <span class="growth-value">15,000 women</span>
                    </div>
                    <div class="growth-bar">
                        <div class="growth-fill" style="width: 100%"></div>
                    </div>
                </div>
                
                <div class="growth-card mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="growth-year">2023</span>
                        <span class="growth-value">12,500 women</span>
                    </div>
                    <div class="growth-bar">
                        <div class="growth-fill" style="width: 83%"></div>
                    </div>
                </div>
                
                <div class="growth-card mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="growth-year">2022</span>
                        <span class="growth-value">9,800 women</span>
                    </div>
                    <div class="growth-bar">
                        <div class="growth-fill" style="width: 65%"></div>
                    </div>
                </div>
                
                <div class="growth-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="growth-year">2021</span>
                        <span class="growth-value">7,200 women</span>
                    </div>
                    <div class="growth-bar">
                        <div class="growth-fill" style="width: 48%"></div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="impact-map-container">
                    <h3 class="h4 mb-4 text-center">Where We Work</h3>
                    <p class="text-muted text-center mb-4">Active in 20+ counties across Kenya</p>
                    
                    <!-- Simple Map Representation -->
                    <div class="text-center mb-4">
                        <img src="/images/kenya-map-outline.svg" alt="Kenya Map" class="img-fluid" style="max-height: 300px;">
                    </div>
                    
                    <div class="map-grid">
                        <div class="region-item">
                            <div class="region-name">Nairobi</div>
                            <div class="region-count">2,500+</div>
                        </div>
                        <div class="region-item">
                            <div class="region-name">Kiambu</div>
                            <div class="region-count">1,800+</div>
                        </div>
                        <div class="region-item">
                            <div class="region-name">Kisumu</div>
                            <div class="region-count">1,600+</div>
                        </div>
                        <div class="region-item">
                            <div class="region-name">Mombasa</div>
                            <div class="region-count">1,400+</div>
                        </div>
                        <div class="region-item">
                            <div class="region-name">Nakuru</div>
                            <div class="region-count">1,300+</div>
                        </div>
                        <div class="region-item">
                            <div class="region-name">Uasin Gishu</div>
                            <div class="region-count">1,100+</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Categories -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Impact Areas</span>
            <h2 class="display-5 fw-bold mb-3">Comprehensive Support</h2>
            <p class="lead text-muted">Our impact spans multiple dimensions of women's empowerment</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="flip-left">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div class="category-number">3,200+</div>
                    <div class="category-label">Economic Empowerment</div>
                    <ul class="category-stats">
                        <li><span class="stat-name">Businesses started</span> <span class="stat-figure">1,500</span></li>
                        <li><span class="stat-name">Women trained</span> <span class="stat-figure">3,200</span></li>
                        <li><span class="stat-name">Loans distributed</span> <span class="stat-figure">2,800</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="50">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="category-number">850+</div>
                    <div class="category-label">Education</div>
                    <ul class="category-stats">
                        <li><span class="stat-name">Girls in school</span> <span class="stat-figure">850</span></li>
                        <li><span class="stat-name">Scholarships</span> <span class="stat-figure">450</span></li>
                        <li><span class="stat-name">Mentors</span> <span class="stat-figure">120</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="100">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-heartbeat"></i>
                    </div>
                    <div class="category-number">6,500+</div>
                    <div class="category-label">Health & Wellness</div>
                    <ul class="category-stats">
                        <li><span class="stat-name">Mothers reached</span> <span class="stat-figure">4,500</span></li>
                        <li><span class="stat-name">Safe births</span> <span class="stat-figure">2,800</span></li>
                        <li><span class="stat-name">Mental health</span> <span class="stat-figure">2,000</span></li>
                    </ul>
                </div>
            </div>
            
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="150">
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-gavel"></i>
                    </div>
                    <div class="category-number">3,000+</div>
                    <div class="category-label">Rights & Advocacy</div>
                    <ul class="category-stats">
                        <li><span class="stat-name">GBV survivors</span> <span class="stat-figure">3,000</span></li>
                        <li><span class="stat-name">Legal aid</span> <span class="stat-figure">1,200</span></li>
                        <li><span class="stat-name">Leaders trained</span> <span class="stat-figure">1,200</span></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Success Stories Carousel -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Success Stories</span>
            <h2 class="display-5 fw-bold mb-3">Lives Transformed</h2>
            <p class="lead text-muted">Real women, real journeys, real success</p>
        </div>
        
        <div id="successCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-up">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="story-card">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <img src="/images/story-1.jpg" alt="Grace Auma" class="story-image">
                            </div>
                            <div class="col-md-8">
                                <div class="story-quote">
                                    Before Amka Mama, I had no hope. Now I own a grocery shop and employ two other women. My children are in school, and I'm saving to buy a second plot of land.
                                </div>
                                <div class="story-author">Grace Auma</div>
                                <div class="story-location">Kisumu County</div>
                                <div class="story-metric">Business graduate | Income +300%</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="carousel-item">
                    <div class="story-card">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <img src="/images/story-2.jpg" alt="Mary Wanjiku" class="story-image">
                            </div>
                            <div class="col-md-8">
                                <div class="story-quote">
                                    The scholarship changed my life. I'm now in university studying to become a teacher. I want to help other girls like me who dream of an education.
                                </div>
                                <div class="story-author">Mary Wanjiku</div>
                                <div class="story-location">Kiambu County</div>
                                <div class="story-metric">Scholarship recipient | University student</div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="carousel-item">
                    <div class="story-card">
                        <div class="row align-items-center">
                            <div class="col-md-4 text-center">
                                <img src="/images/story-3.jpg" alt="Fatima Hassan" class="story-image">
                            </div>
                            <div class="col-md-8">
                                <div class="story-quote">
                                    After surviving GBV, I found a safe space at Amka Mama. Today, I'm a peer counselor helping other survivors find their strength and rebuild their lives.
                                </div>
                                <div class="story-author">Fatima Hassan</div>
                                <div class="story-location">Mombasa County</div>
                                <div class="story-metric">Survivor turned counselor | 200+ women helped</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#successCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#successCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- Annual Impact Timeline -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Journey</span>
            <h2 class="display-5 fw-bold mb-3">Annual Impact Timeline</h2>
            <p class="lead text-muted">Key milestones in our growth</p>
        </div>
        
        <div class="timeline-container" data-aos="fade-up">
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2015</div>
                    <h5>Founded in Kiambu</h5>
                    <p>Started with 15 women meeting under a tree. First micro-loan program launched.</p>
                    <small class="text-primary">15 women served</small>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2017</div>
                    <h5>Registered as NGO</h5>
                    <p>Official registration with Kenyan government. Expanded to 3 counties.</p>
                    <small class="text-primary">250 women served</small>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2019</div>
                    <h5>Education Program Launched</h5>
                    <p>First 50 girls received scholarships. Mentorship program began.</p>
                    <small class="text-primary">1,200 women served</small>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2021</div>
                    <h5>Health Initiative Started</h5>
                    <p>Maternal health program launched in 5 counties. 1,000 safe births supported.</p>
                    <small class="text-primary">5,000 women served</small>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2023</div>
                    <h5>Reached 10,000 Women</h5>
                    <p>Expanded to 15 counties. GBV support program strengthened.</p>
                    <small class="text-primary">12,500 women served</small>
                </div>
            </div>
            
            <div class="timeline-item">
                <div class="timeline-dot"></div>
                <div class="timeline-content">
                    <div class="timeline-year">2025</div>
                    <h5>15,000+ Women Served</h5>
                    <p>Active in 20+ counties. Comprehensive programs across all impact areas.</p>
                    <small class="text-primary">15,000+ women served</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Partners Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Partners</span>
            <h2 class="display-5 fw-bold mb-3">Together We Achieve More</h2>
            <p class="lead text-muted">Thank you to our incredible partners</p>
        </div>
        
        <div class="row g-4 justify-content-center">
            <div class="col-md-2 col-4" data-aos="zoom-in">
                <div class="partner-card">
                    <img src="/images/partner-1.png" alt="Partner" class="partner-logo">
                </div>
            </div>
            <div class="col-md-2 col-4" data-aos="zoom-in" data-aos-delay="50">
                <div class="partner-card">
                    <img src="/images/partner-2.png" alt="Partner" class="partner-logo">
                </div>
            </div>
            <div class="col-md-2 col-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="partner-card">
                    <img src="/images/partner-3.png" alt="Partner" class="partner-logo">
                </div>
            </div>
            <div class="col-md-2 col-4" data-aos="zoom-in" data-aos-delay="150">
                <div class="partner-card">
                    <img src="/images/partner-4.png" alt="Partner" class="partner-logo">
                </div>
            </div>
            <div class="col-md-2 col-4" data-aos="zoom-in" data-aos-delay="200">
                <div class="partner-card">
                    <img src="/images/partner-5.png" alt="Partner" class="partner-logo">
                </div>
            </div>
            <div class="col-md-2 col-4" data-aos="zoom-in" data-aos-delay="250">
                <div class="partner-card">
                    <img src="/images/partner-6.png" alt="Partner" class="partner-logo">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Future Goals -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Looking Ahead</span>
            <h2 class="display-5 fw-bold mb-3">Our 2030 Goals</h2>
            <p class="lead text-muted">Ambitious targets for the future</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-right">
                <div class="goal-card">
                    <div class="goal-year">2026</div>
                    <div class="goal-number">20,000</div>
                    <div class="goal-label">Women Served</div>
                    <small class="text-muted">25 counties</small>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up">
                <div class="goal-card">
                    <div class="goal-year">2028</div>
                    <div class="goal-number">30,000</div>
                    <div class="goal-label">Women Served</div>
                    <small class="text-muted">30 counties</small>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-left">
                <div class="goal-card">
                    <div class="goal-year">2030</div>
                    <div class="goal-number">50,000</div>
                    <div class="goal-label">Women Served</div>
                    <small class="text-muted">All 47 counties</small>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5">
    <div class="container">
        <div class="impact-cta" data-aos="zoom-in">
            <div class="cta-content text-center text-white">
                <h2 class="display-5 fw-bold mb-4">Be Part of the Impact</h2>
                <p class="lead mb-5">Your support helps us reach more women and create lasting change</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ url('/frontend/registration/donate') }}" class="btn btn-light btn-lg px-5 py-3">
                        <i class="fas fa-heart me-2"></i>Support Our Work
                    </a>
                    <a href="{{ url('/frontend/registration/volunteer') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i class="fas fa-hands-helping me-2"></i>Volunteer
                    </a>
                    <a href="{{ url('/frontend/registration/partner') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i class="fas fa-handshake me-2"></i>Partner With Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    // Counter animation
    function animateCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = parseInt(counter.innerText.replace(/[^0-9]/g, ''));
            let current = 0;
            const increment = target / 50;
            const updateCounter = () => {
                if (current < target) {
                    current += increment;
                    counter.innerText = Math.ceil(current) + '+';
                    setTimeout(updateCounter, 30);
                } else {
                    counter.innerText = target + '+';
                }
            };
            updateCounter();
        });
    }
    
    // Run counter animation when page loads
    window.addEventListener('load', animateCounters);
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="{{ asset('css/impact.css') }}" rel="stylesheet">
@endpush