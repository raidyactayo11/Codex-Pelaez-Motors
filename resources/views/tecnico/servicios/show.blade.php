@extends('layouts.app')
@section('page-title', 'Servicio asignado #'.$orden->id)
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <form method="POST" enctype="multipart/form-data" action="{{ route('tecnico.servicios.update', $orden) }}" class="form-section p-4">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Estado</label><select name="estado" class="form-select">@foreach(['Pendiente','En Proceso','Finalizado'] as $estado)<option value="{{ $estado }}" @selected($orden->estado === $estado)>{{ $estado }}</option>@endforeach</select></div>
                @foreach(['diagnostico_tecnico'=>'Diagnostico inicial','trabajo_realizado'=>'Trabajo realizado','observaciones'=>'Observaciones','recomendaciones'=>'Recomendaciones','observaciones_finales'=>'Observaciones finales'] as $field=>$label)
                    <div class="col-12"><label class="form-label">{{ $label }}</label><textarea name="{{ $field }}" class="form-control" rows="3">{{ old($field, $orden->$field) }}</textarea></div>
                @endforeach
            </div>
            <hr><h2 class="h6">Evidencias fotograficas</h2>
            <div class="row g-2">@foreach(['antes','durante','despues'] as $i=>$tipo)<div class="col-md-3"><input name="evidencias[{{ $i }}][tipo]" value="{{ $tipo }}" class="form-control" readonly></div><div class="col-md-5"><input type="file" name="evidencias[{{ $i }}][imagen]" class="form-control" accept="image/*"></div><div class="col-md-4"><input name="evidencias[{{ $i }}][descripcion]" class="form-control" placeholder="Descripcion"></div>@endforeach</div>
            <button class="btn btn-primary mt-4"><i class="bi bi-save"></i> Actualizar servicio</button>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body"><h2 class="h5">{{ $orden->vehiculo?->descripcion }}</h2><p class="mb-1"><strong>Cliente:</strong> {{ $orden->cliente->nombre_completo }}</p><p class="mb-1"><strong>Motivo:</strong> {{ $orden->motivo_ingreso }}</p></div></div>
        <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Materiales utilizados</div><div class="list-group list-group-flush">@foreach($orden->repuestos as $repuesto)<div class="list-group-item">{{ $repuesto->nombre }} x{{ $repuesto->pivot->cantidad }}</div>@endforeach @foreach($orden->insumos as $insumo)<div class="list-group-item">{{ $insumo->nombre }} x{{ $insumo->pivot->cantidad }}</div>@endforeach</div></div>
        <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Galeria</div><div class="card-body row g-2">@foreach($orden->evidencias as $evidencia)<div class="col-6"><img class="img-fluid rounded border" src="{{ asset('storage/'.$evidencia->imagen) }}"><small class="text-muted">{{ $evidencia->tipo }}</small></div>@endforeach</div></div>
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Historial del vehiculo</div><div class="list-group list-group-flush">@foreach($orden->vehiculo?->ordenesServicio ?? [] as $historial)<div class="list-group-item"><strong>{{ $historial->fecha_ingreso->format('d/m/Y') }}</strong><br>{{ $historial->diagnostico_tecnico ?: 'Sin diagnostico' }}</div>@endforeach</div></div>
    </div>
</div>
@endsection
