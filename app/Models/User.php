<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Models\Role;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'cpf',
        'cro_uf',
        'email',
        'telefone',
        'ativo',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }

    public function setCpfAttribute($value): void
    {
        $this->attributes['cpf'] = preg_replace('/\D+/', '', (string) $value);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'role_user'); // ajuste o nome da pivot se for outro
    }

    public function hasRole(string $role): bool
    {
        return $this->roles()->where('nome', $role)->exists();
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function isDentista(): bool
    {
        return $this->hasRole('dentista');
    }

    public function isRecepcao(): bool
    {
        return $this->hasRole('recepcao');
    }

    public function getTelefoneFormatadoAttribute(): ?string
    {
        if (! $this->telefone) return null;

        $digits = preg_replace('/\D+/', '', $this->telefone);

        if (strlen($digits) === 11) {
            return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digits);
        }

        if (strlen($digits) === 10) {
            return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digits);
        }

        return $this->telefone;
    }

    public function pacientes()
    {
        return $this->belongsToMany(
            Paciente::class,
            'dentista_paciente',
            'dentista_id',
            'paciente_id'
        )->withTimestamps();
    }

    public function scopeDentistas($query)
    {
        return $query->whereHas('roles', function ($q) {
            $q->whereRaw('LOWER(nome) = ?', ['dentista']);
        });
    }
}
