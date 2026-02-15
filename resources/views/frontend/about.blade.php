@extends('frontend.layouts.app')

@section('meta_title', 'About Amka Mama Vision | Women Empowerment Organisation Kenya')
@section('meta_description', 'Discover Amka Mama Vision\'s commitment to women\'s economic empowerment in Kenya. Learn about our vision, mission, and community-driven approach.')

@section('content')
<!-- Hero Section -->
<section class="gradient-bg text-white py-5 mt-5">
    <div class="container py-5">
        <div class="row justify-content-center text-center" data-aos="fade-up">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-4">About Amka Mama Vision</h1>
                <p class="lead">Empowering women to arise and lead in their communities</p>
            </div>
        </div>
    </div>
</section>

<!-- Our Story -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                <h2 class="display-5 fw-bold mb-4">Our Story</h2>
                <p class="lead mb-4">Amka Mama Vision was founded on a simple yet profound belief: that every woman possesses inherent dignity, strength, and the capacity to shape her own future.</p>
                <p class="mb-4">Born from the collective aspirations of community leaders and women's rights advocates in Kenya, our organisation emerged to address the critical gaps in vocational training, economic opportunity, and rights protection for marginalised women and teenage mothers.</p>
                <p>The name <strong>"Amka Mama"</strong> carries deep significance. <em>Amka</em> is a Swahili call to arise—to rise from limitation, from silence, from circumstances that seek to define a woman's worth. <em>Mama</em> honours the maternal strength that sustains families and communities across Kenya. Together, they embody our commitment: <strong>empowering women to arise and lead.</strong></p>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <img src="{{ asset('images/about-story.jpg') }}" alt="Amka Mama Vision Story" class="img-fluid rounded-4 shadow-lg">
            </div>
        </div>
    </div>
</section>

<!-- Vision & Mission -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-up">
                <div class="card-hover p-5 bg-white h-100">
                    <div class="display-1 text-primary mb-4">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3 class="h2 mb-4">Our Vision</h3>
                    <p class="lead">A Kenya where every woman and girl has the power, resources, and opportunity to realise her full potential and contribute meaningfully to her community and nation.</p>
                </div>
            </div>
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="card-hover p-5 bg-white h-100">
                    <div class="display-1 text-primary mb-4">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3 class="h2 mb-4">Our Mission</h3>
                    <p class="lead">To empower women and teenage mothers in Kenya through vocational training, agribusiness development, and rights advocacy, fostering sustainable livelihoods and dignified futures.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold">Our Core Values</h2>
            <p class="lead text-muted">The principles that guide our work</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Dignity</h3>
                    <p class="text-muted">We recognise the inherent worth of every woman and girl. Our programmes are designed to uphold dignity, foster self-respect, and ensure that no woman is defined by her circumstances.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Agency</h3>
                    <p class="text-muted">We believe in women's power to make choices and effect change in their own lives. We do not rescue—we empower. We provide tools, not handouts.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Integrity</h3>
                    <p class="text-muted">We operate with transparency, accountability, and ethical rigour in all our dealings. From financial management to programme delivery, we hold ourselves to the highest standards.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Community-Centred</h3>
                    <p class="text-muted">We are rooted in the communities we serve. Our solutions are locally informed, culturally sensitive, and developed in partnership with the women and families who benefit from them.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Sustainability</h3>
                    <p class="text-muted">We are committed to creating lasting change. Our programmes are designed to build self-sustaining livelihoods, strengthen local economies, and ensure that our impact endures for generations.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                <div class="card-hover p-4 border-0 shadow-sm">
                    <h3 class="h4 mb-3">Solidarity</h3>
                    <p class="text-muted">We stand with women in their struggles and celebrate their victories. We foster sisterhood, mutual support, and collective action as pathways to empowerment.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Who We Serve -->
<section class="section-padding gradient-bg text-white">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="display-5 fw-bold">Who We Serve</h2>
            <p class="lead">Our programmes are designed for the most marginalised women in Kenya</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="text-center">
                    <div class="bg-white bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-home fa-3x"></i>
                    </div>
                    <h4>Rural & Peri-Urban Women</h4>
                    <p class="small opacity-75">Women facing economic marginalisation due to limited education and structural barriers</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="text-center">
                    <div class="bg-white bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-child fa-3x"></i>
                    </div>
                    <h4>Teenage Mothers</h4>
                    <p class="small opacity-75">Young women seeking a second chance at education and economic independence</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="text-center">
                    <div class="bg-white bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-heart fa-3x"></i>
                    </div>
                    <h4>GBV Survivors</h4>
                    <p class="small opacity-75">Women requiring safe spaces, counselling, and economic opportunities to rebuild</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
                <div class="text-center">
                    <div class="bg-white bg-opacity-10 rounded-circle p-4 d-inline-block mb-3">
                        <i class="fas fa-seedling fa-3x"></i>
                    </div>
                    <h4>Women Farmers</h4>
                    <p class="small opacity-75">Aspiring agripreneurs seeking to improve productivity and access markets</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection