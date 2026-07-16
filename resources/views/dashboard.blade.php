<h1>Dashboard</h1>

<p>Você está autenticado.</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf

    <button type="submit">Sair</button>

</form>

<a href="{{ route('notes.create') }}">Criar notas</a>

<a href="{{ route('notes.index') }}">Mostrar notas</a>
