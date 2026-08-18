@if (session('success'))
<div>
    {{ session('success') }}
</div>
@endif

<h1>Livros</h1>

@foreach ($livros as $livro)
<div>
    <strong>{{ $livro->titulo }}</strong>
    <span>{{ $livro->autor }}</span>

    @if ($livro->disponivel)
    <span>Disponível</span>
    @else
    <span>Emprestado</span>
    @endif
</div>
@endforeach