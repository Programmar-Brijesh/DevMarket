<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TestSmtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $testTime;

    /**
     * Create a new message instance.
     */
    public function __construct()
    {
        $this->testTime = now()->format('F j, Y H:i:s T');
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('SMTP Verification Test Email - ProjectHub SuperAdmin')
                    ->markdown('emails.test');
    }
}
