<div>
    <h2>Cadastro</h2>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <div>
            <label for="name">Nome</label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
            >

            @error('name')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email">E-mail</label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
            >

            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password">Senha</label>

            <input
                id="password"
                type="password"
                name="password"
            >

            @error('password')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation">Confirmar senha</label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
            >
        </div>

        <button type="submit">Cadastrar</button>
    </form>

    <a href="{{ route('login') }}">Login</a>
</div>