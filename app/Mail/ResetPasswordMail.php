<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResetPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $username;

    /**
     * Adatok átvétele a Controllertől.
     */
    public function __construct($token, $username)
    {
        $this->token = $token;
        $this->username = $username;
    }


    public function build()
    {
        return $this->subject('Reset Your Password - Globetrotter')
                    ->view('emails.reset_password'); // Ez lesz a nézet fájlja
    }
}
