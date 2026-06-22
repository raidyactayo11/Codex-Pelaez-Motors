<!doctype html>
<html lang="es">
<head><meta charset="utf-8"><title>Ficha tecnica #{{ $informe->id }}</title>@vite(['resources/css/app.scss', 'resources/js/app.js'])</head>
<body class="bg-white p-4">
@php($orden = $informe->ordenServicio)
<main class="container">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-3"><div><h1 class="h3">Ficha tecnica de servicio</h1><p>PELAEZ MOTORS S.A.C.</p></div><strong>{{ $informe->fecha->format('d/m/Y') }}</strong></div>
    <p><strong>Cliente:</strong> {{ $orden->cliente->nombre_completo }}</p><p><strong>Vehiculo:</strong> {{ $orden->vehiculo?->descripcion }}</p><p><strong>Tecnico:</strong> {{ $informe->tecnico?->nombre_completo }}</p>
    <dl class="row"><dt class="col-sm-3">Diagnostico</dt><dd class="col-sm-9">{{ $orden->diagnostico_tecnico }}</dd><dt class="col-sm-3">Trabajo realizado</dt><dd class="col-sm-9">{{ $orden->trabajo_realizado }}</dd><dt class="col-sm-3">Observaciones</dt><dd class="col-sm-9">{{ $orden->observaciones_finales ?: $orden->observaciones }}</dd><dt class="col-sm-3">Recomendaciones</dt><dd class="col-sm-9">{{ $orden->recomendaciones }}</dd></dl>
    <h2 class="h6">Materiales utilizados</h2><ul>@foreach($orden->repuestos as $repuesto)<li>{{ $repuesto->nombre }} x{{ $repuesto->pivot->cantidad }}</li>@endforeach @foreach($orden->insumos as $insumo)<li>{{ $insumo->nombre }} x{{ $insumo->pivot->cantidad }}</li>@endforeach</ul>
    @if($orden->firma_digital)<p><strong>Firma:</strong><br><img src="{{ asset('storage/'.$orden->firma_digital) }}" style="max-width: 180px;"></p>@endif
    <button class="btn btn-primary d-print-none" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir / Guardar PDF</button>
</main>
</body>
</html>
