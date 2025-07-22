<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Gönder - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            line-height: 1.6;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-nav {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .admin-nav h1 {
            font-size: 24px;
        }
        
        .admin-nav .nav-links {
            display: flex;
            gap: 20px;
        }
        
        .admin-nav .nav-links a {
            color: white;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background 0.3s;
        }
        
        .admin-nav .nav-links a:hover {
            background: rgba(255,255,255,0.2);
        }
        
        .admin-container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }
        
        .mail-form {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .mail-form h2 {
            color: #333;
            margin-bottom: 30px;
            text-align: center;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group textarea.content {
            min-height: 250px;
        }
        
        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
            margin-right: 10px;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd8;
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
        }
        
        .form-actions {
            text-align: center;
            margin-top: 30px;
        }
        
        .error-message {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .mail-template-preview {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
        }
        
        .template-preview h4 {
            color: #495057;
            margin-bottom: 15px;
        }
        
        .breadcrumb {
            color: #6c757d;
            margin-bottom: 30px;
        }
        
        .breadcrumb a {
            color: #667eea;
            text-decoration: none;
        }
        
        .breadcrumb a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <h1>Mail Gönder</h1>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}">Panel</a>
                <a href="{{ route('home') }}">Siteyi Görüntüle</a>
                <a href="{{ route('admin.logout') }}">Çıkış Yap</a>
            </div>
        </nav>
    </header>
    
    <div class="admin-container">
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Admin Panel</a> > Mail Gönder
        </div>
        
        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif
        
        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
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
        
        <div class="mail-form">
            <h2>📧 Yeni Mail Gönder</h2>
            
            <form method="POST" action="{{ route('admin.mail.send') }}">
                @csrf
                
                <div class="form-group">
                    <label for="mail_type">Mail Tipi</label>
                    <select id="mail_type" name="mail_type" required>
                        <option value="">Mail tipini seçin</option>
                        <option value="test" {{ old('mail_type') == 'test' ? 'selected' : '' }}>Test Mail</option>
                        <option value="newsletter" {{ old('mail_type') == 'newsletter' ? 'selected' : '' }}>Haber Bülteni</option>
                        <option value="notification" {{ old('mail_type') == 'notification' ? 'selected' : '' }}>Bildirim</option>
                        <option value="custom" {{ old('mail_type') == 'custom' ? 'selected' : '' }}>Özel Mail</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="recipient_email">Alıcı E-posta</label>
                    <input type="email" id="recipient_email" name="recipient_email" 
                           value="{{ old('recipient_email') }}" 
                           placeholder="ornek@domain.com" required>
                    <small style="color: #6c757d; font-size: 12px;">
                        Birden fazla e-posta için virgül ile ayırın (örn: mail1@domain.com, mail2@domain.com)
                    </small>
                </div>
                
                <div class="form-group">
                    <label for="recipient_name">Alıcı Adı (İsteğe bağlı)</label>
                    <input type="text" id="recipient_name" name="recipient_name" 
                           value="{{ old('recipient_name') }}" 
                           placeholder="John Doe">
                </div>
                
                <div class="form-group">
                    <label for="subject">Konu</label>
                    <input type="text" id="subject" name="subject" 
                           value="{{ old('subject') }}" 
                           placeholder="Mail konusu" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Mesaj</label>
                    <textarea id="message" name="message" class="content" 
                              placeholder="Mail içeriğinizi buraya yazın..." required>{{ old('message') }}</textarea>
                </div>
                
                <div class="form-group">
                    <label for="priority">Öncelik</label>
                    <select id="priority" name="priority">
                        <option value="normal" {{ old('priority') == 'normal' ? 'selected' : '' }}>Normal</option>
                        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Yüksek</option>
                        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Düşük</option>
                    </select>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">📤 Mail Gönder</button>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">❌ İptal</a>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        // Mail tipi değişince örnek içerik doldur
        document.getElementById('mail_type').addEventListener('change', function() {
            const subject = document.getElementById('subject');
            const message = document.getElementById('message');
            
            switch(this.value) {
                case 'test':
                    subject.value = 'Test Mail - Kadriye Admin Paneli';
                    message.value = 'Bu bir test mailidir.\n\nSistem düzgün çalışıyor.\n\nSaygılarımla,\nKadriye Admin Paneli';
                    break;
                case 'newsletter':
                    subject.value = 'Haber Bülteni - Yeni Blog Yazıları';
                    message.value = 'Merhaba!\n\nYeni blog yazılarımızdan haberdar olmak için sitemizi ziyaret edin.\n\nEn İyi Dileklerimle,\nKadriye Işık';
                    break;
                case 'notification':
                    subject.value = 'Önemli Bildirim - Kadriye Site';
                    message.value = 'Sayın kullanıcımız,\n\nÖnemli bir güncelleme hakkında sizi bilgilendirmek istiyoruz.\n\nDetaylar için sitemizi ziyaret edebilirsiniz.\n\nTeşekkürler.';
                    break;
                default:
                    // custom veya boş seçim için içeriği temizle
                    if (this.value === '' || this.value === 'custom') {
                        subject.value = '';
                        message.value = '';
                    }
            }
        });
    </script>
</body>
</html>
