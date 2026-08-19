<h1>Editar Livro</h1>

<form action="/livros/{{ $livro->id }}" method="POST">
    @csrf
    @method('PUT')

    <label for="titulo">Título:</label>
    <input
        type="text"
        name="titulo"
        id="titulo"
        value="{{ old('titulo', $livro->titulo) }}">

    <br><br>

    <label for="autor">Autor:</label>
    <input
        type="text"
        name="autor"
        id="autor"
        value="{{ old('autor', $livro->autor) }}">

    <br><br>

    <button type="submit">Salvar alterações</button>
</form>