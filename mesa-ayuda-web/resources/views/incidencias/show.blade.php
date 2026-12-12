@extends('layouts.app')

@section('title', 'Detalle ' . $incidencia->codigo)

@section('content')
<div class="mb-3">
    <a href="{{ route('incidencias.index') }}" class="btn btn-sm btn-outline-secondary">&larr; Volver a la bandeja</a>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-bold text-primary">{{ $incidencia->codigo }}</span>
                <span class="badge bg-primary">{{ $incidencia->estado }}</span>
            </div>
            <div class="card-body">
                <h1 class="h5">{{ $incidencia->asunto }}</h1>
                <p class="text-muted small mb-3">
                    Reportado por <strong>{{ $incidencia->solicitante->name }}</strong> el {{ $incidencia->created_at->format('d/m/Y H:i:s') }}
                </p>
                <div class="p-3 bg-light rounded border mb-3">
                    {{ $incidencia->descripcion }}
                </div>

                @if($incidencia->solucion)
                <div class="alert alert-success mb-0">
                    <h2 class="h6 fw-bold mb-1">Solución Técnica Registrada:</h2>
                    <p class="mb-0">{{ $incidencia->solucion }}</p>
                </div>
                @endif
            </div>
        </div>

        @if(in_array(auth()->user()->rol, ['tecnico', 'agente', 'admin']))
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Gestión de Atención Técnica (RF-06 / RF-07)</div>
            <div class="card-body">
                <form method="POST" action="{{ route('incidencias.estado', $incidencia) }}">
                    @csrf
                    @method('PATCH')
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label class="form-label">Nuevo estado</label>
                            <select name="estado" class="form-select" required>
                                <option value="En atención" {{ $incidencia->estado === 'En atención' ? 'selected' : '' }}>En atención</option>
                                <option value="Resuelta" {{ $incidencia->estado === 'Resuelta' ? 'selected' : '' }}>Resuelta</option>
                                <option value="Cerrada" {{ $incidencia->estado === 'Cerrada' ? 'selected' : '' }}>Cerrada</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-8">
                            <label class="form-label">Detalle de solución / diagnóstico</label>
                            <textarea name="solucion" rows="2" class="form-control" placeholder="Describe las acciones realizadas...">{{ old('solucion', $incidencia->solucion) }}</textarea>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success">Guardar Atención</button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    </div>

    <div class="col-12 col-lg-4">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Trazabilidad y Tiempos (IND-02)</div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between">
                    <span>Área asignada:</span>
                    <strong>{{ $incidencia->area->nombre ?? 'Pendiente manual' }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Confianza NLP:</span>
                    <strong>{{ !is_null($incidencia->confianza_nlp) ? number_format($incidencia->confianza_nlp * 100, 2) . '%' : 'N/A' }}</strong>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Registro:</span>
                    <span>{{ $incidencia->created_at->format('d/m/Y H:i:s') }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Asignación:</span>
                    <span>{{ $incidencia->fecha_asignacion ? $incidencia->fecha_asignacion->format('d/m/Y H:i:s') : '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Primera atención:</span>
                    <span>{{ $incidencia->fecha_primera_atencion ? $incidencia->fecha_primera_atencion->format('d/m/Y H:i:s') : '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between">
                    <span>Resolución:</span>
                    <span>{{ $incidencia->fecha_resolucion ? $incidencia->fecha_resolucion->format('d/m/Y H:i:s') : '—' }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between bg-light">
                    <span class="fw-semibold">Tiempo 1.ª atención:</span>
                    <strong class="text-primary">
                        {{ !is_null($incidencia->tiempoAtencionMinutos()) ? $incidencia->tiempoAtencionMinutos() . ' min' : 'Pendiente' }}
                    </strong>
                </li>
            </ul>
        </div>

        @if(in_array(auth()->user()->rol, ['agente', 'admin']))
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Reasignar Área (RF-08)</div>
            <div class="card-body">
                <form method="POST" action="{{ route('incidencias.reasignar', $incidencia) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-2">
                        <select name="area_id" class="form-select form-select-sm" required>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}" {{ $incidencia->area_id == $area->id ? 'selected' : '' }}>
                                    {{ $area->nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-warning w-100">Derivar / Reasignar Área</button>
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
