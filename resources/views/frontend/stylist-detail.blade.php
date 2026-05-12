@extends('layouts.app')

@section('title', $stylist->name . ' - Beauty Blush Salon')

@section('styles')
<style>
.stylist-hero {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    padding: 140px 0 80px;
    position: relative;
}

.stylist-hero::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: radial-gradient(circle at 30% 50%, rgba(200,80,110,0.1), transparent 60%);
}

.stylist-detail-img {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    object-fit: cover;
    border: 5px solid rgba(200,80,110,0.5);
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
}

.stylist-detail-placeholder {
    width: 180px;
    height: 180px;
    border-radius: 50%;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: white;
    font-weight: 700;
    font-family: 'Playfair Display', serif;
    border: 5px solid rgba(200,80,110,0.5);
    box-shadow: 0 20px 50px rgba(0,0,0,0.3);
}

.info-card {
    background: white;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}

.info-card h5 {
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #fff0f3;
}

.stat-item {
    text-align: center;
    padding: 20px;
    background: #fff9fa;
    border-radius: 15px;
}

.stat-number {
    font-size: 1.8rem;
    font-weight: 800;
    color: #c8506e;
}

.stat-label {
    font-size: 0.8rem;
    color: #888;
    margin-top: 4px;
}
</style>
@endsection

@section('content')

<!-- Hero -->
<section class="stylist-hero">
    <div class="container" style="position:relative; z-index:1;">
        <div class="row align-items-center g-4">
            <div class="col-auto">
                @if($stylist->photo)
                    <img src="{{ asset('storage/' . $stylist->photo) }}"
                         class="stylist-detail-img" alt="{{ $stylist->name }}">
                @else
                    <div class="stylist-detail-placeholder">
                        {{ strtoupper(substr($stylist->name, 0, 1)) }}
                    </div>
                @endif
            </div>
            <div class="col">
                <div style="font-size:0.85rem; color:#f4a0b5; font-weight:500; margin-bottom:8px;">
                    Beauty Expert
                </div>
                <h1 style="font-family:'Playfair Display',serif; font-size:2.5rem;
                           color:white; font-weight:700; margin-bottom:8px;">
                    {{ $stylist->name }}
                </h1>
                <p style="color:rgba(255,255,255,0.7); margin-bottom:15px;">
                    {{ $stylist->specialization ?? 'Beauty Specialist' }}
                </p>

                <!-- Stars -->
                <div class="mb-3">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star"
                           style="color:{{ $i <= $stylist->rating ? '#f59e0b' : 'rgba(255,255,255,0.2)' }};"></i>
                    @endfor
                    <span style="color:rgba(255,255,255,0.6); font-size:0.875rem; margin-left:8px;">
                        {{ $stylist->rating }}/5 Rating
                    </span>
                </div>

                <div class="d-flex gap-3 flex-wrap">
                    @if($stylist->available_at_salon)
                        <span style="background:rgba(200,80,110,0.2); border:1px solid rgba(200,80,110,0.4);
                                     color:#f4a0b5; padding:6px 16px; border-radius:20px; font-size:0.85rem;">
                            <i class="fas fa-store me-1"></i>At Salon
                        </span>
                    @endif
                    @if($stylist->available_at_home)
                        <span style="background:rgba(200,80,110,0.2); border:1px solid rgba(200,80,110,0.4);
                                     color:#f4a0b5; padding:6px 16px; border-radius:20px; font-size:0.85rem;">
                            <i class="fas fa-home me-1"></i>At Home
                        </span>
                    @endif
                </div>
            </div>

            <!-- Book Button -->
            <div class="col-auto d-none d-lg-block">
                @if(session()->has('user_id') && session('user_role') === 'client')
                    <a href="{{ route('booking.service') }}?stylist={{ $stylist->id }}"
                       style="background:linear-gradient(135deg,#c8506e,#8b2252); color:white;
                              padding:16px 35px; border-radius:35px; font-weight:600;
                              text-decoration:none; display:inline-block; font-size:1rem;">
                        <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       style="background:linear-gradient(135deg,#c8506e,#8b2252); color:white;
                              padding:16px 35px; border-radius:35px; font-weight:600;
                              text-decoration:none; display:inline-block; font-size:1rem;">
                        <i class="fas fa-calendar-plus me-2"></i>Book Appointment
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Detail Content -->
<section style="padding:70px 0; background:#fff9fa;">
    <div class="container">
        <div class="row g-4">
            <!-- Left -->
            <div class="col-lg-8">
                <!-- Stats -->
                <div class="row g-3 mb-4">
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $stylist->experience_years }}+</div>
                            <div class="stat-label">Years Exp.</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">{{ $stylist->rating }}</div>
                            <div class="stat-label">Rating</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="stat-item">
                            <div class="stat-number">500+</div>
                            <div class="stat-label">Clients</div>
                        </div>
                    </div>
                </div>

                <!-- Bio -->
                @if($stylist->bio)
                <div class="info-card">
                    <h5><i class="fas fa-user me-2" style="color:#c8506e;"></i>About</h5>
                    <p style="color:#666; line-height:1.9; margin:0;">{{ $stylist->bio }}</p>
                </div>
                @endif

                <!-- Specialization -->
                <div class="info-card">
                    <h5><i class="fas fa-star me-2" style="color:#c8506e;"></i>Specialization</h5>
                    <div style="display:flex; flex-wrap:wrap; gap:10px;">
                        @if($stylist->specialization)
                            @foreach(explode(',', $stylist->specialization) as $spec)
                                <span style="background:#fff0f3; color:#c8506e; padding:8px 18px;
                                             border-radius:25px; font-size:0.875rem; font-weight:500;">
                                    {{ trim($spec) }}
                                </span>
                            @endforeach
                        @else
                            <span style="color:#888;">General Beauty Services</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right -->
            <div class="col-lg-4">
                <div class="info-card">
                    <h5><i class="fas fa-info-circle me-2" style="color:#c8506e;"></i>Details</h5>

                    <div style="display:flex; justify-content:space-between; padding:12px 0;
                                border-bottom:1px solid #f5f5f5;">
                        <span style="color:#888; font-size:0.9rem;">Experience</span>
                        <span style="font-weight:600; color:#1a1a2e;">
                            {{ $stylist->experience_years }} Years
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:12px 0;
                                border-bottom:1px solid #f5f5f5;">
                        <span style="color:#888; font-size:0.9rem;">At Salon</span>
                        <span style="font-weight:600; color:{{ $stylist->available_at_salon ? '#10b981' : '#ef4444' }};">
                            {{ $stylist->available_at_salon ? 'Available' : 'Not Available' }}
                        </span>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:12px 0;
                                border-bottom:1px solid #f5f5f5;">
                        <span style="color:#888; font-size:0.9rem;">At Home</span>
                        <span style="font-weight:600; color:{{ $stylist->available_at_home ? '#10b981' : '#ef4444' }};">
                            {{ $stylist->available_at_home ? 'Available' : 'Not Available' }}
                        </span>
                    </div>
                    @if($stylist->phone)
                    <div style="display:flex; justify-content:space-between; padding:12px 0;">
                        <span style="color:#888; font-size:0.9rem;">Phone</span>
                        <span style="font-weight:600; color:#1a1a2e;">{{ $stylist->phone }}</span>
                    </div>
                    @endif

                    <div class="mt-4">
                        @if(session()->has('user_id') && session('user_role') === 'client')
                            <a href="{{ route('booking.service') }}?stylist={{ $stylist->id }}"
                               style="display:block; background:linear-gradient(135deg,#c8506e,#8b2252);
                                      color:white; border-radius:12px; padding:14px;
                                      font-weight:600; text-decoration:none; text-align:center;">
                                <i class="fas fa-calendar-plus me-2"></i>Book This Stylist
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                               style="display:block; background:linear-gradient(135deg,#c8506e,#8b2252);
                                      color:white; border-radius:12px; padding:14px;
                                      font-weight:600; text-decoration:none; text-align:center;">
                                <i class="fas fa-calendar-plus me-2"></i>Book This Stylist
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection