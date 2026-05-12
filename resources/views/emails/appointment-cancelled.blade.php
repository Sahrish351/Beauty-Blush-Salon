<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 20px; }
        .wrapper { max-width: 600px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #dc2626, #991b1b);
            border-radius: 20px 20px 0 0;
            padding: 40px;
            text-align: center;
            color: white;
        }
        .body {
            background: white;
            padding: 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .detail-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .detail-table td { padding: 12px 15px; border-bottom: 1px solid #f0f0f0; font-size: 0.9rem; }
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
            margin: 20px 0;
        }
        .footer { text-align: center; color: #aaa; font-size: 0.8rem; margin-top: 25px; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div style="font-size:2.5rem;">❌</div>
            <h1 style="margin:10px 0 5px;">Appointment Cancelled</h1>
            <p style="opacity:0.85; margin:0;">Beauty Blush Salon</p>
        </div>
        <div class="body">
            <p>Dear <strong>{{ $appointment->user->name }}</strong>,</p>
            <p style="color:#666; line-height:1.7;">
                Your appointment has been <strong style="color:#dc2626;">cancelled</strong>.
                We hope to see you again soon!
            </p>

            <div style="background:#f9fafb; border-radius:12px; padding:5px;">
                <table class="detail-table">
                    <tr><td>Booking ID</td><td style="color:#c8506e;">#{{ $appointment->id }}</td></tr>
                    <tr><td>Service</td><td>{{ $appointment->service->name ?? 'N/A' }}</td></tr>
                    <tr><td>Stylist</td><td>{{ $appointment->stylist->name ?? 'N/A' }}</td></tr>
                    <tr><td>Date</td><td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}</td></tr>
                    <tr><td>Time</td><td>{{ \Carbon\Carbon::parse($appointment->appointment_date)->format('h:i A') }}</td></tr>
                </table>
            </div>

            <p style="color:#666; font-size:0.875rem; line-height:1.7;">
                If you would like to book a new appointment, please visit our website.
            </p>

            <div style="text-align:center;">
                <a href="{{ url('/booking/service') }}" class="btn">
                    Book New Appointment
                </a>
            </div>
        </div>
        <div class="footer">
            <p>© 2024 Beauty Blush Salon. All rights reserved.</p>
            <p>123 Beauty Street, Lahore, Pakistan</p>
        </div>
    </div>
</body>
</html>