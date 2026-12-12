<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\Incidencia;

class ReporteController extends Controller
{
    public function index()
    {
        $totalIncidencias = Incidencia::count();
        $pendientesManual = Incidencia::where('estado', 'Pendiente de clasificación manual')->count();
        $resueltas = Incidencia::whereIn('estado', ['Resuelta', 'Cerrada'])->count();
        $clasificadasAuto = Incidencia::where('clasificacion_automatica', true)->count();

        $promedioAtencionMin = Incidencia::whereNotNull('fecha_primera_atencion')
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, fecha_primera_atencion) / 60) as promedio')
            ->value('promedio');

        $porArea = Area::withCount([
            'incidencias',
            'incidencias as pendientes_count' => fn ($q) => $q->whereIn('estado', ['Asignada', 'En atención']),
            'incidencias as resueltas_count' => fn ($q) => $q->whereIn('estado', ['Resuelta', 'Cerrada']),
        ])->get();

        return view('reportes.index', compact(
            'totalIncidencias',
            'pendientesManual',
            'resueltas',
            'clasificadasAuto',
            'promedioAtencionMin',
            'porArea'
        ));
    }
}
