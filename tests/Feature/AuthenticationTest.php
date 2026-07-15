<?php

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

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