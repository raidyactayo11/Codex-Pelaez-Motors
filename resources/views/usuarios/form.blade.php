@extends('layouts.app')
@section('page-title', $usuario->exists ? 'Editar usuario' : 'Registrar usuario')
@section('content')
<form method="POST" action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}" class="form-section p-4">
    @csrf
    @if($usuario->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nombre</label><input name="name" value="{{ old('name', $usuario->name) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email', $usuario->email) }}" class="form-control"></div>
        <div class="col-md-6"><label class="form-label">Usuario</label><input name="username" value="{{ old('username', $usuario->username) }}" class="form-control" placeholder="DNI para clientes o usuario personalizado"></div>
        <div class="col-md-6"><label class="form-label">Contrasena</label><input type="password" name="password" class="form-control" placeholder="{{ $usuario->exists ? 'Dejar vacio para no cambiar' : '' }}"></div>
        <div class="col-md-6"><label class="form-label">Rol</label><select name="role" class="form-select">@foreach(['administrador','administrativo','tecnico','cliente'] as $role)<option value="{{ $role }}" @selected(old('role', $usuario->role ?? 'administrativo') === $role)>{{ ucfirst($role) }}</option>@endforeach</select></div>
        <div class="col-12"><label class="form-check"><input type="checkbox" name="activo" value="1" class="form-check-input" @checked(old('activo', $usuario->activo ?? true))><span class="form-check-label">Usuario activo</span></label></div>
    </div>
    @if($usuario->exists)
        <hr>
        <h2 class="h6">Restablecer contrasena</h2>
        <div class="alert alert-info">Para restablecer una contrasena usa el formulario especifico desde el listado de usuarios.</div>
    @endif
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
