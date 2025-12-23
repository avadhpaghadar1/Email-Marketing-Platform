<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $campaign->subject }}</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f3f4f6;
            line-height: 1.6;
        }
        .email-wrapper {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
        }
        .email-logo {
            font-size: 32px;
            color: #ffffff;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .email-tagline {
            color: #e0e7ff;
            font-size: 14px;
        }
        .email-body {
            padding: 40px 30px;
            color: #374151;
        }
        .greeting {
            font-size: 24px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 20px;
        }
        .content {
            font-size: 16px;
            color: #4b5563;
            margin-bottom: 30px;
            white-space: pre-wrap;
        }
        .cta-button {
            display: inline-block;
            padding: 14px 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #ffffff;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 16px;
            margin: 20px 0;
            box-shadow: 0 4px 6px rgba(102, 126, 234, 0.25);
        }
        .email-footer {
            background-color: #f9fafb;
            padding: 30px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
        }
        .footer-text {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 10px;
        }
        .social-links {
            margin: 20px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            text-decoration: none;
            font-size: 24px;
        }
        .unsubscribe {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 15px;
        }
        .unsubscribe a {
            color: #667eea;
            text-decoration: none;
        }
        .company-info {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #9ca3af;
        }
        @media only screen and (max-width: 600px) {
            .email-body {
                padding: 30px 20px;
            }
            .email-header {
                padding: 30px 20px;
            }
            .greeting {
                font-size: 20px;
            }
            .content {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <!-- Header -->
        <div class="email-header">
            <div class="email-logo">
                ✉️ EmailPro
            </div>
            <div class="email-tagline">Email Marketing Platform</div>
        </div>

        <!-- Body -->
        <div class="email-body">
            <div class="greeting">
                Hi {{ $lead->name }},
            </div>
            
            <div class="content">{{ $campaign->body }}</div>

            @if(isset($campaign->cta_text) && isset($campaign->cta_link))
            <center>
                <a href="{{ $campaign->cta_link }}" class="cta-button">
                    {{ $campaign->cta_text }}
                </a>
            </center>
            @endif
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                <strong>{{ $campaign->name }}</strong>
            </div>
            
            <div class="footer-text">
                Sent via EmailPro Marketing Platform
            </div>

            <div class="social-links">
                <a href="#" title="Facebook">📘</a>
                <a href="#" title="Twitter">🐦</a>
                <a href="#" title="LinkedIn">💼</a>
                <a href="#" title="Instagram">📷</a>
            </div>

            <div class="unsubscribe">
                This email was sent to {{ $lead->email }}<br>
                <a href="#">Unsubscribe</a> | <a href="#">Update Preferences</a>
            </div>

            <div class="company-info">
                © {{ date('Y') }} Email Marketing Platform<br>
                Built for Titan Group Partners
            </div>
        </div>
    </div>
</body>
</html>
