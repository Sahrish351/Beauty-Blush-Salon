@extends('layouts.app')

@section('title', 'Beauty Blush Salon - Premium Beauty Services')

@section('styles')
<style>
.hero-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #1a1a2e 0%, #2d1b35 50%, #1a1a2e 100%);
    position: relative;
    display: flex;
    align-items: center;
    overflow: hidden;
    padding-top: 80px;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: url('/storage/images/salon2.jpg') center/cover;
    opacity: 0.15;
}

.hero-particles {
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    overflow: hidden;
}

.hero-particles span {
    position: absolute;
    width: 6px; height: 6px;
    background: rgba(200, 80, 110, 0.4);
    border-radius: 50%;
    animation: float 6s infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0) rotate(0deg); opacity: 1; }
    50% { transform: translateY(-100px) rotate(180deg); opacity: 0.3; }
}

.hero-content { position: relative; z-index: 2; }

.hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(200, 80, 110, 0.2);
    border: 1px solid rgba(200, 80, 110, 0.4);
    border-radius: 30px;
    padding: 8px 20px;
    color: #f4a0b5;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 10px;
    margin-top: 20px;
}

.hero-title {
    font-family: 'Playfair Display', serif;
    font-size: 3.5rem;
    font-weight: 700;
    color: white;
    line-height: 1.2;
    margin-bottom: 10px;
}

.hero-title span {
    background: linear-gradient(135deg, #c8506e, #f4a0b5);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}

.hero-subtitle {
    font-size: 1.1rem;
    color: rgba(255,255,255,0.7);
    line-height: 1.8;
    margin-bottom: 35px;
    max-width: 550px;
}

.hero-buttons { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 50px; }

.btn-hero-primary {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border: none;
    border-radius: 35px;
    padding: 16px 40px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-hero-primary:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 40px rgba(200, 80, 110, 0.5);
    color: white;
}

.btn-hero-secondary {
    background: rgba(255,255,255,0.1);
    color: white;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 35px;
    padding: 14px 35px;
    font-size: 1rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
}

.btn-hero-secondary:hover {
    background: rgba(255,255,255,0.2);
    border-color: rgba(255,255,255,0.5);
    color: white;
    transform: translateY(-3px);
}

.hero-stats {
    display: flex;
    gap: 40px;
    flex-wrap: wrap;
}

.hero-stat-item { text-align: center; }

.hero-stat-number {
    font-size: 2rem;
    font-weight: 800;
    color: white;
    line-height: 1;
}

.hero-stat-label {
    font-size: 0.8rem;
    color: rgba(255,255,255,0.5);
    margin-top: 4px;
}

.hero-carousel-wrapper { position: relative; z-index: 2; }

.hero-image-card {
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 30px 80px rgba(0,0,0,0.5);
}

.hero-image-card img {
    width: 100%;
    height: 500px;
    object-fit: cover;
}

.hero-floating-card {
    position: absolute;
    background: white;
    border-radius: 15px;
    padding: 15px 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    display: flex;
    align-items: center;
    gap: 12px;
}

.hero-floating-card.card-1 { bottom: 40px; left: -30px; }
.hero-floating-card.card-2 { top: 40px; right: -20px; }

/* SERVICES SECTION */
.services-section {
    padding: 100px 0;
    background: #fff9fa;
}

.service-circle-wrapper { text-align: center; margin-bottom: 30px; }

.service-circle {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    background: white;
    box-shadow: 0 10px 30px rgba(200, 80, 110, 0.12);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    cursor: pointer;
    transition: all 0.4s ease;
    border: 3px solid transparent;
    position: relative;
    overflow: hidden;
}

.service-circle::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    opacity: 0;
    transition: opacity 0.4s;
    border-radius: 50%;
}

.service-circle:hover::before,
.service-circle.active::before { opacity: 1; }

.service-circle i {
    font-size: 2rem;
    color: #c8506e;
    position: relative;
    z-index: 1;
    transition: color 0.4s;
}

.service-circle:hover i,
.service-circle.active i { color: white; }

.service-circle-name {
    font-size: 0.78rem;
    font-weight: 600;
    color: #555;
    margin-top: 5px;
    position: relative;
    z-index: 1;
    transition: color 0.4s;
}

.service-circle:hover .service-circle-name,
.service-circle.active .service-circle-name { color: white; }

.service-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: all 0.3s;
    height: 100%;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(200, 80, 110, 0.15);
}

.service-card-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.service-card-img-placeholder {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #fff0f3, #ffe4ea);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3rem;
    color: #c8506e;
}

.service-card-body { padding: 20px; }

.service-card-title {
    font-weight: 700;
    font-size: 1rem;
    color: #1a1a2e;
    margin-bottom: 8px;
}

.service-card-desc {
    font-size: 0.85rem;
    color: #888;
    margin-bottom: 15px;
    line-height: 1.6;
}

.service-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 12px;
    border-top: 1px solid #f5f5f5;
}

.price-tag { display: flex; flex-direction: column; }
.price-label { font-size: 0.72rem; color: #aaa; font-weight: 500; }
.price-value { font-size: 1rem; font-weight: 700; color: #c8506e; }

/* STYLISTS SECTION */
.stylists-section {
    padding: 100px 0;
    background: white;
}

.stylist-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: all 0.3s;
    text-align: center;
}

.stylist-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(200, 80, 110, 0.2);
}

.stylist-img-wrapper {
    position: relative;
    overflow: hidden;
}

.stylist-img {
    width: 100%;
    height: 250px;
    object-fit: cover;
    transition: transform 0.4s;
}

.stylist-card:hover .stylist-img { transform: scale(1.05); }

.stylist-img-placeholder {
    width: 100%;
    height: 250px;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: white;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.stylist-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 20px;
    transform: translateY(100%);
    transition: transform 0.3s;
}

.stylist-card:hover .stylist-overlay { transform: translateY(0); }

.stylist-body { padding: 20px; }

.stylist-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 4px;
}

.stylist-spec {
    font-size: 0.85rem;
    color: #c8506e;
    font-weight: 500;
    margin-bottom: 10px;
}

.stylist-tags { display: flex; justify-content: center; gap: 6px; flex-wrap: wrap; }

.stylist-tag {
    background: #fff0f3;
    color: #c8506e;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 500;
}

/* WHY CHOOSE US */
.why-section {
    padding: 100px 0;
    background: linear-gradient(135deg, #1a1a2e 0%, #2d1b35 100%);
    position: relative;
    overflow: hidden;
}

.why-section::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 30% 50%, rgba(200,80,110,0.1) 0%, transparent 70%);
}

.why-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 20px;
    padding: 35px 25px;
    text-align: center;
    transition: all 0.3s;
    position: relative;
    z-index: 1;
}

.why-card:hover {
    background: rgba(200, 80, 110, 0.15);
    border-color: rgba(200, 80, 110, 0.3);
    transform: translateY(-5px);
}

.why-icon {
    width: 70px; height: 70px;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    border-radius: 20px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.8rem; color: white;
    margin: 0 auto 20px;
}

.why-title { font-size: 1.1rem; font-weight: 700; color: white; margin-bottom: 12px; }
.why-desc { font-size: 0.875rem; color: rgba(255,255,255,0.6); line-height: 1.7; }

/* ABOUT SECTION */
.about-section { padding: 100px 0; background: #fff9fa; }

.about-image-wrapper { position: relative; }

.about-main-img {
    border-radius: 20px;
    width: 100%;
    height: 450px;
    object-fit: cover;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
}

.about-badge-card {
    position: absolute;
    bottom: -20px; right: -20px;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border-radius: 18px;
    padding: 10px 10px;
    text-align: center;
    box-shadow: 0 10px 30px rgba(200,80,110,0.3);
}

.about-badge-number { font-size: 2rem; font-weight: 700; line-height: 1; }
.about-badge-label { font-size: 0.85rem; opacity: 0.85; }

.about-feature {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 20px;
}

.about-feature-icon {
    width: 45px; height: 45px;
    background: #fff0f3;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    color: #c8506e; font-size: 1.1rem;
    flex-shrink: 0;
}

/* CONTACT SECTION */
.contact-section { padding: 100px 0; background: white; }

.contact-info-card {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    border-radius: 20px;
    padding: 40px;
    color: white;
    height: 100%;
}

.contact-item {
    display: flex;
    align-items: flex-start;
    gap: 15px;
    margin-bottom: 25px;
}

.contact-icon {
    width: 45px; height: 45px;
    background: rgba(255,255,255,0.15);
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; flex-shrink: 0;
}

.contact-form-card {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
}

.contact-form-card .form-control {
    border: 2px solid #f0f0f0;
    border-radius: 12px;
    padding: 12px 15px;
    transition: all 0.3s;
}

.contact-form-card .form-control:focus {
    border-color: #c8506e;
    box-shadow: 0 0 0 0.2rem rgba(200,80,110,0.15);
}
</style>
@endsection

@section('content')

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-particles">
        <span style="left:10%; top:20%; animation-delay:0s;"></span>
        <span style="left:80%; top:10%; animation-delay:1s; width:10px; height:10px;"></span>
        <span style="left:50%; top:70%; animation-delay:2s;"></span>
        <span style="left:25%; top:80%; animation-delay:3s; width:8px; height:8px;"></span>
        <span style="left:70%; top:60%; animation-delay:4s;"></span>
        <span style="left:90%; top:40%; animation-delay:0.5s; width:4px; height:4px;"></span>
    </div>

    <div class="container">
        <div class="row align-items-center">
            <!-- Left Content -->
            <div class="col-lg-6 hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star" style="color:#f4a0b5;"></i>
                    Premium Beauty Experience
                </div>

                <h1 class="hero-title">
                    Reveal Your True
                    <span>Beauty with Expert</span>
                    Care
                </h1>

                <p class="hero-subtitle">
                    Experience luxury beauty services at our salon or in the comfort
                    of your home. Professional stylists, premium products, and
                    unforgettable results.
                </p>

                <div class="hero-buttons">
                    @if(session()->has('user_id') && session('user_role') === 'client')
                        <a href="{{ route('booking.service') }}" class="btn-hero-primary">
                            <i class="fas fa-calendar-plus"></i>
                            Book Appointment
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-hero-primary">
                            <i class="fas fa-calendar-plus"></i>
                            Book Appointment
                        </a>
                    @endif
                    <a href="{{ route('services.at_salon') }}" class="btn-hero-secondary">
                        <i class="fas fa-spa"></i>
                        Our Services
                    </a>
                </div>

                
            </div>

            <!-- Right Auto Carousel -->
<div class="col-lg-6 d-none d-lg-block">
    <div class="hero-carousel-wrapper">
        <div id="heroCarousel" class="carousel slide" 
             data-bs-ride="carousel" 
             data-bs-interval="3000">
            <div class="carousel-inner hero-image-card">
                <div class="carousel-item active">
                    <img src="{{ asset('storage/images/salon3.jpg') }}"
                         alt="Bridal"
                         style="width:100%; height:500px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('storage/images/salon2.jpg') }}"
                         alt="Dulhan"
                         style="width:100%; height:500px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('storage/images/salon4.jpg') }}"
                         alt="Engagement"
                         style="width:100%; height:500px; object-fit:cover;">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('storage/images/salon pic.jpg') }}"
                         alt="Facial"
                         style="width:100%; height:500px; object-fit:cover;">
                </div>
            </div>
            
            <div class="carousel-indicators" style="margin-bottom:15px;">
                <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="0" class="active"
                        style="width:8px; height:8px; border-radius:50%;
                               background:#c8506e; border:none; opacity:1;"></button>
                <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="1"
                        style="width:8px; height:8px; border-radius:50%;
                               background:rgba(255,255,255,0.5); border:none;"></button>
                <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="2"
                        style="width:8px; height:8px; border-radius:50%;
                               background:rgba(255,255,255,0.5); border:none;"></button>
                <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="3"
                        style="width:8px; height:8px; border-radius:50%;
                               background:rgba(255,255,255,0.5); border:none;"></button>
                <button type="button" data-bs-target="#heroCarousel"
                        data-bs-slide-to="4"
                        style="width:8px; height:8px; border-radius:50%;
                               background:rgba(255,255,255,0.5); border:none;"></button>
            </div>
        </div>
        </div>
    </div>
</section>

<!-- SERVICES CIRCLES SECTION -->
<section class="services-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-flex mb-3">
                <i class="fas fa-spa" style="color:#c8506e;"></i>
                Our Services
            </div>
            <h2 class="section-title">What We <span>Offer</span></h2>
            <div class="title-divider"></div>
            <p class="section-subtitle">
                Click on any category to explore our premium services
            </p>
        </div>

        @if($categories->isEmpty())
            <div class="text-center py-4">
                <p style="color:#888;">No services available yet.</p>
            </div>
        @else
            <div class="row justify-content-center mb-5">
                @foreach($categories as $index => $category)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="service-circle-wrapper">
                        <div class="service-circle {{ $index === 0 ? 'active' : '' }}"
                             onclick="filterServices({{ $category->id }}, this)"
                             data-category="{{ $category->id }}">
                            <i class="{{ $category->icon ?? 'fas fa-spa' }}"></i>
                            <span class="service-circle-name">
                                {{ $category->name }}
                            </span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="row g-4" id="servicesContainer">
                @foreach($allServices as $service)
                <div class="col-lg-4 col-md-6 service-item"
                     data-category="{{ $service->category_id }}">
                    <div class="service-card">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 class="service-card-img"
                                 alt="{{ $service->name }}">
                        @else
                            <div class="service-card-img-placeholder">
                                <i class="{{ $service->category->icon ?? 'fas fa-spa' }}"></i>
                            </div>
                        @endif
                        <div class="service-card-body">
                            <div style="font-size:0.78rem; color:#c8506e;
                                        font-weight:600; margin-bottom:6px;">
                                {{ $service->category->name ?? '' }}
                            </div>
                            <h5 class="service-card-title">{{ $service->name }}</h5>
                            <p class="service-card-desc">
                                {{ Str::limit($service->description, 80) ?? 'Premium beauty service.' }}
                            </p>
                            <div class="service-price-row">
                                <div class="d-flex gap-3">
                                    <div class="price-tag">
                                        <span class="price-label">At Salon</span>
                                        <span class="price-value">
                                            Rs. {{ number_format($service->at_salon_price) }}
                                        </span>
                                    </div>
                                    <div class="price-tag">
                                        <span class="price-label">At Home</span>
                                        <span class="price-value" style="color:#f59e0b;">
                                            Rs. {{ number_format($service->at_home_price) }}
                                        </span>
                                    </div>
                                </div>
                                <span style="background:#fff0f3; color:#888;
                                             padding:4px 10px; border-radius:20px;
                                             font-size:0.75rem;">
                                    {{ $service->duration_minutes }} min
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('services.at_salon') }}" class="btn-outline-custom me-3">
                    <i class="fas fa-store me-2"></i>At Salon Services
                </a>
                <a href="{{ route('services.at_home') }}" class="btn-primary-custom">
                    <i class="fas fa-home me-2"></i>At Home Services
                </a>
            </div>
        @endif
    </div>
</section>

<!-- TOP STYLISTS SECTION -->
<section class="stylists-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-flex mb-3">
                <i class="fas fa-user-tie" style="color:#c8506e;"></i>
                Our Team
            </div>
            <h2 class="section-title">Meet Our <span>Top Stylists</span></h2>
            <div class="title-divider"></div>
            <p class="section-subtitle">
                Expert professionals dedicated to making you look your best
            </p>
        </div>

        @if($topStylists->isEmpty())
            <div class="text-center py-4">
                <p style="color:#888;">No stylists available yet.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($topStylists as $stylist)
                <div class="col-lg-4 col-md-6">
                    <a href="{{ route('stylists.show', $stylist->id) }}"
                       style="text-decoration:none;">
                        <div class="stylist-card">
                            <div class="stylist-img-wrapper">
                                @if($stylist->photo)
                                    <img src="{{ asset('storage/' . $stylist->photo) }}"
                                         class="stylist-img"
                                         alt="{{ $stylist->name }}">
                                @else
                                    <div class="stylist-img-placeholder">
                                        {{ strtoupper(substr($stylist->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="stylist-overlay">
                                    <span style="background:#c8506e; color:white;
                                                 padding:8px 20px; border-radius:25px;
                                                 font-size:0.85rem; font-weight:600;">
                                        View Profile
                                    </span>
                                </div>
                            </div>
                            <div class="stylist-body">
                                <h5 class="stylist-name">{{ $stylist->name }}</h5>
                                <p class="stylist-spec">
                                    {{ $stylist->specialization ?? 'Beauty Expert' }}
                                </p>
                                <div class="mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star"
                                           style="color:{{ $i <= $stylist->rating ? '#f59e0b' : '#e5e7eb' }};
                                                  font-size:0.85rem;"></i>
                                    @endfor
                                    <span style="font-size:0.8rem; color:#888; margin-left:5px;">
                                        ({{ $stylist->experience_years }}+ yrs)
                                    </span>
                                </div>
                                <div class="stylist-tags">
                                    @if($stylist->available_at_salon)
                                        <span class="stylist-tag">
                                            <i class="fas fa-store me-1"></i>At Salon
                                        </span>
                                    @endif
                                    @if($stylist->available_at_home)
                                        <span class="stylist-tag">
                                            <i class="fas fa-home me-1"></i>At Home
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('stylists.index') }}" class="btn-primary-custom">
                    View All Stylists
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="why-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-flex mb-3"
                 style="background:rgba(200,80,110,0.2);
                        border-color:rgba(200,80,110,0.4);">
                <i class="fas fa-heart" style="color:#f4a0b5;"></i>
                Why Choose Us
            </div>
            <h2 class="section-title" style="color:white;">
                Why Beauty <span>Blush?</span>
            </h2>
            <div class="title-divider"></div>
            <p class="section-subtitle" style="color:rgba(255,255,255,0.6);">
                We are committed to providing the finest beauty experience
            </p>
        </div>

        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-home"></i></div>
                    <h5 class="why-title">At Home Service</h5>
                    <p class="why-desc">
                        Get premium salon services in the comfort of your home.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-certificate"></i></div>
                    <h5 class="why-title">Certified Experts</h5>
                    <p class="why-desc">
                        All our stylists are professionally trained and certified.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-leaf"></i></div>
                    <h5 class="why-title">Premium Products</h5>
                    <p class="why-desc">
                        We use only the finest, skin-safe beauty products.
                    </p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="why-card">
                    <div class="why-icon"><i class="fas fa-shield-alt"></i></div>
                    <h5 class="why-title">100% Satisfaction</h5>
                    <p class="why-desc">
                        Your satisfaction is our priority in every service.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="about-image-wrapper">
                    <img src="{{ asset('storage/images/salon2.jpg') }}"
                         class="about-main-img" alt="About Beauty Blush">
                   
                </div>
            </div>
            <div class="col-lg-7">
                <div class="hero-badge d-inline-flex mb-3">
                    <i class="fas fa-info-circle" style="color:#c8506e;"></i>
                    About Us
                </div>
                <h2 class="section-title">
                    We Are <span>Beauty Blush</span> Salon
                </h2>
                <div class="title-divider" style="margin-left:0;"></div>
                <p style="color:#666; line-height:1.9; margin-bottom:30px;">
                    Beauty Blush Salon has been serving clients with premium beauty
                    services. We believe every person deserves to feel beautiful
                    and confident. Our team of expert stylists is dedicated to
                    providing personalized services tailored to your needs.
                </p>

                <div class="about-feature">
                    <div class="about-feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <div>
                        <h6 style="font-weight:700; color:#1a1a2e; margin-bottom:4px;">
                            Award Winning Salon
                        </h6>
                        <p style="color:#888; font-size:0.9rem; margin:0;">
                            Recognized as the best salon for quality services.
                        </p>
                    </div>
                </div>

                <div class="about-feature">
                    <div class="about-feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <h6 style="font-weight:700; color:#1a1a2e; margin-bottom:4px;">
                            Expert Team
                        </h6>
                        <p style="color:#888; font-size:0.9rem; margin:0;">
                            Certified beauty professionals with specialized skills.
                        </p>
                    </div>
                </div>

                <div class="about-feature">
                    <div class="about-feature-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <h6 style="font-weight:700; color:#1a1a2e; margin-bottom:4px;">
                            At Home Service
                        </h6>
                        <p style="color:#888; font-size:0.9rem; margin:0;">
                            We bring the salon experience to your doorstep.
                        </p>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="btn-primary-custom mt-3">
                    Learn More About Us
                    <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT SECTION -->
<section class="contact-section">
    <div class="container">
        <div class="text-center mb-5">
            <div class="hero-badge d-inline-flex mb-3">
                <i class="fas fa-envelope" style="color:#c8506e;"></i>
                Contact Us
            </div>
            <h2 class="section-title">Get In <span>Touch</span></h2>
            <div class="title-divider"></div>
            <p class="section-subtitle">Have questions? We'd love to hear from you!</p>
        </div>

        <div class="row g-4">
            <div class="col-lg-4">
                <div class="contact-info-card">
                    <h4 style="font-family:'Playfair Display',serif; margin-bottom:30px;">
                        Beauty Blush Salon
                    </h4>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div>
                            <h6 style="margin-bottom:3px; font-weight:600;">Address</h6>
                            <p style="opacity:0.8; margin:0; font-size:0.9rem;">
                                Jinnah Park, Sheikhupura
                            </p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div>
                            <h6 style="margin-bottom:3px; font-weight:600;">Phone</h6>
                            <p style="opacity:0.8; margin:0; font-size:0.9rem;">
                                +92 306 9734142
                            </p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div>
                            <h6 style="margin-bottom:3px; font-weight:600;">Email</h6>
                            <p style="opacity:0.8; margin:0; font-size:0.9rem;">
                                info@beautyblush.com
                            </p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div>
                            <h6 style="margin-bottom:3px; font-weight:600;">Hours</h6>
                            <p style="opacity:0.8; margin:0; font-size:0.9rem;">
                                Mon - Sat: 9AM - 8PM
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="contact-form-card">
                    <h4 style="font-weight:700; color:#1a1a2e; margin-bottom:25px;">
                        Send Us A Message
                    </h4>
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Your Name</label>
                                <input type="text" name="name"
                                       class="form-control"
                                       placeholder="Your full name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold">Email Address</label>
                                <input type="email" name="email"
                                       class="form-control"
                                       placeholder="Your email" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Subject</label>
                            <input type="text" name="subject"
                                   class="form-control"
                                   placeholder="How can we help?">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Message</label>
                            <textarea name="message" class="form-control"
                                      rows="5" placeholder="Your message..."
                                      required></textarea>
                        </div>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
$(document).ready(function() {

    // Pehle sab hide karo
    $('.service-item').hide();

    // Pehli category ki services dikhao
    var firstCat = $('.service-circle.active').data('category');
    if (firstCat) {
        $('.service-item[data-category="' + firstCat + '"]').show();
    }

    // Filter function
    window.filterServices = function(categoryId, clickedCircle) {
        $('.service-circle').removeClass('active');
        $(clickedCircle).addClass('active');

        $('.service-item').each(function() {
            if ($(this).data('category') == categoryId) {
                $(this).fadeIn(300);
            } else {
                $(this).fadeOut(200);
            }
        });
    };
});
</script>
@endsection