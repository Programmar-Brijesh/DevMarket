<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $changeTime;
    public ?string $ipAddress;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, ?string $ipAddress = null)
    {
        $this->user = $user;
        $this->changeTime = now()->format('F j, Y H:i:s T');
        $this->ipAddress = $ipAddress ?? request()->ip();
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Security Alert: Your Password Was Changed - ProjectHub')
                    ->markdown('emails.password_changed');
    }
}
