<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminController;

// Web middleware group for CSRF protection
Route::middleware('web')->group(function () {

//   🛡️ Admin Paneli (ÖNCELİKLİ)
Route::get('/admin', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/authenticate', [AdminController::class, 'authenticate'])->name('admin.authenticate');

// 🔐 Email Doğrulama (2FA)
Route::get('/admin/verify', [AdminController::class, 'showVerification'])->name('admin.verify');
Route::post('/admin/verify', [AdminController::class, 'verifyCode'])->name('admin.verify.code');
Route::post('/admin/resend-code', [AdminController::class, 'resendCode'])->name('admin.resend.code');

Route::get('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/blogs/create', [AdminController::class, 'createBlog'])->name('admin.blogs.create');
Route::post('/admin/blogs', [AdminController::class, 'storeBlog'])->name('admin.blogs.store');
Route::get('/admin/blogs/{blog}/edit', [AdminController::class, 'editBlog'])->name('admin.blogs.edit');
Route::put('/admin/blogs/{blog}', [AdminController::class, 'updateBlog'])->name('admin.blogs.update');
Route::delete('/admin/blogs/{blog}', [AdminController::class, 'destroyBlog'])->name('admin.blogs.destroy');

// 📧 Mail Yönetimi (admin paneline özel)
Route::get('/admin/mail', [AdminController::class, 'mailDashboard'])->name('admin.mail.dashboard');
Route::get('/admin/mail/compose', [AdminController::class, 'showMailCompose'])->name('admin.mail.compose');
Route::post('/admin/mail/send', [AdminController::class, 'sendMail'])->name('admin.mail.send');
Route::get('/admin/mail/history', [AdminController::class, 'showMailHistory'])->name('admin.mail.history');
Route::get('/admin/mail/test', [AdminController::class, 'sendTestMail'])->name('admin.mail.test');

// ✅ Test Mail Gönderme (admin paneline özel) - Eski route (geriye dönük uyumluluk için)
Route::get('/admin/send-test-mail', [AdminController::class, 'sendTestMail'])->name('admin.sendTestMail');

//  🚪 Anasayfa – Frontend SPA (Single Page Application)
Route::get('/', function () {
    return view('portfolio');
})->name('home');

// 📄 Blog detay – Frontend kullanıcı için
Route::get('/blog/{id}', [BlogController::class, 'frontendShow'])->name('blog.show');

// 🔌 API Routes - Blog verilerini JSON olarak getir
Route::get('/api/blogs', [BlogController::class, 'apiIndex'])->name('api.blogs');
Route::get('/api/blogs/{id}', [BlogController::class, 'apiShow'])->name('api.blog.show');

// 🧪 TEST MAIL ROUTE (Geçici test için)
Route::get('/test-mail-direct', function() {
    try {
        $mailData = [
            'subject' => 'Test Mail - Kadriye Admin Paneli',
            'message' => 'Bu bir test mailidir. Laravel mail sistemi çalışıyor! 🎉\n\nSistem başarıyla yapılandırılmış ve mail göndermeye hazır.',
            'mailType' => 'test',
            'recipientName' => 'Test Kullanıcısı',
            'priority' => 'normal'
        ];
        
        \Illuminate\Support\Facades\Mail::to(env('MAIL_FROM_ADDRESS'))->send(new \App\Mail\CustomMail($mailData));
        return '<h1>✅ Test mail başarıyla gönderildi!</h1><p>📧 Mail adresi: ' . env('MAIL_FROM_ADDRESS') . '</p><p><a href="/admin/mail/compose">Mail Gönderme Sayfasına Git</a></p>';
    } catch (\Exception $e) {
        return '<h1>❌ Mail gönderilemedi</h1><p>Hata: ' . $e->getMessage() . '</p>';
    }
})->name('test.mail.direct');

// 📊 Test Özeti
Route::get('/test-summary', function() {
    return '
    <h1>📊 Mail Sistemi Test Özeti</h1>
    <h2>✅ Mevcut Özellikler:</h2>
    <ul>
        <li>📧 <a href="/admin/mail/compose">Mail Gönder</a></li>
        <li>📜 <a href="/admin/mail/history">Mail Geçmişi</a></li>
        <li>🛡️ <a href="/admin/dashboard">Admin Dashboard</a></li>
        <li>🧪 <a href="/admin/mail/test">Test Mail</a></li>
    </ul>
    <hr>
    <p><strong>🎉 Mail sistemi başarıyla entegre edildi!</strong></p>
    ';
})->name('test.summary');

}); // Web middleware group end