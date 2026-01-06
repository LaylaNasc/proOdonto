<?php

namespace App\Repositories;

use App\Models\User;
use App\Repositories\Contratos\UserRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class UserRepository implements UserRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return User::with('roles')->orderBy('name')->paginate($perPage);
        // return User::with('roles')
        // ->whereDoesntHave('roles', fn ($q) => $q->where('nome', 'admin'))
        // ->orderBy('name')
        // ->paginate($perPage);
    }

    public function find(int $id): ?User
    {
        return User::with('roles')->find($id);
    }

    public function create(array $data): User
    {
        return DB::transaction(function () use ($data) {
            /** @var \App\Models\User $user */
            $user = User::create($data);

            if (! empty($data['roles'])) {
                $user->roles()->sync($data['roles']);
            }

            return $user;
        });
    }

    public function update(User $user, array $data): User
    {
        return DB::transaction(function () use ($user, $data) {
            $user->update($data);

            if (array_key_exists('roles', $data)) {
                $user->roles()->sync($data['roles'] ?? []);
            }

            return $user;
        });
    }

    public function setAtivo(User $user, bool $ativo): User
    {
        $user->ativo = $ativo;
        $user->save();

        return $user;
    }
}
