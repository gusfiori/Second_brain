<div>
    <a href="{{ route('notes.index') }}">Voltar para minhas notas</a>

    <article>
        <h1>{{ $note->title }}</h1>

        <p>{{ $note->content }}</p>

        <small>
            Criada em {{ $note->created_at->format('d/m/Y H:i') }}
        </small>
        
        <a href="{{ route('notes.edit', $note) }}">Editar nota</a>
        @session('success')
            <p>{{ $value }}</p>
        @endsession
        
        <form action="{{ route('notes.destroy', $note) }}" method="POST">
            @csrf
            @method('DELETE')
        
            <button type="submit">Excluir nota</button>
        </form>
    </article>
</div>
