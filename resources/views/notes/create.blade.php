<div>
    <h1>Nova nota</h1>

    <a href="{{ route('notes.index') }}">Voltar para minhas notas</a>

    <form action="{{ route('notes.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Título</label>

            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title') }}"
                maxlength="255"
                required
            >

            @error('title')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="content">Conteúdo</label>

            <textarea
                id="content"
                name="content"
                required
            >{{ old('content') }}</textarea>

            @error('content')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Salvar nota</button>
    </form>
</div>
