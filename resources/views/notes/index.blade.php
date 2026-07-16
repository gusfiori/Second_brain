<div>
    <h1>Minhas notas</h1>
    <a href="{{ route('notes.create') }}">Nova nota</a>

    @session('success')
        <p>{{ $value }}</p>
    @endsession

    <a href="{{ route('dashboard') }}">Voltar ao dashboard</a>

    @forelse ($notes as $note)
        <article>
            <h2>
                <a href="{{ route('notes.show', $note) }}">
                    {{ $note->title }}
                </a>
            </h2>

            <p>{{ $note->content }}</p>

            <small>
                Criada em {{ $note->created_at->format('d/m/Y H:i') }}
            </small>
        </article>
    @empty
        <p>Você ainda não possui notas.</p>
    @endforelse

    {{ $notes->links() }}
</div>
