{{-- PLANTILLA PRINCIPAL: barra superior, menú lateral según el rol y pie de página.
     Cada vista pone su contenido con @section('contenido'). --}}
@php($yo = auth()->user())
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo') - CivicAI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="{{ asset('assets/css/styles.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/civicai.css') }}" rel="stylesheet">
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3" href="{{ route('dashboard') }}">CivicAI</a>
    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" type="button"><i class="fas fa-bars"></i></button>
    <span class="ms-auto me-3 text-white-50 small">{{ $yo->Nombre_Completo }} · {{ $yo->Cargo }}</span>
    <form method="POST" action="{{ route('logout') }}" class="me-3 mb-0">
        @csrf
        <button class="btn btn-outline-light btn-sm btn-logout" type="submit">Cerrar sesión</button>
    </form>
</nav>

<div id="layoutSidenav">
    <div id="layoutSidenav_nav">
        <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
            <div class="sb-sidenav-menu">
                <div class="nav">
                    <div class="sb-sidenav-menu-heading">Principal</div>
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div> Mi panel
                    </a>

                    {{-- El menú cambia según el rol --}}
                    @if ($yo->tieneRol('Ciudadano'))
                        <div class="sb-sidenav-menu-heading">Mis reportes</div>
                        <a class="nav-link {{ request()->routeIs('incidentes.create') ? 'active' : '' }}" href="{{ route('incidentes.create') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div> Nuevo incidente
                        </a>
                        <a class="nav-link {{ request()->routeIs('incidentes.index') ? 'active' : '' }}" href="{{ route('incidentes.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-list"></i></div> Mis incidentes
                        </a>
                    @elseif ($yo->tieneRol('Gestor de Reportes'))
                        <div class="sb-sidenav-menu-heading">Gestión</div>
                        <a class="nav-link {{ request()->routeIs('incidentes.index') ? 'active' : '' }}" href="{{ route('incidentes.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div> Todos los incidentes
                        </a>
                        <a class="nav-link {{ request()->routeIs('incidentes.create') ? 'active' : '' }}" href="{{ route('incidentes.create') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div> Registrar incidente
                        </a>
                    @elseif ($yo->tieneRol('Desarrollador'))
                        <div class="sb-sidenav-menu-heading">Sistema</div>
                        <a class="nav-link {{ request()->routeIs('incidentes.index') ? 'active' : '' }}" href="{{ route('incidentes.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-table"></i></div> Incidentes (consulta)
                        </a>
                        <a class="nav-link" href="{{ route('api.incidentes') }}" target="_blank" rel="noopener">
                            <div class="sb-nav-link-icon"><i class="fas fa-code"></i></div> API de incidentes (JSON)
                        </a>
                    @elseif ($yo->tieneRol('Administrador'))
                        <div class="sb-sidenav-menu-heading">Administración</div>
                        <a class="nav-link {{ request()->routeIs('usuarios.index') ? 'active' : '' }}" href="{{ route('usuarios.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div> Usuarios
                        </a>
                        <a class="nav-link {{ request()->routeIs('usuarios.create') ? 'active' : '' }}" href="{{ route('usuarios.create') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-plus"></i></div> Nuevo usuario
                        </a>
                        <a class="nav-link {{ request()->routeIs('incidentes.index') ? 'active' : '' }}" href="{{ route('incidentes.index') }}">
                            <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div> Incidentes
                        </a>
                    @endif
                </div>
            </div>
            <div class="sb-sidenav-footer">
                <div class="small">Sesión iniciada como:</div>
                {{ $yo->Nombre_Completo }}
            </div>
        </nav>
    </div>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">@yield('titulo')</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Panel</a></li>
                    <li class="breadcrumb-item active">@yield('titulo')</li>
                </ol>
                @include('partials.mensajes')
                @yield('contenido')
            </div>
        </main>
        <footer class="py-4 bg-light mt-auto">
            <div class="container-fluid px-4">
                <div class="small text-muted">Copyright &copy; CivicAI {{ date('Y') }}</div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="{{ asset('assets/js/scripts.js') }}"></script>
@stack('scripts')
</body>
</html>
