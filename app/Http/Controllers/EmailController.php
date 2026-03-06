<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

class EmailController extends Controller
{
    public function resendCode()
    {
        // Biztonsági ellenőrzés: van-e egyáltalán regisztrált email a sessionben?
        if (!Session::has('registration_email')) {
            return redirect()->route('register')->with('error', 'Kérlek kezdd újra a regisztrációt!');
        }

        // 2 perces korlát ellenőrzése
        $lastGenerated = Session::get('code_generated_at', 0);
        $timePassed = now()->timestamp - $lastGenerated;

        if ($timePassed < 120) {
            return back()->with('error', 'Kérlek várj még az új kód kérésével!');
        }

        //uj kodot generalunk
        $code = (string) random_int(100000, 999999);
        Session::put('verification_code', $code);
        Session::put('code_generated_at', now()->timestamp); // backend ora is (ne csak frontenden validaljuk le)

        //Email ujra kuldes
        $email = Session::get('registration_email');
        Mail::to($email)->send(new VerificationCodeMail($code));

        return back()->with('success', 'Az új kód sikeresen elküldve az email címedre!');
    }
}
