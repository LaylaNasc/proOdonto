<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\Contratos\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;


class UserService
{
    public function __construct(
        private readonly UserRepositoryInterface $users
    ) {}

    public function listarPaginado(int $perPage = 15): LengthAwarePaginator
    {
        return $this->users->paginate($perPage);
    }

    public function obterPorId(int $id): ?User
    {
        return $this->users->find($id);
    }

    public function criar(array $dados): User
    {
        $dados['password'] = Hash::make($dados['password']);
        $dados['ativo']    = $dados['ativo'] ?? true;

        return $this->users->create($dados);
    }

    public function atualizar(int $id, array $dados): User
    {
        $user = $this->users->find($id);
        if (! $user) abort(404, 'Usuário não encontrado.');

        if ($user->isAdmin()) {
            $dados['ativo'] = true;
            unset($dados['roles']);
        }

        if (empty($dados['password'])) {
            unset($dados['password']);
        } else {
            $dados['password'] = Hash::make($dados['password']);
        }
        unset($dados['password_confirmation']);

        return $this->users->update($user, $dados);
    }


    public function ativar(int $id): User
    {
        $user = $this->users->find($id) ?? abort(404);
        return $this->users->setAtivo($user, true);
    }

    public function inativar(int $id): User
    {
        $user = $this->users->find($id) ?? abort(404);
        return $this->users->setAtivo($user, false);
    }
}
