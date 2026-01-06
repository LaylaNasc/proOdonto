<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;


class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user instanceof User) {
            return $user->isAdmin();
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'cpf'       => [
                'required',
                'string',
                'size:11',
            ],
            'cro_uf'    => ['nullable', 'string', 'max:20'],
            'email'     => [
                'nullable',
                'email',
                'max:255',
            ],
            'telefone'  => ['nullable', 'string', 'max:20'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],

            'roles'     => ['required', 'array', 'min:1'],
            'roles.*'   => ['integer', 'exists:roles,id'],

            'ativo'     => ['nullable', 'boolean'],
        ];
    }


    protected function prepareForValidation(): void
    {
        $id = (int) ($this->route('usuario') ?? $this->route('usuarios') ?? $this->route('id') ?? 0);
        $user = User::with('roles')->find($id);

        if ($user && $user->isAdmin()) {
            $this->merge([
                'ativo' => 1,
                'roles' => $user->roles->pluck('id')->toArray(),
            ]);
        }

        $this->merge([
        'cpf' => $this->cpf ? preg_replace('/\D/', '', $this->cpf) : null,
        'telefone' => $this->telefone ? preg_replace('/\D/', '', $this->telefone) : null,
    ]);
    }
}
