<?php

namespace App\Repositories\Contratos;

use App\Models\Convenio;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ConvenioRepositoryInterface
{
    public function paginate(?string $q, ?string $status, int $perPage = 10): LengthAwarePaginator;
    public function create(array $data): Convenio;
    public function update(Convenio $convenio, array $data): Convenio;
    public function setStatus(Convenio $convenio, string $status): Convenio;
}
