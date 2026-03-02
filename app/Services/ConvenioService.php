<?php

namespace App\Services;

use App\Models\Convenio;
use App\Repositories\Contratos\ConvenioRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class ConvenioService
{
    public function __construct(
        private readonly ConvenioRepositoryInterface $repo
    ) {}

    public function listar(?string $q, ?string $status, int $perPage = 15): LengthAwarePaginator
    {
        return $this->repo->paginate($q, $status, $perPage);
    }

    public function criar(array $data): Convenio
    {
        return DB::transaction(function () use ($data) {
            $data['status'] = Convenio::STATUS_ATIVO;
            $data = $this->normalizar($data);

            return $this->repo->create($data);
        });
    }

    public function atualizar(Convenio $convenio, array $data): Convenio
    {
        return DB::transaction(function () use ($convenio, $data) {
            // status não é alterado aqui o ativar/inativar é separado
            unset($data['status']);

            $data = $this->normalizar($data);

            return $this->repo->update($convenio, $data);
        });
    }

    public function ativar(Convenio $convenio): Convenio
    {
        return $this->repo->setStatus($convenio, Convenio::STATUS_ATIVO);
    }

    public function inativar(Convenio $convenio): Convenio
    {
        return $this->repo->setStatus($convenio, Convenio::STATUS_INATIVO);
    }

    private function normalizar(array $data): array
    {
        if (isset($data['nome']) && is_string($data['nome'])) {
            $data['nome'] = trim($data['nome']);
        }

        if (isset($data['email']) && is_string($data['email'])) {
            $data['email'] = trim(mb_strtolower($data['email']));
        }

        if (isset($data['telefone']) && is_string($data['telefone'])) {
            $data['telefone'] = trim($data['telefone']);
        }

        if (isset($data['ans_registro']) && is_string($data['ans_registro'])) {
            $data['ans_registro'] = trim($data['ans_registro']);
        }

        return $data;
    }
}
