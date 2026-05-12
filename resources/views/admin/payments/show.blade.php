@extends('layouts.admin')

@section('title', 'Payment Detail - Admin')
@section('page-title', 'Payment Detail')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">

        <!-- Back Button -->
        <div class="mb-4">
            <a href="{{ route('admin.payments') }}"
               style="color:#888; text-decoration:none; font-size:0.9rem; font-weight:500;">
                <i class="fas fa-arrow-left me-2"></i>Back to Payments
            </a>
        </div>

        <!-- Payment Status Card -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5>
                    <i class="fas fa-credit-card me-2" style="color:#c8506e;"></i>
                    Payment #{{ $payment->id }}
                </h5>
                <span class="status-badge badge-{{ $payment->status == 'paid' ? 'approved' : 'pending' }}">
                    {{ ucfirst($payment->status) }}
                </span>
            </div>

            <div class="p-4">
                <div class="row g-4">

                    <!-- Payment Info -->
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:15px; padding:25px;">
                            <h6 style="font-weight:700; color:#c8506e; margin-bottom:20px;">
                                <i class="fas fa-money-bill-wave me-2"></i>Payment Info
                            </h6>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0; border-bottom:1px solid #f0f0f0;">
                                <span style="color:#888; font-size:0.875rem;">Amount</span>
                                <span style="font-weight:700; color:#10b981; font-size:1.1rem;">
                                    Rs. {{ number_format($payment->amount) }}
                                </span>
                            </div>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0; border-bottom:1px solid #f0f0f0;">
                                <span style="color:#888; font-size:0.875rem;">Currency</span>
                                <span style="font-weight:600; color:#1a1a2e;">
                                    {{ $payment->currency }}
                                </span>
                            </div>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0; border-bottom:1px solid #f0f0f0;">
                                <span style="color:#888; font-size:0.875rem;">Status</span>
                                <span class="status-badge badge-{{ $payment->status == 'paid' ? 'approved' : 'pending' }}">
                                    {{ ucfirst($payment->status) }}
                                </span>
                            </div>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0; border-bottom:1px solid #f0f0f0;">
                                <span style="color:#888; font-size:0.875rem;">Paid At</span>
                                <span style="font-weight:600; color:#1a1a2e; font-size:0.875rem;">
                                    {{ $payment->paid_at
                                        ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y h:i A')
                                        : 'Not paid yet' }}
                                </span>
                            </div>

                            <div style="padding:10px 0;">
                                <span style="color:#888; font-size:0.875rem;">Stripe Payment ID</span>
                                <div style="font-size:0.78rem; color:#555; font-family:monospace;
                                            background:white; padding:8px 12px; border-radius:8px;
                                            margin-top:5px; word-break:break-all;
                                            border:1px solid #e5e7eb;">
                                    {{ $payment->stripe_payment_id }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Client Info -->
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:15px; padding:25px;">
                            <h6 style="font-weight:700; color:#c8506e; margin-bottom:20px;">
                                <i class="fas fa-user me-2"></i>Client Info
                            </h6>

                            <div style="display:flex; align-items:center; gap:12px; margin-bottom:15px;">
                                <div style="width:50px; height:50px;
                                            background:linear-gradient(135deg,#c8506e,#8b2252);
                                            border-radius:50%; display:flex; align-items:center;
                                            justify-content:center; color:white; font-weight:700;
                                            font-size:1.1rem;">
                                    {{ strtoupper(substr($payment->user->name ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:700; color:#1a1a2e;">
                                        {{ $payment->user->name ?? 'N/A' }}
                                    </div>
                                    <div style="font-size:0.82rem; color:#888;">
                                        {{ $payment->user->email ?? 'N/A' }}
                                    </div>
                                </div>
                            </div>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0; border-bottom:1px solid #f0f0f0;">
                                <span style="color:#888; font-size:0.875rem;">Phone</span>
                                <span style="font-weight:600; color:#1a1a2e; font-size:0.875rem;">
                                    {{ $payment->user->phone ?? 'N/A' }}
                                </span>
                            </div>

                            <div style="display:flex; justify-content:space-between;
                                        padding:10px 0;">
                                <span style="color:#888; font-size:0.875rem;">Joined</span>
                                <span style="font-weight:600; color:#1a1a2e; font-size:0.875rem;">
                                    {{ $payment->user
                                        ? \Carbon\Carbon::parse($payment->user->created_at)->format('M d, Y')
                                        : 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Appointment Info -->
                    <div class="col-12">
                        <div style="background:#f9fafb; border-radius:15px; padding:25px;">
                            <h6 style="font-weight:700; color:#c8506e; margin-bottom:20px;">
                                <i class="fas fa-calendar-alt me-2"></i>Appointment Info
                            </h6>

                            <div class="row g-3">
                                <div class="col-md-3">
                                    <div style="background:white; border-radius:12px; padding:15px;
                                                text-align:center;">
                                        <div style="font-size:0.75rem; color:#aaa; margin-bottom:5px;">
                                            SERVICE
                                        </div>
                                        <div style="font-weight:700; color:#1a1a2e; font-size:0.9rem;">
                                            {{ $payment->appointment->service->name ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="background:white; border-radius:12px; padding:15px;
                                                text-align:center;">
                                        <div style="font-size:0.75rem; color:#aaa; margin-bottom:5px;">
                                            STYLIST
                                        </div>
                                        <div style="font-weight:700; color:#1a1a2e; font-size:0.9rem;">
                                            {{ $payment->appointment->stylist->name ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="background:white; border-radius:12px; padding:15px;
                                                text-align:center;">
                                        <div style="font-size:0.75rem; color:#aaa; margin-bottom:5px;">
                                            DATE
                                        </div>
                                        <div style="font-weight:700; color:#1a1a2e; font-size:0.9rem;">
                                            {{ $payment->appointment
                                                ? \Carbon\Carbon::parse($payment->appointment->appointment_date)->format('M d, Y')
                                                : 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div style="background:white; border-radius:12px; padding:15px;
                                                text-align:center;">
                                        <div style="font-size:0.75rem; color:#aaa; margin-bottom:5px;">
                                            STATUS
                                        </div>
                                        <div>
                                            @if($payment->appointment)
                                                <span class="status-badge badge-{{ $payment->appointment->status }}">
                                                    {{ ucfirst($payment->appointment->status) }}
                                                </span>
                                            @else
                                                <span style="color:#888;">N/A</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- View Appointment Button -->
                            @if($payment->appointment)
                            <div class="mt-3">
                                <a href="{{ route('admin.appointments.show', $payment->appointment->id) }}"
                                   style="background:linear-gradient(135deg,#c8506e,#8b2252);
                                          color:white; padding:10px 25px; border-radius:10px;
                                          text-decoration:none; font-weight:600; font-size:0.875rem;">
                                    <i class="fas fa-eye me-2"></i>View Full Appointment
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

@endsection