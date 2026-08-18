<h1>Cadastrar Livro</h1>

@if ($errors->any())
<div>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="/livros" method="POST">
    @csrf

    <label for="titulo">Título:</label>
    <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}">

    <br><br>

    <label for="autor">Autor:</label>
    <input type="text" name="autor" id="autor" value="{{old('autor') }}">

    <br><br>

    <button type="submit">Cadastrar</button>
</form>