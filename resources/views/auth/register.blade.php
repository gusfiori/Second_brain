<div>
    <h2>Register</h2>

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <input type="text"
            value="{{ old('name') }}"
            placeholder="name"
            name="name"
            >

        <input type="email"
            value="{{ old('email') }}"
            placeholder="seuemail@gmail.com"
            name="email"
            >

        <input type="password"
            placeholder="password"
            name="password"
            >

        <input type="password"
            placeholder="confirm password"
            name="password_confirmation"
            >

        <button type="submit">
            Cadastrar
        </button>

    </form>

    <a href="{{ route('login') }}">Login</a>

</div>
