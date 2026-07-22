<?php

use App\Models\Note;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('guests cannot access topics', function () {
    $response = $this->get(route('topics.index'));

    $response->assertRedirectToRoute('login');
});

test('users can only see their own topics', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $ownTopic = Topic::factory()->for($user)->create([
        'name' => 'Laravel',
    ]);
    $otherTopic = Topic::factory()->for($otherUser)->create([
        'name' => 'Tópico privado',
    ]);
    $note = Note::factory()->for($user)->create();

    $note->topics()->attach($ownTopic);

    $response = $this
        ->actingAs($user)
        ->get(route('topics.index'));

    $response
        ->assertSuccessful()
        ->assertViewIs('topics.index')
        ->assertViewHas(
            'topics',
            fn ($topics): bool => $topics->first()->notes_count === 1
        )
        ->assertSee($ownTopic->name)
        ->assertSee('nota relacionada')
        ->assertDontSee($otherTopic->name);
});

test('authenticated users can access the topic creation form', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('topics.create'));

    $response
        ->assertSuccessful()
        ->assertViewIs('topics.create')
        ->assertSee('Novo tópico');
});

test('authenticated users can create topics', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('topics.store'), [
            'name' => 'Laravel',
        ]);

    $response
        ->assertRedirectToRoute('topics.index')
        ->assertSessionHas('success', 'Tópico criado com sucesso');

    $topic = $user->topics()->sole();

    $this->assertModelExists($topic);

    expect($topic->name)->toBe('Laravel')
        ->and($topic->user_id)->toBe($user->id);
});

test('users can access the edit form for their own topics', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('topics.edit', $topic));

    $response
        ->assertSuccessful()
        ->assertViewIs('topics.edit')
        ->assertViewHas(
            'topic',
            fn (Topic $viewTopic): bool => $viewTopic->is($topic)
        )
        ->assertSee('Editar tópico')
        ->assertSee($topic->name);
});

test('users cannot access the edit form for another users topic', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $topic = Topic::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('topics.edit', $topic));

    $response->assertForbidden();
});

test('users can update their own topics', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create([
        'name' => 'Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('topics.update', $topic), [
            'name' => 'Laravel avançado',
        ]);

    $response
        ->assertRedirectToRoute('topics.index')
        ->assertSessionHas('success', 'Tópico atualizado com sucesso');

    expect($topic->refresh()->name)->toBe('Laravel avançado');
});

test('users cannot update another users topic', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $topic = Topic::factory()->for($otherUser)->create([
        'name' => 'Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('topics.update', $topic), [
            'name' => 'Nome alterado',
        ]);

    $response->assertForbidden();

    expect($topic->refresh()->name)->toBe('Laravel');
});

test('users can keep the same name when updating a topic', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create([
        'name' => 'Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('topics.update', $topic), [
            'name' => 'Laravel',
        ]);

    $response->assertRedirectToRoute('topics.index');
});

test('users cannot update a topic to another of their topic names', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create([
        'name' => 'Laravel',
    ]);

    Topic::factory()->for($user)->create([
        'name' => 'PHP',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('topics.update', $topic), [
            'name' => 'PHP',
        ]);

    $response->assertInvalid(['name']);

    expect($topic->refresh()->name)->toBe('Laravel');
});

test('users can delete their own topics without deleting related notes', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create();
    $note = Note::factory()->for($user)->create();

    $note->topics()->attach($topic);

    $response = $this
        ->actingAs($user)
        ->delete(route('topics.destroy', $topic));

    $response
        ->assertRedirectToRoute('topics.index')
        ->assertSessionHas('success', 'Tópico excluído com sucesso');

    $this->assertModelMissing($topic);
    $this->assertModelExists($note);

    $this->assertDatabaseMissing('note_topic', [
        'note_id' => $note->id,
        'topic_id' => $topic->id,
    ]);
});

test('users cannot delete another users topic', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $topic = Topic::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('topics.destroy', $topic));

    $response->assertForbidden();

    $this->assertModelExists($topic);
});

test('guests cannot delete topics', function () {
    $topic = Topic::factory()->create();

    $response = $this->delete(route('topics.destroy', $topic));

    $response->assertRedirectToRoute('login');

    $this->assertModelExists($topic);
});

test('a name is required to create a topic', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('topics.store'), []);

    $response->assertInvalid(['name']);

    expect($user->topics()->count())->toBe(0);
});

test('users cannot create topics with duplicate names', function () {
    $user = User::factory()->create();

    Topic::factory()->for($user)->create([
        'name' => 'Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->post(route('topics.store'), [
            'name' => 'Laravel',
        ]);

    $response->assertInvalid(['name']);

    expect($user->topics()->count())->toBe(1);
});

test('different users can create topics with the same name', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Topic::factory()->for($otherUser)->create([
        'name' => 'Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->post(route('topics.store'), [
            'name' => 'Laravel',
        ]);

    $response->assertRedirectToRoute('topics.index');

    expect($user->topics()->where('name', 'Laravel')->count())->toBe(1);
});

test('a topic belongs to a user', function () {
    $user = User::factory()->create();
    $topic = Topic::factory()->for($user)->create();

    expect($topic->user->is($user))->toBeTrue()
        ->and($user->topics->contains($topic))->toBeTrue();
});

test('notes and topics have a many to many relationship', function () {
    $user = User::factory()->create();
    $firstNote = Note::factory()->for($user)->create();
    $secondNote = Note::factory()->for($user)->create();
    $laravelTopic = Topic::factory()->for($user)->create();
    $databaseTopic = Topic::factory()->for($user)->create();

    $firstNote->topics()->attach([$laravelTopic->id, $databaseTopic->id]);
    $secondNote->topics()->attach($laravelTopic);

    expect($firstNote->topics)->toHaveCount(2)
        ->and($firstNote->topics->contains($laravelTopic))->toBeTrue()
        ->and($firstNote->topics->contains($databaseTopic))->toBeTrue()
        ->and($laravelTopic->notes)->toHaveCount(2)
        ->and($laravelTopic->notes->contains($firstNote))->toBeTrue()
        ->and($laravelTopic->notes->contains($secondNote))->toBeTrue();
});
