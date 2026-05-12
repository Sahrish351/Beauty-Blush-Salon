<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Arial', sans-serif; background: #f9fafb; margin: 0; padding: 20px; }
        .email-wrapper { max-width: 600px; margin: 0 auto; }
        .email-header {
            background: linear-gradient(135deg, #c8506e, #8b2252);
            border-radius: 20px 20px 0 0;
            padding: 40px;
            text-align: center;
            color: white;
        }
        .email-header h1 {
            font-size: 1.8rem;
            margin: 15px 0 5px;
            font-weight: 700;
        }
        .email-body {
            background: white;
            padding: 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .detail-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .detail-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.9rem;
        }
        .detail-table td:first-child { color: #888; width: 40%; }
        .detail-table td:last-child { font-weight: 700; color: #1a1a2e; }
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #c8506e, #8b2252);
            color: white;
            padding: 14px 35px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            color: #aaa;
            font-size: 0.8rem;
            margin-top: 25px;
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <div style="font-size: 2.5rem;">✅</div>
            <h1>Appointment Approved!</h1>
            <p style="opacity:0.85; margin:0;">Beauty Blush Salon</p>
        </div>

        <div class="email-body">
            <p style="font-size:1rem; color:#444;">
                Dear <strong>{{ $appointment->user->name }}</strong>,
            </p>
            <p style="color:#666; line-height:1.7;">
                Great news! Your appointment has been <strong style="color:#10b981;">approved</strong>
                by our team. We look forward to seeing you!
            </p>

            <div style="background:#f9fafb; border-radius:12px; padding:5px;">
                <table class="detail-table">
                    <tr>
                        <td>Service</td>
                        <td>{{ $appointment->service->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td>Stylist</td>
                        <td>{{ $appointment->stylist->name ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td>Date</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</td>
                    </tr>
                    <tr>
                        <td>Time</td>
                        <td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}</td>
                    </tr>
                    <tr>
                        <td>Type</td>
                        <td>{{ $appointment->service_type == 'at_home' ? '🏠 At Home' : '💇 At Salon' }}</td>
                    </tr>
                    <tr>
                        <td>Booking ID</td>
                        <td style="color:#c8506e;">#{{ $appointment->id }}</td>
                    </tr>
                    @if($appointment->service_type == 'at_home' && $appointment->address)
                    <tr>
                        <td>Address</td>
                        <td>{{ $appointment->address }}</td>
                    </tr>
                    @endif
                </table>
            </div>

            @if($appointment->service_type == 'at_salon')
            <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:12px;
                        padding:15px 20px; margin:20px 0;">
                <strong style="color:#065f46;">📍 Salon Address:</strong>
                <p style="color:#047857; margin:5px 0 0; font-size:0.9rem;">
                    123 Beauty Street, Lahore, Pakistan<br>
                    Tel: +92 300 1234567
                </p>
            </div>
            @endif

            <div style="text-align:center;">
                <a href="{{ url('/client/appointments') }}" class="btn">
                    View My Appointments
                </a>
            </div>

            <p style="color:#666; font-size:0.875rem; line-height:1.7; margin-top:20px;">
                If you have any questions, please don't hesitate to contact us.<br>
                We're looking forward to making you look and feel beautiful! 💄
            </p>
        </div>

        <div class="footer">
            <p>© 2024 Beauty Blush Salon. All rights reserved.</p>
            <p>123 Beauty Street, Lahore, Pakistan</p>
        </div>
    </div>
</body>
</html>