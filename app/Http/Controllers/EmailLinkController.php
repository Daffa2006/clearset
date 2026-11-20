<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class EmailLinkController extends Controller
{
    public function showForm()
    {
        return view('auth.email-link');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $url = URL::signedRoute('auth.verify', ['email' => $request->email], now()->addMinutes(15));

        try {
            Mail::raw("Click to log in: {$url}", function ($m) use ($request) {
                $m->to($request->email)->subject('Your login link');
            });
        } catch (\Throwable $e) {
            // ignore mail failures in local dev
        }

        return back()->with('status', 'Link sent to your email.');
    }

    public function verify(Request $request)
    {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $user = User::firstOrCreate(
            ['email' => $request->email],
            ['name' => explode('@', $request->email)[0], 'password' => bcrypt(str()->random(32)), 'email_verified_at' => now()]
        );

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }
}
