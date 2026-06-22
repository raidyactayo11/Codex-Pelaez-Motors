@extends('layouts.app')
@section('page-title', 'Perfil')
@section('content')
<div class="row g-3">
    <div class="col-lg-5"><div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $usuario->name }}</h2><p class="mb-1">{{ $usuario->email }}</p><p class="mb-0"><span class="badge badge-state">{{ $usuario->role }}</span></p></div></div></div>
    <div class="col-lg-7"><form method="POST" action="{{ route('perfil.password.update') }}" class="form-section p-4">@csrf @method('PUT')<h2 class="h6">Cambiar contrasena</h2><div class="row g-3"><div class="col-12"><label class="form-label">Contrasena actual</label><input type="password" name="current_password" class="form-control"></div><div class="col-md-6"><label class="form-label">Nueva contrasena</label><input type="password" name="password" class="form-control"></div><div class="col-md-6"><label class="form-label">Confirmar</label><input type="password" name="password_confirmation" class="form-control"></div></div><button class="btn btn-primary mt-3"><i class="bi bi-key"></i> Actualizar</button></form></div>
</div>
@endsection
