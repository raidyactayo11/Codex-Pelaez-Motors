@extends('layouts.app')
@section('page-title', $repuesto->exists ? 'Editar repuesto' : 'Registrar repuesto')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $repuesto->exists ? route('repuestos.update', $repuesto) : route('repuestos.store') }}" class="form-section p-4">
    @csrf
    @if($repuesto->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach(['codigo' => 'Codigo', 'nombre' => 'Nombre'] as $field => $label)
            <div class="col-md-6"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" value="{{ old($field, $repuesto->$field) }}" class="form-control @error($field) is-invalid @enderror">@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        @endforeach
        <div class="col-md-6"><label class="form-label">Categoria</label><input name="categoria" value="{{ old('categoria', $repuesto->categoria) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Stock</label><input type="number" name="stock" value="{{ old('stock', $repuesto->stock ?? 0) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Stock minimo</label><input type="number" name="stock_minimo" value="{{ old('stock_minimo', $repuesto->stock_minimo ?? 5) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Precio</label><input type="number" step="0.01" name="precio" value="{{ old('precio', $repuesto->precio ?? 0) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select">@foreach(['activo','inactivo'] as $estado)<option value="{{ $estado }}" @selected(old('estado', $repuesto->estado ?? 'activo') === $estado)>{{ ucfirst($estado) }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Imagen</label><input type="file" name="imagen" accept="image/*" class="form-control"></div>
        <div class="col-12"><label class="form-label">Descripcion</label><textarea name="descripcion" class="form-control" rows="3">{{ old('descripcion', $repuesto->descripcion) }}</textarea></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('repuestos.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
