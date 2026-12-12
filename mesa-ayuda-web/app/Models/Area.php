<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['nombre', 'descripcion'];

    public function usuarios()
    {
        return $this->hasMany(User::class);
    }

    public function incidencias()
    {
        return $this->hasMany(Incidencia::class);
    }
}
