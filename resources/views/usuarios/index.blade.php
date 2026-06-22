@extends('layouts.app')
@section('page-title', 'Usuarios y roles')
@section('content')
<div class="text-end mb-3"><a href="{{ route('usuarios.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo usuario</a></div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Activo</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>@forelse($usuarios as $usuario)<tr><td>{{ $usuario->name }}</td><td>{{ $usuario->email }}</td><td>{{ $usuario->role }}</td><td>{{ $usuario->activo ? 'Si' : 'No' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.edit', $usuario) }}"><i class="bi bi-pencil"></i></a><form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Desactivar usuario?')"><i class="bi bi-person-x"></i></button></form></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>@endforelse</tbody>
    </table>
</div>
<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
