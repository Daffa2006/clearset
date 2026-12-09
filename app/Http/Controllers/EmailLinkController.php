<?php

namespace App\Http\Controllers;

use App\Actions\SendLoginLink;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmailLinkController extends Controller
{
    /**
     * Show the "send me a login link" form.
     */
    public function showForm(): View
    {
        return view('auth.email-link');
    }

    /**
     * Email a login link to the given address.
     */
    public function sendLink(Request $request, SendLoginLink $sendLoginLink): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email', 'max:255']]);

        if (! $sendLoginLink->handle($validated['email'])) {
            return back()
                ->withInput()
                ->withErrors(['email' => __('We could not send the login link. Please try again later.')]);
        }

        return back()->with('status', __('Link sent to your email.'));
    }

    /**
     * Log the user in from a signed login link, creating the account on first login.
     */
    public function verify(Request $request): RedirectResponse
    {
        if (! $request->hasValidSignature()) {
            abort(403);
        }

        $email = Str::lower((string) $request->query('email'));

        $user = User::firstOrCreate(
            ['email' => $email],
            ['name' => Str::before($email, '@'), 'password' => Str::random(32)],
        );

        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
