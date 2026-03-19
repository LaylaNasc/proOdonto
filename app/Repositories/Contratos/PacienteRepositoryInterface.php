<?php

namespace App\Repositories\Contratos;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

use App\Models\Paciente;

interface PacienteRepositoryInterface
{
    public function paginate(int $perPage = 10): LengthAwarePaginator;

    public function find(int $id): ?Paciente;

    public function create(array $data): Paciente;

    public function update(Paciente $paciente, array $data): Paciente;

    public function syncDentistas(Paciente $paciente, array $dentistaIds): void;

    public function syncConvenios(Paciente $paciente, array $convenios): void;

    public function listarDentistasParaSelecao(): Collection;

    public function listarConveniosParaSelecao(): Collection;

    public function filtrarDentistasValidos(array $ids): array;
}

