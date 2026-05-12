@extends('layouts.app')

@section('title', 'Our Stylists - Beauty Blush Salon')

@section('styles')
<style>
.page-hero {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    padding: 140px 0 80px;
    text-align: center;
    position: relative;
}

.page-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 50% 50%, rgba(200,80,110,0.15), transparent 60%);
}

.stylist-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    transition: all 0.3s;
}

.stylist-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(200,80,110,0.2);
}

.stylist-img {
    width: 100%;
    height: 260px;
    object-fit: cover;
    transition: transform 0.4s;
}

.stylist-card:hover .stylist-img { transform: scale(1.05); }

.stylist-img-placeholder {
    width: 100%;
    height: 260px;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 5rem;
    color: white;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.stylist-body {
    padding: 22px;
    text-align: center;
}

.stylist-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 5px;
}

.stylist-spec {
    color: #c8506e;
    font-size: 0.875rem;
    font-weight: 500;
    margin-bottom: 12px;
}

.stylist-exp {
    background: #fff0f3;
    color: #c8506e;
    padding: 5px 15px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 12px;
}

.stylist-tags {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.stylist-tag {
    background: #f8f9fa;
    color: #555;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 500;
}

.view-profile-btn {
    display: block;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border-radius: 10px;
    padding: 11px;
    font-weight: 600;
    text-decoration: none;
    font-size: 0.9rem;
    transition: all 0.3s;
    text-align: center;
}

.view-profile-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(200,80,110,0.3);
    color: white;
}
</style>
@endsection

@section('content')

<!-- Hero -->
<section class="page-hero">
    <div class="container" style="position:relative; z-index:1;">
        <div class="page-badge d-inline-flex mb-3"
             style="background:rgba(200,80,110,0.2); border:1px solid rgba(200,80,110,0.4);
                    border-radius:30px; padding:8px 20px; color:#f4a0b5; font-size:0.9rem;">
            <i class="fas fa-user-tie me-2"></i>Our Team
        </div>
        <h1 style="font-family:'Playfair Display',serif; font-size:3rem; color:white; font-weight:700;">
            Meet Our <span style="color:#f4a0b5;">Expert Stylists</span>
        </h1>
        <p style="color:rgba(255,255,255,0.7); font-size:1rem; max-width:500px; margin:15px auto 0;">
            Professional, certified, and passionate about beauty
        </p>
    </div>
</section>

<!-- Stylists Grid -->
<section style="padding:80px 0; background:#fff9fa;">
    <div class="container">
        @if($stylists->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-user-tie fa-3x mb-3" style="color:#ddd;"></i>
                <p style="color:#888;">No stylists available yet.</p>
            </div>
        @else
            <div class="row g-4">
                @foreach($stylists as $stylist)
                <div class="col-lg-4 col-md-6">
                    <div class="stylist-card">
                        @if($stylist->photo)
                            <img src="{{ asset('storage/' . $stylist->photo) }}"
                                 class="stylist-img" alt="{{ $stylist->name }}">
                        @else
                            <div class="stylist-img-placeholder">
                                {{ strtoupper(substr($stylist->name, 0, 1)) }}
                            </div>
                        @endif

                        <div class="stylist-body">
                            <h5 class="stylist-name">{{ $stylist->name }}</h5>
                            <p class="stylist-spec">{{ $stylist->specialization ?? 'Beauty Expert' }}</p>

                            <div class="stylist-exp">
                                <i class="fas fa-award me-1"></i>
                                {{ $stylist->experience_years }}+ Years Experience
                            </div>

                            <!-- Rating -->
                            <div class="mb-3">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star"
                                       style="color:{{ $i <= $stylist->rating ? '#f59e0b' : '#e5e7eb' }};
                                              font-size:0.9rem;"></i>
                                @endfor
                            </div>

                            <div class="stylist-tags">
                                @if($stylist->available_at_salon)
                                    <span class="stylist-tag">
                                        <i class="fas fa-store me-1" style="color:#c8506e;"></i>At Salon
                                    </span>
                                @endif
                                @if($stylist->available_at_home)
                                    <span class="stylist-tag">
                                        <i class="fas fa-home me-1" style="color:#c8506e;"></i>At Home
                                    </span>
                                @endif
                            </div>

                            <a href="{{ route('stylists.show', $stylist->id) }}"
                               class="view-profile-btn">
                                <i class="fas fa-user me-2"></i>View Profile
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

@endsection