@extends('layouts.app')

@section('title', 'Dashboard | Second Brain')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-sm font-semibold text-indigo-600">Seu espaço</p>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Dashboard</h1>
        <p class="mt-2 text-slate-500">Você está autenticado e pode acessar suas anotações.</p>
    </div>

    <div class="grid gap-5 sm:grid-cols-2">
        <a href="{{ route('notes.create') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
            <p class="text-sm font-semibold text-indigo-600">Capturar uma ideia</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Criar nova nota</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Registre algo que você não quer esquecer.</p>
        </a>

        <a href="{{ route('notes.index') }}" class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:border-indigo-200 hover:shadow-md">
            <p class="text-sm font-semibold text-indigo-600">Sua biblioteca</p>
            <h2 class="mt-2 text-xl font-bold text-slate-900">Ver minhas notas</h2>
            <p class="mt-2 text-sm leading-6 text-slate-500">Consulte, edite e organize o que você já guardou.</p>
        </a>
    </div>
@endsection
