@extends('layouts.app')
@section('page-title', 'Orden #'.$orden->id)
@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h5">{{ $orden->cliente->nombre_completo }}</h2>
            <p class="text-muted mb-1">Vehiculo: {{ $orden->vehiculo?->descripcion ?? 'No asociado' }}</p>
            <p class="text-muted mb-1">Tecnico: {{ $orden->tecnico?->nombre_completo ?? 'Sin asignar' }}</p>
            <p><span class="badge badge-state">{{ $orden->estado }}</span></p>
            <dl class="row">
                <dt class="col-sm-4">Motivo</dt><dd class="col-sm-8">{{ $orden->motivo_ingreso }}</dd>
                <dt class="col-sm-4">Sintomas reportados</dt><dd class="col-sm-8">{{ $orden->sintomas_reportados ?: 'Sin registro' }}</dd>
                <dt class="col-sm-4">Diagnostico</dt><dd class="col-sm-8">{{ $orden->diagnostico_tecnico }}</dd>
                <dt class="col-sm-4">Trabajo realizado</dt><dd class="col-sm-8">{{ $orden->trabajo_realizado }}</dd>
                <dt class="col-sm-4">Observaciones</dt><dd class="col-sm-8">{{ $orden->observaciones }}</dd>
                <dt class="col-sm-4">Recomendaciones</dt><dd class="col-sm-8">{{ $orden->recomendaciones }}</dd>
            </dl>
            <h3 class="h6">Evidencias</h3>
            <div class="row g-2">@foreach($orden->evidencias as $evidencia)<div class="col-md-4"><img class="img-fluid rounded border" src="{{ asset('storage/'.$evidencia->imagen) }}"><small class="d-block text-muted">{{ ucfirst($evidencia->tipo) }} - {{ $evidencia->descripcion }}</small></div>@endforeach</div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body">
            <h3 class="h6">Repuestos usados</h3>
            @foreach($orden->repuestos as $repuesto)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $repuesto->nombre }} x{{ $repuesto->pivot->cantidad }}</span><strong>S/ {{ number_format($repuesto->pivot->subtotal, 2) }}</strong></div>
            @endforeach
            @foreach($orden->insumos as $insumo)
                <div class="d-flex justify-content-between border-bottom py-2"><span>{{ $insumo->nombre }} x{{ $insumo->pivot->cantidad }}</span><strong>S/ {{ number_format($insumo->pivot->subtotal, 2) }}</strong></div>
            @endforeach
            <div class="d-flex justify-content-between pt-3"><span>Mano de obra</span><strong>S/ {{ number_format($orden->costo_mano_obra, 2) }}</strong></div>
            <div class="d-flex justify-content-between fs-5 pt-2"><span>Total</span><strong>S/ {{ number_format($orden->totalServicio(), 2) }}</strong></div>
            @if(in_array($orden->estado, ['Finalizado', 'Entregado']) && ! $orden->informeTecnico)
                <form method="POST" action="{{ route('ordenes.informe.store', $orden) }}" class="mt-3">@csrf<button class="btn btn-primary w-100"><i class="bi bi-file-earmark-medical"></i> Generar informe</button></form>
            @endif
            @if(in_array($orden->estado, ['Finalizado', 'Entregado']) && ! $orden->archivado)
                <form method="POST" action="{{ route('ordenes.archivar', $orden) }}" class="mt-2">@csrf @method('PUT')<button class="btn btn-outline-dark w-100"><i class="bi bi-archive"></i> Archivar en historial</button></form>
            @endif
        </div></div>
    </div>
</div>
@endsection
