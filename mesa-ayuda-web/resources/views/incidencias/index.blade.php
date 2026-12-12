@extends('layouts.app')

@section('title', 'Bandeja de Incidencias')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <div>
        <h1 class="h4 mb-0">
            @if(auth()->user()->esSolicitante())
                Mis Incidencias Registradas
            @elseif(auth()->user()->esTecnico())
                Bandeja del Área: {{ auth()->user()->area->nombre ?? 'Sin área' }}
            @else
                Gestión General de Incidencias
            @endif
        </h1>
        <small class="text-muted">Clasificación automática con TF-IDF + Regresión Logística (umbral ≥ 55%)</small>
    </div>
    <a href="{{ route('incidencias.create') }}" class="btn btn-primary">+ Registrar Incidencia</a>
</div>

<div class="card shadow-sm mb-3">
    <div class="card-body py-2">
        <form method="GET" action="{{ route('incidencias.index') }}" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <select name="estado" class="form-select form-select-sm">
                    <option value="">-- Todos los estados --</option>
                    @foreach(['Pendiente de clasificación manual', 'Asignada', 'En atención', 'Resuelta', 'Cerrada'] as $est)
                        <option value="{{ $est }}" {{ request('estado') === $est ? 'selected' : '' }}>{{ $est }}</option>
                    @endforeach
                </select>
            </div>
            @if(in_array(auth()->user()->rol, ['agente', 'admin']))
            <div class="col-12 col-md-4">
                <select name="area_id" class="form-select form-select-sm">
                    <option value="">-- Todas las áreas --</option>
                    @foreach($areas as $area)
                        <option value="{{ $area->id }}" {{ request('area_id') == $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-secondary">Filtrar</button>
                <a href="{{ route('incidencias.index') }}" class="btn btn-sm btn-outline-secondary">Limpiar</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Código</th>
                    <th>Asunto</th>
                    <th>Solicitante</th>
                    <th>Área Asignada</th>
                    <th>Confianza NLP</th>
                    <th>Estado</th>
                    <th>Fecha Registro</th>
                    <th class="text-end">Acción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incidencias as $inc)
                <tr>
                    <td class="fw-bold text-primary">{{ $inc->codigo }}</td>
                    <td>{{ Str::limit($inc->asunto, 45) }}</td>
                    <td>{{ $inc->solicitante->name ?? 'N/A' }}</td>
                    <td>
                        @if($inc->area)
                            <span class="badge bg-dark">{{ $inc->area->nombre }}</span>
                        @else
                            <span class="badge bg-warning text-dark">Revisión Manual</span>
                        @endif
                    </td>
                    <td>
                        @if(!is_null($inc->confianza_nlp))
                            <span class="badge {{ $inc->confianza_nlp >= 0.55 ? 'bg-success' : 'bg-secondary' }}">
                                {{ number_format($inc->confianza_nlp * 100, 1) }}%
                            </span>
                        @else
                            <span class="text-muted small">Sin respuesta NLP</span>
                        @endif
                    </td>
                    <td>
                        @php
                            $badgeClass = match($inc->estado) {
                                'Pendiente de clasificación manual' => 'bg-warning text-dark',
                                'Asignada' => 'bg-info text-dark',
                                'En atención' => 'bg-primary',
                                'Resuelta' => 'bg-success',
                                'Cerrada' => 'bg-secondary',
                                default => 'bg-light text-dark',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $inc->estado }}</span>
                    </td>
                    <td class="small text-muted">{{ $inc->created_at->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        <a href="{{ route('incidencias.show', $inc) }}" class="btn btn-sm btn-outline-primary">Ver / Atender</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">No hay incidencias registradas en esta bandeja.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($incidencias->hasPages())
    <div class="card-footer">
        {{ $incidencias->links() }}
    </div>
    @endif
</div>
@endsection
