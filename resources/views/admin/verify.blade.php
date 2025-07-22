<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Doğrulama - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .verify-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            text-align: center;
        }
        
        .security-icon {
            font-size: 64px;
            margin-bottom: 20px;
        }
        
        .verify-container h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
            font-weight: 300;
        }
        
        .verify-subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 16px;
            line-height: 1.5;
        }
        
        .email-display {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            color: #495057;
            font-weight: 500;
        }
        
        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .verification-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 18px;
            text-align: center;
            letter-spacing: 8px;
            font-family: 'Courier New', monospace;
            font-weight: bold;
            transition: border-color 0.3s;
        }
        
        .verification-input:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            font-weight: 500;
            transition: all 0.3s;
            margin-bottom: 15px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }
        
        .btn-secondary {
            background: #f8f9fa;
            color: #6c757d;
            border: 1px solid #dee2e6;
        }
        
        .btn-secondary:hover {
            background: #e9ecef;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .countdown-timer {
            background: #fff3cd;
            color: #856404;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .security-info {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 15px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
            text-align: left;
        }
        
        .security-info h4 {
            color: #1976d2;
            margin: 0 0 10px 0;
            font-size: 16px;
        }
        
        .security-info ul {
            color: #1976d2;
            margin: 0;
            padding-left: 20px;
        }
        
        .security-info li {
            margin-bottom: 5px;
            font-size: 14px;
        }
        
        .back-link {
            display: inline-block;
            color: #667eea;
            text-decoration: none;
            margin-top: 20px;
            font-size: 14px;
            transition: color 0.3s;
        }
        
        .back-link:hover {
            color: #5a6fd8;
            text-decoration: underline;
        }
        
        .resend-info {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #eee;
            color: #666;
            font-size: 14px;
        }
        
        @media (max-width: 480px) {
            .verify-container {
                padding: 25px 20px;
            }
            
            .verification-input {
                font-size: 16px;
                letter-spacing: 4px;
            }
        }
    </style>
</head>
<body>
    <div class="verify-container">
        <div class="security-icon">🔐</div>
        <h1>Email Doğrulama</h1>
        <p class="verify-subtitle">
            Güvenliğiniz için e-posta adresinize gönderilen 6 haneli doğrulama kodunu girin.
        </p>
        
        <div class="email-display">
            📧 {{ session('admin_email') }}
        </div>
        
        @if(session('success'))
            <div class="success-message">
                ✅ {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="error-message">
                ❌ {{ session('error') }}
            </div>
        @endif
        
        @if($errors->any())
            <div class="error-message">
                <ul style="margin: 0; padding-left: 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="countdown-timer" id="countdown">
            ⏰ Kod geçerlilik süresi: <span id="timer">10:00</span>
        </div>
        
        <form method="POST" action="{{ route('admin.verify.code') }}">
            @csrf
            
            <div class="form-group">
                <label for="verification_code">6 Haneli Doğrulama Kodu</label>
                <input type="text" 
                       id="verification_code" 
                       name="verification_code" 
                       class="verification-input"
                       placeholder="000000"
                       maxlength="6"
                       pattern="[0-9]{6}"
                       autocomplete="off"
                       required>
            </div>
            
            <button type="submit" class="btn btn-primary">
                🔓 Doğrula ve Giriş Yap
            </button>
        </form>
        
        <form method="POST" action="{{ route('admin.resend.code') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-secondary">
                📧 Yeni Kod Gönder
            </button>
        </form>
        
        <div class="security-info">
            <h4>🛡️ Güvenlik Bilgisi:</h4>
            <ul>
                <li>Kod 10 dakika süreyle geçerlidir</li>
                <li>Kodu kimseyle paylaşmayın</li>
                <li>Bu işlem IP adresiniz ile kaydedildi</li>
            </ul>
        </div>
        
        <div class="resend-info">
            Kodu almadınız mı? Spam klasörünüzü kontrol edin veya yukarıdaki "Yeni Kod Gönder" butonunu kullanın.
        </div>
        
        <a href="{{ route('admin.login') }}" class="back-link">
            ← Giriş sayfasına dön
        </a>
    </div>
    
    <script>
        // Otomatik odaklanma
        document.getElementById('verification_code').focus();
        
        // Sayaç (10 dakika)
        let timeLeft = 10 * 60; // 10 dakika
        const timerElement = document.getElementById('timer');
        
        function updateTimer() {
            const minutes = Math.floor(timeLeft / 60);
            const seconds = timeLeft % 60;
            timerElement.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
            
            if (timeLeft <= 0) {
                document.getElementById('countdown').innerHTML = '⏰ <span style="color: #dc3545;">Kod süresi doldu! Yeni kod talep edin.</span>';
                return;
            }
            
            timeLeft--;
            setTimeout(updateTimer, 1000);
        }
        
        updateTimer();
        
        // Sadece rakam girişi
        document.getElementById('verification_code').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
            
            // 6 haneli kod girildiğinde otomatik submit
            if (this.value.length === 6) {
                setTimeout(() => {
                    this.form.submit();
                }, 500);
            }
        });
        
        // Enter tuşu ile submit
        document.getElementById('verification_code').addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.length === 6) {
                this.form.submit();
            }
        });
    </script>
</body>
</html>
