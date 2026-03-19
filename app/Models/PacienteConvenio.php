<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PacienteConvenio extends Model
{
    use HasFactory;

    protected $table = 'paciente_convenios';

    protected $fillable = [
        'paciente_id',
        'convenio_id',
        'numero_carteira',
        'validade',
        'plano',
        'status',
    ];

    protected $casts = [
        'validade' => 'date',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function convenio()
    {
        return $this->belongsTo(Convenio::class);
    }
}
