@extends('layouts.app')
@section('page-title', 'Panel tecnico')
@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Servicios asignados', $serviciosAsignados, 'bi-clipboard-check'],
        ['Pendientes', $serviciosPendientes, 'bi-hourglass'],
        ['Completados', $serviciosCompletados, 'bi-check-circle'],
        ['Vehiculos atendidos', $vehiculosAtendidos, 'bi-car-front'],
    ] as [$label, $value, $icon])
        <div class="col-md-3"><div class="card stat-card shadow-sm"><div class="card-body d-flex justify-content-between"><div><small>{{ $label }}</small><div class="h3">{{ $value }}</div></div><i class="bi {{ $icon }} fs-1 text-primary"></i></div></div></div>
    @endforeach
</div>
<div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Servicios recientes</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Cliente</th><th>Vehiculo</th><th>Estado</th><th></th></tr></thead><tbody>@forelse($servicios as $orden)<tr><td>{{ $orden->cliente->nombre_completo }}</td><td>{{ $orden->vehiculo?->descripcion }}</td><td>{{ $orden->estado }}</td><td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('tecnico.servicios.show', $orden) }}">Abrir</a></td></tr>@empty<tr><td colspan="4" class="text-center text-muted py-4">No tienes servicios asignados.</td></tr>@endforelse</tbody></table></div></div>
@endsection
