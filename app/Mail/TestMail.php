<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $name;

    public function __construct($name = 'Kadriye')
    {
        $this->name = $name;
    }

    public function build()
    {
        return $this->subject('Kadriye Site Admin Paneli Mail Testi')
                    ->view('emails.test');
    }
}
