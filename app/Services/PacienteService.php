<?php

namespace App\Services;

use App\Models\Paciente;

use App\Repositories\Contratos\PacienteRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PacienteService
{
    public function __construct(
        private readonly PacienteRepositoryInterface $pacientes
    ) {}

    public function listarPaginado(int $perPage = 10): LengthAwarePaginator
    {
        return $this->pacientes->paginate($perPage);
    }

    public function obterPorId(int $id): ?Paciente
    {
        return $this->pacientes->find($id);
    }

    public function obterDadosFormulario(): array
    {
        return [
            'dentistas' => $this->pacientes->listarDentistasParaSelecao(),
            'convenios' => $this->pacientes->listarConveniosParaSelecao(),
        ];
    }

    public function criar(array $dados): Paciente
    {
        return DB::transaction(function () use ($dados) {
            $dentistaIds = $dados['dentista_ids'] ?? [];
            $convenios   = $dados['convenios'] ?? [];
            $dados['status'] = 'ATIVO';

            $dentistasValidos = $this->pacientes->filtrarDentistasValidos($dentistaIds);

            if (count($dentistaIds) !== count($dentistasValidos)) {
                throw ValidationException::withMessages([
                    'dentista_ids' => 'Selecione apenas usuários com perfil de dentista.',
                ]);
            }

            $dadosPaciente = Arr::except($dados, ['dentista_ids', 'convenios']);

            $paciente = $this->pacientes->create($dadosPaciente);

            $this->pacientes->syncDentistas($paciente, $dentistaIds);
            $this->pacientes->syncConvenios($paciente, $convenios);

            return $paciente;
        });
    }

    public function atualizar(int $id, array $dados): Paciente
    {
        return DB::transaction(function () use ($id, $dados) {
            $paciente = $this->pacientes->find($id);

            $dadosPaciente = Arr::except($dados, ['dentista_ids', 'convenios', 'status']);
            if (! $paciente) {
                abort(404, 'Paciente não encontrado.');
            }

            $dentistaIds = $dados['dentista_ids'] ?? [];
            $convenios   = $dados['convenios'] ?? [];

            $dentistasValidos = $this->pacientes->filtrarDentistasValidos($dentistaIds);

            if (count($dentistaIds) !== count($dentistasValidos)) {
                throw ValidationException::withMessages([
                    'dentista_ids' => 'Selecione apenas usuários com perfil de dentista.',
                ]);
            }

            $dadosPaciente = Arr::except($dados, ['dentista_ids', 'convenios']);

            $paciente = $this->pacientes->update($paciente, $dadosPaciente);

            $this->pacientes->syncDentistas($paciente, $dentistaIds);
            $this->pacientes->syncConvenios($paciente, $convenios);

            return $paciente;
        });
    }

}
