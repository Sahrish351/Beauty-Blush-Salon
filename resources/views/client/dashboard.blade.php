@extends('layouts.client')

@section('title', 'Dashboard - Beauty Blush Salon')
@section('page-title', 'My Dashboard')

@section('content')

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-4 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalAppointments }}</div>
                    <div class="stat-label">Total Appointments</div>
                </div>
                <div class="stat-icon" style="background: #fff0f3;">
                    <i class="fas fa-calendar-alt" style="color: #c8506e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="border-left-color: #f59e0b;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $pendingAppointments }}</div>
                    <div class="stat-label">Pending Appointments</div>
                </div>
                <div class="stat-icon" style="background: #fffbeb;">
                    <i class="fas fa-clock" style="color: #f59e0b;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 col-md-6">
        <div class="stat-card" style="border-left-color: #10b981;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $completedAppointments }}</div>
                    <div class="stat-label">Completed Appointments</div>
                </div>
                <div class="stat-icon" style="background: #ecfdf5;">
                    <i class="fas fa-check-circle" style="color: #10b981;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-12">
        <div class="custom-table p-4">
            <h5 style="font-weight: 700; color: #1a1a2e; margin-bottom: 20px;">
                <i class="fas fa-bolt me-2" style="color: #c8506e;"></i>Quick Actions
            </h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <a href="{{ route('booking.service') }}"
                       style="display:block; background: linear-gradient(135deg, #c8506e, #8b2252);
                              color: white; border-radius: 12px; padding: 20px; text-decoration: none;
                              text-align: center; transition: all 0.3s;">
                        <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                        <div style="font-weight: 600;">Book New Appointment</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('client.appointments') }}"
                       style="display:block; background: linear-gradient(135deg, #667eea, #764ba2);
                              color: white; border-radius: 12px; padding: 20px; text-decoration: none;
                              text-align: center; transition: all 0.3s;">
                        <i class="fas fa-list fa-2x mb-2"></i>
                        <div style="font-weight: 600;">View All Appointments</div>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('client.profile') }}"
                       style="display:block; background: linear-gradient(135deg, #f093fb, #f5576c);
                              color: white; border-radius: 12px; padding: 20px; text-decoration: none;
                              text-align: center; transition: all 0.3s;">
                        <i class="fas fa-user-edit fa-2x mb-2"></i>
                        <div style="font-weight: 600;">Update Profile</div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Upcoming Appointments -->
<div class="row g-4">
    <div class="col-12">
        <div class="custom-table">
            <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
                <h5 style="font-weight: 700; color: #1a1a2e; margin: 0;">
                    <i class="fas fa-calendar-check me-2" style="color: #c8506e;"></i>
                    Upcoming Appointments
                </h5>
                <a href="{{ route('client.appointments') }}"
                   style="color: #c8506e; font-size: 0.9rem; text-decoration: none; font-weight: 600;">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            @if($upcomingAppointments->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x mb-3" style="color: #ddd;"></i>
                    <p style="color: #888;">No upcoming appointments</p>
                    <a href="{{ route('booking.service') }}"
                       style="background: #c8506e; color: white; padding: 10px 25px;
                              border-radius: 25px; text-decoration: none; font-weight: 600;">
                        Book Now
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Service</th>
                                <th>Stylist</th>
                                <th>Date & Time</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($upcomingAppointments as $appointment)
                            <tr>
                                <td><strong>{{ $appointment->service->name ?? 'N/A' }}</strong></td>
                                <td>{{ $appointment->stylist->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y h:i A') }}</td>
                                <td>
                                    <span style="background: #e8f4fd; color: #1a6fa0; padding: 4px 10px;
                                                 border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                                        {{ $appointment->service_type == 'at_home' ? 'At Home' : 'At Salon' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="status-badge badge-{{ $appointment->status }}">
                                        {{ ucfirst($appointment->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($appointment->status == 'pending')
                                        <form action="{{ route('client.appointments.cancel', $appointment->id) }}"
                                              method="POST" class="d-inline"
                                              onsubmit="return confirm('Cancel this appointment?')">
                                            @csrf
                                            <button type="submit"
                                                    style="background: #fee2e2; color: #dc2626; border: none;
                                                           border-radius: 6px; padding: 5px 12px;
                                                           font-size: 0.8rem; font-weight: 600; cursor: pointer;">
                                                Cancel
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection