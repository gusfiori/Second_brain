<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreNoteRequest;
use App\Http\Requests\UpdateNoteRequest;
use App\Models\Note;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class NoteController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();

        $notesQuery = $request->user()
            ->notes()
            ->with('topics')
            ->active();

        if ($search !== '') {
            $notesQuery->where(function (Builder $query) use ($search): void {
                $query
                    ->whereLike('title', "%{$search}%")
                    ->orWhereLike('content', "%{$search}%");
            });
        }

        $notes = $notesQuery
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('notes.index', [
            'notes' => $notes,
        ]);
    }

    public function archived(Request $request): View
    {
        $notes = $request->user()
            ->notes()
            ->with('topics')
            ->archived()
            ->latest('archived_at')
            ->paginate(10);

        return view('notes.archived', [
            'notes' => $notes,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Note::class);

        $topics = $request->user()
            ->topics()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('notes.create', [
            'topics' => $topics,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreNoteRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $note = $request->user()
            ->notes()
            ->create([
                'title' => $validated['title'],
                'content' => $validated['content'],
            ]);

        $note->topics()->sync($validated['topic_ids'] ?? []);

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota criada com sucesso');
    }

    /**
     * Display the specified resource.
     */
    public function show(Note $note): View
    {
        Gate::authorize('view', $note);

        $note->load('topics');

        return view('notes.show', [
            'note' => $note,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Note $note): View
    {
        Gate::authorize('update', $note);

        $note->load('topics');

        $topics = $request->user()
            ->topics()
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('notes.edit', [
            'note' => $note,
            'topics' => $topics,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(
        UpdateNoteRequest $request,
        Note $note
    ): RedirectResponse {
        $validated = $request->validated();

        $note->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
        ]);

        $note->topics()->sync($validated['topic_ids'] ?? []);

        return redirect()
            ->route('notes.show', $note)
            ->with('success', 'Nota atualizada com sucesso');

    }

    /**
     * Toggle the pinned state of the specified note.
     */
    public function togglePin(Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);

        $note->is_pinned = ! $note->is_pinned;
        $note->save();

        return redirect()
            ->route('notes.index')
            ->with(
                'success',
                $note->is_pinned
                    ? 'Nota fixada com sucesso'
                    : 'Nota desafixada com sucesso'
            );
    }

    public function archive(Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);

        $note->archived_at = now();
        $note->save();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota arquivada com sucesso');
    }

    public function restore(Note $note): RedirectResponse
    {
        Gate::authorize('update', $note);

        $note->archived_at = null;
        $note->save();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota restaurada com sucesso');
    }

    public function destroy(Note $note): RedirectResponse
    {
        Gate::authorize('delete', $note);

        $note->delete();

        return redirect()
            ->route('notes.index')
            ->with('success', 'Nota excluída com sucesso');
    }
}
