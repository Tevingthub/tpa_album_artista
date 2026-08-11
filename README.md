<h1>Artistas</h1>

<a href="{{ route('home') }}">Início</a>
<a href="{{ route('artistas.create') }}">Novo artista</a>

@if (session('sucesso'))
    <p>{{ session('sucesso') }}</p>
@endif

@forelse ($artistas as $artista)
    <div>
        <h3>
            <a href="{{ route('artistas.show', $artista) }}">
                {{ $artista->nome }}
            </a>
        </h3>
        <p>Álbuns: {{ $artista->albuns_count }}</p>
    </div>
@empty
    <p>Nenhum artista cadastrado.</p>
@endforelse
