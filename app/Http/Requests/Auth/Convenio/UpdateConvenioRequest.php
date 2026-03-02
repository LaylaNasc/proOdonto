<?php

namespace App\Http\Requests\Auth\Convenio;

use Illuminate\Foundation\Http\FormRequest;

class UpdateConvenioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome'        => ['required', 'string', 'max:255'],
            'ans_registro'=> ['nullable', 'string', 'max:50'],
            'telefone'    => ['nullable', 'string', 'max:30'],
            'email'       => ['nullable', 'email', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nome' => is_string($this->nome) ? trim($this->nome) : $this->nome,
        ]);
    }
}
