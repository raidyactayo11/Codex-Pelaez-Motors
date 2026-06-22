@extends('layouts.app')
@section('page-title', $vehiculo->exists ? 'Editar vehiculo' : 'Registrar vehiculo')
@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $vehiculo->exists ? route('vehiculos.update', $vehiculo) : route('vehiculos.store') }}" class="form-section p-4">
    @csrf @if($vehiculo->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Cliente</label><select name="cliente_id" class="form-select">@foreach($clientes as $cliente)<option value="{{ $cliente->id }}" @selected(old('cliente_id', $vehiculo->cliente_id) == $cliente->id)>{{ $cliente->nombre_completo }}</option>@endforeach</select></div>
        @foreach(['placa'=>'Placa','marca'=>'Marca','modelo'=>'Modelo','anio'=>'Anio','color'=>'Color'] as $field=>$label)
            <div class="col-md-{{ $field === 'placa' ? '6' : '4' }}"><label class="form-label">{{ $label }}</label><input name="{{ $field }}" value="{{ old($field, $vehiculo->$field) }}" class="form-control"></div>
        @endforeach
        <div class="col-md-8"><label class="form-label">Foto</label><input type="file" name="foto" class="form-control" accept="image/*"></div>
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('vehiculos.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
