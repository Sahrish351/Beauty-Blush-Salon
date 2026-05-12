@extends('layouts.client')

@section('title', 'My Appointments')
@section('page-title', 'My Appointments')

@section('content')

<!-- Upcoming -->
<div class="content-card mb-4">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center">
        <h5 style="font-weight:700; color:#1a1a2e; margin:0;">
            <i class="fas fa-calendar-check me-2" style="color:#c8506e;"></i>
            Upcoming Appointments ({{ $upcomingAppointments->count() }})
        </h5>
        <a href="{{ route('booking.service') }}"
           style="background:#c8506e; color:white; padding:8px 20px; border-radius:25px;
                  font-size:0.875rem; font-weight:600; text-decoration:none;">
            + Book New
        </a>
    </div>

    @if($upcomingAppointments->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-calendar-plus fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No upcoming appointments</p>
            <a href="{{ route('booking.service') }}"
               style="background:#c8506e; color:white; padding:10px 25px;
                      border-radius:25px; text-decoration:none; font-weight:600;">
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
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($upcomingAppointments as $apt)
                    <tr>
                        <td><strong>{{ $apt->service->name ?? 'N/A' }}</strong></td>
                        <td>{{ $apt->stylist->name ?? 'N/A' }}</td>
                        <td style="font-size:0.82rem;">
                            {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}
                            <div style="color:#888;">
                                {{ \Carbon\Carbon::parse($apt->appointment_date)->format('h:i A') }}
                            </div>
                        </td>
                        <td>
                            <span style="background:{{ $apt->service_type == 'at_home' ? '#fef9c3' : '#f0fdf4' }};
                                         color:{{ $apt->service_type == 'at_home' ? '#854d0e' : '#166534' }};
                                         padding:3px 10px; border-radius:20px; font-size:0.78rem; font-weight:600;">
                                {{ $apt->service_type == 'at_home' ? 'At Home' : 'At Salon' }}
                            </span>
                        </td>
                        <td>
                            @if($apt->payment)
                                <span class="status-badge badge-approved">Paid</span>
                            @else
                                <span class="status-badge badge-pending">Pending</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge badge-{{ $apt->status }}">
                                {{ ucfirst($apt->status) }}
                            </span>
                        </td>
                        <td>
                            @if(in_array($apt->status, ['pending', 'approved']))
                                <form action="{{ route('client.appointments.cancel', $apt->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Cancel this appointment?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm"
                                            style="background:#fee2e2; color:#dc2626;
                                                   border-radius:6px; border:none;
                                                   font-size:0.78rem; font-weight:600; padding:5px 12px;">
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

<!-- Past -->
<div class="content-card">
    <div class="p-4 border-bottom">
        <h5 style="font-weight:700; color:#1a1a2e; margin:0;">
            <i class="fas fa-history me-2" style="color:#888;"></i>
            Past Appointments ({{ $pastAppointments->count() }})
        </h5>
    </div>

    @if($pastAppointments->isEmpty())
        <div class="text-center py-4">
            <i class="fas fa-calendar-times fa-2x mb-2" style="color:#ddd;"></i>
            <p style="color:#888; font-size:0.875rem;">No past appointments</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Service</th>
                        <th>Stylist</th>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pastAppointments as $apt)
                    <tr>
                        <td><strong>{{ $apt->service->name ?? 'N/A' }}</strong></td>
                        <td>{{ $apt->stylist->name ?? 'N/A' }}</td>
                        <td style="font-size:0.82rem;">
                            {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}
                        </td>
                        <td>
                            <span style="background:#f3f4f6; color:#555; padding:3px 10px;
                                         border-radius:20px; font-size:0.78rem;">
                                {{ $apt->service_type == 'at_home' ? 'At Home' : 'At Salon' }}
                            </span>
                        </td>
                        <td>
                            <span class="status-badge badge-{{ $apt->status }}">
                                {{ ucfirst($apt->status) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection