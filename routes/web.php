<?php

use App\Http\Controllers\EmailLinkController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'landing-page')->name('home');
Route::get('/login', [EmailLinkController::class, 'showForm'])->name('login');
Route::post('/login', [EmailLinkController::class, 'sendLink'])->name('login.send');
Route::get('/auth/verify', [EmailLinkController::class, 'verify'])->name('auth.verify');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');
Route::post('/login', [EmailLinkController::class, 'sendLink'])->name('login.send');
Route::get('/auth/verify', [EmailLinkController::class, 'verify'])->name('auth.verify');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
