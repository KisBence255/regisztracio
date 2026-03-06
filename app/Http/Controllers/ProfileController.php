<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\interest;
use App\Models\profiles;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Új: fájlkezeléshez
use Illuminate\Support\Str; // Új: véletlenszerű névhez

class ProfileController extends Controller
{

    //erdeklodesi korok betoltese
    public function create()
    {
        $allInterests = interest::all();
        return view('profilecreation', compact('allInterests'));
    }

    // form mentese
    public function store(Request $request)
    {

        $request->validate([
            'display_name'  => 'required|string|max:30',
            'gender'        => 'required|in:male,female',
            'birth_date'    => 'required|date',
            'bio'           => 'nullable|string|max:500',
            'interests'     => 'nullable|array',
            'interests.*'   => 'exists:interests,interests_id',
            'profile_image' => 'nullable|image|max:2048', // Új: kép validáció
        ], [
            'display_name.required' => 'Display name is required.',
            'profile_image.image'   => 'The uploaded file must be an image.',
            'profile_image.max'     => 'The image size cannot exceed 2MB.',
        ]);

        $user = Auth::user();
        $path = null;

        // Profilkép kezelése: ha van feltöltve, azt mentjük, ha nincs, generálunk egyet
        if ($request->hasFile('profile_image')) {
            // Felhasználó által feltöltött kép mentése
            $path = $request->file('profile_image')->store('avatars', 'public');
        } else {
            // Automatikus generálás a display_name alapján (UI-Avatars API)
            $name = urlencode($request->display_name);
            $url = "https://ui-avatars.com/api/?name={$name}&color=7F9CF5&background=EBF4FF&size=512";

            try {
                $contents = file_get_contents($url);
                $filename = 'avatars/' . Str::random(10) . '_' . time() . '.png';

                // A generált képet fizikailag elmentjük a tárhelyre (storage/app/public/avatars)
                Storage::disk('public')->put($filename, $contents);
                $path = $filename;
            } catch (\Exception $e) {
                $path = null;
            }
        }

        //Profil letrehozasa vagy frissitese
        $profile = profiles::updateOrCreate(
            ['username' => $user->username],
            [
                'display_name'         => $request->display_name,
                'gender'               => $request->gender,
                'birth_date'           => $request->birth_date,
                'bio'                  => $request->bio,
                'profile_picture_path' => $path, // Új: elérési út mentése
            ]
        );


        //érdeklodesi korok szinkronizalasa sync el sokkal egyszerubb
        //mert a megmaradtakhoz nem nyul es csak az ujakat veszi fel illetve ha van olyan akkor a regieket torli
        $profile->interests()->sync($request->interests ?? []);

        return redirect()->route('mainscreen')->with('success', 'Your profile has been saved!');
    }
}
