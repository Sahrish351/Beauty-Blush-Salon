@extends('layouts.app')
@section('title', 'Book Appointment - Select Service')

@section('styles')
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

.booking-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #fdf2f5 0%, #fce4ec 50%, #fdf2f5 100%);
    padding-top: 80px;
}

/* Progress Steps */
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
    gap: 0;
}

.step-item {
    display: flex;
    align-items: center;
    gap: 8px;
}

.step-circle {
    width: 36px; height: 36px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.85rem;
    transition: all 0.3s;
}

.step-circle.active {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    box-shadow: 0 4px 15px rgba(200,80,110,0.4);
}

.step-circle.completed {
    background: #10b981;
    color: white;
}

.step-circle.inactive {
    background: #f3f4f6;
    color: #aaa;
    border: 2px solid #e5e7eb;
}

.step-text {
    font-size: 0.8rem;
    font-weight: 600;
}

.step-text.active { color: #c8506e; }
.step-text.completed { color: #10b981; }
.step-text.inactive { color: #aaa; }

.step-line {
    width: 50px; height: 2px;
    margin: 0 8px;
    border-radius: 2px;
}

.step-line.completed { background: #10b981; }
.step-line.inactive { background: #e5e7eb; }

/* Header */
.booking-header {
    text-align: center;
    padding: 40px 0 30px;
}

.booking-header h2 {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    color: #1a1a2e;
    margin-bottom: 8px;
}

.booking-header p { color: #888; font-size: 0.95rem; }

/* Type Toggle */
.type-toggle-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 35px;
}

.type-toggle {
    display: inline-flex;
    background: white;
    border-radius: 50px;
    padding: 5px;
    box-shadow: 0 5px 20px rgba(200,80,110,0.12);
}

.type-btn {
    padding: 11px 30px;
    border-radius: 50px;
    font-weight: 600;
    font-size: 0.9rem;
    cursor: pointer;
    transition: all 0.3s;
    color: #888;
    border: none;
    background: transparent;
}

.type-btn.active {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    box-shadow: 0 5px 15px rgba(200,80,110,0.3);
}

/* Category Title */
.category-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.3rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.category-title::after {
    content: '';
    flex: 1;
    height: 2px;
    background: linear-gradient(to right, #f4a0b5, transparent);
    border-radius: 2px;
}

/* Service Circle Cards */
.service-circle-card {
    background: white;
    border-radius: 20px;
    padding: 25px 15px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s;
    border: 3px solid transparent;
    position: relative;
    box-shadow: 0 3px 15px rgba(0,0,0,0.05);
}

.service-circle-card:hover {
    transform: translateY(-5px);
    border-color: #f4a0b5;
    box-shadow: 0 15px 35px rgba(200,80,110,0.15);
}

.service-circle-card.selected {
    border-color: #c8506e;
    background: linear-gradient(135deg, #fff0f3, #fff);
    box-shadow: 0 10px 30px rgba(200,80,110,0.2);
}

.circle-img-wrapper {
    width: 90px; height: 90px;
    border-radius: 50%;
    margin: 0 auto 12px;
    overflow: hidden;
    border: 3px solid #f4a0b5;
    transition: all 0.3s;
    position: relative;
}

.service-circle-card:hover .circle-img-wrapper,
.service-circle-card.selected .circle-img-wrapper {
    border-color: #c8506e;
    box-shadow: 0 5px 15px rgba(200,80,110,0.3);
}

.circle-img-wrapper img {
    width: 100%; height: 100%;
    object-fit: cover;
}

.circle-img-placeholder {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, #fff0f3, #ffe4ea);
    display: flex; align-items: center; justify-content: center;
    font-size: 2rem; color: #c8506e;
}

.selected-tick {
    position: absolute;
    top: -5px; right: -5px;
    width: 26px; height: 26px;
    background: #c8506e;
    border-radius: 50%;
    display: none;
    align-items: center; justify-content: center;
    color: white; font-size: 0.75rem;
    border: 2px solid white;
    z-index: 1;
}

.service-circle-card.selected .selected-tick { display: flex; }

.service-circle-name {
    font-weight: 700;
    color: #1a1a2e;
    font-size: 0.875rem;
    margin-bottom: 4px;
}

.service-circle-desc {
    font-size: 0.75rem;
    color: #888;
    margin-bottom: 8px;
    line-height: 1.4;
}

.service-price-pills {
    display: flex;
    justify-content: center;
    gap: 5px;
    flex-wrap: wrap;
}

.price-pill {
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
}

.price-pill.salon {
    background: #f0fdf4;
    color: #166534;
}

.price-pill.home {
    background: #fffbeb;
    color: #854d0e;
}

.duration-pill {
    background: #f8f9fa;
    color: #888;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 0.72rem;
    margin-top: 5px;
    display: inline-block;
}

/* Bottom Continue Bar */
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

.selected-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.selected-info-img {
    width: 45px; height: 45px;
    border-radius: 12px;
    object-fit: cover;
    background: #fff0f3;
    display: flex; align-items: center; justify-content: center;
    color: #c8506e;
}

.continue-btn {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border: none;
    border-radius: 30px;
    padding: 13px 35px;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    gap: 8px;
}

.continue-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(200,80,110,0.4);
}
</style>
@endsection

@section('content')
<div class="booking-page">

    <!-- Progress Steps -->
    <div class="progress-wrapper">
        <div class="container">
            <div class="progress-steps">
                <div class="step-item">
                    <div class="step-circle active">1</div>
                    <span class="step-text active">Service</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item">
                    <div class="step-circle inactive">2</div>
                    <span class="step-text inactive">Stylist</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item">
                    <div class="step-circle inactive">3</div>
                    <span class="step-text inactive">Date & Time</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item">
                    <div class="step-circle inactive">4</div>
                    <span class="step-text inactive">Confirm</span>
                </div>
                <div class="step-line inactive"></div>
                <div class="step-item">
                    <div class="step-circle inactive">5</div>
                    <span class="step-text inactive">Payment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container pb-5" style="padding-bottom: 100px !important;">

        <!-- Header -->
        <div class="booking-header">
            <h2>Our <span style="color:#c8506e;">Services</span></h2>
            <p>Choose from our wide range of premium beauty services<br>
               tailored to your individual needs and style.</p>
        </div>

        <!-- Type Toggle -->
        <div class="type-toggle-wrapper">
            <div class="type-toggle">
                <button class="type-btn {{ request('type', 'at_salon') == 'at_salon' ? 'active' : '' }}"
                        onclick="switchType('at_salon')">
                    <i class="fas fa-store me-2"></i>At Salon
                </button>
                <button class="type-btn {{ request('type') == 'at_home' ? 'active' : '' }}"
                        onclick="switchType('at_home')">
                    <i class="fas fa-home me-2"></i>At Home
                </button>
            </div>
        </div>

        <!-- Form -->
        <form action="{{ route('booking.service.post') }}" method="POST" id="serviceForm">
            @csrf
            <input type="hidden" name="service_id" id="selectedServiceId">
            <input type="hidden" name="service_type" id="selectedServiceType"
                   value="{{ request('type', 'at_salon') }}">

            @if($categories->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-spa fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No services available yet.</p>
                </div>
            @else
                @foreach($categories as $category)
                    @if($category->services->isNotEmpty())
                    <div class="mb-5">
                        <h5 class="category-title">
                            <i class="{{ $category->icon ?? 'fas fa-spa' }}"
                               style="color:#c8506e;"></i>
                            {{ $category->name }}
                        </h5>

                        <div class="row g-4">
                            @foreach($category->services as $service)
                            <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                                <div class="service-circle-card"
                                     onclick="selectService({{ $service->id }}, '{{ addslashes($service->name) }}', this)"
                                     data-id="{{ $service->id }}"
                                     data-name="{{ $service->name }}"
                                     data-price-salon="{{ $service->at_salon_price }}"
                                     data-price-home="{{ $service->at_home_price }}"
                                     data-duration="{{ $service->duration_minutes }}">

                                    <div class="circle-img-wrapper">
                                        <div class="selected-tick">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        @if($service->image)
                                            <img src="{{ asset('storage/' . $service->image) }}"
                                                 alt="{{ $service->name }}">
                                        @else
                                            <div class="circle-img-placeholder">
                                                <i class="{{ $category->icon ?? 'fas fa-spa' }}"></i>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="service-circle-name">{{ $service->name }}</div>
                                    <div class="service-circle-desc">
                                        {{ Str::limit($service->description, 40) ?? '' }}
                                    </div>

                                    <div class="service-price-pills">
                                        <span class="price-pill salon">
                                            Rs. {{ number_format($service->at_salon_price) }}
                                        </span>
                                    </div>
                                    <div class="duration-pill">
                                        <i class="fas fa-clock me-1"></i>
                                        {{ $service->duration_minutes }} min
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                @endforeach
            @endif
        </form>
    </div>
</div>

<!-- Continue Bar -->
<div class="continue-bar" id="continueBar">
    <div class="selected-info">
        <div style="width:45px; height:45px; background:#fff0f3; border-radius:12px;
                    display:flex; align-items:center; justify-content:center; color:#c8506e;">
            <i class="fas fa-spa"></i>
        </div>
        <div>
            <div style="font-weight:700; color:#1a1a2e; font-size:0.9rem;" id="selectedServiceName">
                No service selected
            </div>
            <div style="font-size:0.8rem; color:#888;" id="selectedServicePrice"></div>
        </div>
    </div>
    <button class="continue-btn" onclick="submitForm()">
        Next: Select Stylist
        <i class="fas fa-arrow-right"></i>
    </button>
</div>

@endsection

@section('scripts')
<script>
let serviceType = '{{ request("type", "at_salon") }}';

function selectService(id, name, card) {
    document.querySelectorAll('.service-circle-card').forEach(c => {
        c.classList.remove('selected');
    });
    card.classList.add('selected');

    const price = serviceType === 'at_salon'
        ? card.dataset.priceSalon
        : card.dataset.priceHome;

    document.getElementById('selectedServiceId').value = id;
    document.getElementById('selectedServiceName').textContent = name;
    document.getElementById('selectedServicePrice').textContent =
        'Rs. ' + parseFloat(price).toLocaleString() + ' · ' +
        card.dataset.duration + ' min';

    document.getElementById('continueBar').classList.add('show');
}

function switchType(type) {
    serviceType = type;
    document.getElementById('selectedServiceType').value = type;
    window.location.href = '{{ route("booking.service") }}?type=' + type;
}

function submitForm() {
    if (!document.getElementById('selectedServiceId').value) {
        alert('Please select a service!');
        return;
    }
    document.getElementById('serviceForm').submit();
}
</script>
@endsection