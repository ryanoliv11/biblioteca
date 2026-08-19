<?php

namespace App\Services;

use App\Repositories\LivroRepository;

class LivroService
{
    public function __construct(
        private LivroRepository $repository
    ) {}

    public function listar()
    {
        return $this->repository->listar();
    }

    public function criar(array $dados)
    {
        return $this->repository->criar($dados);
    }

    public function buscarPorId(int $id)
    {
        return $this->repository->buscarPorId($id);
    }
}
