<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Güvenlik Kodu</title>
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
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 300;
        }
        
        .security-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 15px;
            font-size: 12px;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .email-body {
            padding: 40px 30px;
            text-align: center;
        }
        
        .security-icon {
            font-size: 48px;
            margin-bottom: 20px;
        }
        
        .verification-code {
            background: #f8f9fa;
            border: 2px dashed #e74c3c;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            text-align: center;
        }
        
        .code-display {
            font-size: 32px;
            font-weight: bold;
            color: #e74c3c;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            margin: 10px 0;
        }
        
        .code-info {
            color: #666;
            font-size: 14px;
            margin-top: 10px;
        }
        
        .warning-box {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            color: #856404;
        }
        
        .warning-box h3 {
            margin: 0 0 10px 0;
            color: #856404;
        }
        
        .expires-info {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            color: #1976d2;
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
        
        .security-tips {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
            margin: 20px 0;
            text-align: left;
        }
        
        .security-tips h4 {
            color: #333;
            margin: 0 0 15px 0;
        }
        
        .security-tips ul {
            margin: 0;
            padding-left: 20px;
            color: #666;
        }
        
        .security-tips li {
            margin-bottom: 8px;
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
            
            .code-display {
                font-size: 24px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Email Header -->
        <div class="email-header">
            <div class="security-badge">
                🔐 GÜVENLİK KODU
            </div>
            <h1>Admin Panel Doğrulama</h1>
            <p>Kadriye Admin Paneli - Güvenlik Doğrulaması</p>
        </div>
        
        <!-- Email Body -->
        <div class="email-body">
            <div class="security-icon">🛡️</div>
            
            <h2>Güvenlik Doğrulama Kodu</h2>
            <p>Admin paneline giriş yapmak için aşağıdaki 6 haneli kodu kullanın:</p>
            
            <div class="verification-code">
                <div class="code-display">{{ $code }}</div>
                <div class="code-info">Bu kod sadece bir kez kullanılabilir</div>
            </div>
            
            <div class="expires-info">
                ⏰ <strong>Bu kod {{ $expiresAt }} tarihine kadar geçerlidir</strong> (10 dakika)
            </div>
            
            <div class="warning-box">
                <h3>⚠️ Güvenlik Uyarısı</h3>
                <p>
                    Eğer bu giriş girişimi sizin tarafınızdan yapılmadıysa, lütfen derhal şifrenizi değiştirin ve sistem yöneticisi ile iletişime geçin.
                </p>
            </div>
            
            <div class="security-tips">
                <h4>🔒 Güvenlik İpuçları:</h4>
                <ul>
                    <li>Bu kodu kimseyle paylaşmayın</li>
                    <li>Kodu güvenli bir yerde saklayın</li>
                    <li>Şüpheli aktivite fark ederseniz hemen bildirin</li>
                    <li>Her zaman güvenli ağ bağlantısı kullanın</li>
                </ul>
            </div>
        </div>
        
        <!-- Email Footer -->
        <div class="email-footer">
            <div class="footer-info">
                <strong>Kadriye Admin Panel</strong><br>
                Güvenlik Sistemi<br>
                📧 {{ env('MAIL_FROM_ADDRESS') }}
            </div>
            
            <div style="color: #999; font-size: 12px; margin-top: 20px;">
                Bu mail {{ now()->format('d.m.Y H:i') }} tarihinde gönderilmiştir.<br>
                IP Adresi ve tarayıcı bilgileri güvenlik amacıyla kaydedilmiştir.
            </div>
        </div>
    </div>
</body>
</html>
