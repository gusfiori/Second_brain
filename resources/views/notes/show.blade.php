@extends('layouts.app')

@section('title', $note->title.' | Second Brain')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('notes.index') }}" class="mb-6 inline-flex text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            ← Voltar para minhas notas
        </a>

        @session('success')
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ $value }}
            </div>
        @endsession

        <article class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-10">
            <header class="border-b border-slate-100 pb-6">
                <p class="mb-3 text-xs font-medium uppercase tracking-wider text-slate-400">
                    Criada em {{ $note->created_at->format('d/m/Y H:i') }}
                </p>
                <h1 class="text-3xl font-bold tracking-tight text-slate-900">{{ $note->title }}</h1>

                @if ($note->topics->isNotEmpty())
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($note->topics as $topic)
                            <span class="inline-flex rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-semibold text-indigo-700">
                                #{{ $topic->name }}
                            </span>
                        @endforeach
                    </div>
                @endif
            </header>

            <div class="min-h-48 whitespace-pre-line py-8 leading-7 text-slate-700">{{ $note->content }}</div>

            <footer class="flex flex-col gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('notes.edit', $note) }}" class="inline-flex justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:border-indigo-300 hover:text-indigo-600">
                    Editar nota
                </a>

                <form action="{{ route('notes.destroy', $note) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="w-full cursor-pointer rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100 sm:w-auto">
                        Excluir nota
                    </button>
                </form>
            </footer>
        </article>
    </div>
@endsection
