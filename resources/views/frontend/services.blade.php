@extends('layouts.app')

@section('title', $serviceType == 'at_salon' ? 'At Salon Services' : 'At Home Services')

@section('styles')
<style>
.services-hero {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    padding: 140px 0 80px;
    position: relative;
    overflow: hidden;
}

.services-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 70% 50%, rgba(200,80,110,0.15), transparent 60%);
}

.services-hero-content { position: relative; z-index: 1; }

.page-badge {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(200,80,110,0.2);
    border: 1px solid rgba(200,80,110,0.4);
    border-radius: 30px;
    padding: 8px 20px;
    color: #f4a0b5;
    font-size: 0.9rem;
    font-weight: 500;
    margin-bottom: 20px;
}

.page-title {
    font-family: 'Playfair Display', serif;
    font-size: 3rem;
    font-weight: 700;
    color: white;
    margin-bottom: 15px;
}

.page-title span { color: #f4a0b5; }

/* Type Toggle */
.type-toggle {
    display: inline-flex;
    background: rgba(255,255,255,0.1);
    border-radius: 50px;
    padding: 5px;
    margin-top: 25px;
}

.type-btn {
    padding: 10px 30px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.3s;
    color: rgba(255,255,255,0.7);
}

.type-btn.active {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    box-shadow: 0 5px 15px rgba(200,80,110,0.4);
}

/* Filter */
.filter-section {
    background: white;
    padding: 25px 0;
    box-shadow: 0 2px 15px rgba(0,0,0,0.05);
    position: sticky;
    top: 70px;
    z-index: 99;
}

.filter-btn {
    padding: 8px 20px;
    border-radius: 25px;
    border: 2px solid #f0f0f0;
    background: white;
    color: #555;
    font-weight: 500;
    font-size: 0.875rem;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: inline-block;
}

.filter-btn:hover,
.filter-btn.active {
    background: #c8506e;
    border-color: #c8506e;
    color: white;
}

/* Service Card */
.service-card {
    background: white;
    border-radius: 18px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.06);
    transition: all 0.3s;
    height: 100%;
}

.service-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(200,80,110,0.15);
}

.service-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
}

.service-img-placeholder {
    width: 100%;
    height: 200px;
    background: linear-gradient(135deg, #fff0f3, #ffe4ea);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 3.5rem;
    color: #c8506e;
}

.service-body { padding: 20px; }

.service-category-tag {
    font-size: 0.75rem;
    color: #c8506e;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}

.service-name {
    font-size: 1.05rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 8px;
}

.service-desc {
    font-size: 0.85rem;
    color: #888;
    line-height: 1.6;
    margin-bottom: 15px;
}

.service-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 15px;
    border-top: 1px solid #f5f5f5;
}

.service-price {
    font-size: 1.2rem;
    font-weight: 800;
    color: #c8506e;
}

.service-duration {
    background: #fff0f3;
    color: #888;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 500;
}

.book-btn {
    width: 100%;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 12px;
    font-weight: 600;
    margin-top: 12px;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    display: block;
    text-align: center;
    font-size: 0.9rem;
}

.book-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(200,80,110,0.3);
    color: white;
}
</style>
@endsection

@section('content')

<!-- Hero -->
<section class="services-hero">
    <div class="container">
        <div class="services-hero-content text-center">
            <div class="page-badge">
                <i class="fas fa-{{ $serviceType == 'at_salon' ? 'store' : 'home' }}"></i>
                {{ $serviceType == 'at_salon' ? 'At Salon' : 'At Home' }} Services
            </div>
            <h1 class="page-title">
                {{ $serviceType == 'at_salon' ? 'Visit Our' : 'We Come' }}
                <span>{{ $serviceType == 'at_salon' ? 'Salon' : 'To You' }}</span>
            </h1>
            <p style="color:rgba(255,255,255,0.7); font-size:1rem; max-width:500px; margin:0 auto;">
                {{ $serviceType == 'at_salon'
                    ? 'Experience luxury beauty services at our premium salon.'
                    : 'Get salon-quality services at the comfort of your home.' }}
            </p>

            <!-- Type Toggle -->
            <div class="type-toggle">
                <a href="{{ route('services.at_salon') }}"
                   class="type-btn {{ $serviceType == 'at_salon' ? 'active' : '' }}">
                    <i class="fas fa-store me-2"></i>At Salon
                </a>
                <a href="{{ route('services.at_home') }}"
                   class="type-btn {{ $serviceType == 'at_home' ? 'active' : '' }}">
                    <i class="fas fa-home me-2"></i>At Home
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Filter -->
<div class="filter-section">
    <div class="container">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <span style="font-weight:600; color:#888; font-size:0.875rem;">
                Filter:
            </span>
            <a href="{{ $serviceType == 'at_salon' ? route('services.at_salon') : route('services.at_home') }}"
               class="filter-btn {{ !request('category') ? 'active' : '' }}">
                All Services
            </a>
            @foreach($categories as $cat)
                <a href="?category={{ $cat->id }}"
                   class="filter-btn {{ request('category') == $cat->id ? 'active' : '' }}">
                    @if($cat->icon)
                        <i class="{{ $cat->icon }} me-1"></i>
                    @endif
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Services Grid -->
<section style="padding: 60px 0; background: #fff9fa;">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 style="font-weight:700; color:#1a1a2e; margin:0;">
                {{ $services->count() }} Services Available
            </h5>
        </div>

        @if($services->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-spa fa-3x mb-3" style="color:#ddd;"></i>
                <p style="color:#888;">No services available in this category.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-lg-4 col-md-6">
                    <div class="service-card">
                        @if($service->image)
                            <img src="{{ asset('storage/' . $service->image) }}"
                                 class="service-img" alt="{{ $service->name }}">
                        @else
                            <div class="service-img-placeholder">
                                <i class="{{ $service->category->icon ?? 'fas fa-spa' }}"></i>
                            </div>
                        @endif

                        <div class="service-body">
                            <div class="service-category-tag">
                                {{ $service->category->name ?? '' }}
                            </div>
                            <h5 class="service-name">{{ $service->name }}</h5>
                            <p class="service-desc">
                                {{ Str::limit($service->description, 90) ?? 'Premium beauty service by our expert stylists.' }}
                            </p>

                            <div class="service-footer">
                                <div class="service-price">
                                    Rs. {{ number_format($serviceType == 'at_salon'
                                        ? $service->at_salon_price
                                        : $service->at_home_price) }}
                                </div>
                                <div class="service-duration">
                                    <i class="fas fa-clock me-1"></i>
                                    {{ $service->duration_minutes }} min
                                </div>
                            </div>

                            @if(session()->has('user_id') && session('user_role') === 'client')
                                <a href="{{ route('booking.service') }}?service={{ $service->id }}&type={{ $serviceType }}"
                                   class="book-btn">
                                    <i class="fas fa-calendar-plus me-2"></i>Book Now
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="book-btn">
                                    <i class="fas fa-calendar-plus me-2"></i>Book Now
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection