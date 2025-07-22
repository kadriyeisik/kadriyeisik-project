<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\CustomMail;
use App\Models\AdminVerificationCode;

class AdminController extends Controller
{
    private $adminPassword;

    public function __construct()
    {
        $this->adminPassword = env('ADMIN_PASSWORD', 'admin123');
    }

    public function login()
    {
        return view('admin.login');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ], [
            'email.required' => 'Email adresi gereklidir.',
            'email.email' => 'Geçerli bir email adresi girin.',
            'password.required' => 'Şifre gereklidir.'
        ]);

        $adminEmail = env('MAIL_FROM_ADDRESS'); // Admin email adresi .env'den

        // Email ve şifre kontrolü
        if ($request->email === $adminEmail && $request->password === $this->adminPassword) {
            // İlk adım doğru, şimdi email doğrulaması gönder
            try {
                AdminVerificationCode::generateAndSend($adminEmail, $request);
                
                // Session'a geçici bilgileri kaydet
                Session::put('admin_password_verified', true);
                Session::put('admin_email', $adminEmail);
                
                return redirect()->route('admin.verify')->with('success', 'Email ve şifre doğru! E-posta adresinize gönderilen 6 haneli güvenlik kodunu girin.');
            } catch (\Exception $e) {
                return back()->with('error', 'Mail gönderilirken bir hata oluştu: ' . $e->getMessage())
                           ->withInput();
            }
        }

        // Email veya şifre yanlış
        if ($request->email !== $adminEmail) {
            return back()->with('error', 'Geçersiz email adresi!')
                       ->withInput();
        } else {
            return back()->with('error', 'Hatalı şifre!')
                       ->withInput();
        }
    }

    // 🔐 Email doğrulama sayfası
    public function showVerification()
    {
        if (!Session::get('admin_password_verified')) {
            return redirect()->route('admin.login')->with('error', 'Önce şifrenizi girmelisiniz!');
        }
        
        return view('admin.verify');
    }

    // 🔐 Email doğrulama işlemi
    public function verifyCode(Request $request)
    {
        if (!Session::get('admin_password_verified')) {
            return redirect()->route('admin.login')->with('error', 'Önce şifrenizi girmelisiniz!');
        }

        $request->validate([
            'verification_code' => 'required|string|size:6'
        ]);

        $adminEmail = Session::get('admin_email');
        
        if (AdminVerificationCode::verify($adminEmail, $request->verification_code)) {
            // Doğrulama başarılı
            Session::forget(['admin_password_verified', 'admin_email']);
            Session::put('admin_authenticated', true);
            
            return redirect()->route('admin.dashboard')->with('success', 'Başarıyla giriş yaptınız! 🎉');
        }

        return back()->with('error', 'Geçersiz veya süresi dolmuş kod! Lütfen tekrar deneyin.');
    }

    // 🔐 Yeni kod gönder
    public function resendCode(Request $request)
    {
        if (!Session::get('admin_password_verified')) {
            return redirect()->route('admin.login')->with('error', 'Önce şifrenizi girmelisiniz!');
        }

        try {
            $adminEmail = Session::get('admin_email');
            AdminVerificationCode::generateAndSend($adminEmail, $request);
            
            return back()->with('success', 'Yeni doğrulama kodu e-posta adresinize gönderildi.');
        } catch (\Exception $e) {
            return back()->with('error', 'Mail gönderilirken bir hata oluştu: ' . $e->getMessage());
        }
    }

    public function dashboard()
    {
        $this->checkAuth();

        $blogs = Blog::latest()->get();
        return view('admin.dashboard', compact('blogs'));
    }

    public function createBlog()
    {
        $this->checkAuth();
        return view('admin.blogs.create');
    }

    public function storeBlog(Request $request)
    {
        $this->checkAuth();

        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:100',
            'content' => 'required|max:10000',
            'tags' => 'nullable|max:500'
        ]);

        Blog::create([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'tags' => $request->tags,
            'author' => 'Kadriye Işık',
            'status' => 'published'
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Blog yazısı başarıyla eklendi!');
    }

    public function editBlog(Blog $blog)
    {
        $this->checkAuth();
        return view('admin.blogs.edit', compact('blog'));
    }

    public function updateBlog(Request $request, Blog $blog)
    {
        $this->checkAuth();

        $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:100',
            'content' => 'required|max:10000',
            'tags' => 'nullable|max:500'
        ]);

        $blog->update([
            'title' => $request->title,
            'category' => $request->category,
            'content' => $request->content,
            'tags' => $request->tags
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Blog yazısı başarıyla güncellendi!');
    }

    public function destroyBlog(Blog $blog)
    {
        $this->checkAuth();
        $blog->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Blog yazısı başarıyla silindi!');
    }

    public function logout()
    {
        Session::forget('admin_authenticated');
        return redirect()->route('admin.login')->with('success', 'Başarıyla çıkış yaptınız!');
    }

    private function checkAuth()
    {
        if (!Session::get('admin_authenticated')) {
            abort(redirect()->route('admin.login')->with('error', 'Bu sayfaya erişmek için giriş yapmalısınız!'));
        }
    }

    // ✅ Mail gönderme testi
    public function sendTestMail()
    {
        $this->checkAuth();

        try {
            $mailData = [
                'subject' => 'Test Mail - Kadriye Admin Paneli',
                'message' => 'Bu bir test mailidir. Sistem düzgün çalışıyor.',
                'mailType' => 'test',
                'recipientName' => 'Test Kullanıcısı',
                'priority' => 'normal'
            ];
            
            Mail::to(env('MAIL_FROM_ADDRESS'))->send(new \App\Mail\CustomMail($mailData));
            return redirect()->route('admin.dashboard')->with('success', 'Test maili başarıyla gönderildi!');
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Mail gönderilemedi: ' . $e->getMessage());
        }
    }

    // 📧 Mail gönderme sayfası
    public function showMailCompose()
    {
        // $this->checkAuth(); // Geçici olarak devre dışı
        return view('admin.mail.compose');
    }

    // 📧 Mail gönderme işlemi
    public function sendMail(Request $request)
    {
        // $this->checkAuth(); // Geçici olarak devre dışı

        $request->validate([
            'mail_type' => 'required|in:test,newsletter,notification,custom',
            'recipient_email' => 'required|string',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:10000',
            'priority' => 'required|in:low,normal,high',
            'recipient_name' => 'nullable|string|max:100'
        ]);

        try {
            // E-posta adreslerini ayır (virgülle ayrılmış olabilir)
            $emails = array_map('trim', explode(',', $request->recipient_email));
            $successCount = 0;
            $failCount = 0;

            foreach ($emails as $email) {
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        $mailData = [
                            'subject' => $request->subject,
                            'message' => $request->message,
                            'mailType' => $request->mail_type,
                            'recipientName' => $request->recipient_name ?: 'Değerli Kullanıcımız',
                            'priority' => $request->priority
                        ];

                        // Newsletter için özel CTA ekle
                        if ($request->mail_type == 'newsletter') {
                            $mailData['ctaText'] = 'Blog Yazılarını Oku';
                            $mailData['ctaUrl'] = env('APP_URL') . '/blog';
                        }

                        Mail::to($email)->send(new \App\Mail\CustomMail($mailData));
                        $successCount++;
                    } catch (\Exception $e) {
                        $failCount++;
                    }
                } else {
                    $failCount++;
                }
            }

            if ($successCount > 0 && $failCount == 0) {
                return redirect()->route('admin.mail.compose')
                    ->with('success', "Mail başarıyla gönderildi! ({$successCount} alıcı)");
            } elseif ($successCount > 0 && $failCount > 0) {
                return redirect()->route('admin.mail.compose')
                    ->with('success', "Kısmen başarılı: {$successCount} başarılı, {$failCount} başarısız");
            } else {
                return redirect()->route('admin.mail.compose')
                    ->with('error', 'Mail gönderilemedi! Tüm alıcılar başarısız.');
            }

        } catch (\Exception $e) {
            return redirect()->route('admin.mail.compose')
                ->with('error', 'Mail gönderilemedi: ' . $e->getMessage());
        }
    }

    // 📧 Mail dashboard - korumalı bölüm
    public function mailDashboard()
    {
        $this->checkAuth();
        
        return view('admin.mail.dashboard');
    }

    // 📧 Mail geçmişi
    public function showMailHistory()
    {
        // $this->checkAuth(); // Geçici olarak devre dışı
        
        // Şimdilik statik veriler, gerçek uygulamada veritabanından gelecek
        $mailData = [
            'totalMails' => 15,
            'successfulMails' => 13,
            'failedMails' => 2,
            'todayMails' => 3,
            'mails' => collect([]) // Boş collection, gerçek uygulamada Mail model'inden gelecek
        ];
        
        return view('admin.mail.history', $mailData);
    }
}
