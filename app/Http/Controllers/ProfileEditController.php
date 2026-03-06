<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\interest;
use App\Models\profiles;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache; // A 6-jegyű kód átmeneti tárolásához
use Illuminate\Support\Facades\Mail;  // Az e-mail küldéshez
use App\Mail\ProfileDeletionMail; // Az új e-mail osztályunk

class ProfileEditController extends Controller
{
    public function edit()
    {
        $user = Auth::user();

        $profile = profiles::where('username', $user->username)->first();
        $all_interests = interest::all();

        // A kapcsolat (Relationship) használata a manuális lekérdezés helyett
        $user_interest_ids = $profile ? $profile->interests->pluck('interests_id')->toArray() : [];

        return view('editprofile', compact('user', 'profile', 'all_interests', 'user_interest_ids'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'display_name' => 'required|string|max:30',
            'birth_date'   => 'nullable|date',
            'gender'       => 'nullable|in:male,female',
            'bio'          => 'nullable|string',
            'interests'    => 'nullable|array',
            'interests.*'  => 'integer|exists:interests,interests_id'
        ], [
            'display_name.required' => 'Display name is required.',
            'display_name.max'      => 'Display name cannot exceed 30 characters.'
        ]);

        $profile = profiles::where('username', $user->username)->first();

        $updateData = [
            'display_name' => $request->display_name,
            'bio'          => $request->bio,
        ];

        // Csak akkor engedjuk meg a szuletési dátum és a gender frissitését ha azt a felhasználó még nem töltötte ki
        if (!$profile || empty($profile->birth_date)) {
            $updateData['birth_date'] = $request->birth_date;
        }

        if (!$profile || empty($profile->gender)) {
            $updateData['gender'] = $request->gender;
        }

        $profile = profiles::updateOrCreate(
            ['username' => $user->username],
            $updateData
        );

        //
        $profile->interests()->sync($request->interests ?? []);

        return redirect()->route('profile.edit')->with('success', 'Your profile has been successfully updated!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'new_password.confirmed' => 'The password confirmation does not match.',
            'new_password.min' => 'The new password must be at least 8 characters long.'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return back()->with('password_error', 'The provided current password is incorrect.');
        }


        $user->password_hash = Hash::make($request->new_password);
        $user->save();

        return back()->with('password_success', 'Password successfully updated!');
    }

    public function sendDeletionCode(Request $request)
    {
        $user = Auth::user();

        // 6-jegyű random kód generálása
        $code = random_int(100000, 999999);

        // Kód elmentése a Cache-be 15 percre a felhasználó nevéhez kötve
        Cache::put('delete_code_' . $user->username, $code, now()->addMinutes(15));

        // E-mail kiküldése
        Mail::to($user->email)->send(new ProfileDeletionMail($code, $user->username));

        // Visszairányítás, és beállítunk egy session változót, hogy mutassa a kód beviteli mezőt
        return back()->with('deletion_code_sent', 'A 6-digit deletion code has been sent to your email address.');
    }



    public function confirmDeletion(Request $request)
    {
        $request->validate([
            'deletion_code' => 'required|numeric'
        ]);

        $user = Auth::user();

        //cache bol vissza hozzuk a kodot
        $cachedCode = Cache::get('delete_code_' . $user->username);

        // Ha nincs kód (lejárt) vagy nem egyezik a beírttal
        if (!$cachedCode || $cachedCode != $request->deletion_code) {
            return back()->with('deletion_error', 'The provided code is incorrect or has expired.')
                         ->with('deletion_code_sent', true);
        }

        // ha fasza a kod statuszt cserélünk

        $user->update([
            'status' => 'deleted',
            'updated_at' => now()
        ]);

        //cache bol toroljuk a kodot hogy ne lehessen ujra felhasznalni
        Cache::forget('delete_code_' . $user->username);

        // Kijelentkeztetjük a felhasználót
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        //at rakjuk a fo oldalra és azt mondjuk neki hogy csumi
        return redirect('/')->with('status', 'Your profile is now inactive. Thank you for being part of our community—we wish you good luck on your next adventure!');
    }
}
