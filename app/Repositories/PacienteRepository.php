<?php

namespace App\Repositories;

use App\Repositories\Contratos\PacienteRepositoryInterface;
use App\Models\Convenio;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PacienteRepository implements PacienteRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return Paciente::with(['dentistas:id,name', 'convenios:id,nome'])
            ->orderBy('nome')
            ->paginate($perPage);
    }

    public function find(int $id): ?Paciente
    {
        return Paciente::with([
            'dentistas:id,name',
            'convenios',
            'pacienteConvenios',
        ])->find($id);
    }

    public function create(array $data): Paciente
    {
        return Paciente::create($data);
    }

    public function update(Paciente $paciente, array $data): Paciente
    {
        $paciente->update($data);
        return $paciente;
    }

    public function syncDentistas(Paciente $paciente, array $dentistaIds): void
    {
        $paciente->dentistas()->sync($dentistaIds);
    }

    public function syncConvenios(Paciente $paciente, array $convenios): void
    {
        if (empty($convenios)) {
            $paciente->convenios()->sync([]);
            return;
        }

        $syncData = [];

        foreach ($convenios as $convenio) {
            if (empty($convenio['convenio_id'])) {
                continue;
            }

            $syncData[$convenio['convenio_id']] = [
                'numero_carteira' => $convenio['numero_carteira'] ?? null,
                'plano'           => $convenio['plano'] ?? null,
                'status'          => $convenio['status'] ?? 'ATIVO',
            ];
        }

        $paciente->convenios()->sync($syncData);
    }

    public function listarDentistasParaSelecao(): Collection
    {
        return User::query()
            ->dentistas()
            ->where('ativo', true)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    public function listarConveniosParaSelecao(): Collection
    {
        return Convenio::query()
            ->orderBy('nome')
            ->get(['id', 'nome']);
    }

    public function filtrarDentistasValidos(array $ids): array
    {
        if (empty($ids)) {
            return [];
        }

        return User::query()
            ->dentistas()
            ->whereIn('id', $ids)
            ->pluck('id')
            ->map(fn($id) => (int) $id)
            ->toArray();
    }
}
