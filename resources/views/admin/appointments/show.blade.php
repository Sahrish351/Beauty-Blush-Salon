@extends('layouts.admin')

@section('title', 'Appointment Detail - Admin')
@section('page-title', 'Appointment Detail')

@section('content')

<div class="row">
    <div class="col-lg-8">
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5><i class="fas fa-calendar-alt me-2" style="color:#c8506e;"></i>
                    Appointment #{{ $appointment->id }}
                </h5>
                <a href="{{ route('admin.appointments') }}"
                   style="color:#888; text-decoration:none; font-size:0.875rem;">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
            </div>
            <div class="p-4">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:12px; padding:20px;">
                            <h6 class="fw-bold mb-3" style="color:#c8506e;">
                                <i class="fas fa-user me-2"></i>Client Info
                            </h6>
                            <p class="mb-1"><strong>Name:</strong> {{ $appointment->user->name ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $appointment->user->email ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Phone:</strong> {{ $appointment->user->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:12px; padding:20px;">
                            <h6 class="fw-bold mb-3" style="color:#c8506e;">
                                <i class="fas fa-spa me-2"></i>Service Info
                            </h6>
                            <p class="mb-1"><strong>Service:</strong> {{ $appointment->service->name ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Type:</strong>
                                {{ $appointment->service_type == 'at_home' ? 'At Home' : 'At Salon' }}
                            </p>
                            <p class="mb-0"><strong>Price:</strong> Rs. {{ number_format($appointment->service_price) }}</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:12px; padding:20px;">
                            <h6 class="fw-bold mb-3" style="color:#c8506e;">
                                <i class="fas fa-user-tie me-2"></i>Stylist Info
                            </h6>
                            <p class="mb-1"><strong>Name:</strong> {{ $appointment->stylist->name ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $appointment->stylist->phone ?? 'N/A' }}</p>
                            <p class="mb-0"><strong>Date:</strong>
                                {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y h:i A') }}
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div style="background:#f9fafb; border-radius:12px; padding:20px;">
                            <h6 class="fw-bold mb-3" style="color:#c8506e;">
                                <i class="fas fa-info-circle me-2"></i>Status Info
                            </h6>
                            <p class="mb-1">
                                <strong>Status:</strong>
                                <span class="status-badge badge-{{ $appointment->status }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </p>
                            <p class="mb-1">
                                <strong>Payment:</strong>
                                @if($appointment->payment)
                                    <span class="status-badge badge-{{ $appointment->payment->status == 'paid' ? 'approved' : 'pending' }}">
                                        {{ ucfirst($appointment->payment->status) }}
                                    </span>
                                @else
                                    <span class="status-badge badge-cancelled">Not Paid</span>
                                @endif
                            </p>
                            <p class="mb-0"><strong>Booking Fee:</strong>
                                Rs. {{ number_format($appointment->booking_fee) }}
                            </p>
                        </div>
                    </div>
                    @if($appointment->address)
                    <div class="col-12">
                        <div style="background:#fff0f3; border-radius:12px; padding:20px;">
                            <h6 class="fw-bold mb-2" style="color:#c8506e;">
                                <i class="fas fa-map-marker-alt me-2"></i>Address (At Home)
                            </h6>
                            <p class="mb-0">{{ $appointment->address }}</p>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3 mt-4">
                    @if($appointment->status == 'pending')
                        <form action="{{ route('admin.appointments.approve', $appointment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Approve this appointment?')">
                            @csrf
                            <button type="submit" class="btn"
                                    style="background:#d1fae5; color:#065f46;
                                           border-radius:10px; font-weight:600;
                                           padding:10px 25px; border:none;">
                                <i class="fas fa-check me-2"></i>Approve
                            </button>
                        </form>
                    @endif

                    @if($appointment->status == 'approved')
                        <form action="{{ route('admin.appointments.complete', $appointment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Mark as completed?')">
                            @csrf
                            <button type="submit" class="btn"
                                    style="background:#dbeafe; color:#1e40af;
                                           border-radius:10px; font-weight:600;
                                           padding:10px 25px; border:none;">
                                <i class="fas fa-check-double me-2"></i>Mark Completed
                            </button>
                        </form>
                    @endif

                    @if(!in_array($appointment->status, ['completed', 'cancelled']))
                        <form action="{{ route('admin.appointments.cancel', $appointment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Cancel this appointment?')">
                            @csrf
                            <button type="submit" class="btn"
                                    style="background:#fee2e2; color:#dc2626;
                                           border-radius:10px; font-weight:600;
                                           padding:10px 25px; border:none;">
                                <i class="fas fa-times me-2"></i>Cancel
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Detail -->
    <div class="col-lg-4">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-credit-card me-2" style="color:#c8506e;"></i>Payment Detail</h5>
            </div>
            <div class="p-4">
                @if($appointment->payment)
                    <div class="mb-3">
                        <label style="font-size:0.8rem; color:#888; font-weight:600;">
                            PAYMENT ID
                        </label>
                        <p style="font-size:0.85rem; word-break:break-all;">
                            {{ $appointment->payment->stripe_payment_id }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:0.8rem; color:#888; font-weight:600;">AMOUNT</label>
                        <p style="font-size:1.5rem; font-weight:800; color:#10b981;">
                            Rs. {{ number_format($appointment->payment->amount) }}
                        </p>
                    </div>
                    <div class="mb-3">
                        <label style="font-size:0.8rem; color:#888; font-weight:600;">STATUS</label>
                        <p>
                            <span class="status-badge badge-{{ $appointment->payment->status == 'paid' ? 'approved' : 'pending' }}">
                                {{ ucfirst($appointment->payment->status) }}
                            </span>
                        </p>
                    </div>
                    @if($appointment->payment->paid_at)
                    <div class="mb-3">
                        <label style="font-size:0.8rem; color:#888; font-weight:600;">PAID AT</label>
                        <p style="font-size:0.875rem;">
                            {{ \Carbon\Carbon::parse($appointment->payment->paid_at)->format('M d, Y h:i A') }}
                        </p>
                    </div>
                    @endif
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-times-circle fa-3x mb-3" style="color:#fee2e2;"></i>
                        <p style="color:#888;">No payment found</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection