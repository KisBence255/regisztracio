<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // Ezt importáljuk az azonosítás ellenőrzéséhez
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController; // JAVÍTVA: ProfilController -> ProfileController
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProfileEditController;



Route::get('/', function () {
    return view('welcome');
})->name('landing');


Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [UserController::class, 'store']);
Route::post('/check-username', [UserController::class, 'checkUsername']);


Route::get('/email-verification', function () {
    if (!session()->has('pending_user')) {
        return redirect()->route('register');
    }
    return view('emailverification');
})->name('email.verification');

Route::post('/email-verification', [UserController::class, 'verifyEmail'])->name('email.verify.post');
Route::post('/email-verification/resend', [App\Http\Controllers\EmailController::class, 'resendCode'])->name('email.resend');


Route::get('/profile-creation', function () {

    if (!Auth::check()) {
        return redirect()->route('login')->withErrors(['error' => 'Kérlek jelentkezz be a profil létrehozásához!']);
    }

    $allInterests = \App\Models\Interest::all();
    return view('profilecreation', compact('allInterests'));

})->name('profile.creation');


Route::post('/profile-creation', [ProfileController::class, 'store']);


Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/mainscreen', function () {
    return view('mainscreen');
})->name('mainscreen')->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::get('/profile/edit', [ProfileEditController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileEditController::class, 'update'])->name('profile.update');
});

Route::put('/profile/password', [ProfileEditController::class, 'updatePassword'])->name('profile.password.update');

Route::get('/forgot-password', function () {
    return view('forgotpassword'); // Vagy amilyen néven elmentetted a fenti kódot
})->name('password.request');


Route::post('/forgot-password', [App\Http\Controllers\LoginController::class, 'sendResetLink'])->name('password.email');

// Megjeleníti az "Új jelszó" űrlapot a token alapján
Route::get('/reset-password/{token}', [App\Http\Controllers\LoginController::class, 'showResetForm'])->name('password.reset');

// Feldolgozza az új jelszó mentését
Route::post('/reset-password', [App\Http\Controllers\LoginController::class, 'resetPassword'])->name('password.update');

Route::post('/profile/delete/send-code', [ProfileEditController::class, 'sendDeletionCode'])->name('profile.delete.send_code');
Route::post('/profile/delete/confirm', [ProfileEditController::class, 'confirmDeletion'])->name('profile.delete.confirm');
