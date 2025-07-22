<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationCodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $verificationCode;

    /**
     * Create a new message instance.
     */
    public function __construct($verificationCode)
    {
        $this->verificationCode = $verificationCode;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('🔐 Admin Panel Güvenlik Kodu - Kadriye Site')
                    ->view('emails.verification-code')
                    ->with([
                        'code' => $this->verificationCode,
                        'expiresAt' => now()->addMinutes(10)->format('H:i')
                    ]);
    }
}
