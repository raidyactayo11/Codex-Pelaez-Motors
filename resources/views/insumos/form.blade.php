@extends('layouts.app')
@section('page-title', $insumo->exists ? 'Editar insumo' : 'Registrar insumo')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $insumo->exists ? route('insumos.update', $insumo) : route('insumos.store') }}" class="form-section p-4">
    @csrf @if($insumo->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Nombre</label><input name="nombre" value="{{ old('nombre', $insumo->nombre) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Stock</label><input type="number" name="stock" value="{{ old('stock', $insumo->stock ?? 0) }}" class="form-control"></div>
        <div class="col-md-3"><label class="form-label">Stock minimo</label><input type="number" name="stock_minimo" value="{{ old('stock_minimo', $insumo->stock_minimo ?? 5) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Precio</label><input type="number" step="0.01" name="precio" value="{{ old('precio', $insumo->precio ?? 0) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select">@foreach(['activo','inactivo'] as $estado)<option value="{{ $estado }}" @selected(old('estado', $insumo->estado ?? 'activo') === $estado)>{{ ucfirst($estado) }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Imagen</label><input type="file" name="imagen" accept="image/*" class="form-control"></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('insumos.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
