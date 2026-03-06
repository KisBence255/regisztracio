<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\felhasznalok;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;
use App\Mail\VerificationCodeMail;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{

    public function store(Request $request) {

        // $request->validate([
        //     'username' => 'required|unique:users,username|min:3|max:50',
        //     'email' => 'required|email|unique:users,email|max:255',
        //     'password' => 'required|min:6|same:password_confirmation',
        //     'terms' => 'accepted',
        // ]);

        $request->validate([
            'username' => ['required', 'string', 'alpha_dash', 'min:3', 'max:50', 'unique:users,username'],
            'email'    => ['required', 'string', 'email:rfc,dns', 'max:255', 'unique:users,email'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)
                    ->letters()
                    ->mixedCase()
                    ->numbers()
                    ->symbols()
                    ->uncompromised()
            ],
            'terms'    => ['accepted'],
        ], [
            'username.required'   => 'Please choose a username.',
            'username.alpha_dash' => 'The username may only contain letters, numbers, dashes, and underscores.',
            'username.min'        => 'Your username must be at least 3 characters long.',
            'username.max'        => 'Your username cannot exceed 50 characters.',
            'username.unique'     => 'This username is already taken. Please try another one.',


            'email.required'      => 'An email address is required.',
            'email.email'         => 'Please provide a valid email address.',
            'email.unique'        => 'An account with this email already exists. Try logging in!',


            'password.required'   => 'A password is required.',
            'password.confirmed'  => 'The password confirmation does not match.',


            'terms.accepted'      => 'You must accept the Terms and Conditions to create an account.',
]);

        $code = (string) random_int(100000, 999999);


        Session::put('pending_user', [
            'username' => $request->username,
            'email' => $request->email,
            'password_hash' => Hash::make($request->password),
        ]);

        Session::put('verification_code', $code);
        Session::put('code_generated_at', now()->timestamp);


        Mail::to($request->email)->send(new VerificationCodeMail($code));

        return redirect()->route('email.verification');
    }


    public function verifyEmail(Request $request) {
        $request->validate(['code' => 'required|numeric']);

        $inputCode = (string) $request->code;
        $sessionCode = (string) Session::get('verification_code');

        if ($inputCode === $sessionCode) {

            $pendingUser = Session::get('pending_user');

            if (!$pendingUser) {
                return redirect()->route('register')->withErrors(['error' => 'A regisztrációs session lejárt. Kérlek, kezdd újra!']);
            }

            $newUser = felhasznalok::create([
                'username' => $pendingUser['username'],
                'email' => $pendingUser['email'],
                'password_hash' => $pendingUser['password_hash'],
                'role' => 'user',
                'status' => 'active',
            ]);


            Auth::login($newUser);

            Session::forget(['verification_code', 'code_generated_at', 'pending_user']);
            Session::save();

            return redirect()->route('profile.creation');
        }

        return back()->withErrors(['code' => 'Helytelen ellenőrző kód!']);
    }


    public function checkUsername(Request $request) {
        $exists = felhasznalok::where('username', $request->username)->exists();
        return response()->json(['exists' => $exists]);
    }
}
