<?php

use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

/**
 * Mock the mailer and return a callback that yields the login link from the sent email.
 */
function captureLoginLink(): Closure
{
    $sentBody = null;

    Mail::shouldReceive('raw')->once()->andReturnUsing(function (string $body) use (&$sentBody): void {
        $sentBody = $body;
    });

    return function () use (&$sentBody): string {
        preg_match('/https?:\/\/\S+/', (string) $sentBody, $matches);

        return $matches[0];
    };
}

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('users can log in with the emailed login link', function () {
    $user = User::factory()->create(['email' => 'jane@example.com']);
    $loginLink = captureLoginLink();

    $this->post(route('login.send'), ['email' => 'Jane@Example.com'])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('status');

    $this->assertGuest();

    $this->get($loginLink())->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticatedAs($user);
});

test('first login with a new email creates a verified account', function () {
    $this->get(URL::temporarySignedRoute('auth.verify', now()->addMinutes(15), ['email' => 'new@example.com']))
        ->assertRedirect(route('dashboard', absolute: false));

    $user = User::where('email', 'new@example.com')->sole();

    expect($user->name)->toBe('new')
        ->and($user->hasVerifiedEmail())->toBeTrue();
    $this->assertAuthenticatedAs($user);
});

test('login link requires a valid email', function () {
    Mail::shouldReceive('raw')->never();

    $this->post(route('login.send'), ['email' => 'not-an-email'])
        ->assertSessionHasErrors('email');
});

test('user is told when the login link could not be sent', function () {
    Mail::shouldReceive('raw')->once()->andThrow(new RuntimeException('SMTP down'));

    $this->post(route('login.send'), ['email' => 'jane@example.com'])
        ->assertSessionHasErrors('email')
        ->assertSessionMissing('status');
});

test('login link with a tampered signature is rejected', function () {
    $url = URL::temporarySignedRoute('auth.verify', now()->addMinutes(15), ['email' => 'jane@example.com']);

    $this->get(str_replace('jane%40example.com', 'attacker%40example.com', $url))->assertForbidden();

    $this->assertGuest();
    expect(User::count())->toBe(0);
});

test('login link expires after 15 minutes', function () {
    User::factory()->create(['email' => 'jane@example.com']);
    $url = URL::temporarySignedRoute('auth.verify', now()->addMinutes(15), ['email' => 'jane@example.com']);

    $this->travel(16)->minutes();

    $this->get($url)->assertForbidden();

    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});
