@extends('layouts.app')

@section('title', 'Editar nota | Second Brain')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('notes.show', $note) }}" class="mb-6 inline-flex text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            ← Voltar para a nota
        </a>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-indigo-600">Refine suas ideias</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Editar nota</h1>
            </div>

            <form action="{{ route('notes.update', $note) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Título</label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title', $note->title) }}"
                        maxlength="255"
                        required
                        autofocus
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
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
                    >{{ old('content', $note->content) }}</textarea>

                    @error('content')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                        Atualizar nota
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
