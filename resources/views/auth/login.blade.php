@extends('layouts.app')

@section('title', 'Entrar | Second Brain')

@section('content')
    <div class="mx-auto max-w-md">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-8">
                <p class="mb-2 text-sm font-semibold text-indigo-600">Bem-vindo de volta</p>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Entre na sua conta</h1>
                <p class="mt-2 text-sm leading-6 text-slate-500">Acesse suas notas e continue organizando suas ideias.</p>
            </div>

            <form action="{{ route('login.store') }}" method="POST" class="flex flex-col gap-5">
                @csrf

                <div>
                    <label for="email" class="mb-2 block text-sm font-medium text-slate-700">E-mail</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                        placeholder="voce@exemplo.com"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="mb-2 block text-sm font-medium text-slate-700">Senha</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        autocomplete="current-password"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-indigo-500 focus:ring-3 focus:ring-indigo-100"
                        placeholder="Digite sua senha"
                    >

                    @error('password')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="cursor-pointer rounded-lg bg-indigo-600 px-4 py-2.5 font-semibold text-white transition hover:bg-indigo-700 focus:outline-none focus:ring-3 focus:ring-indigo-200">
                    Entrar
                </button>
            </form>

            <p class="mt-6 text-center text-sm text-slate-500">
                Ainda não tem uma conta?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">Cadastre-se</a>
            </p>
        </div>
    </div>
@endsection
