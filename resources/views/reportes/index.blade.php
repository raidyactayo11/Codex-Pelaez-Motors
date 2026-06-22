@extends('layouts.app')
@section('page-title', 'Reportes')
@section('content')
<form method="GET" class="form-section p-3 mb-3 row g-2 align-items-end">
    <div class="col-md-3"><label class="form-label">Desde</label><input type="date" name="desde" value="{{ $desde }}" class="form-control"></div>
    <div class="col-md-3"><label class="form-label">Hasta</label><input type="date" name="hasta" value="{{ $hasta }}" class="form-control"></div>
    <div class="col-md-4"><label class="form-label">Tecnico</label><select name="tecnico_id" class="form-select"><option value="">Todos</option>@foreach($tecnicos as $tecnico)<option value="{{ $tecnico->id }}" @selected(request('tecnico_id') == $tecnico->id)>{{ $tecnico->nombre_completo }}</option>@endforeach</select></div>
    <div class="col-md-2"><button class="btn btn-dark w-100"><i class="bi bi-funnel"></i> Filtrar</button></div>
</form>
<div class="row g-3">
    <div class="col-xl-6"><div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Servicios</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cliente</th><th>Tecnico</th><th>Estado</th><th>Ingreso</th></tr></thead><tbody>@foreach($servicios as $orden)<tr><td>{{ $orden->cliente->nombre_completo }}</td><td>{{ $orden->tecnico?->nombre_completo }}</td><td>{{ $orden->estado }}</td><td>{{ $orden->fecha_ingreso->format('d/m/Y') }}</td></tr>@endforeach</tbody></table></div></div></div>
    <div class="col-xl-6"><div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Ventas</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cliente</th><th>Fecha</th><th>Tipo</th><th>Total</th></tr></thead><tbody>@foreach($ventas as $venta)<tr><td>{{ $venta->cliente->nombre_completo }}</td><td>{{ $venta->fecha->format('d/m/Y') }}</td><td>{{ $venta->tipo }}</td><td>S/ {{ number_format($venta->total, 2) }}</td></tr>@endforeach</tbody></table></div></div></div>
    <div class="col-xl-6"><div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Repuestos mas vendidos</div><div class="list-group list-group-flush">@foreach($repuestosMasVendidos as $item)<div class="list-group-item d-flex justify-content-between"><span>{{ $item->descripcion }}</span><strong>{{ $item->cantidad_total }} und.</strong></div>@endforeach</div></div></div>
    <div class="col-xl-6"><div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Clientes frecuentes</div><div class="list-group list-group-flush">@foreach($clientesFrecuentes as $cliente)<div class="list-group-item d-flex justify-content-between"><span>{{ $cliente->nombre_completo }}</span><strong>{{ $cliente->ventas_count + $cliente->ordenes_servicio_count }} registros</strong></div>@endforeach</div></div></div>
</div>
@endsection
