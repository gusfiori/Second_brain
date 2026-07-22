<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'Second Brain')</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <header class="border-b border-slate-200 bg-white">
            <nav class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="text-lg font-bold tracking-tight text-indigo-600">
                    Second Brain
                </a>

                <div class="flex items-center gap-4 text-sm font-medium">
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-slate-600 transition hover:text-indigo-600">
                            Dashboard
                        </a>

                        <a href="{{ route('notes.index') }}" class="text-slate-600 transition hover:text-indigo-600">
                            Notas
                        </a>

                        <a href="{{ route('topics.index') }}" class="text-slate-600 transition hover:text-indigo-600">
                            Tópicos
                        </a>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf

                            <button type="submit" class="cursor-pointer text-slate-600 transition hover:text-red-600">
                                Sair
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-slate-600 transition hover:text-indigo-600">
                            Entrar
                        </a>

                        <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-white transition hover:bg-indigo-700">
                            Criar conta
                        </a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
            @yield('content')
        </main>
    </body>
</html>
