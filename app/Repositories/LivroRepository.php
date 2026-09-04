<?php

namespace App\Repositories;

use App\Models\Livro;

class LivroRepository
{
    public function listar()
    {
        return Livro::all();
    }

    public function criar(array $dados)
    {
        return Livro::create($dados);
    }

    public function buscarPorId(int $id)
    {
        return Livro::find($id);
    }

    public function update(Livro $livro, array $dados)
    {
        $livro->update($dados);

        return $livro;
    }
}
