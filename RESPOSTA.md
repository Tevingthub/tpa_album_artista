<h1>Novo Artista</h1>

<a href="{{ route('home') }}">Início</a>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erro)
            <li>{{ $erro }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('artistas.store') }}" method="POST">
    @csrf

    <label for="nome">Nome do artista</label>
    <input
        id="nome"
        type="text"
        name="nome"
        value="{{ old('nome') }}"
        required
    >

    <br><br>

    <button type="submit">Cadastrar Artista</button>
</form>
