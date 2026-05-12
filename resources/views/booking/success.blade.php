@extends('layouts.app')
@section('title', 'Booking Successful!')

@section('styles')
<style>
.success-section {
    min-height: 100vh;
    background: linear-gradient(135deg, #fff9fa 0%, #fff0f3 100%);
    display: flex;
    align-items: center;
    padding: 100px 0;
}

.success-card {
    background: white;
    border-radius: 25px;
    padding: 50px 40px;
    box-shadow: 0 20px 60px rgba(200,80,110,0.1);
    text-align: center;
}

.success-icon {
    width: 100px; height: 100px;
    background: linear-gradient(135deg, #10b981, #059669);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 25px;
    animation: successPop 0.5s ease;
    font-size: 2.5rem; color: white;
}

@keyframes successPop {
    0% { transform: scale(0); opacity: 0; }
    80% { transform: scale(1.1); }
    100% { transform: scale(1); opacity: 1; }
}

.success-title {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 700;
    color: #1a1a2e;
    margin-bottom: 10px;
}

.booking-id {
    background: #fff0f3;
    border: 2px dashed #c8506e;
    border-radius: 12px;
    padding: 12px 25px;
    display: inline-block;
    margin: 15px 0 25px;
    font-size: 0.9rem; color: #888;
}

.booking-id strong { color: #c8506e; font-size: 1.1rem; }

.detail-grid {
    background: #f9fafb;
    border-radius: 15px;
    padding: 25px;
    text-align: left;
    margin-bottom: 25px;
}

.detail-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f0f0f0;
    font-size: 0.9rem;
}

.detail-item:last-child { border-bottom: none; }
.detail-item span:first-child { color: #888; }
.detail-item span:last-child { font-weight: 600; color: #1a1a2e; }

.pending-notice {
    background: linear-gradient(135deg, #fffbeb, #fef3c7);
    border: 1px solid #fcd34d;
    border-radius: 15px;
    padding: 20px;
    margin-bottom: 25px;
    display: flex;
    gap: 15px;
    align-items: flex-start;
    text-align: left;
}

.confetti {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    pointer-events: none;
    z-index: 9999;
}
</style>
@endsection

@section('content')

<!-- Confetti Canvas -->
<canvas class="confetti" id="confetti"></canvas>

<section class="success-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="success-card">

                    <!-- Success Icon -->
                    <div class="success-icon">
                        <i class="fas fa-check"></i>
                    </div>

                    <h2 class="success-title">Payment Successful!</h2>
                    <p style="color:#888; margin-bottom:10px;">
                        Your appointment has been booked successfully.
                        We'll notify you once approved!
                    </p>

                    <div class="booking-id">
                        Booking ID: <strong>#{{ $appointment->id }}</strong>
                    </div>

                    <!-- Booking Details -->
                    <div class="detail-grid">
                        <div class="detail-item">
                            <span>Service</span>
                            <span>{{ $appointment->service->name ?? 'N/A' }}</span>
                        </div>
                        <div class="detail-item">
                            <span>Stylist</span>
                            <span>{{ $appointment->stylist->name ?? 'N/A' }}</span>
                        </div>
                        <div class="detail-item">
                            <span>Date</span>
                            <span>
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span>Time</span>
                            <span>
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span>Type</span>
                            <span>{{ $appointment->service_type == 'at_home' ? 'At Home' : 'At Salon' }}</span>
                        </div>
                        <div class="detail-item">
                            <span>Amount Paid</span>
                            <span style="color:#10b981;">
                                Rs. {{ number_format($appointment->booking_fee) }}
                            </span>
                        </div>
                        <div class="detail-item">
                            <span>Status</span>
                            <span style="background:#fff3cd; color:#856404; padding:3px 12px;
                                         border-radius:20px; font-size:0.82rem;">
                                ⏳ Pending Approval
                            </span>
                        </div>
                    </div>

                    <!-- Notice -->
                    <div class="pending-notice">
                        <i class="fas fa-bell" style="color:#f59e0b; font-size:1.3rem; margin-top:2px;"></i>
                        <div>
                            <strong style="color:#92400e; display:block; margin-bottom:4px;">
                                What happens next?
                            </strong>
                            <p style="color:#78350f; font-size:0.875rem; margin:0; line-height:1.7;">
                                Your appointment is pending admin approval. Once approved,
                                you will receive an email notification at
                                <strong>{{ session('user_email') }}</strong>.
                                This usually takes a few hours.
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="{{ route('client.appointments') }}"
                           style="background:linear-gradient(135deg,#c8506e,#8b2252); color:white;
                                  border-radius:30px; padding:13px 30px; font-weight:600;
                                  text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
                            <i class="fas fa-calendar-check"></i>
                            View My Appointments
                        </a>
                        <a href="{{ route('home') }}"
                           style="background:#f3f4f6; color:#555; border-radius:30px;
                                  padding:13px 30px; font-weight:600; text-decoration:none;">
                            <i class="fas fa-home me-2"></i>Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('scripts')
<script>
// Simple Confetti Animation
const canvas  = document.getElementById('confetti');
const ctx     = canvas.getContext('2d');
canvas.width  = window.innerWidth;
canvas.height = window.innerHeight;

const confettiPieces = [];
const colors = ['#c8506e', '#f4a0b5', '#10b981', '#f59e0b', '#3b82f6', '#8b5cf6'];

for (let i = 0; i < 150; i++) {
    confettiPieces.push({
        x: Math.random() * canvas.width,
        y: Math.random() * canvas.height - canvas.height,
        size: Math.random() * 8 + 4,
        color: colors[Math.floor(Math.random() * colors.length)],
        speed: Math.random() * 3 + 1,
        angle: Math.random() * 360,
        spin: Math.random() * 10 - 5,
    });
}

let animFrame;
function animateConfetti() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);

    confettiPieces.forEach(p => {
        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.angle * Math.PI / 180);
        ctx.fillStyle = p.color;
        ctx.fillRect(-p.size / 2, -p.size / 2, p.size, p.size);
        ctx.restore();

        p.y += p.speed;
        p.angle += p.spin;

        if (p.y > canvas.height) {
            p.y = -10;
            p.x = Math.random() * canvas.width;
        }
    });

    animFrame = requestAnimationFrame(animateConfetti);
}

animateConfetti();

// Stop after 4 seconds
setTimeout(() => {
    cancelAnimationFrame(animFrame);
    ctx.clearRect(0, 0, canvas.width, canvas.height);
}, 4000);
</script>
@endsection