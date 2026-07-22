<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTopicRequest;
use App\Http\Requests\UpdateTopicRequest;
use App\Models\Topic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TopicController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Topic::class);

        $topics = $request->user()
            ->topics()
            ->withCount('notes')
            ->orderBy('name')
            ->paginate(12);

        return view('topics.index', [
            'topics' => $topics,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        Gate::authorize('create', Topic::class);

        return view('topics.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTopicRequest $request): RedirectResponse
    {
        $request->user()
            ->topics()
            ->create($request->validated());

        return redirect()
            ->route('topics.index')
            ->with('success', 'Tópico criado com sucesso');
    }

    /**
     * Display the specified resource.
     */
    public function show(Topic $topic)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Topic $topic): View
    {
        Gate::authorize('update', $topic);

        return view('topics.edit', [
            'topic' => $topic,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTopicRequest $request, Topic $topic): RedirectResponse
    {
        $topic->update($request->validated());

        return redirect()
            ->route('topics.index')
            ->with('success', 'Tópico atualizado com sucesso');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Topic $topic): RedirectResponse
    {
        Gate::authorize('delete', $topic);

        $topic->delete();

        return redirect()
            ->route('topics.index')
            ->with('success', 'Tópico excluído com sucesso');
    }
}
