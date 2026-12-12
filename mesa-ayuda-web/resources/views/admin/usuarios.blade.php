@extends('layouts.app')

@section('title', 'Administración de Usuarios y Roles')

@section('content')
<h1 class="h4 mb-3">Gestión de Usuarios y Roles (RF-10)</h1>

<div class="row g-3">
    <div class="col-12 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Nuevo Usuario</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.usuarios.store') }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label small">Nombre completo</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Correo institucional</label>
                        <input type="email" name="email" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Contraseña</label>
                        <input type="password" name="password" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small">Rol</label>
                        <select name="rol" class="form-select form-select-sm" required>
                            <option value="solicitante">Solicitante</option>
                            <option value="agente">Agente Mesa Ayuda</option>
                            <option value="tecnico">Técnico de Área</option>
                            <option value="admin">Administrador</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small">Área (solo si es Técnico)</label>
                        <select name="area_id" class="form-select form-select-sm">
                            <option value="">-- Ninguna --</option>
                            @foreach($areas as $area)
                                <option value="{{ $area->id }}">{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-sm btn-primary w-100">Crear Usuario</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nombre</th>
                            <th>Correo</th>
                            <th>Rol</th>
                            <th>Área</th>
                            <th>Actualizar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuarios as $u)
                        <tr>
                            <td>{{ $u->name }}</td>
                            <td class="small">{{ $u->email }}</td>
                            <form method="POST" action="{{ route('admin.usuarios.update', $u) }}">
                                @csrf
                                @method('PATCH')
                                <td>
                                    <select name="rol" class="form-select form-select-sm">
                                        @foreach(['solicitante', 'agente', 'tecnico', 'admin'] as $r)
                                            <option value="{{ $r }}" {{ $u->rol === $r ? 'selected' : '' }}>{{ ucfirst($r) }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="area_id" class="form-select form-select-sm">
                                        <option value="">—</option>
                                        @foreach($areas as $area)
                                            <option value="{{ $area->id }}" {{ $u->area_id == $area->id ? 'selected' : '' }}>{{ $area->nombre }}</option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <button type="submit" class="btn btn-sm btn-outline-primary">Guardar</button>
                                </td>
                            </form>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
