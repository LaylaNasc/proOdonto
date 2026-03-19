<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Convenio extends Model
{
    public const STATUS_ATIVO = 'ATIVO';
    public const STATUS_INATIVO = 'INATIVO';

    protected $table = 'convenios';

    protected $fillable = [
        'nome',
        'ans_registro',
        'telefone',
        'email',
        'status',
    ];

    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if (!$status) return $query;
        return $query->where('status', $status);
    }

    public function scopeSearch(Builder $query, ?string $q): Builder
    {
        if (!$q) return $query;

        return $query->where(function (Builder $sub) use ($q) {
            $sub->where('nome', 'like', "%{$q}%")
                ->orWhere('ans_registro', 'like', "%{$q}%")
                ->orWhere('telefone', 'like', "%{$q}%")
                ->orWhere('email', 'like', "%{$q}%");
        });
    }

    public function pacientes()
    {
        return $this->belongsToMany(
            Paciente::class,
            'paciente_convenios',
            'convenio_id',
            'paciente_id'
        )->withPivot([
            'numero_carteira',
            'validade',
            'plano',
            'status',
        ])->withTimestamps();
    }
}
