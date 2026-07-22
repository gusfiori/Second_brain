@extends('layouts.app')

@section('title', 'Nova nota | Second Brain')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('notes.index') }}" class="mb-6 inline-flex text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            ← Voltar para minhas notas
        </a>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-indigo-600">Capture uma ideia</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Nova nota</h1>
                <p class="mt-2 text-sm text-slate-500">Escreva agora e organize depois.</p>
            </div>

            <form action="{{ route('notes.store') }}" method="POST" class="flex flex-col gap-6">
                @csrf

                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Título</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        maxlength="255"
                        required
                        autofocus
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                        placeholder="Qual é a ideia principal?"
                    >

                    @error('title')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="mb-2 block text-sm font-medium text-slate-700">Conteúdo</label>
                    <textarea
                        id="content"
                        name="content"
                        rows="12"
                        required
                        class="w-full resize-y rounded-lg border border-slate-300 bg-white px-3.5 py-3 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                        placeholder="Desenvolva sua ideia aqui..."
                    >{{ old('content') }}</textarea>

                    @error('content')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-slate-700">Tópicos</p>
                            <p class="mt-1 text-sm text-slate-500">Selecione os assuntos relacionados a esta nota.</p>
                        </div>

                        <a href="{{ route('topics.index') }}" class="shrink-0 text-sm font-semibold text-indigo-600 transition hover:text-indigo-700">
                            Gerenciar tópicos
                        </a>
                    </div>

                    @if ($topics->isEmpty())
                        <div class="mt-3 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 text-sm text-slate-600">
                            Você ainda não possui tópicos.
                            <a href="{{ route('topics.create') }}" class="font-semibold text-indigo-600 transition hover:text-indigo-700">
                                Criar primeiro tópico
                            </a>
                        </div>
                    @else
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            @foreach ($topics as $topic)
                                <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 transition hover:border-indigo-300 hover:bg-indigo-50 has-checked:border-indigo-400 has-checked:bg-indigo-50">
                                    <input
                                        type="checkbox"
                                        name="topic_ids[]"
                                        value="{{ $topic->id }}"
                                        @checked(in_array($topic->id, (array) old('topic_ids', [])))
                                        class="size-4 cursor-pointer accent-indigo-600"
                                    >
                                    <span class="min-w-0 break-words text-sm font-medium text-slate-700"># {{ $topic->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endif

                    @error('topic_ids')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror

                    @error('topic_ids.*')
                        <p class="mt-2 text-sm text-red-600">Um dos tópicos selecionados é inválido.</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                        Salvar nota
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
