<?php

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('guests cannot access notes', function () {
    $response = $this->get(route('notes.index'));

    $response->assertRedirectToRoute('login');
});

test('authenticated users can access notes', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index'));

    $response->assertSuccessful();
});

test('users can only see their own notes', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownNote = Note::factory()->for($user)->create([
        'title' => 'Minha nota visível',
    ]);

    $otherNote = Note::factory()->for($otherUser)->create([
        'title' => 'Nota privada de outro usuário',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index'));

    $response
        ->assertSuccessful()
        ->assertSee($ownNote->title)
        ->assertDontSee($otherNote->title);
});

test('authenticated users can create notes', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('notes.store'), [
            'title' => 'Aprendendo Laravel',
            'content' => 'Estou aprendendo a testar a criação de notas.',
        ]);

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota criada com sucesso');

    $note = $user->notes()->sole();

    $this->assertModelExists($note);

    expect($note->title)->toBe('Aprendendo Laravel')
        ->and($note->content)->toBe('Estou aprendendo a testar a criação de notas.')
        ->and($note->user_id)->toBe($user->id);
});

test('title and content are required to create a note', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('notes.store'), []);

    $response->assertInvalid(['title', 'content']);

    expect($user->notes()->count())->toBe(0);
});
