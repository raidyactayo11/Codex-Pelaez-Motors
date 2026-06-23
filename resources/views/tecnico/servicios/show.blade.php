@extends('layouts.app')
@section('page-title', 'Servicio asignado #'.$orden->id)
@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Informacion recibida por administracion</div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Cliente</dt><dd class="col-sm-8">{{ $orden->cliente->nombre_completo }}</dd>
                    <dt class="col-sm-4">Vehiculo</dt><dd class="col-sm-8">{{ $orden->vehiculo?->descripcion ?? 'No asociado' }}</dd>
                    <dt class="col-sm-4">Tipo</dt><dd class="col-sm-8">{{ $orden->tipo_servicio }}</dd>
                    <dt class="col-sm-4">Motivo</dt><dd class="col-sm-8">{{ $orden->motivo_ingreso }}</dd>
                    <dt class="col-sm-4">Sintomas reportados</dt><dd class="col-sm-8">{{ $orden->sintomas_reportados ?: 'Sin registro' }}</dd>
                    <dt class="col-sm-4">Ingreso</dt><dd class="col-sm-8">{{ $orden->fecha_ingreso->format('d/m/Y') }}</dd>
                </dl>
                @if($orden->estado === 'Pendiente')
                    <form method="POST" action="{{ route('tecnico.servicios.iniciar', $orden) }}" class="mt-3">@csrf @method('PUT')<button class="btn btn-dark"><i class="bi bi-play-fill"></i> Iniciar servicio</button></form>
                @endif
            </div>
        </div>
        <form method="POST" enctype="multipart/form-data" action="{{ route('tecnico.servicios.update', $orden) }}" class="form-section p-4">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Estado</label><select name="estado" class="form-select">@foreach(['Pendiente','En Proceso'] as $estado)<option value="{{ $estado }}" @selected($orden->estado === $estado)>{{ $estado }}</option>@endforeach</select></div>
                @foreach(['diagnostico_tecnico'=>'Diagnostico inicial','trabajo_realizado'=>'Trabajo realizado','observaciones'=>'Observaciones','recomendaciones'=>'Recomendaciones','observaciones_finales'=>'Observaciones finales'] as $field=>$label)
                    <div class="col-12"><label class="form-label">{{ $label }}</label><textarea name="{{ $field }}" class="form-control" rows="3">{{ old($field, $orden->$field) }}</textarea></div>
                @endforeach
            </div>
            <hr><h2 class="h6">Materiales utilizados</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-check form-switch"><input type="checkbox" name="usa_repuestos" value="1" id="usa_repuestos" class="form-check-input" @checked($orden->repuestos->isNotEmpty())><span class="form-check-label">Se usaron repuestos</span></label>
                    <div id="panel-repuestos" class="mt-2">
                        @for($i = 0; $i < 5; $i++)
                            @php($actual = $orden->repuestos->get($i))
                            <div class="row g-2 mb-2"><div class="col-8"><select name="repuestos[{{ $i }}][id]" class="form-select"><option value="">Seleccionar repuesto</option>@foreach($repuestos as $repuesto)<option value="{{ $repuesto->id }}" @selected($actual?->id === $repuesto->id)>{{ $repuesto->nombre }} ({{ $repuesto->stock }})</option>@endforeach</select></div><div class="col-4"><input type="number" name="repuestos[{{ $i }}][cantidad]" min="1" value="{{ $actual?->pivot?->cantidad }}" class="form-control" placeholder="Cant."></div></div>
                        @endfor
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-check form-switch"><input type="checkbox" name="usa_insumos" value="1" id="usa_insumos" class="form-check-input" @checked($orden->insumos->isNotEmpty())><span class="form-check-label">Se usaron insumos</span></label>
                    <div id="panel-insumos" class="mt-2">
                        @for($i = 0; $i < 5; $i++)
                            @php($actualInsumo = $orden->insumos->get($i))
                            <div class="row g-2 mb-2"><div class="col-8"><select name="insumos[{{ $i }}][id]" class="form-select"><option value="">Seleccionar insumo</option>@foreach($insumos as $insumo)<option value="{{ $insumo->id }}" @selected($actualInsumo?->id === $insumo->id)>{{ $insumo->nombre }} ({{ $insumo->stock }})</option>@endforeach</select></div><div class="col-4"><input type="number" name="insumos[{{ $i }}][cantidad]" min="1" value="{{ $actualInsumo?->pivot?->cantidad }}" class="form-control" placeholder="Cant."></div></div>
                        @endfor
                    </div>
                </div>
            </div>
            <hr><h2 class="h6">Evidencias fotograficas</h2>
            <div class="row g-2">@foreach(['antes','durante','despues'] as $i=>$tipo)<div class="col-md-3"><input name="evidencias[{{ $i }}][tipo]" value="{{ $tipo }}" class="form-control" readonly></div><div class="col-md-5"><input type="file" name="evidencias[{{ $i }}][imagen]" class="form-control" accept="image/*"></div><div class="col-md-4"><input name="evidencias[{{ $i }}][descripcion]" class="form-control" placeholder="Descripcion"></div>@endforeach</div>
            <button class="btn btn-primary mt-4"><i class="bi bi-save"></i> Actualizar servicio</button>
        </form>
        <form method="POST" action="{{ route('tecnico.servicios.finalizar', $orden) }}" class="form-section p-4 mt-3">
            @csrf @method('PUT')
            <h2 class="h6">Culminacion del servicio</h2>
            <input type="hidden" name="diagnostico_tecnico" value="{{ $orden->diagnostico_tecnico }}">
            <input type="hidden" name="trabajo_realizado" value="{{ $orden->trabajo_realizado }}">
            <input type="hidden" name="observaciones_finales" value="{{ $orden->observaciones_finales }}">
            <input type="hidden" name="recomendaciones" value="{{ $orden->recomendaciones }}">
            <button class="btn btn-success" onclick="return confirm('Finalizar este {{ strtolower($orden->tipo_servicio) }}?')"><i class="bi bi-check2-circle"></i> Fin de {{ strtolower($orden->tipo_servicio) }}</button>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm mb-3"><div class="card-body"><h2 class="h5">{{ $orden->vehiculo?->descripcion }}</h2><p class="mb-1"><strong>Cliente:</strong> {{ $orden->cliente->nombre_completo }}</p><p class="mb-1"><strong>Motivo:</strong> {{ $orden->motivo_ingreso }}</p></div></div>
        <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Materiales utilizados</div><div class="list-group list-group-flush">@foreach($orden->repuestos as $repuesto)<div class="list-group-item">{{ $repuesto->nombre }} x{{ $repuesto->pivot->cantidad }}</div>@endforeach @foreach($orden->insumos as $insumo)<div class="list-group-item">{{ $insumo->nombre }} x{{ $insumo->pivot->cantidad }}</div>@endforeach</div></div>
        <div class="card shadow-sm mb-3"><div class="card-header bg-white fw-semibold">Galeria</div><div class="card-body row g-2">@foreach($orden->evidencias as $evidencia)<div class="col-6"><img class="img-fluid rounded border" src="{{ asset('storage/'.$evidencia->imagen) }}"><small class="text-muted">{{ $evidencia->tipo }}</small></div>@endforeach</div></div>
        <div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Historial del vehiculo</div><div class="list-group list-group-flush">@foreach($orden->vehiculo?->ordenesServicio ?? [] as $historial)<div class="list-group-item"><strong>{{ $historial->fecha_ingreso->format('d/m/Y') }}</strong><br>{{ $historial->diagnostico_tecnico ?: 'Sin diagnostico' }}</div>@endforeach</div></div>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const pairs = [
        [document.getElementById('usa_repuestos'), document.getElementById('panel-repuestos')],
        [document.getElementById('usa_insumos'), document.getElementById('panel-insumos')],
    ];
    pairs.forEach(([toggle, panel]) => {
        const sync = () => panel.classList.toggle('d-none', !toggle.checked);
        toggle.addEventListener('change', sync);
        sync();
    });
});
</script>
@endsection
