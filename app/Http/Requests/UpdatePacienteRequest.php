<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePacienteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $convenios = $this->input('convenios', []);

        if (is_array($convenios)) {
            $convenios = array_values(array_filter($convenios, function ($convenio) {
                return !empty($convenio['convenio_id'])
                    || !empty($convenio['numero_carteira'])
                    || !empty($convenio['plano']);
            }));
        }

        $this->merge([
            'primeiro_acesso' => filter_var($this->primeiro_acesso, FILTER_VALIDATE_BOOL),
            'convenios' => $convenios,
        ]);
    }

    public function rules(): array
    {
        $pacienteId = (int) $this->route('paciente');

        return [
            'nome'            => ['required', 'string', 'max:255'],
            'cpf'             => [
                'nullable',
                'string',
                'max:14',
                Rule::unique('pacientes', 'cpf')
                    ->ignore($pacienteId)
                    ->whereNull('deleted_at'),
            ],
            'nascimento'      => ['nullable', 'date', 'before_or_equal:today'],
            'telefone'        => ['nullable', 'string', 'max:20'],
            'telefone2'       => ['nullable', 'string', 'max:20'],
            'email'           => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('pacientes', 'email')
                    ->ignore($pacienteId)
                    ->whereNull('deleted_at'),
            ],
            'primeiro_acesso' => ['nullable', 'boolean'],

            'dentista_ids'    => ['nullable', 'array'],
            'dentista_ids.*'  => ['integer', 'exists:users,id'],

            'convenios'                   => ['nullable', 'array'],
            'convenios.*.convenio_id'     => ['required', 'integer', 'exists:convenios,id'],
            'convenios.*.numero_carteira' => ['nullable', 'string', 'max:50'],
            'convenios.*.plano'           => ['nullable', 'string', 'max:100'],
            'convenios.*.status'          => ['nullable', Rule::in(['ATIVO', 'INATIVO'])],
        ];
    }
}
