@extends('layouts.app')

@section('title', 'Editar tópico | Second Brain')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('topics.index') }}" class="mb-6 inline-flex text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            ← Voltar para meus tópicos
        </a>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-indigo-600">Organize seu conhecimento</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Editar tópico</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Atualize o nome usado para organizar suas notas relacionadas.
                </p>
            </div>

            <form action="{{ route('topics.update', $topic) }}" method="POST" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nome do tópico</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name', $topic->name) }}"
                        maxlength="255"
                        required
                        autofocus
                        aria-describedby="name-help name-error"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                    >

                    <p id="name-help" class="mt-2 text-sm text-slate-500">
                        O nome precisa ser único entre os seus tópicos.
                    </p>

                    @error('name')
                        <p id="name-error" class="mt-2 text-sm font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('topics.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-slate-400 hover:text-slate-900 focus:outline-none focus:ring-3 focus:ring-slate-200">
                        Cancelar
                    </a>

                    <button type="submit" class="cursor-pointer rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                        Salvar alterações
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-6 sm:flex sm:items-center sm:justify-between sm:gap-6">
            <div>
                <h2 class="font-semibold text-red-900">Excluir tópico</h2>
                <p class="mt-1 text-sm leading-6 text-red-700">
                    O tópico e suas associações serão removidos permanentemente. Suas notas continuarão existindo.
                </p>
            </div>

            <form
                action="{{ route('topics.destroy', $topic) }}"
                method="POST"
                class="mt-4 shrink-0 sm:mt-0"
                data-confirm="Tem certeza de que deseja excluir o tópico {{ $topic->name }}?"
            >
                @csrf
                @method('DELETE')

                <button type="submit" class="w-full cursor-pointer rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-3 focus:ring-red-200 sm:w-auto">
                    Excluir tópico
                </button>
            </form>
        </div>
    </div>
@endsection
