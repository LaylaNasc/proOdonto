<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {

        /** @var User|null $user */
        $user = Auth::user();

        if ($user instanceof User) {
            return $user->isAdmin();
        }

        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'      => ['required', 'string', 'max:255'],
            'cpf'       => ['required', 'string', 'size:11', 'unique:users,cpf'],
            'cro_uf'    => ['nullable', 'string', 'max:20'],
            'email'     => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'telefone'  => ['nullable', 'string', 'max:20'],
            'password'  => ['required', 'string', 'min:8', 'confirmed'],

            'roles'     => ['required', 'array', 'min:1'],
            'roles.*'   => ['integer', 'exists:roles,id'],

            'ativo'     => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'cpf' => $this->cpf ? preg_replace('/\D/', '', $this->cpf) : null,
            'telefone' => $this->telefone ? preg_replace('/\D/', '', $this->telefone) : null,
        ]);
    }

}
