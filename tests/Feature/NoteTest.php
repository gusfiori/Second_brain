<?php

use App\Models\Note;
use App\Models\Topic;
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

test('users can view their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.show', $note));

    $response
        ->assertSuccessful()
        ->assertViewIs('notes.show')
        ->assertViewHas('note', $note)
        ->assertSee($note->title)
        ->assertSee($note->content);
});

test('topics associated with notes are displayed on note pages', function () {
    $user = User::factory()->create();
    $activeNote = Note::factory()->for($user)->create();
    $archivedNote = Note::factory()->archived()->for($user)->create();
    $activeTopic = Topic::factory()->for($user)->create();
    $archivedTopic = Topic::factory()->for($user)->create();

    $activeNote->topics()->attach($activeTopic);
    $archivedNote->topics()->attach($archivedTopic);

    $this
        ->actingAs($user)
        ->get(route('notes.index'))
        ->assertSuccessful()
        ->assertSee($activeTopic->name);

    $this
        ->actingAs($user)
        ->get(route('notes.show', $activeNote))
        ->assertSuccessful()
        ->assertSee($activeTopic->name);

    $this
        ->actingAs($user)
        ->get(route('notes.archived'))
        ->assertSuccessful()
        ->assertSee($archivedTopic->name);
});

test('users cannot view notes that belong to another user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.show', $note));

    $response->assertForbidden();
});

test('users can access the edit form for their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.edit', $note));

    $response
        ->assertSuccessful()
        ->assertViewIs('notes.edit')
        ->assertViewHas('note', $note)
        ->assertSee($note->title)
        ->assertSee($note->content);
});

test('users cannot access the edit form for another users note', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.edit', $note));

    $response->assertForbidden();
});

test('users can update their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->put(route('notes.update', $note), [
            'title' => 'Título atualizado',
            'content' => 'Conteúdo atualizado.',
        ]);

    $response
        ->assertRedirectToRoute('notes.show', $note)
        ->assertSessionHas('success', 'Nota atualizada com sucesso');

    $note->refresh();

    expect($note->title)->toBe('Título atualizado')
        ->and($note->content)->toBe('Conteúdo atualizado.')
        ->and($note->user_id)->toBe($user->id);
});

test('users can update the topics associated with their notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();
    $oldTopic = Topic::factory()->for($user)->create();
    $keptTopic = Topic::factory()->for($user)->create();
    $newTopic = Topic::factory()->for($user)->create();

    $note->topics()->attach([$oldTopic->id, $keptTopic->id]);

    $response = $this
        ->actingAs($user)
        ->put(route('notes.update', $note), [
            'title' => $note->title,
            'content' => $note->content,
            'topic_ids' => [$keptTopic->id, $newTopic->id],
        ]);

    $response->assertRedirectToRoute('notes.show', $note);

    $associatedTopicIds = $note->topics()
        ->get()
        ->modelKeys();

    expect($associatedTopicIds)
        ->toContain($keptTopic->id, $newTopic->id)
        ->not->toContain($oldTopic->id);
});

test('users cannot associate another users topic when updating a note', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($user)->create();
    $ownTopic = Topic::factory()->for($user)->create();
    $otherUsersTopic = Topic::factory()->for($otherUser)->create();

    $note->topics()->attach($ownTopic);

    $response = $this
        ->actingAs($user)
        ->put(route('notes.update', $note), [
            'title' => $note->title,
            'content' => $note->content,
            'topic_ids' => [$otherUsersTopic->id],
        ]);

    $response->assertInvalid(['topic_ids.0']);

    expect($note->topics()->sole()->is($ownTopic))->toBeTrue();
});

test('users cannot update notes that belong to another user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create([
        'title' => 'Título original',
        'content' => 'Conteúdo original.',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('notes.update', $note), [
            'title' => 'Alteração indevida',
            'content' => 'Este conteúdo não pode ser salvo.',
        ]);

    $response->assertForbidden();

    $note->refresh();

    expect($note->title)->toBe('Título original')
        ->and($note->content)->toBe('Conteúdo original.');
});

test('title and content are required to update a note', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create([
        'title' => 'Título original',
        'content' => 'Conteúdo original.',
    ]);

    $response = $this
        ->actingAs($user)
        ->put(route('notes.update', $note), []);

    $response->assertInvalid(['title', 'content']);

    $note->refresh();

    expect($note->title)->toBe('Título original')
        ->and($note->content)->toBe('Conteúdo original.');
});

test('users can delete their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('notes.destroy', $note));

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota excluída com sucesso');

    $this->assertModelMissing($note);
});

test('users cannot delete notes that belong to another user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->delete(route('notes.destroy', $note));

    $response->assertForbidden();

    $this->assertModelExists($note);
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

test('users can create notes with their own topics', function () {
    $user = User::factory()->create();
    $firstTopic = Topic::factory()->for($user)->create();
    $secondTopic = Topic::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->post(route('notes.store'), [
            'title' => 'Relacionamentos do Laravel',
            'content' => 'Estudando relacionamentos muitos-para-muitos.',
            'topic_ids' => [$firstTopic->id, $secondTopic->id],
        ]);

    $response->assertRedirectToRoute('notes.index');

    $note = $user->notes()->sole();

    expect($note->topics)
        ->toHaveCount(2)
        ->and($note->topics->contains($firstTopic))->toBeTrue()
        ->and($note->topics->contains($secondTopic))->toBeTrue();
});

test('users cannot create notes with another users topic', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $otherUsersTopic = Topic::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->post(route('notes.store'), [
            'title' => 'Tentativa inválida',
            'content' => 'Este tópico não pertence ao usuário.',
            'topic_ids' => [$otherUsersTopic->id],
        ]);

    $response->assertInvalid(['topic_ids.0']);

    expect($user->notes()->count())->toBe(0);
});

test('title and content are required to create a note', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->post(route('notes.store'), []);

    $response->assertInvalid(['title', 'content']);

    expect($user->notes()->count())->toBe(0);
});

test('users can search their notes by title or content', function () {
    $user = User::factory()->create();

    $titleMatch = Note::factory()->for($user)->create([
        'title' => 'Aprendendo Laravel',
        'content' => 'Estudo sobre frameworks.',
    ]);

    $contentMatch = Note::factory()->for($user)->create([
        'title' => 'Consultas com Eloquent',
        'content' => 'Este conteúdo também menciona Laravel.',
    ]);

    $unmatchedNote = Note::factory()->for($user)->create([
        'title' => 'Estudando CSS',
        'content' => 'Anotações sobre estilos.',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index', ['search' => 'laravel']));

    $response
        ->assertSuccessful()
        ->assertViewHas('notes', fn ($notes): bool => $notes->total() === 2)
        ->assertSee('resultados encontrados')
        ->assertSee($titleMatch->title)
        ->assertSee($contentMatch->title)
        ->assertDontSee($unmatchedNote->title);
});

test('users see a specific empty state when search has no results', function () {
    $user = User::factory()->create();

    Note::factory()->for($user)->create([
        'title' => 'Estudando Laravel',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index', ['search' => 'react']));

    $response
        ->assertSuccessful()
        ->assertViewHas('notes', fn ($notes): bool => $notes->total() === 0)
        ->assertSee('resultados encontrados')
        ->assertSee('Nenhuma nota encontrada')
        ->assertSee('Não encontramos resultados para “react”.')
        ->assertDontSee('Crie sua primeira nota para começar seu Second Brain.');
});

test('users without notes see the first note empty state', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index'));

    $response
        ->assertSuccessful()
        ->assertSee('Nenhuma nota por aqui')
        ->assertSee('Crie sua primeira nota para começar seu Second Brain.')
        ->assertDontSee('Nenhuma nota encontrada');
});

test('note search remains scoped to the authenticated user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownNote = Note::factory()->for($user)->create([
        'title' => 'Minha nota sobre Laravel',
    ]);

    $otherUsersNote = Note::factory()->for($otherUser)->create([
        'title' => 'Nota de outro usuário',
        'content' => 'Conteúdo privado sobre Laravel.',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index', ['search' => 'laravel']));

    $response
        ->assertSuccessful()
        ->assertSee($ownNote->title)
        ->assertDontSee($otherUsersNote->title);
});

test('note search is preserved in pagination links', function () {
    $user = User::factory()->create();

    Note::factory()
        ->count(11)
        ->for($user)
        ->create([
            'title' => 'Nota sobre Laravel',
        ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index', ['search' => 'laravel']));

    $response
        ->assertSuccessful()
        ->assertSee('search=laravel&amp;page=2', false);
});

test('guests cannot toggle a notes pinned state', function () {
    $note = Note::factory()->create();

    $response = $this->patch(route('notes.toggle-pin', $note));

    $response->assertRedirectToRoute('login');

    expect($note->fresh()->is_pinned)->toBeFalse();
});

test('users can pin their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.toggle-pin', $note));

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota fixada com sucesso');

    expect($note->fresh()->is_pinned)->toBeTrue();
});

test('users can unpin their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->pinned()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.toggle-pin', $note));

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota desafixada com sucesso');

    expect($note->fresh()->is_pinned)->toBeFalse();
});

test('users cannot toggle another users notes pinned state', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.toggle-pin', $note));

    $response->assertForbidden();

    expect($note->fresh()->is_pinned)->toBeFalse();
});

test('pinned notes are listed before unpinned notes', function () {
    $user = User::factory()->create();

    $unpinnedNote = Note::factory()->for($user)->create([
        'title' => 'Nota normal mais recente',
        'created_at' => now(),
    ]);

    $pinnedNote = Note::factory()->pinned()->for($user)->create([
        'title' => 'Nota fixada mais antiga',
        'created_at' => now()->subDay(),
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index'));

    $response
        ->assertSuccessful()
        ->assertSeeTextInOrder([
            $pinnedNote->title,
            $unpinnedNote->title,
        ]);
});

test('guests cannot access archived notes', function () {
    $response = $this->get(route('notes.archived'));

    $response->assertRedirectToRoute('login');
});

test('archived notes are not listed with active notes', function () {
    $user = User::factory()->create();

    $activeNote = Note::factory()->for($user)->create([
        'title' => 'Nota ativa visível',
    ]);

    $archivedNote = Note::factory()->archived()->for($user)->create([
        'title' => 'Nota arquivada escondida',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.index'));

    $response
        ->assertSuccessful()
        ->assertSee($activeNote->title)
        ->assertDontSee($archivedNote->title);
});

test('users can only see their own archived notes', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    $ownArchivedNote = Note::factory()->archived()->for($user)->create([
        'title' => 'Minha nota arquivada',
    ]);

    $ownActiveNote = Note::factory()->for($user)->create([
        'title' => 'Minha nota ainda ativa',
    ]);

    $otherUsersArchivedNote = Note::factory()->archived()->for($otherUser)->create([
        'title' => 'Nota arquivada de outro usuário',
    ]);

    $response = $this
        ->actingAs($user)
        ->get(route('notes.archived'));

    $response
        ->assertSuccessful()
        ->assertViewIs('notes.archived')
        ->assertViewHas('notes', fn ($notes): bool => $notes->total() === 1)
        ->assertSee($ownArchivedNote->title)
        ->assertDontSee($ownActiveNote->title)
        ->assertDontSee($otherUsersArchivedNote->title);
});

test('users can archive their own notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.archive', $note));

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota arquivada com sucesso');

    expect($note->fresh()->archived_at)->not->toBeNull();
});

test('users cannot archive notes that belong to another user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.archive', $note));

    $response->assertForbidden();

    expect($note->fresh()->archived_at)->toBeNull();
});

test('users can restore their own archived notes', function () {
    $user = User::factory()->create();
    $note = Note::factory()->archived()->for($user)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.restore', $note));

    $response
        ->assertRedirectToRoute('notes.index')
        ->assertSessionHas('success', 'Nota restaurada com sucesso');

    expect($note->fresh()->archived_at)->toBeNull();
});

test('users cannot restore archived notes that belong to another user', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $note = Note::factory()->archived()->for($otherUser)->create();

    $response = $this
        ->actingAs($user)
        ->patch(route('notes.restore', $note));

    $response->assertForbidden();

    expect($note->fresh()->archived_at)->not->toBeNull();
});
