<div>
    <h1>Editar nota</h1>

    <a href="{{ route('notes.show', $note) }}">Voltar para a nota</a>

    <form action="{{ route('notes.update', $note) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Título</label>

            <input
                id="title"
                type="text"
                name="title"
                value="{{ old('title', $note->title) }}"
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
            >{{ old('content', $note->content) }}</textarea>

            @error('content')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Atualizar nota</button>
    </form>
</div>
