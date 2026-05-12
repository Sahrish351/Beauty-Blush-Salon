<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f9fafb; margin: 0; padding: 20px; }
        .wrapper { max-width: 600px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #c8506e, #8b2252);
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
        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #c8506e, #8b2252);
            color: white !important;
            padding: 16px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            margin: 25px 0;
        }
        .notice {
            background: #fff3cd;
            border: 1px solid #fcd34d;
            border-radius: 12px;
            padding: 15px 20px;
            margin: 20px 0;
            font-size: 0.875rem;
            color: #92400e;
        }
        .footer {
            text-align: center;
            color: #aaa;
            font-size: 0.8rem;
            margin-top: 25px;
        }
        .link-box {
            background: #f9fafb;
            border: 1px dashed #ddd;
            border-radius: 8px;
            padding: 12px;
            font-size: 0.78rem;
            color: #888;
            word-break: break-all;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div style="font-size:2.5rem;">🔐</div>
            <h1 style="margin:10px 0 5px;">Reset Your Password</h1>
            <p style="opacity:0.85; margin:0;">Beauty Blush Salon</p>
        </div>

        <div class="body">
            <p style="font-size:1rem; color:#444;">Hello,</p>
            <p style="color:#666; line-height:1.7;">
                We received a request to reset the password for your account
                associated with <strong>{{ $email }}</strong>.
            </p>
            <p style="color:#666; line-height:1.7;">
                Click the button below to reset your password:
            </p>

            <div style="text-align:center;">
                <a href="{{ $resetLink }}" class="btn">
                    Reset My Password
                </a>
            </div>

            <div class="notice">
                ⏰ <strong>Note:</strong> This link will expire in
                <strong>60 minutes</strong>.
                If you did not request a password reset, please ignore this email.
            </div>

            <p style="color:#666; font-size:0.875rem; line-height:1.7;">
                If the button doesn't work, copy and paste this link:
            </p>
            <div class="link-box">{{ $resetLink }}</div>
        </div>

        <div class="footer">
            <p>© 2024 Beauty Blush Salon. All rights reserved.</p>
            <p>123 Beauty Street, Lahore, Pakistan</p>
        </div>
    </div>
</body>
</html>