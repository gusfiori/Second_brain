<form action="/login" method="POST">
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
