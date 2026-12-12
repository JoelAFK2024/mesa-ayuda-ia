<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'rol',
        'area_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class);
    }

    public function esSolicitante(): bool { return $this->rol === 'solicitante'; }
    public function esAgente(): bool      { return $this->rol === 'agente'; }
    public function esTecnico(): bool     { return $this->rol === 'tecnico'; }
    public function esAdmin(): bool       { return $this->rol === 'admin'; }
}
