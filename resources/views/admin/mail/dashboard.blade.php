<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Yönetimi - Admin Panel</title>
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
            background: rgba(255,255,255,0.1);
        }
        
        .admin-container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        
        .security-notice {
            background: #d1ecf1;
            color: #0c5460;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            border-left: 5px solid #17a2b8;
        }
        
        .mail-actions {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }
        
        .mail-actions h2 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .btn-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }
        
        .btn {
            display: block;
            padding: 15px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
            text-align: center;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
        }
        
        .btn-warning:hover {
            background: #d68910;
            transform: translateY(-2px);
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }
        
        .back-link {
            text-align: center;
            margin-top: 30px;
        }
        
        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <h1>📧 Mail Yönetimi</h1>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}">Blog Yönetimi</a>
                <a href="{{ route('home') }}">Siteyi Görüntüle</a>
                <a href="{{ route('admin.logout') }}">Çıkış Yap</a>
            </div>
        </nav>
    </header>
    
    <div class="admin-container">
        <div class="security-notice">
            <h3>🔐 Güvenlik Bildirimi</h3>
            <p>Bu bölüm yalnızca yetkili personel için tasarlanmıştır. Mail gönderim işlemleri loglanmakta ve izlenmektedir.</p>
        </div>
        
        <div class="mail-actions">
            <h2>Mail İşlemleri</h2>
            <div class="btn-grid">
                <a href="{{ route('admin.mail.compose') }}" class="btn btn-primary">
                    📧 Yeni Mail Gönder
                </a>
                <a href="{{ route('admin.mail.history') }}" class="btn btn-warning">
                    📜 Mail Geçmişi
                </a>
                <a href="{{ route('admin.mail.test') }}" class="btn btn-success">
                    🧪 Test Mail Gönder
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                    ← Blog Yönetimine Dön
                </a>
            </div>
        </div>
    </div>
</body>
</html>
