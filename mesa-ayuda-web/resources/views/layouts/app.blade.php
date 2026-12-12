<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mesa de Ayuda TI - NLP')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('incidencias.index') }}">
                Mesa de Ayuda TI <span class="badge bg-light text-primary ms-1">NLP</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navMenu">
                @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidencias.index') ? 'active fw-semibold' : '' }}" href="{{ route('incidencias.index') }}">
                            Bandeja de Incidencias
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('incidencias.create') ? 'active fw-semibold' : '' }}" href="{{ route('incidencias.create') }}">
                            + Nueva Incidencia
                        </a>
                    </li>
                    @if(in_array(auth()->user()->rol, ['agente', 'admin']))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('reportes.*') ? 'active fw-semibold' : '' }}" href="{{ route('reportes.index') }}">
                            Reportes e Indicadores
                        </a>
                    </li>
                    @endif
                    @if(auth()->user()->rol === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.*') ? 'active fw-semibold' : '' }}" href="{{ route('admin.usuarios') }}">
                            Usuarios y Roles
                        </a>
                    </li>
                    @endif
                </ul>
                <div class="d-flex align-items-center text-white gap-3">
                    <div class="small text-end">
                        <div class="fw-semibold">{{ auth()->user()->name }}</div>
                        <span class="badge bg-warning text-dark text-uppercase">{{ auth()->user()->rol }}</span>
                        @if(auth()->user()->area)
                            <span class="badge bg-info text-dark">{{ auth()->user()->area->nombre }}</span>
                        @endif
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">Salir</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
