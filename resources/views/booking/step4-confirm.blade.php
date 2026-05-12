@extends('layouts.app')
@section('title', 'Book Appointment - Confirm')

@section('styles')
<style>
.booking-hero {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    padding: 120px 0 60px;
}

.booking-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0;
    margin-top: 30px;
    flex-wrap: wrap;
}

.step-circle {
    width: 38px; height: 38px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 0.9rem;
}

.step-circle.active { background: linear-gradient(135deg,#c8506e,#8b2252); color:white; }
.step-circle.completed { background: #10b981; color: white; }
.step-circle.inactive { background: rgba(255,255,255,0.1); color: rgba(255,255,255,0.4); }
.step-label { font-size: 0.8rem; font-weight: 500; margin-left: 6px; }
.step-label.active { color: white; }
.step-label.inactive { color: rgba(255,255,255,0.4); }
.step-label.completed { color: #10b981; }
.step-line { width: 40px; height: 2px; background: rgba(255,255,255,0.1); margin: 0 8px; }
.step-line.completed { background: #10b981; }

.confirm-card {
    background: white;
    border-radius: 20px;
    padding: 30px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.06);
}

.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 14px 0;
    border-bottom: 1px solid #f5f5f5;
}

.detail-row:last-child { border-bottom: none; }
.detail-label { color: #888; font-size: 0.9rem; }
.detail-value { font-weight: 700; color: #1a1a2e; font-size: 0.9rem; }
</style>
@endsection

@section('content')

<section class="booking-hero">
    <div class="container text-center" style="position:relative; z-index:1;">
        <h2 style="font-family:'Playfair Display',serif; color:white; font-size:2.2rem;">
            Confirm Your <span style="color:#f4a0b5;">Booking</span>
        </h2>

        <!-- Steps -->
        <div class="booking-steps">
            <div class="d-flex align-items-center">
                <div class="step-circle completed"><i class="fas fa-check"></i></div>
                <span class="step-label completed">Service</span>
            </div>
            <div class="step-line completed"></div>
            <div class="d-flex align-items-center">
                <div class="step-circle completed"><i class="fas fa-check"></i></div>
                <span class="step-label completed">Stylist</span>
            </div>
            <div class="step-line completed"></div>
            <div class="d-flex align-items-center">
                <div class="step-circle completed"><i class="fas fa-check"></i></div>
                <span class="step-label completed">Time Slot</span>
            </div>
            <div class="step-line completed"></div>
            <div class="d-flex align-items-center">
                <div class="step-circle active">4</div>
                <span class="step-label active">Confirm</span>
            </div>
            <div class="step-line"></div>
            <div class="d-flex align-items-center">
                <div class="step-circle inactive">5</div>
                <span class="step-label inactive">Payment</span>
            </div>
        </div>
    </div>
</section>

<section style="padding:50px 0; background:#fff9fa;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <form action="{{ route('booking.confirm.post') }}" method="POST">
                    @csrf

                    <!-- Booking Summary -->
                    <div class="confirm-card mb-4">
                        <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:20px; padding-bottom:12px;
                                    border-bottom:2px solid #fff0f3;">
                            <i class="fas fa-clipboard-list me-2" style="color:#c8506e;"></i>
                            Booking Summary
                        </h5>

                        <div class="detail-row">
                            <span class="detail-label">Service</span>
                            <span class="detail-value">{{ $service->name }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Service Type</span>
                            <span class="detail-value">
                                {{ $booking['service_type'] == 'at_home' ? '🏠 At Home' : '💇 At Salon' }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Stylist</span>
                            <span class="detail-value">{{ $stylist->name }}</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Date</span>
                            <span class="detail-value">
                                {{ \Carbon\Carbon::parse($slot->date)->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Time</span>
                            <span class="detail-value">
                                {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }}
                                - {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                            </span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Duration</span>
                            <span class="detail-value">{{ $service->duration_minutes }} minutes</span>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Service Price</span>
                            <span class="detail-value">
                                Rs. {{ number_format($booking['service_price']) }}
                            </span>
                        </div>
                        <div class="detail-row" style="background:#fff0f3; margin:0 -30px; padding:14px 30px;">
                            <span style="font-weight:700; color:#1a1a2e;">Booking Fee (Advance)</span>
                            <span style="font-size:1.3rem; font-weight:800; color:#c8506e;">Rs. 100</span>
                        </div>
                    </div>

                    <!-- Address (At Home only) -->
                    @if($booking['service_type'] == 'at_home')
                    <div class="confirm-card mb-4">
                        <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:15px;">
                            <i class="fas fa-map-marker-alt me-2" style="color:#c8506e;"></i>
                            Your Address *
                        </h5>
                        <textarea name="address" class="form-control" rows="3"
                                  placeholder="Enter your complete address where stylist should come..."
                                  style="border:2px solid #f0f0f0; border-radius:12px; padding:12px;"
                                  required>{{ $booking['address'] ?? '' }}</textarea>
                        <small style="color:#888; font-size:0.8rem; margin-top:5px; display:block;">
                            <i class="fas fa-info-circle me-1"></i>
                            Please provide complete address with nearby landmark
                        </small>
                    </div>
                    @endif

                    <!-- Notes -->
                    <div class="confirm-card mb-4">
                        <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:15px;">
                            <i class="fas fa-sticky-note me-2" style="color:#c8506e;"></i>
                            Special Notes (Optional)
                        </h5>
                        <textarea name="notes" class="form-control" rows="2"
                                  placeholder="Any special requirements or notes..."
                                  style="border:2px solid #f0f0f0; border-radius:12px; padding:12px;">{{ $booking['notes'] ?? '' }}</textarea>
                    </div>

                    <!-- Payment Notice -->
                    <div style="background:linear-gradient(135deg,#ecfdf5,#d1fae5); border:1px solid #a7f3d0;
                                border-radius:15px; padding:20px; margin-bottom:25px;">
                        <div style="display:flex; align-items:center; gap:12px;">
                            <i class="fas fa-lock" style="color:#10b981; font-size:1.3rem;"></i>
                            <div>
                                <div style="font-weight:700; color:#065f46;">Secure Payment</div>
                                <div style="font-size:0.85rem; color:#047857;">
                                    You will pay Rs. 100 advance booking fee via Stripe on next step.
                                    Remaining amount to be paid at time of service.
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn w-100"
                            style="background:linear-gradient(135deg,#c8506e,#8b2252); color:white;
                                   border-radius:15px; padding:16px; font-size:1.05rem;
                                   font-weight:700; border:none;">
                        Proceed to Payment <i class="fas fa-arrow-right ms-2"></i>
                    </button>

                    <div class="text-center mt-3">
                        <a href="{{ route('booking.timeslot') }}"
                           style="color:#888; font-size:0.875rem; text-decoration:none;">
                            <i class="fas fa-arrow-left me-1"></i>Go Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection