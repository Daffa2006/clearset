<?php

use App\Http\Controllers\EmailLinkController;
use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'landing-page')->name('home');

Route::get('/login', [EmailLinkController::class, 'showForm'])->name('login');
Route::post('/login', [EmailLinkController::class, 'sendLink'])
    ->middleware('throttle:6,1')
    ->name('login.send');
Route::get('/auth/verify', [EmailLinkController::class, 'verify'])->name('auth.verify');

Route::post('/logout', Logout::class)->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::view('email/verify', 'pages.auth.verify-email')->name('verification.notice');
});

require __DIR__.'/settings.php';
