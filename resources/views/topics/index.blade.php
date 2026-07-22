@extends('layouts.app')

@section('title', 'Meus tópicos | Second Brain')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold text-indigo-600">Organize seu conhecimento</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Meus tópicos</h1>
            <p class="mt-2 max-w-2xl text-slate-500">
                Agrupe suas notas por assuntos para encontrar conexões entre tudo o que você aprende.
            </p>
        </div>

        <div class="flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('notes.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-3 focus:ring-slate-200">
                Ver notas
            </a>

            <a href="{{ route('topics.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                Novo tópico
            </a>
        </div>
    </div>

    @session('success')
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ $value }}
        </div>
    @endsession

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($topics as $topic)
            <article class="flex min-h-40 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                <div class="flex items-start gap-4">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg font-bold text-indigo-600">
                        #
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="break-words text-lg font-bold text-slate-900">
                                {{ $topic->name }}
                            </h2>

                            <a href="{{ route('topics.edit', $topic) }}" class="shrink-0 text-sm font-semibold text-slate-500 transition hover:text-indigo-600 focus:outline-none focus:ring-3 focus:ring-indigo-100" aria-label="Editar tópico {{ $topic->name }}">
                                Editar
                            </a>
                        </div>

                        <p class="mt-1 text-sm text-slate-500">
                            {{ $topic->notes_count }}
                            {{ $topic->notes_count === 1 ? 'nota relacionada' : 'notas relacionadas' }}
                        </p>
                    </div>
                </div>

                <p class="mt-auto pt-5 text-xs text-slate-400">
                    Criado em {{ $topic->created_at->format('d/m/Y') }}
                </p>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center sm:col-span-2 lg:col-span-3">
                <div class="mx-auto flex size-12 items-center justify-center rounded-xl bg-indigo-50 text-xl font-bold text-indigo-600">
                    #
                </div>
                <h2 class="mt-4 text-lg font-semibold text-slate-900">Nenhum tópico por aqui</h2>
                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Crie seu primeiro tópico para começar a organizar suas notas por assuntos.
                </p>
                <a href="{{ route('topics.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                    Criar primeiro tópico
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $topics->links() }}
    </div>
@endsection
