@extends('layouts.app')
@section('page-title', $orden->exists ? 'Editar orden' : 'Registrar orden')
@section('content')
<form method="POST" action="{{ $orden->exists ? route('ordenes.update', $orden) : route('ordenes.store') }}" class="form-section p-4">
    @csrf
    @if($orden->exists) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-md-6"><label class="form-label">Cliente</label><select name="cliente_id" class="form-select">@foreach($clientes as $cliente)<option value="{{ $cliente->id }}" @selected(old('cliente_id', $orden->cliente_id) == $cliente->id)>{{ $cliente->nombre_completo }}</option>@endforeach</select></div>
        <div class="col-md-6"><label class="form-label">Tecnico asignado</label><select name="tecnico_id" class="form-select"><option value="">Sin asignar</option>@foreach($tecnicos as $tecnico)<option value="{{ $tecnico->id }}" @selected(old('tecnico_id', $orden->tecnico_id) == $tecnico->id)>{{ $tecnico->nombre_completo }} - {{ $tecnico->especialidad }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Fecha ingreso</label><input type="date" name="fecha_ingreso" value="{{ old('fecha_ingreso', optional($orden->fecha_ingreso)->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Fecha salida</label><input type="date" name="fecha_salida" value="{{ old('fecha_salida', optional($orden->fecha_salida)->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Estado</label><select name="estado" class="form-select">@foreach(['Pendiente','En diagnostico','En reparacion','Esperando repuestos','Finalizado','Entregado'] as $estado)<option value="{{ $estado }}" @selected(old('estado', $orden->estado ?? 'Pendiente') === $estado)>{{ $estado }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Costo mano de obra</label><input type="number" step="0.01" name="costo_mano_obra" value="{{ old('costo_mano_obra', $orden->costo_mano_obra ?? 0) }}" class="form-control"></div>
        @foreach(['motivo_ingreso' => 'Motivo de ingreso', 'diagnostico_tecnico' => 'Diagnostico tecnico', 'trabajo_realizado' => 'Trabajo realizado', 'observaciones' => 'Observaciones'] as $field => $label)
            <div class="col-md-6"><label class="form-label">{{ $label }}</label><textarea name="{{ $field }}" class="form-control" rows="3">{{ old($field, $orden->$field) }}</textarea></div>
        @endforeach
    </div>
    <hr>
    <h2 class="h6">Repuestos utilizados</h2>
    <div class="row g-2">
        @for($i = 0; $i < 5; $i++)
            @php $actual = $orden->exists ? $orden->repuestos->get($i) : null; @endphp
            <div class="col-md-8"><select name="repuestos[{{ $i }}][id]" class="form-select"><option value="">Seleccionar repuesto</option>@foreach($repuestos as $repuesto)<option value="{{ $repuesto->id }}" @selected(optional($actual)->id === $repuesto->id)>{{ $repuesto->codigo }} - {{ $repuesto->nombre }} (stock {{ $repuesto->stock }})</option>@endforeach</select></div>
            <div class="col-md-4"><input type="number" name="repuestos[{{ $i }}][cantidad]" min="1" value="{{ $actual?->pivot?->cantidad }}" class="form-control" placeholder="Cantidad"></div>
        @endfor
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Guardar</button><a href="{{ route('ordenes.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
