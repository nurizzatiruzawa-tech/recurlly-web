<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk();
});

test('profile name can be updated while email remains unchanged', function () {
    $user = User::factory()->create([
        'name' => 'Original Name',
        'email' => 'original@example.com',
    ]);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Updated Name',
            'email' => 'hacked@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Updated Name', $user->name);
    // Email must NOT change because user is already logged in
    $this->assertSame('original@example.com', $user->email);
});

test('user can upload and remove profile photo', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $file = UploadedFile::fake()->image('avatar.jpg', 100, 100);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'User With Photo',
            'avatar' => $file,
        ]);

    $response->assertSessionHasNoErrors()->assertRedirect('/profile');

    $user->refresh();
    $this->assertNotNull($user->avatar);
    Storage::disk('public')->assertExists($user->avatar);

    // Now remove avatar
    $removeResponse = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'User Without Photo',
            'remove_avatar' => '1',
        ]);

    $removeResponse->assertSessionHasNoErrors()->assertRedirect('/profile');

    $user->refresh();
    $this->assertNull($user->avatar);
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/login');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});

