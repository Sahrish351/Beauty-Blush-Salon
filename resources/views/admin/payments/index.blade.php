@extends('layouts.admin')

@section('title', 'Payments - Admin')
@section('page-title', 'Payment Records')

@section('content')

<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card green">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">Rs. {{ number_format($totalRevenue) }}</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
                <div class="stat-icon" style="background:#ecfdf5;">
                    <i class="fas fa-money-bill-wave" style="color:#10b981;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card blue">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalPaid }}</div>
                    <div class="stat-label">Paid</div>
                </div>
                <div class="stat-icon" style="background:#eff6ff;">
                    <i class="fas fa-check-circle" style="color:#3b82f6;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card orange">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalPending }}</div>
                    <div class="stat-label">Pending</div>
                </div>
                <div class="stat-icon" style="background:#fffbeb;">
                    <i class="fas fa-clock" style="color:#f59e0b;"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card pink">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-number">{{ $totalFailed }}</div>
                    <div class="stat-label">Failed</div>
                </div>
                <div class="stat-icon" style="background:#fff0f3;">
                    <i class="fas fa-times-circle" style="color:#c8506e;"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<div class="content-card">
    <div class="content-card-header">
        <h5><i class="fas fa-credit-card me-2" style="color:#c8506e;"></i>
            All Payments ({{ $payments->count() }})
        </h5>
    </div>

    @if($payments->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-credit-card fa-3x mb-3" style="color:#ddd;"></i>
            <p style="color:#888;">No payments yet.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Client</th>
                        <th>Service</th>
                        <th>Stripe ID</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($payments as $payment)
                    <tr>
                        <td>#{{ $payment->id }}</td>
                        <td><strong>{{ $payment->user->name ?? 'N/A' }}</strong></td>
                        <td>{{ $payment->appointment->service->name ?? 'N/A' }}</td>
                        <td>
                            <span style="font-size:0.78rem; color:#888; font-family:monospace;">
                                {{ Str::limit($payment->stripe_payment_id, 20) }}
                            </span>
                        </td>
                        <td style="font-weight:700; color:#10b981;">
                            Rs. {{ number_format($payment->amount) }}
                        </td>
                        <td>
                            <span class="status-badge badge-{{ $payment->status == 'paid' ? 'approved' : ($payment->status == 'pending' ? 'pending' : 'cancelled') }}">
                                {{ ucfirst($payment->status) }}
                            </span>
                        </td>
                        <td style="font-size:0.82rem;">
                            {{ $payment->paid_at
                                ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y')
                                : \Carbon\Carbon::parse($payment->created_at)->format('M d, Y') }}
                        </td>
                        <td>
                            <a href="{{ route('admin.payments.show', $payment->id) }}"
                               class="btn btn-sm"
                               style="background:#f3f4f6; color:#555;
                                      border-radius:6px; border:none;">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection