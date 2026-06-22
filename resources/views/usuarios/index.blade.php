@extends('layouts.app')
@section('page-title', 'Usuarios y roles')
@section('content')
<div class="text-end mb-3"><a href="{{ route('usuarios.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo usuario</a></div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Email</th><th>Rol</th><th>Activo</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>@forelse($usuarios as $usuario)<tr><td>{{ $usuario->name }}<br><small class="text-muted">{{ $usuario->username }}</small></td><td>{{ $usuario->email }}</td><td>{{ $usuario->role }}</td><td>{{ $usuario->activo ? 'Si' : 'No' }}</td><td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.edit', $usuario) }}"><i class="bi bi-pencil"></i></a><button class="btn btn-sm btn-outline-warning" data-bs-toggle="collapse" data-bs-target="#reset-{{ $usuario->id }}"><i class="bi bi-key"></i></button><form method="POST" action="{{ route('usuarios.destroy', $usuario) }}" class="d-inline">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Desactivar usuario?')"><i class="bi bi-person-x"></i></button></form></td></tr><tr class="collapse" id="reset-{{ $usuario->id }}"><td colspan="5"><form method="POST" action="{{ route('usuarios.password.reset', $usuario) }}" class="row g-2">@csrf @method('PUT')<div class="col-md-4"><input type="password" name="password" class="form-control" placeholder="Nueva contrasena"></div><div class="col-md-4"><input type="password" name="password_confirmation" class="form-control" placeholder="Confirmar contrasena"></div><div class="col-md-4"><button class="btn btn-warning"><i class="bi bi-key"></i> Restablecer</button></div></form></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No hay usuarios registrados.</td></tr>@endforelse</tbody>
    </table>
</div>
<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
