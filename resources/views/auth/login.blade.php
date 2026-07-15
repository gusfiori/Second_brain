@if ($errors->any())
    <div>
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form action="{{ route('login.store') }}" method="POST">
    @csrf

    <input
        type="email"
        name="email"
        placeholder="email"
        value="{{ old('email') }}"
    >

    <input
        type="password"
        name="password"
        placeholder="password"
    >

    <button type="submit">Entrar</button>
</form>

<a href="{{ route('register') }}">Registro</a>
