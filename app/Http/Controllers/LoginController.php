<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str; // token generals
use Illuminate\Support\Facades\Mail; // email kikuldeshez kell
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password; //A jelszovalidacio (egy helyen) 127 os sor kornyeke
use App\Models\PasswordResetToken;
use App\Models\User;

class LoginController extends Controller
{
    public function authenticate(Request $request)
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required'],
        ], [
            'login.required' => 'Email address or username is required.',
            'password.required' => 'Password is required.',
        ]);


        $loginInput = $request->input('login');


        $loginType = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginType => $loginInput,
            'password' => $request->input('password')
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();


            if ($user->status === 'deleted') {
                Auth::logout();

                //session torlese
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'This user account has been deleted.',
                ])->onlyInput('login');
            }


            if ($user->status === 'banned') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'login' => 'This user account has been banned.',
                ])->onlyInput('login');
            }

            $request->session()->regenerate();
            return redirect()->route('mainscreen');
        }

        return back()->withErrors([
            'login' => 'The provided email address, username, or password is incorrect.',
        ])->onlyInput('login');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ], [
            'email.required' => 'Please provide your email address.',
            'email.email' => 'Invalid email format.',
            'email.exists' => 'No account found with this email address.'
        ]);

        //ki szedjuk az emailt mivel majd kesobb ide kuldjuk az emailt
        $user = User::where('email', $request->email)->first();

        //regi token torlese (nem akarjuk tele szemetelni az egesz adatbazist folosleges tokenekkel)
        PasswordResetToken::where('username', $user->username)->delete();

        //uj token letrehozasa
        $token = Str::random(64);

        //beszuras
        PasswordResetToken::create([
            'username'   => $user->username,
            'token'      => $token,
            'created_at' => now()
        ]);

        Mail::to($user->email)->send(new ResetPasswordMail($token, $user->username));

        return back()->with('status', 'We have emailed your password reset link!');
    }

    public function showResetForm($token)
    {
        return view('reset-password', ['token' => $token]);
    }


    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->mixedCase()->numbers()->symbols()
            ],
        ], [
            'password.confirmed' => 'The passwords do not match.',
        ]);


        $resetRecord = PasswordResetToken::where('token', $request->token)->first();

        if (!$resetRecord) {
            return back()->withErrors(['password' => 'This password reset link is invalid.']);
        }

        // Lejárati idő ellenőrzése (adatbazisbol csak stringet kapunk azt at kell alakitani olyan formatumma amivel a laravel tud szamolni)
        $tokenCreatedAt = \Carbon\Carbon::parse($resetRecord->created_at);
        if ($tokenCreatedAt->diffInMinutes(now()) > 60) {
            $resetRecord->delete();
            return back()->withErrors(['password' => 'This password reset link has expired.']);
        }

        // Felhasználó jelszavának frissítése Model-lel
        $user = User::where('username', $resetRecord->username)->first();
        if ($user) {
            $user->update([
                'password_hash' => Hash::make($request->password),
                'updated_at'    => now()
            ]);
        }

        // Token törlése
        $resetRecord->delete();

        return redirect('/login')->with('status', 'Your password has been successfully reset!');
    }
}
