<?php

namespace App\Repositories;

use App\Models\Convenio;
use App\Repositories\Contratos\ConvenioRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ConvenioRepository implements ConvenioRepositoryInterface
{
    public function paginate(?string $q, ?string $status, int $perPage = 10): LengthAwarePaginator
    {
        return Convenio::query()
        ->search($q)
        ->status($status)
        ->orderBy('nome')
        ->paginate($perPage)
        ->withQueryString();
    }

    public function create(array $data): Convenio
    {
        return Convenio::create($data);
    }

    public function update(Convenio $convenio, array $data): Convenio
    {
        $convenio->fill($data);
        $convenio->save();

        return $convenio->refresh();
    }

    public function setStatus(Convenio $convenio, string $status): Convenio
    {
        $convenio->status = $status;
        $convenio->save();

        return $convenio->refresh();
    }
}
