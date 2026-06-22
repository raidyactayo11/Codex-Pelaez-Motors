@extends('layouts.app')
@section('page-title', $cliente->exists ? 'Editar cliente' : 'Registrar cliente')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $cliente->exists ? route('clientes.update', $cliente) : route('clientes.store') }}" class="form-section p-4">
    @csrf
    @if($cliente->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach(['dni' => 'DNI/RUC', 'nombre' => 'Nombre', 'apellido' => 'Apellido', 'telefono' => 'Telefono', 'email' => 'Email', 'direccion' => 'Direccion'] as $field => $label)
            <div class="col-md-6">
                <label class="form-label">{{ $label }}</label>
                <input name="{{ $field }}" value="{{ old($field, $cliente->$field) }}" class="form-control @error($field) is-invalid @enderror">
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
        <div class="col-md-6">
            <label class="form-label">Foto</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
        </div>
        <div class="col-12">
            <label class="form-label">Observaciones</label>
            <textarea name="observaciones" class="form-control" rows="3">{{ old('observaciones', $cliente->observaciones) }}</textarea>
        </div>
    </div>
    <div class="mt-4 d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>
@endsection
