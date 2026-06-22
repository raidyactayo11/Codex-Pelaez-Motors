@extends('layouts.app')
@section('page-title', $tecnico->exists ? 'Editar tecnico' : 'Registrar tecnico')
@section('content')
<form method="POST" action="{{ $tecnico->exists ? route('tecnicos.update', $tecnico) : route('tecnicos.store') }}" class="form-section p-4">
    @csrf
    @if($tecnico->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach(['nombre' => 'Nombre', 'apellido' => 'Apellido', 'especialidad' => 'Especialidad', 'telefono' => 'Telefono', 'correo' => 'Correo'] as $field => $label)
            <div class="col-md-6">
                <label class="form-label">{{ $label }}</label>
                <input name="{{ $field }}" value="{{ old($field, $tecnico->$field) }}" class="form-control @error($field) is-invalid @enderror">
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select">
                @foreach(['activo', 'inactivo'] as $estado)
                    <option value="{{ $estado }}" @selected(old('estado', $tecnico->estado ?? 'activo') === $estado)>{{ ucfirst($estado) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Usuario vinculado</label>
            <select name="user_id" class="form-select">
                <option value="">Sin usuario</option>
                @foreach($usuarios as $usuario)
                    <option value="{{ $usuario->id }}" @selected(old('user_id', $tecnico->user_id) == $usuario->id)>{{ $usuario->name }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('tecnicos.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
