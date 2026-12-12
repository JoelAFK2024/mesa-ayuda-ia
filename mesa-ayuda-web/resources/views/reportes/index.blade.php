@extends('layouts.app')

@section('title', 'Reportes e Indicadores')

@section('content')
<h1 class="h4 mb-3">Panel de Indicadores de Calidad y Atención (RF-09)</h1>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-start border-primary border-4">
            <div class="card-body">
                <div class="small text-muted">Total Incidencias</div>
                <div class="h3 mb-0">{{ $totalIncidencias }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-start border-success border-4">
            <div class="card-body">
                <div class="small text-muted">Clasificadas por NLP</div>
                <div class="h3 mb-0">{{ $clasificadasAuto }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-start border-warning border-4">
            <div class="card-body">
                <div class="small text-muted">Pend. Revisión Manual</div>
                <div class="h3 mb-0">{{ $pendientesManual }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card shadow-sm border-start border-info border-4">
            <div class="card-body">
                <div class="small text-muted">Tiempo Prom. Atención (IND-02)</div>
                <div class="h3 mb-0">
                    {{ !is_null($promedioAtencionMin) ? number_format($promedioAtencionMin, 1) . ' min' : 'N/A' }}
                </div>
                <small class="text-success">Meta: &le; 15 min</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white fw-semibold">Distribución de Incidencias por Área Técnica</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Área Técnica</th>
                    <th class="text-center">Total Asignadas</th>
                    <th class="text-center">En Proceso</th>
                    <th class="text-center">Resueltas / Cerradas</th>
                </tr>
            </thead>
            <tbody>
                @foreach($porArea as $area)
                <tr>
                    <td class="fw-semibold">{{ $area->nombre }}</td>
                    <td class="text-center">{{ $area->incidencias_count }}</td>
                    <td class="text-center"><span class="badge bg-primary">{{ $area->pendientes_count }}</span></td>
                    <td class="text-center"><span class="badge bg-success">{{ $area->resueltas_count }}</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
