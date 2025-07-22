<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mail Geçmişi - Admin Panel</title>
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
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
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
        
        .page-header {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .page-header h2 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .page-header p {
            color: #666;
        }
        
        .mail-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .stat-card h3 {
            color: #667eea;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .stat-card p {
            color: #666;
            font-size: 14px;
        }
        
        .actions-bar {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
            transition: all 0.3s;
        }
        
        .btn-primary {
            background: #667eea;
            color: white;
        }
        
        .btn-primary:hover {
            background: #5a6fd8;
        }
        
        .btn-success {
            background: #28a745;
            color: white;
        }
        
        .btn-success:hover {
            background: #218838;
        }
        
        .mail-history {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .mail-history-header {
            background: #f8f9fa;
            padding: 20px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .mail-history-header h3 {
            color: #333;
            margin: 0;
        }
        
        .mail-history-body {
            padding: 20px;
        }
        
        .mail-item {
            border-bottom: 1px solid #eee;
            padding: 20px 0;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .mail-item:last-child {
            border-bottom: none;
        }
        
        .mail-info {
            flex: 1;
            min-width: 300px;
        }
        
        .mail-info h4 {
            color: #333;
            margin-bottom: 8px;
            font-size: 16px;
        }
        
        .mail-meta {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        
        .mail-recipients {
            color: #495057;
            font-size: 13px;
            background: #f8f9fa;
            padding: 5px 10px;
            border-radius: 5px;
            display: inline-block;
        }
        
        .mail-status {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 10px;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-success {
            background: #d4edda;
            color: #155724;
        }
        
        .status-error {
            background: #f8d7da;
            color: #721c24;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .mail-actions {
            display: flex;
            gap: 5px;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid #667eea;
            color: #667eea;
        }
        
        .btn-outline:hover {
            background: #667eea;
            color: white;
        }
        
        .no-mails {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }
        
        .no-mails h3 {
            margin-bottom: 15px;
        }
        
        .no-mails p {
            margin-bottom: 20px;
        }
        
        .search-filter {
            display: flex;
            gap: 15px;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .search-filter input,
        .search-filter select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 30px;
            gap: 10px;
        }
        
        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
        }
        
        .pagination .active {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }
    </style>
</head>
<body>
    <header class="admin-header">
        <nav class="admin-nav">
            <h1>Mail Geçmişi</h1>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}">Panel</a>
                <a href="{{ route('home') }}">Siteyi Görüntüle</a>
                <a href="{{ route('admin.logout') }}">Çıkış Yap</a>
            </div>
        </nav>
    </header>
    
    <div class="admin-container">
        <div class="breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Admin Panel</a> > Mail Geçmişi
        </div>
        
        <div class="page-header">
            <h2>📧 Mail Gönderme Geçmişi</h2>
            <p>Gönderilen mailler ve durumları</p>
        </div>
        
        <div class="mail-stats">
            <div class="stat-card">
                <h3>{{ $totalMails ?? 0 }}</h3>
                <p>Toplam Mail</p>
            </div>
            <div class="stat-card">
                <h3>{{ $successfulMails ?? 0 }}</h3>
                <p>Başarılı</p>
            </div>
            <div class="stat-card">
                <h3>{{ $failedMails ?? 0 }}</h3>
                <p>Başarısız</p>
            </div>
            <div class="stat-card">
                <h3>{{ $todayMails ?? 0 }}</h3>
                <p>Bugün Gönderilen</p>
            </div>
        </div>
        
        <div class="actions-bar">
            <div class="search-filter">
                <input type="text" placeholder="Alıcı ara..." id="search-recipient">
                <select id="filter-status">
                    <option value="">Tüm Durumlar</option>
                    <option value="success">Başarılı</option>
                    <option value="failed">Başarısız</option>
                    <option value="pending">Beklemede</option>
                </select>
                <select id="filter-type">
                    <option value="">Tüm Tipler</option>
                    <option value="test">Test Mail</option>
                    <option value="newsletter">Haber Bülteni</option>
                    <option value="notification">Bildirim</option>
                    <option value="custom">Özel Mail</option>
                </select>
            </div>
            <div>
                <a href="{{ route('admin.mail.compose') }}" class="btn btn-primary">📝 Yeni Mail</a>
                <a href="{{ route('admin.mail.test') }}" class="btn btn-success">🧪 Test Mail</a>
            </div>
        </div>
        
        <div class="mail-history">
            <div class="mail-history-header">
                <h3>Gönderilen Mailler</h3>
            </div>
            <div class="mail-history-body">
                @if(isset($mails) && $mails->count() > 0)
                    @foreach($mails as $mail)
                    <div class="mail-item">
                        <div class="mail-info">
                            <h4>{{ $mail->subject }}</h4>
                            <div class="mail-meta">
                                📅 {{ $mail->created_at->format('d.m.Y H:i') }} - 
                                📧 {{ $mail->mail_type }} - 
                                👤 {{ $mail->sender ?? 'Admin' }}
                            </div>
                            <div class="mail-recipients">
                                📬 {{ $mail->recipient_email }}
                                @if($mail->recipient_name)
                                    ({{ $mail->recipient_name }})
                                @endif
                            </div>
                        </div>
                        <div class="mail-status">
                            <span class="status-badge status-{{ $mail->status ?? 'success' }}">
                                @if(($mail->status ?? 'success') == 'success')
                                    ✅ Gönderildi
                                @elseif(($mail->status ?? 'success') == 'failed')
                                    ❌ Başarısız
                                @else
                                    ⏳ Beklemede
                                @endif
                            </span>
                            <div class="mail-actions">
                                <button class="btn btn-sm btn-outline" onclick="viewMail('{{ $mail->id ?? '' }}')">👁️ Görüntüle</button>
                                <button class="btn btn-sm btn-outline" onclick="resendMail('{{ $mail->id ?? '' }}')">🔄 Tekrar Gönder</button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="no-mails">
                        <h3>📭 Henüz mail gönderilmemiş</h3>
                        <p>İlk mailinizi göndermek için aşağıdaki butonu kullanın.</p>
                        <a href="{{ route('admin.mail.compose') }}" class="btn btn-primary">📝 İlk Maili Gönder</a>
                    </div>
                @endif
            </div>
        </div>
        
        @if(isset($mails) && $mails->hasPages())
        <div class="pagination">
            {{ $mails->links() }}
        </div>
        @endif
    </div>
    
    <script>
        function viewMail(mailId) {
            alert('Mail detayları: ' + mailId);
            // Burada mail detaylarını gösteren modal açılabilir
        }
        
        function resendMail(mailId) {
            if(confirm('Bu maili tekrar göndermek istediğinizden emin misiniz?')) {
                // AJAX ile mail tekrar gönderme işlemi
                alert('Mail tekrar gönderiliyor: ' + mailId);
            }
        }
        
        // Filtreleme işlevleri
        document.getElementById('search-recipient').addEventListener('input', function() {
            // Alıcı arama işlevi
            console.log('Searching for:', this.value);
        });
        
        document.getElementById('filter-status').addEventListener('change', function() {
            // Durum filtreleme işlevi
            console.log('Filter by status:', this.value);
        });
        
        document.getElementById('filter-type').addEventListener('change', function() {
            // Tip filtreleme işlevi
            console.log('Filter by type:', this.value);
        });
    </script>
</body>
</html>
