@extends('layouts.admin')

@section('title', 'Admin Dashboard - Beauty Blush Salon')
@section('page-title', 'Overview')

@section('content')

<!-- Stats Row 1 -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card pink">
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
    <div class="col-xl-3 col-md-6">
        <div class="stat-card orange">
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
    <div class="col-xl-3 col-md-6">
        <div class="stat-card green">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $completedAppointments }}</div>
                    <div class="stat-label">Completed</div>
                </div>
                <div class="stat-icon" style="background: #ecfdf5;">
                    <i class="fas fa-check-circle" style="color: #10b981;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card blue">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">Rs. {{ number_format($totalRevenue) }}</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-icon" style="background: #eff6ff;">
                    <i class="fas fa-money-bill-wave" style="color: #3b82f6;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Row 2 -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card purple">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalClients }}</div>
                    <div class="stat-label">Total Clients</div>
                </div>
                <div class="stat-icon" style="background: #f5f3ff;">
                    <i class="fas fa-users" style="color: #8b5cf6;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card pink">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalServices }}</div>
                    <div class="stat-label">Total Services</div>
                </div>
                <div class="stat-icon" style="background: #fff0f3;">
                    <i class="fas fa-spa" style="color: #c8506e;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card blue">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalStylists }}</div>
                    <div class="stat-label">Total Stylists</div>
                </div>
                <div class="stat-icon" style="background: #eff6ff;">
                    <i class="fas fa-user-tie" style="color: #3b82f6;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card orange">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $approvedAppointments }}</div>
                    <div class="stat-label">Approved</div>
                </div>
                <div class="stat-icon" style="background: #fffbeb;">
                    <i class="fas fa-thumbs-up" style="color: #f59e0b;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Appointments + Recent Payments -->
<div class="row g-4">
    <!-- Recent Appointments -->
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-calendar-alt me-2" style="color: #c8506e;"></i>Recent Appointments</h5>
                <a href="{{ route('admin.appointments') }}"
                   style="color: #c8506e; font-size: 0.875rem; text-decoration: none; font-weight: 600;">
                    View All <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            @if($recentAppointments->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x mb-3" style="color: #ddd;"></i>
                    <p style="color: #888;">No appointments yet</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Service</th>
                                <th>Stylist</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentAppointments as $apt)
                            <tr>
                                <td><strong>{{ $apt->user->name ?? 'N/A' }}</strong></td>
                                <td>{{ $apt->service->name ?? 'N/A' }}</td>
                                <td>{{ $apt->stylist->name ?? 'N/A' }}</td>
                                <td style="font-size: 0.82rem;">
                                    {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}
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
    </div>

    <!-- Recent Payments + Quick Actions -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="content-card mb-4">
            <div class="content-card-header">
                <h5><i class="fas fa-bolt me-2" style="color: #c8506e;"></i>Quick Actions</h5>
            </div>
            <div class="p-3">
                <a href="{{ route('admin.services.create') }}"
                   style="display:flex; align-items:center; gap:12px; padding:12px;
                          background:#fff0f3; border-radius:10px; text-decoration:none;
                          color:#1a1a2e; margin-bottom:10px; transition:all 0.3s;">
                    <div style="width:38px;height:38px;background:#c8506e;border-radius:8px;
                                display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fas fa-plus"></i>
                    </div>
                    <span style="font-weight:600; font-size:0.875rem;">Add New Service</span>
                </a>
                <a href="{{ route('admin.stylists.create') }}"
                   style="display:flex; align-items:center; gap:12px; padding:12px;
                          background:#eff6ff; border-radius:10px; text-decoration:none;
                          color:#1a1a2e; margin-bottom:10px; transition:all 0.3s;">
                    <div style="width:38px;height:38px;background:#3b82f6;border-radius:8px;
                                display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <span style="font-weight:600; font-size:0.875rem;">Add New Stylist</span>
                </a>
                <a href="{{ route('admin.appointments') }}"
                   style="display:flex; align-items:center; gap:12px; padding:12px;
                          background:#ecfdf5; border-radius:10px; text-decoration:none;
                          color:#1a1a2e; transition:all 0.3s;">
                    <div style="width:38px;height:38px;background:#10b981;border-radius:8px;
                                display:flex;align-items:center;justify-content:center;color:white;">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <span style="font-weight:600; font-size:0.875rem;">Manage Appointments</span>
                </a>
            </div>
        </div>

        <!-- Recent Payments -->
        <div class="content-card">
            <div class="content-card-header">
                <h5><i class="fas fa-credit-card me-2" style="color: #c8506e;"></i>Recent Payments</h5>
            </div>
            @if($recentPayments->isEmpty())
                <div class="text-center py-4">
                    <i class="fas fa-money-bill fa-2x mb-2" style="color: #ddd;"></i>
                    <p style="color: #888; font-size: 0.875rem;">No payments yet</p>
                </div>
            @else
                <div class="p-3">
                    @foreach($recentPayments as $payment)
                    <div style="display:flex; align-items:center; justify-content:space-between;
                                padding:10px 0; border-bottom:1px solid #f9fafb;">
                        <div>
                            <div style="font-weight:600; font-size:0.875rem;">
                                {{ $payment->user->name ?? 'N/A' }}
                            </div>
                            <div style="font-size:0.78rem; color:#9ca3af;">
                                {{ $payment->appointment->service->name ?? 'N/A' }}
                            </div>
                        </div>
                        <div style="font-weight:700; color:#10b981; font-size:0.9rem;">
                            Rs. {{ number_format($payment->amount) }}
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@endsection