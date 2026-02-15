@extends('frontend.layouts.app')

@section('title', 'Our Programs - Amka Mama Vision')

@section('content')
<!-- Hero Section -->
<section class="programs-hero" style="background-image: url('{{ asset('images/programs-hero.jpg') }}'); background-size: cover; background-position: center; min-height: 500px; display: flex; align-items: center; position: relative;">
    <!-- Dark overlay -->
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4); z-index: 1;"></div>
    
    <div class="container" style="position: relative; z-index: 2;">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <div class="hero-badge" data-aos="fade-up">
                    <i class="fas fa-hand-holding-heart me-2"></i>Making a Difference
                </div>
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">
                    Our Programs
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">
                    Holistic solutions empowering women across Kenya
                </p>
                <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Programs</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Program Category Tabs -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4" data-aos="fade-up">
            <span class="story-badge">Our Impact Areas</span>
            <h2 class="display-5 fw-bold mb-3">Programs That Transform Lives</h2>
            <p class="lead text-muted">Discover how we're making a difference across Kenya</p>
        </div>
        
        <div class="d-flex justify-content-center" data-aos="fade-up" data-aos-delay="100">
            <div class="program-tabs">
                <button class="program-tab active" onclick="filterPrograms('all')">All Programs</button>
                <button class="program-tab" onclick="filterPrograms('economic')">Economic Empowerment</button>
                <button class="program-tab" onclick="filterPrograms('education')">Education</button>
                <button class="program-tab" onclick="filterPrograms('health')">Health & Wellness</button>
                <button class="program-tab" onclick="filterPrograms('advocacy')">Advocacy</button>
            </div>
        </div>
    </div>
</section>

<!-- Programs Grid -->
<section class="pb-5">
    <div class="container">
        <div class="row g-4" id="programsGrid">
            <!-- Program 1 - Economic Empowerment -->
            <div class="col-lg-4 col-md-6 program-item" data-category="economic" data-aos="fade-up">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-economic.jpg" alt="Women in Business">
                        <div class="program-category">Economic</div>
                        <div class="program-overlay">
                            <span class="text-white">Empowering entrepreneurs</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Women in Business</h3>
                        <p>Empowering women entrepreneurs with skills, capital, and market access to build sustainable businesses.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">3,200+</span>
                                <span class="stat-label">Women Trained</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">1,500+</span>
                                <span class="stat-label">Businesses</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Business skills training</li>
                            <li><i class="fas fa-check-circle"></i> Micro-loan access</li>
                            <li><i class="fas fa-check-circle"></i> Mentorship program</li>
                            <li><i class="fas fa-check-circle"></i> Market linkages</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal1">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">12 counties</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Program 2 - Education -->
            <div class="col-lg-4 col-md-6 program-item" data-category="education" data-aos="fade-up" data-aos-delay="50">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-education.jpg" alt="Girls Education">
                        <div class="program-category">Education</div>
                        <div class="program-overlay">
                            <span class="text-white">Keeping girls in school</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Girls' Scholarship Program</h3>
                        <p>Providing scholarships, mentorship, and support to keep girls in school and pursuing their dreams.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">850+</span>
                                <span class="stat-label">Girls Supported</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">95%</span>
                                <span class="stat-label">Completion Rate</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Secondary school scholarships</li>
                            <li><i class="fas fa-check-circle"></i> Mentorship circles</li>
                            <li><i class="fas fa-check-circle"></i> Career guidance</li>
                            <li><i class="fas fa-check-circle"></i> Leadership camps</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal2">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">15 counties</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Program 3 - Health -->
            <div class="col-lg-4 col-md-6 program-item" data-category="health" data-aos="fade-up" data-aos-delay="100">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-health.jpg" alt="Maternal Health">
                        <div class="program-category">Health</div>
                        <div class="program-overlay">
                            <span class="text-white">Healthy mothers, healthy families</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Maternal & Child Health</h3>
                        <p>Ensuring safe pregnancies, healthy births, and access to healthcare for mothers and children.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">4,500+</span>
                                <span class="stat-label">Mothers Reached</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">98%</span>
                                <span class="stat-label">Safe Births</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Prenatal care education</li>
                            <li><i class="fas fa-check-circle"></i> Skilled birth attendance</li>
                            <li><i class="fas fa-check-circle"></i> Nutrition support</li>
                            <li><i class="fas fa-check-circle"></i> Immunization drives</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal3">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">10 counties</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Program 4 - Economic Empowerment -->
            <div class="col-lg-4 col-md-6 program-item" data-category="economic" data-aos="fade-up" data-aos-delay="150">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-farming.jpg" alt="Women Farmers">
                        <div class="program-category">Economic</div>
                        <div class="program-overlay">
                            <span class="text-white">Sustainable agriculture</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Women in Agriculture</h3>
                        <p>Training women farmers in sustainable practices, climate resilience, and market access.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">2,800+</span>
                                <span class="stat-label">Women Farmers</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">60%</span>
                                <span class="stat-label">Income Increase</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Sustainable farming techniques</li>
                            <li><i class="fas fa-check-circle"></i> Seed & tool provision</li>
                            <li><i class="fas fa-check-circle"></i> Cooperative formation</li>
                            <li><i class="fas fa-check-circle"></i> Market connections</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal4">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">8 counties</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Program 5 - Advocacy -->
            <div class="col-lg-4 col-md-6 program-item" data-category="advocacy" data-aos="fade-up" data-aos-delay="200">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-advocacy.jpg" alt="Women's Rights">
                        <div class="program-category">Advocacy</div>
                        <div class="program-overlay">
                            <span class="text-white">Rights & representation</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Women's Rights & Leadership</h3>
                        <p>Advocating for policy change and empowering women to take leadership roles in their communities.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">1,200+</span>
                                <span class="stat-label">Leaders Trained</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">5</span>
                                <span class="stat-label">Policies Influenced</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Leadership training</li>
                            <li><i class="fas fa-check-circle"></i> Policy advocacy</li>
                            <li><i class="fas fa-check-circle"></i> Legal rights education</li>
                            <li><i class="fas fa-check-circle"></i> Civic engagement</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal5">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">12 counties</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Program 6 - Health -->
            <div class="col-lg-4 col-md-6 program-item" data-category="health" data-aos="fade-up" data-aos-delay="250">
                <div class="program-card">
                    <div class="program-image">
                        <img src="/images/program-mental.jpg" alt="Mental Health">
                        <div class="program-category">Health</div>
                        <div class="program-overlay">
                            <span class="text-white">Mental wellness matters</span>
                        </div>
                    </div>
                    <div class="program-content">
                        <h3>Mental Health & Wellness</h3>
                        <p>Providing counseling, support groups, and mental health awareness for women and girls.</p>
                        
                        <div class="program-stats">
                            <div class="program-stat">
                                <span class="stat-value">2,000+</span>
                                <span class="stat-label">Women Supported</span>
                            </div>
                            <div class="program-stat">
                                <span class="stat-value">12</span>
                                <span class="stat-label">Support Groups</span>
                            </div>
                        </div>
                        
                        <ul class="program-features">
                            <li><i class="fas fa-check-circle"></i> Professional counseling</li>
                            <li><i class="fas fa-check-circle"></i> Peer support groups</li>
                            <li><i class="fas fa-check-circle"></i> Stress management</li>
                            <li><i class="fas fa-check-circle"></i> Trauma healing</li>
                        </ul>
                        
                        <div class="program-footer">
                            <a href="#" class="program-link" data-bs-toggle="modal" data-bs-target="#programModal6">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                            <span class="text-muted small">7 counties</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Impact Numbers Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Impact</span>
            <h2 class="display-5 fw-bold mb-3">Making a Difference Together</h2>
            <p class="lead text-muted">Real numbers, real lives changed</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 col-6" data-aos="zoom-in">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="impact-number">15,000+</div>
                    <div class="impact-label">Women Served</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="50">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div class="impact-number">20+</div>
                    <div class="impact-label">Counties</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <div class="impact-number">850+</div>
                    <div class="impact-label">Girls in School</div>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="150">
                <div class="impact-card">
                    <div class="impact-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <div class="impact-number">1,500+</div>
                    <div class="impact-label">Businesses Started</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Details Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="story-badge">How We Work</span>
                <h2 class="display-5 fw-bold mb-4">Holistic, Community-Led <span class="text-primary">Approach</span></h2>
                <p class="text-muted mb-4">Our programs are designed to address the multiple dimensions of women's empowerment, recognizing that economic opportunity, education, health, and rights are interconnected.</p>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="program-detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-hand-holding-heart"></i>
                            </div>
                            <h4>Needs-Based Design</h4>
                            <p>Programs developed with input from the communities we serve.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="program-detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-people-arrows"></i>
                            </div>
                            <h4>Local Partnerships</h4>
                            <p>Working with community-based organizations and leaders.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="program-detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Impact Measurement</h4>
                            <p>Regular monitoring and evaluation to ensure effectiveness.</</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="program-detail-card">
                            <div class="detail-icon">
                                <i class="fas fa-leaf"></i>
                            </div>
                            <h4>Sustainable Solutions</h4>
                            <p>Creating lasting change, not temporary fixes.</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="success-story-card">
                    <i class="fas fa-quote-right quote-icon"></i>
                    <h4 class="mb-3">Success Story</h4>
                    <p class="mb-4">"Before joining Amka Mama's Women in Business program, I was selling vegetables by the roadside. Today, I own a thriving grocery shop employing two other women. They believed in me when I didn't believe in myself."</p>
                    <div class="story-author">
                        <img src="/images/testimonial-1.jpg" alt="Grace Auma" class="author-image">
                        <div class="author-info">
                            <h5>Grace Auma</h5>
                            <p>Program Graduate, Kisumu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Getting Involved</span>
            <h2 class="display-5 fw-bold mb-3">How to Join Our Programs</h2>
            <p class="lead text-muted">Simple steps to access our services</p>
        </div>
        
        <div class="row">
            <div class="col-md-4" data-aos="fade-right">
                <div class="step-card">
                    <div class="step-number">1</div>
                    <h4>Reach Out</h4>
                    <p class="text-muted">Contact us through our website, phone, or visit one of our community centers.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up">
                <div class="step-card">
                    <div class="step-number">2</div>
                    <h4>Needs Assessment</h4>
                    <p class="text-muted">We'll meet with you to understand your goals and match you with the right program.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-left">
                <div class="step-card">
                    <div class="step-number">3</div>
                    <h4>Begin Your Journey</h4>
                    <p class="text-muted">Start your training, receive support, and join our community of empowered women.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">FAQ</span>
            <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
            <p class="lead text-muted">Everything you need to know about our programs</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false">
                        <span>Who is eligible for your programs?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq1" class="collapse">
                        <div class="faq-answer">
                            Our programs are designed for women and girls in Kenya, with a focus on those in underserved communities. Specific eligibility criteria vary by program, but we welcome all women who are committed to improving their lives and communities.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">
                        <span>Are your programs free?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq2" class="collapse">
                        <div class="faq-answer">
                            Most of our programs are offered at no cost to participants, thanks to our generous donors and partners. Some programs may have a nominal fee to ensure commitment, but we never turn away anyone based on inability to pay.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">
                        <span>How long do programs last?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq3" class="collapse">
                        <div class="faq-answer">
                            Program duration varies based on the type and intensity. Our business training program runs for 6 months, while scholarship support continues throughout a student's education. We also offer ongoing mentorship and support after program completion.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">
                        <span>Can I volunteer or partner with you?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq4" class="collapse">
                        <div class="faq-answer">
                            Absolutely! We welcome volunteers, partners, and collaborators. Whether you're an individual looking to mentor, an organization wanting to partner, or a company seeking to support, we'd love to hear from you.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Get Involved CTA -->
<section class="py-5">
    <div class="container">
        <div class="get-involved-cta" data-aos="zoom-in">
            <div class="involve-content text-center text-white">
                <h2 class="display-5 fw-bold mb-4">Ready to Get Involved?</h2>
                <p class="lead mb-5">Whether you want to join a program, volunteer, or partner with us, we'd love to connect!</p>
                
                <div class="involve-options">
                    <a href="{{ url('/frontend/registration/register') }}" class="involve-option text-decoration-none">
                        <i class="fas fa-user-plus fs-4"></i>
                        <span class="fw-bold">Join a Program</span>
                    </a>
                    <a href="{{ url('/frontend/registration/volunteer') }}" class="involve-option text-decoration-none">
                        <i class="fas fa-hands-helping fs-4"></i>
                        <span class="fw-bold">Volunteer</span>
                    </a>
                    <a href="{{ url('/frontend/registration/donate') }}" class="involve-option text-decoration-none">
                        <i class="fas fa-heart fs-4"></i>
                        <span class="fw-bold">Support Us</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Program Modals -->
@foreach(range(1,6) as $i)
<div class="modal fade" id="programModal{{ $i }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-6">
                        <img src="/images/program-detail-{{ $i }}.jpg" class="img-fluid rounded-4 mb-3" alt="Program Detail">
                    </div>
                    <div class="col-md-6">
                        <h3 class="mb-3">Program Details</h3>
                        <p class="text-muted mb-4">Comprehensive information about this program will be displayed here, including eligibility, duration, application process, and contact information for the program coordinator.</p>
                        <ul class="program-features mb-4">
                            <li><i class="fas fa-clock"></i> Duration: 6 months</li>
                            <li><i class="fas fa-users"></i> Next cohort: April 2026</li>
                            <li><i class="fas fa-map-marker-alt"></i> Locations: Multiple counties</li>
                            <li><i class="fas fa-phone"></i> Contact: programs@amkamama.org</li>
                        </ul>
                        <a href="{{ url('/frontend/registration/register') }}" class="btn btn-primary w-100">Apply Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

@endsection

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100
    });
    
    function filterPrograms(category) {
        // Update active tab
        document.querySelectorAll('.program-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        event.target.classList.add('active');
        
        // Filter programs
        const programs = document.querySelectorAll('.program-item');
        programs.forEach(program => {
            if (category === 'all' || program.dataset.category === category) {
                program.style.display = 'block';
                program.classList.add('fade-up');
            } else {
                program.style.display = 'none';
            }
        });
    }
</script>
@endpush

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link href="{{ asset('css/programs.css') }}" rel="stylesheet">
@endpush