<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\interest;
use App\Models\profiles;
use Illuminate\Support\Facades\Auth;

class InterestsController extends Controller
{

    public function create()
    {

        $allInterests = interest::all();

        return view('profilecreation', compact('allInterests'));
    }


    public function store(Request $request)
    {

        $request->validate([
            'interests'   => 'nullable|array',
            'interests.*' => 'exists:interests,interests_id'
        ]);


        $username = Auth::user()->username;


        $profile = profiles::where('username', $username)->first();

        if (!$profile) {
            return back()->withErrors(['error' => 'A profil még nem létezik!']);
        }


        if ($request->has('interests')) {
            $profile->interests()->sync($request->interest);
        } else {

            $profile->interests()->detach();
        }

        // 5. Visszairányítjuk a felhasználót egy sikeres üzenettel
        return redirect()->route('mainscreen')->with('success', 'Profil sikeresen frissítve!');
    }
}
