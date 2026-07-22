@extends('layouts.app')

@section('title', 'Novo tópico | Second Brain')

@section('content')
    <div class="mx-auto max-w-2xl">
        <a href="{{ route('topics.index') }}" class="mb-6 inline-flex text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            ← Voltar para meus tópicos
        </a>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-indigo-600">Organize seu conhecimento</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Novo tópico</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Crie um assunto para agrupar notas relacionadas e encontrar conexões entre suas ideias.
                </p>
            </div>

            <form action="{{ route('topics.store') }}" method="POST" class="flex flex-col gap-6">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-700">Nome do tópico</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        maxlength="255"
                        required
                        autofocus
                        aria-describedby="name-help name-error"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                        placeholder="Ex.: Laravel, Finanças ou Inglês"
                    >

                    <p id="name-help" class="mt-2 text-sm text-slate-500">
                        Escolha um nome curto que represente um assunto do seu Second Brain.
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
                        Criar tópico
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
