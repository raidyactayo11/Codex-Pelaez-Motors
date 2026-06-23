<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PELAEZ MOTORS S.A.C.')</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="app-shell">
    <aside class="sidebar p-3">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-mark rounded">
                <i class="bi bi-tools fs-4"></i>
            </div>
            <div>
                <div class="fw-bold">PELAEZ MOTORS</div>
                <small class="text-secondary">S.A.C.</small>
            </div>
        </div>
        <nav class="nav flex-column gap-1">
            @if(auth()->user()?->role === 'tecnico')
                <a class="nav-link {{ request()->routeIs('tecnico.dashboard') ? 'active' : '' }}" href="{{ route('tecnico.dashboard') }}"><i class="bi bi-speedometer2"></i>Inicio</a>
                <a class="nav-link {{ request()->routeIs('tecnico.servicios.*') ? 'active' : '' }}" href="{{ route('tecnico.servicios.index') }}"><i class="bi bi-wrench-adjustable"></i>Mis servicios</a>
            @elseif(auth()->user()?->role === 'cliente')
                <a class="nav-link {{ request()->routeIs('cliente.dashboard') ? 'active' : '' }}" href="{{ route('cliente.dashboard') }}"><i class="bi bi-house-gear"></i>Mi panel</a>
            @else
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
                <a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}"><i class="bi bi-people"></i>Clientes</a>
                <a class="nav-link {{ request()->routeIs('vehiculos.*') ? 'active' : '' }}" href="{{ route('vehiculos.index') }}"><i class="bi bi-car-front"></i>Vehiculos</a>
                <a class="nav-link {{ request()->routeIs('tecnicos.*') ? 'active' : '' }}" href="{{ route('tecnicos.index') }}"><i class="bi bi-person-gear"></i>Tecnicos</a>
                <a class="nav-link {{ request()->routeIs('repuestos.*') ? 'active' : '' }}" href="{{ route('repuestos.index') }}"><i class="bi bi-nut"></i>Repuestos</a>
                <a class="nav-link {{ request()->routeIs('insumos.*') ? 'active' : '' }}" href="{{ route('insumos.index') }}"><i class="bi bi-droplet"></i>Insumos</a>
                <a class="nav-link {{ request()->routeIs('ordenes.*') ? 'active' : '' }}" href="{{ route('ordenes.index') }}"><i class="bi bi-clipboard2-pulse"></i>Servicios</a>
                <a class="nav-link {{ request()->routeIs('ordenes.archivadas') ? 'active' : '' }}" href="{{ route('ordenes.archivadas') }}"><i class="bi bi-archive"></i>Archivados</a>
                <a class="nav-link {{ request()->routeIs('ventas.*') ? 'active' : '' }}" href="{{ route('ventas.index') }}"><i class="bi bi-receipt"></i>Ventas</a>
                <a class="nav-link {{ request()->routeIs('informes.*') ? 'active' : '' }}" href="{{ route('informes.index') }}"><i class="bi bi-file-earmark-medical"></i>Informes</a>
                <a class="nav-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}" href="{{ route('reportes.index') }}"><i class="bi bi-bar-chart"></i>Reportes</a>
                <a class="nav-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}" href="{{ route('usuarios.index') }}"><i class="bi bi-shield-lock"></i>Usuarios</a>
            @endif
            <a class="nav-link {{ request()->routeIs('perfil.*') ? 'active' : '' }}" href="{{ route('perfil.edit') }}"><i class="bi bi-person-circle"></i>Perfil</a>
        </nav>
    </aside>
    <main>
        <header class="topbar px-4 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h1 class="h4 mb-0">@yield('page-title', 'Panel')</h1>
                <small class="text-muted">Gestion centralizada del taller</small>
            </div>
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-dark btn-sm"><i class="bi bi-box-arrow-right"></i> Salir</button>
                </form>
            @endauth
        </header>
        <section class="p-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">Revisa los campos marcados antes de continuar.</div>
            @endif
            @yield('content')
        </section>
    </main>
</div>
</body>
</html>
