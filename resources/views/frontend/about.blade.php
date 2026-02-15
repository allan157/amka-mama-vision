@extends('frontend.layouts.app')

@section('title', 'About Us - Amka Mama Vision')

@section('content')
<!-- Hero Section -->
<!-- Hero Section - Without Red Overlay -->
<section class="about-hero d-flex align-items-center">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <div class="hero-badge" data-aos="fade-up">
                    <i class="fas fa-heart me-2"></i>Est. 2015
                </div>
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">
                    About Amka Mama Vision
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">
                    Empowering women to arise and lead
                </p>
                <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Our Story Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="position-relative">
                    <img src="/images/our-story.jpg" alt="Our Story" class="img-fluid rounded-4 shadow">
                    <div class="floating-quote">
                        <i class="fas fa-quote-right"></i>
                        <p>"When a woman rises, she lifts her entire community with her."</p>
                        <cite>- Jane Akinyi, Founder</cite>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="story-badge">Our Story</span>
                <h2 class="display-5 fw-bold mb-4">The Journey of <span class="text-primary">Amka Mama</span></h2>
                <p class="lead mb-4">"Amka Mama" - meaning "Arise, Woman" in Swahili - was born from a simple yet powerful belief: every woman deserves the opportunity to rise and lead.</p>
                
                <div class="mb-4">
                    <p class="text-muted">Founded in 2015 by a group of passionate Kenyan women, Amka Mama Vision began as a small community initiative in rural Kiambu. What started with just 15 women meeting under a tree to share experiences and support each other has grown into a registered NGO serving over 20 counties across Kenya.</p>
                    <p class="text-muted">Our founder, Jane Akinyi, envisioned an organization that would not just provide aid, but would empower women to become agents of change in their own communities. Today, that vision lives on through thousands of women who have found their voice, their strength, and their purpose.</p>
                </div>
                
                <div class="timeline-marker">
                    <div class="timeline-dot"></div>
                    <div>
                        <strong>2015:</strong> Founded in Kiambu with 15 women
                    </div>
                </div>
                <div class="timeline-marker">
                    <div class="timeline-dot"></div>
                    <div>
                        <strong>2017:</strong> Registered as an official NGO in Kenya
                    </div>
                </div>
                <div class="timeline-marker">
                    <div class="timeline-dot"></div>
                    <div>
                        <strong>2020:</strong> Expanded to 10 counties
                    </div>
                </div>
                <div class="timeline-marker">
                    <div class="timeline-dot"></div>
                    <div>
                        <strong>2024:</strong> Serving 20+ counties with 94% local staff
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6" data-aos="zoom-in">
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h2 class="h3 mb-3">Our Vision</h2>
                    <p class="text-muted mb-4">A Kenya where every woman and girl has the power, resources, and support to arise and lead in her community, breaking barriers and creating lasting change for generations to come.</p>
                    <div class="d-flex align-items-center text-primary">
                        <i class="fas fa-arrow-right me-2"></i>
                        <span>Towards a gender-equal future</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="vm-card">
                    <div class="vm-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h2 class="h3 mb-3">Our Mission</h2>
                    <p class="text-muted mb-4">To empower women and girls through education, economic opportunity, and advocacy, while fostering community-led solutions that address the unique challenges faced by women in Kenya.</p>
                    <div class="d-flex align-items-center text-primary">
                        <i class="fas fa-arrow-right me-2"></i>
                        <span>Creating sustainable change</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Values</span>
            <h2 class="display-5 fw-bold mb-3">The Principles That Guide Us</h2>
            <p class="lead text-muted">Six core values that shape everything we do</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-4" data-aos="fade-up">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-crown"></i>
                    </div>
                    <h3>Dignity</h3>
                    <p>Every woman deserves to be treated with respect and honor, recognizing her inherent worth and potential.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="50">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hand-fist"></i>
                    </div>
                    <h3>Agency</h3>
                    <p>We believe in women's power to make their own choices and shape their own destinies.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <h3>Integrity</h3>
                    <p>We operate with transparency, honesty, and accountability to our community and donors.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-people-group"></i>
                    </div>
                    <h3>Community</h3>
                    <p>Change happens when we work together, supporting and lifting each other.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3>Sustainability</h3>
                    <p>We create solutions that last, respecting both people and the environment.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="250">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <h3>Solidarity</h3>
                    <p>We stand together with women, walking alongside them in their journey.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who We Serve Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Who We Serve</span>
            <h2 class="display-5 fw-bold mb-3">Women at the Heart of Our Work</h2>
            <p class="lead text-muted">Supporting diverse communities across Kenya</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="flip-left">
                <div class="serve-card">
                    <div class="serve-icon">
                        <i class="fas fa-tree"></i>
                    </div>
                    <h3>Rural & Peri-Urban Women</h3>
                    <p>Providing resources, training, and support to women in underserved areas.</p>
                    <div class="serve-stats">
                        <span><i class="fas fa-users"></i> 10,000+</span>
                        <span><i class="fas fa-map-marker-alt"></i> 15 counties</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="50">
                <div class="serve-card">
                    <div class="serve-icon">
                        <i class="fas fa-baby"></i>
                    </div>
                    <h3>Teenage Mothers</h3>
                    <p>Supporting young mothers with education, counseling, and skills training.</p>
                    <div class="serve-stats">
                        <span><i class="fas fa-users"></i> 2,500+</span>
                        <span><i class="fas fa-graduation-cap"></i> 85% return to school</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="100">
                <div class="serve-card">
                    <div class="serve-icon">
                        <i class="fas fa-shield-heart"></i>
                    </div>
                    <h3>GBV Survivors</h3>
                    <p>Safe spaces, counseling, legal aid, and empowerment for survivors.</p>
                    <div class="serve-stats">
                        <span><i class="fas fa-users"></i> 3,000+</span>
                        <span><i class="fas fa-hand-holding-heart"></i> 90% recovery rate</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="flip-left" data-aos-delay="150">
                <div class="serve-card">
                    <div class="serve-icon">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <h3>Women Farmers</h3>
                    <p>Agricultural training, resources, and market access for women in agriculture.</p>
                    <div class="serve-stats">
                        <span><i class="fas fa-users"></i> 5,000+</span>
                        <span><i class="fas fa-chart-line"></i> 60% income increase</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Key Stats Strip -->
<section class="py-4 bg-primary">
    <div class="container">
        <div class="row">
            <div class="col-md-3 col-6 mb-3 mb-md-0" data-aos="fade-up">
                <div class="text-center text-white">
                    <div class="stat-number text-white">2015</div>
                    <div class="stat-label text-white-50">Founded</div>
                </div>
            </div>
            <div class="col-md-3 col-6 mb-3 mb-md-0" data-aos="fade-up" data-aos-delay="50">
                <div class="text-center text-white">
                    <div class="stat-number text-white">20+</div>
                    <div class="stat-label text-white-50">Counties</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center text-white">
                    <div class="stat-number text-white">94%</div>
                    <div class="stat-label text-white-50">Local Staff</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="150">
                <div class="text-center text-white">
                    <div class="stat-number text-white">NGO</div>
                    <div class="stat-label text-white-50">Registered</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Section (Placeholder) -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Leadership</span>
            <h2 class="display-5 fw-bold mb-3">Meet the Team</h2>
            <p class="lead text-muted">Dedicated women leading the change</p>
        </div>
        
        <div class="leadership-placeholder" data-aos="zoom-in">
            <div class="position-relative">
                <h3 class="h4 mb-4">Full Team Profile Coming Soon!</h3>
                <p class="text-muted mb-4">We're currently updating our leadership directory. In the meantime, we'd love to connect with you!</p>
                <a href="/contact" class="btn btn-primary px-4 py-2">Contact Our Team</a>
                
                <div class="leadership-grid">
                    <div class="leader-silhouette">
                        <div class="silhouette-img"></div>
                        <h4>Jane Akinyi</h4>
                        <p>Founder & Director</p>
                    </div>
                    <div class="leader-silhouette">
                        <div class="silhouette-img"></div>
                        <h4>Mary Wambui</h4>
                        <p>Programs Manager</p>
                    </div>
                    <div class="leader-silhouette">
                        <div class="silhouette-img"></div>
                        <h4>Grace Auma</h4>
                        <p>Community Outreach</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Community-Led Approach -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="story-badge">Our Approach</span>
                <h2 class="display-5 fw-bold mb-4">Community-Led,<br><span class="text-primary">Women-Driven</span></h2>
                
                <div class="approach-card">
                    <div class="philosophy-item">
                        <div class="philosophy-icon">
                            <i class="fas fa-ear-listen"></i>
                        </div>
                        <div class="philosophy-content">
                            <h4>Listen First</h4>
                            <p>We believe the best solutions come from the community. We listen, learn, and then act.</p>
                        </div>
                    </div>
                    <div class="philosophy-item">
                        <div class="philosophy-icon">
                            <i class="fas fa-people-arrows"></i>
                        </div>
                        <div class="philosophy-content">
                            <h4>Local Leadership</h4>
                            <p>94% of our staff are Kenyan women who understand local contexts and challenges.</p>
                        </div>
                    </div>
                    <div class="philosophy-item">
                        <div class="philosophy-icon">
                            <i class="fas fa-hand-holding-hand"></i>
                        </div>
                        <div class="philosophy-content">
                            <h4>Sustainable Solutions</h4>
                            <p>We don't just provide aid - we build capacity for lasting change.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="text-center">
                    <div class="percentage-circle mb-4">
                        <span class="number">94%</span>
                        <span class="text">of staff are</span>
                        <span class="text">Kenyan women</span>
                    </div>
                    <p class="text-muted">Our team reflects the communities we serve, ensuring culturally sensitive and effective programs that truly meet women's needs.</p>
                    
                    <div class="row mt-4 g-3">
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number">20+</div>
                                <div class="stat-label">Counties</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card">
                                <div class="stat-number">15K+</div>
                                <div class="stat-label">Women Served</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-5">
    <div class="container">
        <div class="about-cta" data-aos="zoom-in">
            <div class="cta-content text-center text-white">
                <h2 class="display-5 fw-bold mb-4">Join Us in Empowering Women</h2>
                <p class="lead mb-5">Together, we can create a future where every woman has the opportunity to arise and lead.</p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ url('/frontend/registration/register') }}" class="btn btn-light btn-lg px-5 py-3">
                        <i class="fas fa-user-plus me-2"></i>Join Our Community
                    </a>
                    <a href="{{ url('/frontend/registration/donate') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i class="fas fa-heart me-2"></i>Support Our Work
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add AOS animations -->
@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="{{ asset('css/about.css') }}" rel="stylesheet">
@endpush
@endsection