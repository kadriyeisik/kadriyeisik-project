<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

class AdminVerificationCode extends Model
{
    protected $fillable = [
        'email',
        'code',
        'ip_address',
        'user_agent',
        'used',
        'expires_at'
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used' => 'boolean'
    ];

    /**
     * Yeni doğrulama kodu oluştur ve gönder
     */
    public static function generateAndSend($email, $request)
    {
        // Eski kodları temizle
        self::where('email', $email)
            ->where('expires_at', '<', now())
            ->delete();

        // Kullanılmamış aktif kod var mı kontrol et
        $existingCode = self::where('email', $email)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($existingCode) {
            // Mevcut kodu tekrar gönder
            Mail::to($email)->send(new VerificationCodeMail($existingCode->code));
            return $existingCode;
        }

        // Yeni kod oluştur
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $verificationCode = self::create([
            'email' => $email,
            'code' => $code,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'used' => false,
            'expires_at' => now()->addMinutes(10) // 10 dakika geçerli
        ]);

        // Mail gönder
        Mail::to($email)->send(new VerificationCodeMail($code));

        return $verificationCode;
    }

    /**
     * Kodu doğrula
     */
    public static function verify($email, $code)
    {
        $verificationCode = self::where('email', $email)
            ->where('code', $code)
            ->where('used', false)
            ->where('expires_at', '>', now())
            ->first();

        if ($verificationCode) {
            $verificationCode->update(['used' => true]);
            return true;
        }

        return false;
    }

    /**
     * Sürekli güvenlik temizliği
     */
    public static function cleanup()
    {
        self::where('expires_at', '<', now()->subHours(24))->delete();
    }
}
