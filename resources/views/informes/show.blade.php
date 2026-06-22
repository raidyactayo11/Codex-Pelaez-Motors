@extends('layouts.app')
@section('page-title', 'Informe tecnico #'.$informe->id)
@section('content')
@php($orden = $informe->ordenServicio)
<div class="card shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-3"><div><h2 class="h4 mb-0">Informe tecnico</h2><small>Orden #{{ $orden->id }}</small></div><strong>{{ $informe->fecha->format('d/m/Y') }}</strong></div>
    <p><strong>Cliente:</strong> {{ $orden->cliente->nombre_completo }}</p>
    <p><strong>Tecnico responsable:</strong> {{ $informe->tecnico?->nombre_completo ?? 'Sin asignar' }}</p>
    <dl class="row">
        <dt class="col-sm-3">Motivo</dt><dd class="col-sm-9">{{ $orden->motivo_ingreso }}</dd>
        <dt class="col-sm-3">Diagnostico</dt><dd class="col-sm-9">{{ $orden->diagnostico_tecnico }}</dd>
        <dt class="col-sm-3">Trabajo realizado</dt><dd class="col-sm-9">{{ $orden->trabajo_realizado }}</dd>
        <dt class="col-sm-3">Observaciones</dt><dd class="col-sm-9">{{ $orden->observaciones }}</dd>
        <dt class="col-sm-3">Estado final</dt><dd class="col-sm-9">{{ $informe->estado_final }}</dd>
    </dl>
    <h3 class="h6">Repuestos utilizados</h3>
    <ul>@forelse($orden->repuestos as $repuesto)<li>{{ $repuesto->nombre }} x{{ $repuesto->pivot->cantidad }}</li>@empty<li>No se usaron repuestos.</li>@endforelse</ul>
</div></div>
@endsection
