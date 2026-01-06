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
        $userId = $this->route('user');

        return [
            'name'      => ['required', 'string', 'max:255'],
            'cpf'       => [
                'required',
                'string',
                'size:11',
                Rule::unique('users', 'cpf')->ignore($userId),
            ],
            'cro_uf'    => ['nullable', 'string', 'max:20'],
            'email'     => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($userId),
            ],
            'telefone'  => ['nullable', 'string', 'max:20'],
            'password'  => ['nullable', 'string', 'min:8', 'confirmed'],

            'roles'     => ['required', 'array', 'min:1'],
            'roles.*'   => ['integer', 'exists:roles,id'],

            'ativo'     => ['nullable', 'boolean'],
        ];
    }
}
