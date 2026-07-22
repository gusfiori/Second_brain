@extends('layouts.app')

@section('title', 'Minhas notas | Second Brain')

@section('content')
    <div class="mb-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="mb-2 text-sm font-semibold text-indigo-600">Sua biblioteca</p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">Minhas notas</h1>
                <p class="mt-2 text-slate-500">Todas as ideias que você guardou até agora.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <a href="{{ route('notes.archived') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-3 focus:ring-slate-200">
                    Notas arquivadas
                </a>

                <a href="{{ route('notes.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                    Nova nota
                </a>
            </div>
        </div>

        <form action="{{ route('notes.index') }}" method="GET" class="mt-6 flex max-w-2xl flex-col gap-3 sm:flex-row">
            <label for="search" class="sr-only">Buscar notas</label>

            <input
                id="search"
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Buscar por título ou conteúdo"
                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
            >

            <div class="flex gap-3">
                <button type="submit" class="cursor-pointer rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-700 focus:outline-none focus:ring-3 focus:ring-slate-200">
                    Buscar
                </button>

                @if (request()->filled('search'))
                    <a href="{{ route('notes.index') }}" class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-900">
                        Limpar
                    </a>
                @endif
            </div>
        </form>

        @if (request()->filled('search'))
            <p class="mt-3 text-sm text-slate-500">
                <span class="font-semibold text-slate-700">{{ $notes->total() }}</span>
                {{ $notes->total() === 1 ? 'resultado encontrado' : 'resultados encontrados' }}
                para “<span class="font-medium text-slate-700">{{ request('search') }}</span>”
            </p>
        @endif
    </div>

    @session('success')
        <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
            {{ $value }}
        </div>
    @endsession

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($notes as $note)
            <article class="flex min-h-56 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        @if ($note->is_pinned)
                            <span class="mb-2 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                                Nota fixada
                            </span>
                        @endif

                        <h2 class="text-lg font-bold text-slate-900">
                            <a href="{{ route('notes.show', $note) }}" class="transition hover:text-indigo-600">
                                {{ $note->title }}
                            </a>
                        </h2>
                    </div>

                    <form
                        action="{{ route('notes.toggle-pin', $note) }}"
                        method="POST"
                        class="shrink-0"
                    >
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="cursor-pointer rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-slate-600 transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-100"
                        >
                            {{ $note->is_pinned ? 'Desafixar' : 'Fixar' }}
                        </button>
                    </form>
                </div>

                <p class="mt-3 line-clamp-4 whitespace-pre-line text-sm leading-6 text-slate-600">{{ $note->content }}</p>

                @if ($note->topics->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($note->topics as $topic)
                            <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                #{{ $topic->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="mt-auto pt-5">
                    <p class="text-xs text-slate-400">Criada em {{ $note->created_at->format('d/m/Y H:i') }}</p>

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <a href="{{ route('notes.show', $note) }}" class="text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                            Abrir nota
                        </a>

                        <form action="{{ route('notes.archive', $note) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="cursor-pointer rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:border-amber-300 hover:bg-amber-100 focus:outline-none focus:ring-3 focus:ring-amber-100">
                                Arquivar
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2 lg:col-span-3">
                @if (request()->filled('search'))
                    <h2 class="text-lg font-semibold text-slate-900">Nenhuma nota encontrada</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Não encontramos resultados para “{{ request('search') }}”. Tente buscar por outro termo.
                    </p>
                    <a href="{{ route('notes.index') }}" class="mt-5 inline-flex rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-900">
                        Limpar pesquisa
                    </a>
                @else
                    <h2 class="text-lg font-semibold text-slate-900">Nenhuma nota por aqui</h2>
                    <p class="mt-2 text-sm text-slate-500">Crie sua primeira nota para começar seu Second Brain.</p>
                    <a href="{{ route('notes.create') }}" class="mt-5 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                        Criar primeira nota
                    </a>
                @endif
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $notes->links() }}
    </div>
@endsection
