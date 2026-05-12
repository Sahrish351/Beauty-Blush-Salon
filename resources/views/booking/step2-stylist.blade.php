@extends('layouts.app')
@section('title', 'Book Appointment - Select Stylist')

@section('styles')
<style>
.booking-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #fdf2f5 0%, #fce4ec 50%, #fdf2f5 100%);
    padding-top: 80px;
}

.progress-wrapper {
    background: white;
    padding: 20px 0;
    box-shadow: 0 2px 15px rgba(200,80,110,0.08);
    position: sticky;
    top: 70px;
    z-index: 100;
}

.progress-steps {
    display: flex;
    justify-content: center;
    align-items: center;
}

.step-circle {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.85rem;
}

.step-circle.active { background: linear-gradient(135deg,#c8506e,#8b2252); color:white; box-shadow: 0 4px 15px rgba(200,80,110,0.4); }
.step-circle.completed { background: #10b981; color: white; }
.step-circle.inactive { background: #f3f4f6; color: #aaa; border: 2px solid #e5e7eb; }
.step-text { font-size: 0.8rem; font-weight: 600; margin-left: 6px; }
.step-text.active { color: #c8506e; }
.step-text.completed { color: #10b981; }
.step-text.inactive { color: #aaa; }
.step-line { width: 50px; height: 2px; margin: 0 8px; border-radius: 2px; }
.step-line.completed { background: #10b981; }
.step-line.inactive { background: #e5e7eb; }

/* Selected Service Bar */
.selected-bar {
    background: white;
    border-radius: 15px;
    padding: 15px 20px;
    margin-bottom: 30px;
    box-shadow: 0 3px 15px rgba(200,80,110,0.08);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.selected-bar-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

/* Stylist Cards */
.stylist-select-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
    transition: all 0.3s;
    cursor: pointer;
    border: 3px solid transparent;
    position: relative;
}

.stylist-select-card:hover {
    transform: translateY(-5px);
    border-color: #f4a0b5;
    box-shadow: 0 15px 35px rgba(200,80,110,0.15);
}

.stylist-select-card.selected {
    border-color: #c8506e;
    box-shadow: 0 10px 30px rgba(200,80,110,0.2);
}

.stylist-select-card.selected::after {
    content: '✓';
    position: absolute;
    top: 12px; right: 12px;
    width: 28px; height: 28px;
    background: #c8506e;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 0.85rem; font-weight: 700;
    line-height: 28px;
    text-align: center;
    border: 2px solid white;
}

.stylist-img {
    width: 100%; height: 200px;
    object-fit: cover;
    transition: transform 0.4s;
}

.stylist-select-card:hover .stylist-img { transform: scale(1.05); }

.stylist-placeholder {
    width: 100%; height: 200px;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    display: flex; align-items: center; justify-content: center;
    font-size: 3.5rem; color: white; font-weight: 700;
    font-family: 'Playfair Display', serif;
}

.stylist-body { padding: 18px; }

.stylist-name {
    font-weight: 700; color: #1a1a2e;
    font-size: 0.95rem; margin-bottom: 3px;
}

.stylist-spec {
    color: #c8506e; font-size: 0.8rem;
    font-weight: 500; margin-bottom: 8px;
}

.stylist-exp-badge {
    background: #fff0f3;
    color: #c8506e;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    display: inline-block;
    margin-bottom: 10px;
}

.select-btn {
    width: 100%;
    background: #f8f9fa;
    color: #555;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    padding: 9px;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
}

.stylist-select-card.selected .select-btn {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border-color: transparent;
}

.continue-bar {
    position: fixed;
    bottom: 0; left: 0; right: 0;
    background: white;
    padding: 15px 30px;
    box-shadow: 0 -5px 25px rgba(200,80,110,0.12);
    display: none;
    z-index: 999;
    align-items: center;
    justify-content: space-between;
}

.continue-bar.show { display: flex; }

.continue-btn {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white; border: none;
    border-radius: 30px;
    padding: 13px 35px;
    font-weight: 700; font-size: 0.95rem;
    cursor: pointer; transition: all 0.3s;
    display: flex; align-items: center; gap: 8px;
}

.continue-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}
</style>
@endsection

@section('content')
<div class="booking-page">

    <!-- Progress -->
    <div class="progress-wrapper">
        <div class="container">
            <div class="progress-steps">
                <div class="step-item d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed">Service</span>
                </div>
                <div class="step-line completed"></div>
                <div class="step-item d-flex align-items-center">
                    <div class="step-circle active">2</div>
                    <span class="step-text active">Stylist</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item d-flex align-items-center">
                    <div class="step-circle inactive">3</div>
                    <span class="step-text inactive">Date & Time</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item d-flex align-items-center">
                    <div class="step-circle inactive">4</div>
                    <span class="step-text inactive">Confirm</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item d-flex align-items-center">
                    <div class="step-circle inactive">5</div>
                    <span class="step-text inactive">Payment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-4" style="padding-bottom: 100px !important;">

        <!-- Selected Service Bar -->
        <div class="selected-bar">
            <div class="selected-bar-info">
                <div style="width:45px; height:45px; background:#fff0f3; border-radius:12px;
                            display:flex; align-items:center; justify-content:center; color:#c8506e;">
                    <i class="fas fa-spa"></i>
                </div>
                <div>
                    <div style="font-size:0.75rem; color:#888;">Selected Service</div>
                    <div style="font-weight:700; color:#1a1a2e;">{{ $booking['service_name'] }}</div>
                </div>
            </div>
            <div style="display:flex; gap:10px; align-items:center;">
                <span style="background:#fff0f3; color:#c8506e; padding:5px 15px;
                             border-radius:20px; font-size:0.82rem; font-weight:600;">
                    {{ $booking['service_type'] == 'at_home' ? 'At Home' : 'At Salon' }}
                </span>
                <span style="font-weight:700; color:#c8506e; font-size:1rem;">
                    Rs. {{ number_format($booking['service_price']) }}
                </span>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center mb-4">
            <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; color:#1a1a2e;">
                Select <span style="color:#c8506e;">Stylist</span>
            </h2>
            <p style="color:#888; font-size:0.9rem;">
                Choose your preferred beauty expert
            </p>
        </div>

        <!-- Form -->
        <form action="{{ route('booking.stylist.post') }}" method="POST" id="stylistForm">
            @csrf
            <input type="hidden" name="stylist_id" id="selectedStylistId">

            @if($stylists->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-user-times fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No stylists available.</p>
                    <a href="{{ route('booking.service') }}" style="color:#c8506e; font-weight:600;">
                        ← Go Back
                    </a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($stylists as $stylist)
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="stylist-select-card"
                             onclick="selectStylist({{ $stylist->id }}, '{{ addslashes($stylist->name) }}', this)">

                            @if($stylist->photo)
                                <img src="{{ asset('storage/' . $stylist->photo) }}"
                                     class="stylist-img" alt="{{ $stylist->name }}">
                            @else
                                <div class="stylist-placeholder">
                                    {{ strtoupper(substr($stylist->name, 0, 1)) }}
                                </div>
                            @endif

                            <div class="stylist-body">
                                <div class="stylist-name">{{ $stylist->name }}</div>
                                <div class="stylist-spec">
                                    {{ $stylist->specialization ?? 'Beauty Expert' }}
                                </div>

                                <!-- Stars -->
                                <div class="mb-2">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star"
                                           style="color:{{ $i <= $stylist->rating ? '#f59e0b' : '#e5e7eb' }};
                                                  font-size:0.78rem;"></i>
                                    @endfor
                                </div>

                                <div class="stylist-exp-badge">
                                    <i class="fas fa-award me-1"></i>
                                    {{ $stylist->experience_years }}+ Years
                                </div>

                                <button type="button" class="select-btn">
                                    SELECT STYLIST
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Continue Bar -->
<div class="continue-bar" id="continueBar">
    <div style="display:flex; align-items:center; gap:12px;">
        <div style="width:45px; height:45px; background:#fff0f3; border-radius:12px;
                    display:flex; align-items:center; justify-content:center; color:#c8506e;">
            <i class="fas fa-user-tie"></i>
        </div>
        <div>
            <div style="font-size:0.75rem; color:#888;">Selected Stylist</div>
            <div style="font-weight:700; color:#1a1a2e;" id="selectedStylistName">-</div>
        </div>
    </div>
    <button class="continue-btn" onclick="submitForm()">
        Next: Date & Time
        <i class="fas fa-arrow-right"></i>
    </button>
</div>

@endsection

@section('scripts')
<script>
function selectStylist(id, name, card) {
    document.querySelectorAll('.stylist-select-card').forEach(c => c.classList.remove('selected'));
    card.classList.add('selected');
    document.getElementById('selectedStylistId').value = id;
    document.getElementById('selectedStylistName').textContent = name;
    document.getElementById('continueBar').classList.add('show');
}

function submitForm() {
    if (!document.getElementById('selectedStylistId').value) {
        alert('Please select a stylist!');
        return;
    }
    document.getElementById('stylistForm').submit();
}
</script>
@endsection