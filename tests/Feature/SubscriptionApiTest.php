<?php

use App\Models\User;
use Illuminate\Http\Request;
use Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful;

test('sanctum treats ngrok and current request host as stateful frontend', function () {
    $ngrokRequest = Request::create('/api/subscriptions', 'POST', [], [], [], [
        'HTTP_HOST' => 'excusably-serpent-morally.ngrok-free.dev',
        'HTTP_ORIGIN' => 'https://excusably-serpent-morally.ngrok-free.dev',
        'HTTP_REFERER' => 'https://excusably-serpent-morally.ngrok-free.dev/explore',
    ]);

    expect(EnsureFrontendRequestsAreStateful::fromFrontend($ngrokRequest))->toBeTrue();

    $localRequest = Request::create('/api/subscriptions', 'POST', [], [], [], [
        'HTTP_HOST' => 'recurlly-web.test',
        'HTTP_REFERER' => 'http://recurlly-web.test/explore',
    ]);

    expect(EnsureFrontendRequestsAreStateful::fromFrontend($localRequest))->toBeTrue();

    $customHostRequest = Request::create('/api/subscriptions', 'POST', [], [], [], [
        'HTTP_HOST' => 'my-custom-tunnel.example.com',
        'HTTP_REFERER' => 'https://my-custom-tunnel.example.com/dashboard',
    ]);

    expect(EnsureFrontendRequestsAreStateful::fromFrontend($customHostRequest))->toBeTrue();
});

test('logged in user over ngrok domain can create and list subscriptions via api', function () {
    $user = User::factory()->create();

    // Simulate logging in on the ngrok host via web guard
    $this->actingAs($user, 'web');

    $response = $this->withHeaders([
        'Host' => 'excusably-serpent-morally.ngrok-free.dev',
        'Origin' => 'https://excusably-serpent-morally.ngrok-free.dev',
        'Referer' => 'https://excusably-serpent-morally.ngrok-free.dev/explore',
        'X-Forwarded-Proto' => 'https',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->postJson('/api/subscriptions', [
        'name' => 'Netflix (Premium)',
        'price' => 22.99,
        'currency' => 'MYR',
        'category' => 'Entertainment',
        'billing_cycle' => 'monthly',
        'payment_method' => 'Visa •••• 4242',
    ]);

    $response->assertCreated()
        ->assertJsonPath('name', 'Netflix (Premium)')
        ->assertJsonPath('user_id', $user->id);

    $listResponse = $this->withHeaders([
        'Host' => 'excusably-serpent-morally.ngrok-free.dev',
        'Referer' => 'https://excusably-serpent-morally.ngrok-free.dev/dashboard',
        'X-Forwarded-Proto' => 'https',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->getJson('/api/subscriptions');

    $listResponse->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Netflix (Premium)');
});

test('real session login over ngrok domain authenticates api subscription creation without actingAs', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password123'),
    ]);

    $headers = [
        'Host' => 'excusably-serpent-morally.ngrok-free.dev',
        'Origin' => 'https://excusably-serpent-morally.ngrok-free.dev',
        'Referer' => 'https://excusably-serpent-morally.ngrok-free.dev/login',
        'X-Forwarded-Proto' => 'https',
    ];

    $loginPage = $this->withHeaders($headers)->get('/login');
    $loginPage->assertOk();

    $this->withHeaders($headers)->post('/login', [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect('/dashboard');

    $createResponse = $this->withHeaders([
        'Host' => 'excusably-serpent-morally.ngrok-free.dev',
        'Origin' => 'https://excusably-serpent-morally.ngrok-free.dev',
        'Referer' => 'https://excusably-serpent-morally.ngrok-free.dev/explore',
        'X-Forwarded-Proto' => 'https',
        'X-Requested-With' => 'XMLHttpRequest',
    ])->postJson('/api/subscriptions', [
        'name' => 'Spotify Premium (Individual)',
        'price' => 5.99,
        'currency' => 'MYR',
        'category' => 'Music',
        'billing_cycle' => 'monthly',
    ]);

    $createResponse->assertCreated()
        ->assertJsonPath('name', 'Spotify Premium (Individual)')
        ->assertJsonPath('user_id', $user->id);
});
