<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 20px;
        }
        .wrapper { max-width: 600px; margin: 0 auto; }
        .header {
            background: linear-gradient(135deg, #c8506e, #8b2252);
            border-radius: 20px 20px 0 0;
            padding: 35px 40px;
            color: white;
        }
        .body {
            background: white;
            padding: 40px;
            border-radius: 0 0 20px 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }
        .info-row {
            display: flex;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: 0.9rem;
        }
        .info-label {
            color: #888;
            width: 120px;
            flex-shrink: 0;
            font-weight: 600;
        }
        .info-value {
            color: #1a1a2e;
            font-weight: 500;
        }
        .message-box {
            background: #f9fafb;
            border-radius: 12px;
            padding: 20px;
            margin: 20px 0;
            color: #444;
            line-height: 1.8;
            font-size: 0.9rem;
        }
        .reply-btn {
            display: inline-block;
            background: linear-gradient(135deg, #c8506e, #8b2252);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.9rem;
            margin-top: 20px;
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
    <div class="wrapper">
        <div class="header">
            <div style="font-size:1.8rem; margin-bottom:8px;">💌</div>
            <h2 style="margin:0; font-size:1.4rem;">New Contact Message</h2>
            <p style="margin:5px 0 0; opacity:0.85; font-size:0.9rem;">
                Beauty Blush Salon - Contact Form
            </p>
        </div>

        <div class="body">
            <p style="color:#444; font-size:0.95rem; margin-bottom:20px;">
                You have received a new message from your website contact form!
            </p>

            <div style="background:#f9fafb; border-radius:12px; padding:5px 15px; margin-bottom:20px;">
                <div class="info-row">
                    <span class="info-label">From:</span>
                    <span class="info-value">{{ $clientName }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Email:</span>
                    <span class="info-value" style="color:#c8506e;">{{ $clientEmail }}</span>
                </div>
                <div class="info-row" style="border:none;">
                    <span class="info-label">Subject:</span>
                    <span class="info-value">{{ $clientSubject }}</span>
                </div>
            </div>

            <h6 style="font-weight:700; color:#1a1a2e; margin-bottom:10px;">Message:</h6>
            <div class="message-box">
                {{ $clientMessage }}
            </div>

            <p style="color:#666; font-size:0.875rem; margin-top:20px;">
                <i>To reply to this message, simply click the button below or
                reply directly to this email - your reply will go to
                <strong>{{ $clientEmail }}</strong></i>
            </p>

            <a href="mailto:{{ $clientEmail }}" class="reply-btn">
                Reply to {{ $clientName }}
            </a>
        </div>

        <div class="footer">
            <p>© 2024 Beauty Blush Salon - Jinnah Park, Sheikhupura</p>
        </div>
    </div>
</body>
</html>