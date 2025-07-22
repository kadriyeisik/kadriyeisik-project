<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;

    /**
     * Create a new message instance.
     */
    public function __construct($mailData)
    {
        $this->mailData = $mailData;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $mail = $this->subject($this->mailData['subject'])
                     ->view('emails.custom')
                     ->with([
                         'subject' => $this->mailData['subject'],
                         'message' => $this->mailData['message'],
                         'mailType' => $this->mailData['mailType'] ?? 'custom',
                         'recipientName' => $this->mailData['recipientName'] ?? 'Değerli Kullanıcımız',
                         'priority' => $this->mailData['priority'] ?? 'normal',
                         'ctaText' => $this->mailData['ctaText'] ?? null,
                         'ctaUrl' => $this->mailData['ctaUrl'] ?? null,
                         'headerSubtitle' => $this->getHeaderSubtitle($this->mailData['mailType'] ?? 'custom')
                     ]);

        // Öncelik ayarla
        if (isset($this->mailData['priority'])) {
            switch ($this->mailData['priority']) {
                case 'high':
                    $mail->priority(1);
                    break;
                case 'low':
                    $mail->priority(5);
                    break;
                default:
                    $mail->priority(3);
            }
        }

        return $mail;
    }

    /**
     * Mail tipine göre header subtitle belirle
     */
    private function getHeaderSubtitle($mailType)
    {
        switch ($mailType) {
            case 'test':
                return 'Sistem Test Maili';
            case 'newsletter':
                return 'Haftalık Haber Bülteni';
            case 'notification':
                return 'Önemli Bildirim';
            default:
                return 'Kadriye Işık - Kişisel Web Sitesi';
        }
    }
}
