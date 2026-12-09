<?php

namespace App\Actions;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Throwable;

class SendLoginLink
{
    /**
     * Number of minutes a login link stays valid.
     */
    public const int EXPIRES_IN_MINUTES = 15;

    /**
     * Email a signed, short-lived login link to the given address.
     *
     * Returns false when the mail could not be sent, so callers can tell the user.
     */
    public function handle(string $email): bool
    {
        $email = Str::lower($email);

        $url = URL::temporarySignedRoute(
            'auth.verify',
            now()->addMinutes(self::EXPIRES_IN_MINUTES),
            ['email' => $email],
        );

        try {
            Mail::raw("Click to log in: {$url}", function ($message) use ($email): void {
                $message->to($email)->subject('Your login link');
            });
        } catch (Throwable $exception) {
            Log::error('Failed to send login link.', [
                'email' => $email,
                'exception' => $exception,
            ]);

            return false;
        }

        return true;
    }
}
