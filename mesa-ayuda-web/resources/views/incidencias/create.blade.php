@extends('layouts.app')

@section('title', 'Registrar Nueva Incidencia')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h1 class="h5 mb-0">Registrar Nueva Incidencia de Soporte TI</h1>
            </div>
            <div class="card-body">
                <p class="text-muted small">
                    Describe tu problema en lenguaje natural. El sistema lo analizará automáticamente para derivarlo al área técnica correspondiente.
                </p>

                <form id="formIncidencia" action="{{ route('incidencias.store') }}" method="POST" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label for="asunto" class="form-label fw-semibold">Asunto breve <span class="text-danger">*</span></label>
                        <input type="text"
                               id="asunto"
                               name="asunto"
                               value="{{ old('asunto') }}"
                               class="form-control @error('asunto') is-invalid @enderror"
                               placeholder="Ej. Sin conexión a internet en mi laptop"
                               maxlength="150"
                               required>
                        <div class="invalid-feedback" id="errorAsunto">
                            El asunto debe tener entre 5 y 150 caracteres válidos (no se permiten solo espacios).
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="descripcion" class="form-label fw-semibold">Descripción detallada <span class="text-danger">*</span></label>
                        <textarea id="descripcion"
                                  name="descripcion"
                                  rows="4"
                                  class="form-control @error('descripcion') is-invalid @enderror"
                                  placeholder="Describe qué ocurre, en qué equipo o aula y desde cuándo..."
                                  maxlength="1000"
                                  required>{{ old('descripcion') }}</textarea>
                        <div class="d-flex justify-content-between mt-1">
                            <div class="invalid-feedback d-block" id="errorDescripcion" style="display:none !important;">
                                La descripción debe tener entre 10 y 1000 caracteres válidos.
                            </div>
                            <small class="text-muted ms-auto"><span id="contadorChars">0</span> / 1000 caracteres</small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('incidencias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" id="btnEnviar" class="btn btn-primary">Registrar Incidencia</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formIncidencia');
    const asunto = document.getElementById('asunto');
    const desc = document.getElementById('descripcion');
    const contador = document.getElementById('contadorChars');
    const errorDesc = document.getElementById('errorDescripcion');

    function actualizarContador() {
        contador.textContent = desc.value.length;
    }
    desc.addEventListener('input', actualizarContador);
    actualizarContador();

    form.addEventListener('submit', function (e) {
        let valido = true;
        const asuntoLimpio = asunto.value.trim();
        const descLimpia = desc.value.trim();

        if (asuntoLimpio.length < 5 || asuntoLimpio.length > 150) {
            asunto.classList.add('is-invalid');
            valido = false;
        } else {
            asunto.classList.remove('is-invalid');
        }

        if (descLimpia.length < 10 || descLimpia.length > 1000) {
            desc.classList.add('is-invalid');
            errorDesc.style.setProperty('display', 'block', 'important');
            valido = false;
        } else {
            desc.classList.remove('is-invalid');
            errorDesc.style.setProperty('display', 'none', 'important');
        }

        if (!valido) {
            e.preventDefault();
        }
    });
});
</script>
@endpush
