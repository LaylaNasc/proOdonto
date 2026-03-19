<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    use HasFactory;

    protected $table = 'pacientes';

    protected $fillable = [
        'nome',
        'cpf',
        'nascimento',
        'telefone',
        'telefone2',
        'email',
        'primeiro_acesso',
        'status',
    ];

    protected $casts = [
        'nascimento' => 'date',
        'primeiro_acesso' => 'boolean',
    ];

    public function dentistas()
    {
        return $this->belongsToMany(
            User::class,
            'dentista_paciente',
            'paciente_id',
            'dentista_id'
        )->withTimestamps();
    }

    public function convenios()
    {
        return $this->belongsToMany(
            Convenio::class,
            'paciente_convenios',
            'paciente_id',
            'convenio_id'
        )->withPivot([
            'numero_carteira',
            'plano',
            'status',
        ])->withTimestamps();
    }

    public function pacienteConvenios()
    {
        return $this->hasMany(PacienteConvenio::class);
    }

    public function prontuarios()
    {
        return $this->hasMany(Prontuario::class);
    }

    public function setCpfAttribute($value): void
    {
        $this->attributes['cpf'] = $value ? preg_replace('/\D+/', '', (string) $value) : null;
    }

    public function setTelefoneAttribute($value): void
    {
        $this->attributes['telefone'] = $value ? preg_replace('/\D+/', '', (string) $value) : null;
    }

    public function setTelefone2Attribute($value): void
    {
        $this->attributes['telefone2'] = $value ? preg_replace('/\D+/', '', (string) $value) : null;
    }

    public function getCpfFormatadoAttribute(): ?string
    {
        if (! $this->cpf) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->cpf);

        if (strlen($digits) !== 11) {
            return $this->cpf;
        }

        return preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $digits);
    }

    public function getTelefoneFormatadoAttribute(): ?string
    {
        if (! $this->telefone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->telefone);

        if (strlen($digits) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digits);
        }

        if (strlen($digits) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digits);
        }

        return $this->telefone;
    }

    public function getTelefone2FormatadoAttribute(): ?string
    {
        if (! $this->telefone2) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->telefone2);

        if (strlen($digits) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digits);
        }

        if (strlen($digits) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digits);
        }

        return $this->telefone2;
    }
}
