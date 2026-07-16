<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(LazilyRefreshDatabase::class);

test('guests cannot access the dashboard', function () {
    $response = $this->get(route('dashboard'));

    $response->assertRedirectToRoute('login');
});

test('authenticated users can access the dashboard', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('dashboard'));

    $response->assertSuccessful();
});

test('authenticated users cannot access the login page', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('login'));

    $response->assertRedirectToRoute('dashboard');
});

test('authenticated users can logout', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('logout'));

    $response->assertRedirectToRoute('login');

    $this->assertGuest();
});

test('guests can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Gustavo Fiori',
        'email' => 'gustavo@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirectToRoute('login');

    $user = User::query()
        ->where('email', 'gustavo@example.com')
        ->first();

    expect($user)
        ->toBeInstanceOf(User::class)
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration requires valid data', function () {
    $response = $this->post(route('register.store'), [
        'name' => '',
        'email' => 'invalid-email',
        'password' => 'short',
        'password_confirmation' => 'different-password',
    ]);

    $response->assertSessionHasErrors(['name', 'email', 'password']);

    expect(User::query()->count())->toBe(0);
});

test('registration requires a unique email', function () {
    $existingUser = User::factory()->create();

    $response = $this->post(route('register.store'), [
        'name' => 'Another User',
        'email' => $existingUser->email,
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertSessionHasErrors('email');

    expect(User::query()->count())->toBe(1);
});

test('users can login with valid credentials', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirectToRoute('dashboard');

    $this->assertAuthenticatedAs($user);
});

test('users cannot login with invalid credentials', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response
        ->assertSessionHasErrors('email')
        ->assertSessionHasInput('email', $user->email);

    $this->assertGuest();
});
