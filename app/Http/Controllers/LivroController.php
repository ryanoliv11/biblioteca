<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LivroService;

class LivroController extends Controller
{
    public function __construct(
        private LivroService $service
    ) {}

    //Listar
    public function index()
    {
        $livros = $this->service->listar();
        return view('livros.index', compact('livros'));
    }

    //Mostrar formulário
    public function create()
    {
        return view('livros.create');
    }

    //Salvar
    public function store(Request $request)
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
        ]);

        $dados['disponivel'] = true;

        $this->service->criar($dados);

        return redirect('/livros')
            ->with('success', 'Livro cadastrado com sucesso!');
    }

    //Mostrar o formulário de editar
    public function edit($id)
    {
        $livro = $this->service->buscarPorId($id);

        return view('livros.edit', compact('livro'));
    }

    public function update(Request $request, $id)
    {
        $dados = $request->validate([
            'titulo' => 'required|string|max:255',
            'autor' => 'required|string|max:255',
        ]);

        $this->service->update($id, $dados);

        return redirect('/livros')
            ->with('success', 'Livro atualizado com sucesso!');
    }
}
