@extends('layouts.app')

@section('title', 'Notas arquivadas | Second Brain')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-semibold text-amber-600">Seu arquivo</p>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Notas arquivadas</h1>
            <p class="mt-2 text-slate-500">Notas guardadas fora da sua lista principal.</p>
        </div>

        <a href="{{ route('notes.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-indigo-300 hover:text-indigo-600 focus:outline-none focus:ring-3 focus:ring-indigo-100">
            Voltar para minhas notas
        </a>
    </div>

    <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse ($notes as $note)
            <article class="flex min-h-56 flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div>
                    <span class="mb-3 inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                        Arquivada
                    </span>

                    <h2 class="text-lg font-bold text-slate-900">{{ $note->title }}</h2>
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
                    <p class="text-xs text-slate-400">
                        Arquivada em {{ $note->archived_at->format('d/m/Y H:i') }}
                    </p>

                    <form action="{{ route('notes.restore', $note) }}" method="POST" class="mt-3">
                        @csrf
                        @method('PATCH')

                        <button type="submit" class="cursor-pointer rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                            Restaurar nota
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center md:col-span-2 lg:col-span-3">
                <h2 class="text-lg font-semibold text-slate-900">Nenhuma nota arquivada</h2>
                <p class="mt-2 text-sm text-slate-500">As notas que você arquivar aparecerão aqui.</p>
                <a href="{{ route('notes.index') }}" class="mt-5 inline-flex rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700">
                    Voltar para minhas notas
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $notes->links() }}
    </div>
@endsection
