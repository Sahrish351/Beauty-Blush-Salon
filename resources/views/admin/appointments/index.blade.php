@extends('layouts.admin')

@section('title', 'Appointments - Admin')
@section('page-title', 'Manage Appointments')

@section('content')

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="?status=all" style="text-decoration:none;">
            <div class="stat-card {{ $status == 'all' ? 'pink' : '' }}"
                 style="{{ $status == 'all' ? '' : 'border-left-color:#ddd;' }}">
                <div class="stat-number">{{ $pendingCount + $approvedCount + $completedCount + $cancelledCount }}</div>
                <div class="stat-label">All</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="?status=pending" style="text-decoration:none;">
            <div class="stat-card orange" style="{{ $status == 'pending' ? '' : 'border-left-color:#ddd;' }}">
                <div class="stat-number">{{ $pendingCount }}</div>
                <div class="stat-label">Pending</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="?status=approved" style="text-decoration:none;">
            <div class="stat-card green" style="{{ $status == 'approved' ? '' : 'border-left-color:#ddd;' }}">
                <div class="stat-number">{{ $approvedCount }}</div>
                <div class="stat-label">Approved</div>
            </div>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="?status=completed" style="text-decoration:none;">
            <div class="stat-card blue" style="{{ $status == 'completed' ? '' : 'border-left-color:#ddd;' }}">
                <div class="stat-number">{{ $completedCount }}</div>
                <div class="stat-label">Completed</div>
            </div>
        </a>
    </div>
</div>

<!-- Appointments Table -->
<div class="content-card">
    <div class="content-card-header">
        <h5>
            <i class="fas fa-calendar-alt me-2" style="color:#c8506e;"></i>
            {{ $status == 'all' ? 'All' : ucfirst($status) }} Appointments
            ({{ $appointments->count() }})
        </h5>
    </div>

    @if($appointments->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-calendar-times fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No appointments found.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Stylist</th>
                        <th>Date & Time</th>
                        <th>Type</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($appointments as $apt)
                    <tr>
                        <td>#{{ $apt->id }}</td>
                        <td>
                            <strong>{{ $apt->user->name ?? 'N/A' }}</strong>
                            <div style="font-size:0.78rem; color:#888;">
                                {{ $apt->user->phone ?? '' }}
                            </div>
                        </td>
                        <td>{{ $apt->service->name ?? 'N/A' }}</td>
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
                                <span class="status-badge badge-{{ $apt->payment->status == 'paid' ? 'approved' : 'pending' }}">
                                    {{ ucfirst($apt->payment->status) }}
                                </span>
                            @else
                                <span class="status-badge badge-cancelled">No Payment</span>
                            @endif
                        </td>
                        <td>
                            <span class="status-badge badge-{{ $apt->status }}">
                                {{ ucfirst($apt->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.appointments.show', $apt->id) }}"
                               class="btn btn-sm mb-1"
                               style="background:#f3f4f6; color:#555;
                                      border-radius:6px; border:none;">
                                <i class="fas fa-eye"></i>
                            </a>

                            @if($apt->status == 'pending')
                                <form action="{{ route('admin.appointments.approve', $apt->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Approve this appointment?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm mb-1"
                                            style="background:#d1fae5; color:#065f46;
                                                   border-radius:6px; border:none;">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif

                            @if($apt->status == 'approved')
                                <form action="{{ route('admin.appointments.complete', $apt->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Mark as completed?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm mb-1"
                                            style="background:#dbeafe; color:#1e40af;
                                                   border-radius:6px; border:none;">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </form>
                            @endif

                            @if(!in_array($apt->status, ['completed', 'cancelled']))
                                <form action="{{ route('admin.appointments.cancel', $apt->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Cancel this appointment?')">
                                    @csrf
                                    <button type="submit" class="btn btn-sm mb-1"
                                            style="background:#fee2e2; color:#dc2626;
                                                   border-radius:6px; border:none;">
                                        <i class="fas fa-times"></i>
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

@endsection