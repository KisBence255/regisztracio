<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProfileDeletionMail extends Mailable
{
    use Queueable, SerializesModels;

    public $code;
    public $username;

    public function __construct($code, $username)
    {
        $this->code = $code;
        $this->username = $username;
    }

    public function build()
    {
        return $this->subject('Profile Deletion Verification Code')
                    ->view('emails.profile_deletion');
    }
}
