@extends('frontend.layouts.app')

@section('title', 'Contact Us - Amka Mama Vision')

@section('content')
<!-- Hero Section -->
<section class="contact-hero d-flex align-items-center" style="background: url('/images/contact-hero.jpg'); background-size: cover; background-position: center; min-height: 400px; position: relative;">
    <div style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.4); z-index: 1;"></div>
    <div class="container position-relative" style="z-index: 2;">
        <div class="row">
            <div class="col-lg-8 mx-auto text-center text-white">
                <div class="hero-badge" data-aos="fade-up">
                    <i class="fas fa-envelope me-2"></i>Get in Touch
                </div>
                <h1 class="display-3 fw-bold mb-4" data-aos="fade-up" data-aos-delay="100">
                    Contact Us
                </h1>
                <p class="lead mb-4" data-aos="fade-up" data-aos-delay="200">
                    We'd love to hear from you. Reach out with questions, partnerships, or support.
                </p>
                <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="300">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="/" class="text-white text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active text-white" aria-current="page">Contact</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>

<!-- Quick Contact Info -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h4>Visit Us</h4>
                    <p>Amka Mama Vision Headquarters<br>
                    Mombasa Road, Nairobi<br>
                    Kenya</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="50">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h4>Call Us</h4>
                    <p>+254 700 000 000<br>
                    +254 711 111 111<br>
                    Mon-Fri, 8am-5pm</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="contact-info-card">
                    <div class="info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h4>Email Us</h4>
                    <p>info@amkamama.org<br>
                    programs@amkamama.org<br>
                    partnerships@amkamama.org</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form & Map -->
<section class="py-5 bg-light">
    <div class="container">
        <!-- Success Message -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" data-aos="fade-up">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Error Message -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" data-aos="fade-up">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Validation Errors -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" data-aos="fade-up">
                <i class="fas fa-exclamation-circle me-2"></i>
                Please fix the following errors:
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <span class="story-badge">Send a Message</span>
                <h2 class="display-5 fw-bold mb-4">We'd Love to <span class="text-primary">Hear From You</span></h2>
                
                <form action="{{ route('contact.submit') }}" method="POST" class="contact-form">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="name" class="form-label">Your Name *</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone') }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="subject" class="form-label">Subject *</label>
                                <select class="form-select @error('subject') is-invalid @enderror" 
                                        id="subject" name="subject" required>
                                    <option value="">Select a topic</option>
                                    <option value="general" {{ old('subject') == 'general' ? 'selected' : '' }}>General Inquiry</option>
                                    <option value="programs" {{ old('subject') == 'programs' ? 'selected' : '' }}>Program Information</option>
                                    <option value="partnership" {{ old('subject') == 'partnership' ? 'selected' : '' }}>Partnership Opportunities</option>
                                    <option value="donate" {{ old('subject') == 'donate' ? 'selected' : '' }}>Donation Support</option>
                                    <option value="volunteer" {{ old('subject') == 'volunteer' ? 'selected' : '' }}>Volunteer</option>
                                    <option value="other" {{ old('subject') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-group">
                                <label for="message" class="form-label">Your Message *</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="col-lg-6" data-aos="fade-left">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d255282.3585540575!2d36.70730895!3d-1.30286!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x182f1172d84d49a7%3A0xf7cf0254b2978bc8!2sNairobi!5e0!3m2!1sen!2ske!4v1700000000000!5m2!1sen!2ske" 
                        width="100%" 
                        height="450" 
                        style="border:0; border-radius: 15px;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
                
                <div class="office-hours mt-4 p-4 bg-white rounded-4">
                    <h5 class="mb-3"><i class="fas fa-clock text-primary me-2"></i>Office Hours</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Monday - Friday:</span>
                        <span class="fw-bold">8:00 AM - 5:00 PM</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Saturday:</span>
                        <span class="fw-bold">9:00 AM - 1:00 PM</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Sunday:</span>
                        <span class="fw-bold">Closed</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Field Offices -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">Our Locations</span>
            <h2 class="display-5 fw-bold mb-3">Field Offices</h2>
            <p class="lead text-muted">Serving women across Kenya</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4" data-aos="zoom-in">
                <div class="office-card">
                    <h4>Nairobi</h4>
                    <p><i class="fas fa-map-pin text-primary me-2"></i>Mombasa Road, Nairobi</p>
                    <p><i class="fas fa-phone text-primary me-2"></i>+254 700 000 001</p>
                    <p><i class="fas fa-envelope text-primary me-2"></i>nairobi@amkamama.org</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="50">
                <div class="office-card">
                    <h4>Kisumu</h4>
                    <p><i class="fas fa-map-pin text-primary me-2"></i>Oginga Odinga Street, Kisumu</p>
                    <p><i class="fas fa-phone text-primary me-2"></i>+254 700 000 002</p>
                    <p><i class="fas fa-envelope text-primary me-2"></i>kisumu@amkamama.org</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                <div class="office-card">
                    <h4>Mombasa</h4>
                    <p><i class="fas fa-map-pin text-primary me-2"></i>Nkrumah Road, Mombasa</p>
                    <p><i class="fas fa-phone text-primary me-2"></i>+254 700 000 003</p>
                    <p><i class="fas fa-envelope text-primary me-2"></i>mombasa@amkamama.org</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="story-badge">FAQ</span>
            <h2 class="display-5 fw-bold mb-3">Frequently Asked Questions</h2>
            <p class="lead text-muted">Quick answers to common questions</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq1">
                        <span>How can I apply for your programs?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq1" class="collapse">
                        <div class="faq-answer">
                            You can apply by filling out our online application form, visiting any of our offices, or calling our program hotline at +254 700 000 000.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq2">
                        <span>How can I donate or support your work?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq2" class="collapse">
                        <div class="faq-answer">
                            You can donate through our website, bank transfer, M-Pesa paybill, or by visiting our office. Contact us for partnership opportunities.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq3">
                        <span>Do you accept international volunteers?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq3" class="collapse">
                        <div class="faq-answer">
                            Yes! We welcome volunteers from around the world. Please contact our volunteer coordinator for more information and requirements.
                        </div>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question" data-bs-toggle="collapse" data-bs-target="#faq4">
                        <span>How quickly will I get a response?</span>
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <div id="faq4" class="collapse">
                        <div class="faq-answer">
                            We aim to respond to all inquiries within 24-48 hours during business days. For urgent matters, please call us directly.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Media Connect -->
<section class="py-5">
    <div class="container">
        <div class="social-connect text-center" data-aos="fade-up">
            <h3 class="h4 mb-4">Connect With Us on Social Media</h3>
            <div class="social-links">
                <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
.hero-badge {
    display: inline-block;
    padding: 0.5rem 1rem;
    background: rgba(230, 57, 70, 0.9);
    backdrop-filter: blur(10px);
    border-radius: 50px;
    color: white;
    font-size: 0.9rem;
    margin-bottom: 1.5rem;
    border: 1px solid rgba(255,255,255,0.2);
}

.story-badge {
    display: inline-block;
    padding: 0.5rem 1.5rem;
    background: #E63946;
    color: white;
    border-radius: 50px;
    font-size: 0.9rem;
    font-weight: 600;
    margin-bottom: 1.5rem;
}

.contact-info-card {
    background: white;
    border-radius: 15px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
    border: 1px solid rgba(230, 57, 70, 0.1);
    height: 100%;
    transition: all 0.3s ease;
}

.contact-info-card:hover {
    transform: translateY(-5px);
    border-color: #E63946;
    box-shadow: 0 15px 35px rgba(230, 57, 70, 0.1);
}

.info-icon {
    width: 70px;
    height: 70px;
    background: linear-gradient(135deg, #E63946, #C53030);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 1.8rem;
}

.contact-info-card h4 {
    margin-bottom: 1rem;
    color: #333;
    font-weight: 600;
}

.contact-info-card p {
    color: #6c757d;
    margin-bottom: 0;
    line-height: 1.8;
}

.contact-form .form-control,
.contact-form .form-select {
    padding: 0.8rem 1rem;
    border: 1px solid rgba(230, 57, 70, 0.2);
    border-radius: 10px;
    transition: all 0.3s ease;
}

.contact-form .form-control:focus,
.contact-form .form-select:focus {
    border-color: #E63946;
    box-shadow: 0 0 0 0.2rem rgba(230, 57, 70, 0.25);
}

.contact-form .form-label {
    font-weight: 500;
    color: #555;
    margin-bottom: 0.3rem;
}

.contact-form .btn-primary {
    background: linear-gradient(135deg, #E63946, #C53030);
    border: none;
    border-radius: 50px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.contact-form .btn-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(230, 57, 70, 0.3);
}

.map-container {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

.office-card {
    background: white;
    border-radius: 15px;
    padding: 1.5rem;
    box-shadow: 0 5px 20px rgba(0,0,0,0.03);
    border: 1px solid rgba(230, 57, 70, 0.1);
    height: 100%;
    transition: all 0.3s ease;
}

.office-card:hover {
    border-color: #E63946;
    box-shadow: 0 10px 30px rgba(230, 57, 70, 0.1);
    transform: translateY(-3px);
}

.office-card h4 {
    color: #E63946;
    margin-bottom: 1rem;
    font-weight: 600;
}

.office-card p {
    color: #6c757d;
    margin-bottom: 0.5rem;
    font-size: 0.95rem;
}

.office-card i {
    width: 20px;
}

.faq-item {
    background: white;
    border-radius: 10px;
    margin-bottom: 1rem;
    border: 1px solid rgba(230, 57, 70, 0.1);
    overflow: hidden;
}

.faq-question {
    padding: 1rem 1.5rem;
    cursor: pointer;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-weight: 500;
    color: #333;
    transition: all 0.3s ease;
}

.faq-question:hover {
    background: rgba(230, 57, 70, 0.02);
    color: #E63946;
}

.faq-question i {
    color: #E63946;
    transition: transform 0.3s ease;
}

.faq-question[aria-expanded="true"] i {
    transform: rotate(45deg);
}

.faq-answer {
    padding: 0 1.5rem 1rem 1.5rem;
    color: #6c757d;
    border-top: 1px solid rgba(230, 57, 70, 0.1);
}

.social-connect {
    background: linear-gradient(135deg, #f8f9fa, #ffffff);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(230, 57, 70, 0.1);
}

.social-links {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.social-link {
    width: 50px;
    height: 50px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #E63946;
    font-size: 1.5rem;
    transition: all 0.3s ease;
    border: 1px solid rgba(230, 57, 70, 0.2);
    text-decoration: none;
}

.social-link:hover {
    background: #E63946;
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 10px 20px rgba(230, 57, 70, 0.3);
}

/* Alert Styles */
.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
    border-radius: 10px;
}

.alert-danger {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
    border-radius: 10px;
}

.alert ul {
    padding-left: 1.5rem;
}

.invalid-feedback {
    color: #E63946;
    font-size: 0.875rem;
}

@media (max-width: 768px) {
    .contact-info-card {
        padding: 1.5rem;
    }
    
    .info-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
}
</style>
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush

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