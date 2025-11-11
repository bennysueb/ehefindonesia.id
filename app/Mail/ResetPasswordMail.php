<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * URL untuk reset password.
     *
     * @var string
     */
    public $url;

    /**
     * Buat instance message baru.
     *
     * @param string $url
     * @return void
     */
    public function __construct(string $url)
    {
        $this->url = $url;
    }

    /**
     * Bangun message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Notifikasi Reset Password')
                    ->markdown('emails.reset-password');
    }
}