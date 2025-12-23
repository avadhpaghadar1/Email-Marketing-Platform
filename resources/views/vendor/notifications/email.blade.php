<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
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
            margin-bottom: 20px;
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
        .alert-error {
            background-color: #fee2e2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #991b1b;
        }
        .alert-success {
            background-color: #d1fae5;
            border-left: 4px solid #10b981;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
            color: #065f46;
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
        .subcopy {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }
        .break-all {
            word-break: break-all;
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
            {{-- Greeting --}}
            <div class="greeting">
                @if (! empty($greeting))
                    {{ $greeting }}
                @else
                    @if ($level === 'error')
                        Whoops!
                    @else
                        Hello!
                    @endif
                @endif
            </div>

            {{-- Intro Lines --}}
            @foreach ($introLines as $line)
                <div class="content">{{ $line }}</div>
            @endforeach

            {{-- Action Button --}}
            @isset($actionText)
                <center>
                    @if ($level === 'error')
                        <a href="{{ $actionUrl }}" class="cta-button" style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                            {{ $actionText }}
                        </a>
                    @elseif ($level === 'success')
                        <a href="{{ $actionUrl }}" class="cta-button" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                            {{ $actionText }}
                        </a>
                    @else
                        <a href="{{ $actionUrl }}" class="cta-button">
                            {{ $actionText }}
                        </a>
                    @endif
                </center>
            @endisset

            {{-- Outro Lines --}}
            @foreach ($outroLines as $line)
                <div class="content">{{ $line }}</div>
            @endforeach

            {{-- Salutation --}}
            <div class="content" style="margin-top: 30px;">
                @if (! empty($salutation))
                    {{ $salutation }}
                @else
                    Regards,<br>
                    {{ config('app.name') }}
                @endif
            </div>

            {{-- Subcopy --}}
            @isset($actionText)
                <div class="subcopy">
                    If you're having trouble clicking the "{{ $actionText }}" button, copy and paste the URL below into your web browser:<br>
                    <span class="break-all"><a href="{{ $actionUrl }}" style="color: #667eea;">{{ $displayableActionUrl }}</a></span>
                </div>
            @endisset
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <div class="footer-text">
                © {{ date('Y') }} Email Marketing Platform<br>
                Built for Titan Group Partners
            </div>
        </div>
    </div>
</body>
</html>
