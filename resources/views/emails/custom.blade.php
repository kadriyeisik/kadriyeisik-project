<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $subject ?? 'Mail' }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        
        .email-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 300;
        }
        
        .email-header p {
            margin: 10px 0 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .email-body {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        
        .message-content {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            margin-bottom: 30px;
            white-space: pre-line;
        }
        
        .cta-button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            margin: 20px 0;
            transition: background 0.3s;
        }
        
        .cta-button:hover {
            background: #5a6fd8;
        }
        
        .email-footer {
            background: #f8f9fa;
            padding: 30px;
            border-top: 1px solid #eee;
            text-align: center;
        }
        
        .footer-info {
            color: #666;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .footer-links {
            margin: 20px 0;
        }
        
        .footer-links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 15px;
            font-size: 14px;
        }
        
        .footer-links a:hover {
            text-decoration: underline;
        }
        
        .social-links {
            margin: 20px 0;
        }
        
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            font-size: 18px;
            text-decoration: none;
        }
        
        .unsubscribe {
            color: #999;
            font-size: 12px;
            margin-top: 20px;
        }
        
        .unsubscribe a {
            color: #999;
        }
        
        .mail-type-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .priority-high {
            border-left: 4px solid #e74c3c;
            padding-left: 15px;
        }
        
        .priority-low {
            border-left: 4px solid #95a5a6;
            padding-left: 15px;
        }
        
        @media (max-width: 600px) {
            .email-container {
                margin: 10px;
                border-radius: 5px;
            }
            
            .email-header,
            .email-body,
            .email-footer {
                padding: 20px;
            }
            
            .email-header h1 {
                font-size: 20px;
            }
            
            .message-content {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Email Header -->
        <div class="email-header">
            @if(isset($mailType))
                <div class="mail-type-badge">
                    @switch($mailType)
                        @case('test')
                            🧪 Test Mail
                            @break
                        @case('newsletter')
                            📰 Haber Bülteni
                            @break
                        @case('notification')
                            🔔 Bildirim
                            @break
                        @default
                            📧 Mail
                    @endswitch
                </div>
            @endif
            <h1>{{ $subject ?? 'Kadriye Admin Paneli' }}</h1>
            <p>{{ $headerSubtitle ?? 'Kadriye Işık - Kişisel Web Sitesi' }}</p>
        </div>
        
        <!-- Email Body -->
        <div class="email-body">
            <div class="greeting">
                Merhaba {{ $recipientName ?? 'Değerli Ziyaretçimiz' }},
            </div>
            
            <div class="message-content {{ isset($priority) && $priority == 'high' ? 'priority-high' : (isset($priority) && $priority == 'low' ? 'priority-low' : '') }}">
                {{ $message ?? 'Bu bir test mailidir.' }}
            </div>
            
            @if(isset($ctaText) && isset($ctaUrl))
                <div style="text-align: center;">
                    <a href="{{ $ctaUrl }}" class="cta-button">{{ $ctaText }}</a>
                </div>
            @endif
            
            @if(isset($mailType) && $mailType == 'newsletter')
                <div style="text-align: center; margin: 30px 0;">
                    <a href="{{ env('APP_URL') }}" class="cta-button">🌐 Siteyi Ziyaret Et</a>
                </div>
            @endif
        </div>
        
        <!-- Email Footer -->
        <div class="email-footer">
            <div class="footer-info">
                <strong>Kadriye Işık</strong><br>
                Web Developer & Designer<br>
                📧 {{ env('MAIL_FROM_ADDRESS') }}
            </div>
            
            <div class="footer-links">
                <a href="{{ env('APP_URL') }}">🏠 Anasayfa</a>
                <a href="{{ env('APP_URL') }}/blog">📝 Blog</a>
                <a href="{{ env('APP_URL') }}/#contact">📞 İletişim</a>
            </div>
            
            <div class="social-links">
                <a href="#" title="LinkedIn">💼</a>
                <a href="#" title="GitHub">🐙</a>
                <a href="#" title="Twitter">🐦</a>
                <a href="#" title="Instagram">📷</a>
            </div>
            
            <div class="unsubscribe">
                Bu mail {{ now()->format('d.m.Y H:i') }} tarihinde gönderilmiştir.<br>
                <a href="#">Abonelikten çık</a> | <a href="#">Mail ayarları</a>
            </div>
        </div>
    </div>
</body>
</html>
