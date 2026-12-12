<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Incidencia extends Model
{
    protected $fillable = [
        'codigo',
        'user_id',
        'area_id',
        'tecnico_id',
        'asunto',
        'descripcion',
        'estado',
        'confianza_nlp',
        'clasificacion_automatica',
        'solucion',
        'fecha_asignacion',
        'fecha_primera_atencion',
        'fecha_resolucion',
    ];

    protected $casts = [
        'clasificacion_automatica' => 'boolean',
        'confianza_nlp' => 'float',
        'fecha_asignacion' => 'datetime',
        'fecha_primera_atencion' => 'datetime',
        'fecha_resolucion' => 'datetime',
    ];

    public function solicitante()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function tecnico()
    {
        return $this->belongsTo(User::class, 'tecnico_id');
    }

    public function tiempoAtencionMinutos(): ?float
    {
        if (!$this->fecha_primera_atencion || !$this->created_at) {
            return null;
        }
        return round($this->created_at->diffInSeconds($this->fecha_primera_atencion) / 60, 2);
    }
}
