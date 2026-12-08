<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserApprovedMailable extends Mailable
{
    use SerializesModels;

    public $user;

    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->to($this->user->email, $this->user->name)
            ->subject('Your ' . config('mail.from.name') . ' account has been approved')
            ->view('emails.user_approved_message');
    }
}
