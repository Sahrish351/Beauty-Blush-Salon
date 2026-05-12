@extends('layouts.admin')

@section('title', 'Client Detail - Admin')
@section('page-title', 'Client Detail')

@section('content')

<div class="row">

    <!-- Back Button -->
    <div class="col-12 mb-4">
        <a href="{{ route('admin.clients') }}"
           style="color:#888; text-decoration:none; font-size:0.9rem; font-weight:500;">
            <i class="fas fa-arrow-left me-2"></i>Back to Clients
        </a>
    </div>

    <!-- Client Info -->
    <div class="col-lg-4 mb-4">
        <div class="content-card">
            <div class="p-4 text-center">
                <div style="width:80px; height:80px;
                            background:linear-gradient(135deg,#c8506e,#8b2252);
                            border-radius:50%; display:flex; align-items:center;
                            justify-content:center; color:white; font-weight:700;
                            font-size:1.8rem; margin:0 auto 15px;">
                    {{ strtoupper(substr($client->name, 0, 1)) }}
                </div>
                <h5 style="font-weight:700; color:#1a1a2e; margin-bottom:3px;">
                    {{ $client->name }}
                </h5>
                <p style="color:#888; font-size:0.875rem; margin-bottom:20px;">
                    {{ $client->email }}
                </p>

                <div style="display:flex; justify-content:space-between;
                            padding:10px 0; border-bottom:1px solid #f0f0f0;
                            text-align:left;">
                    <span style="color:#888; font-size:0.875rem;">Phone</span>
                    <span style="font-weight:600; color:#1a1a2e; font-size:0.875rem;">
                        {{ $client->phone ?? 'N/A' }}
                    </span>
                </div>

                <div style="display:flex; justify-content:space-between;
                            padding:10px 0; border-bottom:1px solid #f0f0f0;
                            text-align:left;">
                    <span style="color:#888; font-size:0.875rem;">Total Appointments</span>
                    <span style="background:#fff0f3; color:#c8506e; padding:3px 10px;
                                 border-radius:20px; font-size:0.82rem; font-weight:600;">
                        {{ $appointments->count() }}
                    </span>
                </div>

                <div style="display:flex; justify-content:space-between;
                            padding:10px 0; text-align:left;">
                    <span style="color:#888; font-size:0.875rem;">Joined</span>
                    <span style="font-weight:600; color:#1a1a2e; font-size:0.875rem;">
                        {{ \Carbon\Carbon::parse($client->created_at)->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Appointments -->
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h5>
                    <i class="fas fa-calendar-alt me-2" style="color:#c8506e;"></i>
                    All Appointments ({{ $appointments->count() }})
                </h5>
            </div>

            @if($appointments->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-calendar-times fa-3x mb-3" style="color:#ddd;"></i>
                    <p style="color:#888;">No appointments yet</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Service</th>
                                <th>Stylist</th>
                                <th>Date</th>
                                <th>Payment</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($appointments as $apt)
                            <tr>
                                <td>#{{ $apt->id }}</td>
                                <td><strong>{{ $apt->service->name ?? 'N/A' }}</strong></td>
                                <td>{{ $apt->stylist->name ?? 'N/A' }}</td>
                                <td style="font-size:0.82rem;">
                                    {{ \Carbon\Carbon::parse($apt->appointment_date)->format('M d, Y') }}
                                </td>
                                <td>
                                    @if($apt->payment && $apt->payment->status == 'paid')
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