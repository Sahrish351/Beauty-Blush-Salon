@extends('layouts.app')
@section('title', 'Book Appointment - Payment')

@section('styles')
<style>

/* Browser autofill warning hide */
[data-lastpass-icon-root],
[data-dashlane-clip],
div[style*="position: absolute"][style*="z-index: 2147483647"] {
    display: none !important;
}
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

.step-circle.active { background: linear-gradient(135deg,#c8506e,#8b2252); color:white; }
.step-circle.completed { background: #10b981; color: white; }
.step-circle.inactive { background: #f3f4f6; color: #aaa; border: 2px solid #e5e7eb; }
.step-text { font-size: 0.8rem; font-weight: 600; margin-left: 6px; }
.step-text.active { color: #c8506e; }
.step-text.completed { color: #10b981; }
.step-text.inactive { color: #aaa; }
.step-line { width: 50px; height: 2px; margin: 0 8px; border-radius: 2px; }
.step-line.completed { background: #10b981; }
.step-line.inactive { background: #e5e7eb; }

.payment-wrapper {
    max-width: 900px;
    margin: 0 auto;
    padding: 40px 15px 60px;
}

.card-form {
    background: white;
    border-radius: 25px;
    padding: 35px;
    box-shadow: 0 10px 40px rgba(200,80,110,0.1);
}

.form-section-title {
    font-weight: 700;
    color: #1a1a2e;
    font-size: 1.1rem;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 15px;
    border-bottom: 2px solid #fce4ec;
}

/* Card Input Fields */
.field-label {
    font-weight: 700;
    color: #555;
    font-size: 0.85rem;
    margin-bottom: 8px;
    display: block;
}

.stripe-field {
    border: 2px solid #f0e4e8;
    border-radius: 12px;
    padding: 15px 18px;
    background: #fdf8f9;
    min-height: 52px;
    transition: all 0.3s;
}

.stripe-field.StripeElement--focus {
    border-color: #c8506e;
    background: white;
    box-shadow: 0 0 0 3px rgba(200,80,110,0.1);
}

.stripe-field.StripeElement--invalid {
    border-color: #ef4444;
    background: #fff5f5;
}

/* Visual Card Preview */
.card-preview {
    background: linear-gradient(135deg, #c8506e, #8b2252);
    border-radius: 18px;
    padding: 25px;
    margin-bottom: 25px;
    color: white;
    position: relative;
    overflow: hidden;
    min-height: 140px;
}

.card-preview::before {
    content: '';
    position: absolute;
    top: -30px; right: -30px;
    width: 150px; height: 150px;
    background: rgba(255,255,255,0.1);
    border-radius: 50%;
}

.card-preview::after {
    content: '';
    position: absolute;
    bottom: -40px; right: 40px;
    width: 120px; height: 120px;
    background: rgba(255,255,255,0.05);
    border-radius: 50%;
}

.card-chip {
    width: 40px; height: 30px;
    background: linear-gradient(135deg, #ffd700, #ffb700);
    border-radius: 6px;
    margin-bottom: 20px;
}

.card-number-display {
    font-size: 1.2rem;
    font-weight: 600;
    letter-spacing: 3px;
    margin-bottom: 15px;
    font-family: monospace;
}

.card-bottom {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
}

.card-label {
    font-size: 0.65rem;
    opacity: 0.7;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.card-value {
    font-size: 0.9rem;
    font-weight: 600;
}

/* Error */
.field-error {
    color: #ef4444;
    font-size: 0.78rem;
    margin-top: 5px;
    min-height: 18px;
}

/* Pay Button */
.pay-now-btn {
    width: 100%;
    background: linear-gradient(135deg, #c8506e, #8b2252);
    color: white;
    border: none;
    border-radius: 15px;
    padding: 17px;
    font-size: 1.05rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 25px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    box-shadow: 0 8px 25px rgba(200,80,110,0.3);
}

.pay-now-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 35px rgba(200,80,110,0.4);
}

.pay-now-btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
    transform: none;
}

/* Summary Card */
.summary-card {
    background: linear-gradient(135deg, #1a1a2e, #2d1b35);
    border-radius: 25px;
    padding: 30px;
    color: white;
    position: sticky;
    top: 130px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    padding: 11px 0;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    font-size: 0.875rem;
}

.summary-item:last-child { border-bottom: none; }
.summary-label { color: rgba(255,255,255,0.6); }
.summary-value { font-weight: 600; color: white; text-align: right; max-width: 55%; }

.total-box {
    background: rgba(200,80,110,0.2);
    border: 1px solid rgba(200,80,110,0.3);
    border-radius: 15px;
    padding: 18px;
    margin: 20px 0;
    text-align: center;
}

.total-amount { font-size: 2.2rem; font-weight: 800; color: #f4a0b5; }
.total-note { font-size: 0.75rem; color: rgba(255,255,255,0.4); margin-top: 5px; }

.next-step-item {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 12px;
    font-size: 0.82rem;
    color: rgba(255,255,255,0.7);
}

.next-step-icon {
    width: 22px; height: 22px;
    background: rgba(200,80,110,0.3);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.65rem;
    color: #f4a0b5;
    flex-shrink: 0;
    margin-top: 1px;
}

.security-row {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 18px;
    flex-wrap: wrap;
}

.security-badge {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 0.75rem;
    color: #aaa;
}

/* Test Card Info */
.test-card-box {
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 12px;
    padding: 12px 15px;
    margin-bottom: 20px;
    font-size: 0.82rem;
    color: #1e40af;
}
</style>
@endsection

@section('content')
<div class="booking-page">

    <!-- Progress -->
    <div class="progress-wrapper">
        <div class="container">
            <div class="progress-steps">
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Service</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Stylist</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Date & Time</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle completed"><i class="fas fa-check"></i></div>
                    <span class="step-text completed ms-2">Confirm</span>
                </div>
                <div class="step-line completed"></div>
                <div class="d-flex align-items-center">
                    <div class="step-circle active">5</div>
                    <span class="step-text active ms-2">Payment</span>
                </div>
            </div>
        </div>
    </div>

    <div class="payment-wrapper">
        <div class="text-center mb-4">
            <h2 style="font-family:'Playfair Display',serif; font-size:1.8rem; color:#1a1a2e;">
                <i class="fas fa-lock me-2" style="color:#10b981;"></i>
                Secure Payment
            </h2>
            <p style="color:#888; font-size:0.9rem;">
                Complete your booking with a secure payment
            </p>
        </div>

        <div class="row g-4">

            <!-- Payment Form -->
            <div class="col-lg-7">
                <div class="card-form">
                    <div class="form-section-title">
                        <i class="fas fa-credit-card" style="color:#c8506e;"></i>
                        Enter Your Credit Card Details
                    </div>

                    <!-- Visual Card Preview -->
                    <div class="card-preview">
                        <div class="card-chip"></div>
                        <div class="card-number-display" id="cardNumberDisplay">
                            •••• •••• •••• ••••
                        </div>
                        <div class="card-bottom">
                            <div>
                                <div class="card-label">Card Holder</div>
                                <div class="card-value">Beauty Blush Client</div>
                            </div>
                            <div>
                                <div class="card-label">Expires</div>
                                <div class="card-value" id="cardExpiryDisplay">MM/YY</div>
                            </div>
                            <div style="position:relative; z-index:1;">
                                <i class="fab fa-cc-visa" style="font-size:2rem; opacity:0.8;"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Test Card Info -->
                    <!-- <div class="test-card-box">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Test Card:</strong> 4242 4242 4242 4242 &nbsp;|&nbsp;
                        Exp: 12/34 &nbsp;|&nbsp; CVC: 123
                    </div> -->

                    <form id="paymentForm">
                        @csrf

                        <!-- Card Number -->
                        <div class="mb-3">
                            <label class="field-label">
                                <i class="fas fa-credit-card me-1" style="color:#c8506e;"></i>
                                Card Number
                            </label>
                            <div id="card-number" class="stripe-field"></div>
                            <div class="field-error" id="card-number-error"></div>
                        </div>

                        <!-- Expiry + CVC -->
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="field-label">
                                    <i class="fas fa-calendar me-1" style="color:#c8506e;"></i>
                                    Expiration Date
                                </label>
                                <div id="card-expiry" class="stripe-field"></div>
                                <div class="field-error" id="card-expiry-error"></div>
                            </div>
                            <div class="col-6">
                                <label class="field-label">
                                    <i class="fas fa-lock me-1" style="color:#c8506e;"></i>
                                    CVV / CVC
                                </label>
                                <div id="card-cvc" class="stripe-field"></div>
                                <div class="field-error" id="card-cvc-error"></div>
                            </div>
                        </div>

                        <!-- General Error -->
                        <div id="card-errors" style="color:#ef4444; font-size:0.85rem; margin-top:5px;"></div>

                        <button type="submit" id="payBtn" class="pay-now-btn">
                            <i class="fas fa-lock"></i>
                            Pay Now — Rs. 100
                        </button>
                    </form>

                    <div class="security-row">
                        <div class="security-badge">
                            <i class="fas fa-shield-alt" style="color:#10b981;"></i>
                            SSL Secured
                        </div>
                        <div class="security-badge">
                            <i class="fab fa-stripe" style="color:#635bff; font-size:1rem;"></i>
                            Stripe Gateway
                        </div>
                        <div class="security-badge">
                            <i class="fas fa-lock" style="color:#c8506e;"></i>
                            Safe & Secure
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="col-lg-5">
                <div class="summary-card">
                    <div class="form-section-title"
                         style="border-bottom-color:rgba(255,255,255,0.1); color:white;">
                        <i class="fas fa-receipt" style="color:#f4a0b5;"></i>
                        Payment Summary
                    </div>

                    <div class="summary-item">
                        <span class="summary-label">Service</span>
                        <span class="summary-value">{{ $booking['service_name'] }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Type</span>
                        <span class="summary-value">
                            {{ $booking['service_type'] == 'at_home' ? 'At Home' : 'At Salon' }}
                        </span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Stylist</span>
                        <span class="summary-value">{{ $booking['stylist_name'] }}</span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Date</span>
                        <span class="summary-value">
                            {{ \Carbon\Carbon::parse($booking['slot_date'])->format('M d, Y') }}
                        </span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Time</span>
                        <span class="summary-value">
                            {{ \Carbon\Carbon::parse($booking['slot_start'])->format('h:i A') }}
                        </span>
                    </div>
                    <div class="summary-item">
                        <span class="summary-label">Service Price</span>
                        <span class="summary-value">
                            Rs. {{ number_format($booking['service_price']) }}
                        </span>
                    </div>

                    <div class="total-box">
                        <div style="font-size:0.82rem; color:rgba(255,255,255,0.6); margin-bottom:5px;">
                            Total to Pay Now
                        </div>
                        <div class="total-amount">RS. 100.00</div>
                        <div class="total-note">
                            Remaining Rs. {{ number_format($booking['service_price'] - 100) }}
                            to be paid at salon
                        </div>
                    </div>

                    <div>
                        <div style="font-size:0.82rem; color:rgba(255,255,255,0.5);
                                    font-weight:600; margin-bottom:12px;">
                            What happens next?
                        </div>
                        <div class="next-step-item">
                            <div class="next-step-icon"><i class="fas fa-check"></i></div>
                            Your appointment will be confirmed
                        </div>
                        <div class="next-step-item">
                            <div class="next-step-icon"><i class="fas fa-envelope"></i></div>
                            You'll receive a confirmation email
                        </div>
                        <div class="next-step-item">
                            <div class="next-step-icon"><i class="fas fa-money-bill"></i></div>
                            Remaining Rs. {{ number_format($booking['service_price'] - 100) }}
                            paid at salon
                        </div>
                        <div class="next-step-item">
                            <div class="next-step-icon"><i class="fas fa-calendar"></i></div>
                            Manage from your dashboard
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://js.stripe.com/v3/"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    var stripe   = Stripe('{{ $stripeKey }}');
    var elements = stripe.elements({
        fonts: [{
            cssSrc: 'https://fonts.bunny.net/css?family=poppins:400,500,600'
        }]
    });

    var style = {
        base: {
            color: '#1a1a2e',
            fontFamily: '"Poppins", sans-serif',
            fontSmoothing: 'antialiased',
            fontSize: '15px',
            '::placeholder': { color: '#c4b5c0' }
        },
        invalid: {
            color: '#ef4444',
            iconColor: '#ef4444'
        }
    };

    // 3 alag elements banao
    var cardNumber = elements.create('cardNumber', { style: style, showIcon: true });
    var cardExpiry = elements.create('cardExpiry', { style: style });
    var cardCvc    = elements.create('cardCvc',    { style: style });

    // Mount karo
    cardNumber.mount('#card-number');
    cardExpiry.mount('#card-expiry');
    cardCvc.mount('#card-cvc');

    // Card number change - preview update karo
    cardNumber.on('change', function(event) {
        document.getElementById('card-number-error').textContent =
            event.error ? event.error.message : '';

        // Card type icon update
        if (event.brand) {
            var icons = {
                'visa': 'fa-cc-visa',
                'mastercard': 'fa-cc-mastercard',
                'amex': 'fa-cc-amex',
                'discover': 'fa-cc-discover',
            };
            var iconClass = icons[event.brand] || 'fa-credit-card';
            document.querySelector('.card-preview .fab, .card-preview .fas') &&
                (document.querySelector('.card-preview i').className =
                    'fab ' + iconClass + ' fa-2x');
        }
    });

    cardExpiry.on('change', function(event) {
        document.getElementById('card-expiry-error').textContent =
            event.error ? event.error.message : '';
    });

    cardCvc.on('change', function(event) {
        document.getElementById('card-cvc-error').textContent =
            event.error ? event.error.message : '';
    });

    // Form submit
    document.getElementById('paymentForm').addEventListener('submit', function(event) {
        event.preventDefault();

        var btn = document.getElementById('payBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Processing Payment...';

        stripe.createPaymentMethod({
            type: 'card',
            card: cardNumber,
        }).then(function(result) {
            if (result.error) {
                document.getElementById('card-errors').textContent = result.error.message;
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-lock me-2"></i> Pay Now — Rs. 100';
            } else {
                // Server ko send karo
                var submitForm = document.createElement('form');
                submitForm.method = 'POST';
                submitForm.action = '{{ route("booking.payment.post") }}';

                var csrfInput   = document.createElement('input');
                csrfInput.type  = 'hidden';
                csrfInput.name  = '_token';
                csrfInput.value = '{{ csrf_token() }}';

                var pmInput   = document.createElement('input');
                pmInput.type  = 'hidden';
                pmInput.name  = 'payment_method_id';
                pmInput.value = result.paymentMethod.id;

                submitForm.appendChild(csrfInput);
                submitForm.appendChild(pmInput);
                document.body.appendChild(submitForm);
                submitForm.submit();
            }
        });
    });
});
</script>
@endsection