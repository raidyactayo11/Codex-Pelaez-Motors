@extends('layouts.app')
@section('page-title', 'Historial vehicular')
@section('content')
<div class="row g-3">
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $vehiculo->descripcion }}</h2><p class="mb-1"><strong>Cliente:</strong> {{ $vehiculo->cliente->nombre_completo }}</p><p class="mb-1"><strong>Color:</strong> {{ $vehiculo->color }}</p>@if($vehiculo->foto)<img class="img-fluid rounded mt-3" src="{{ asset('storage/'.$vehiculo->foto) }}">@endif</div></div></div>
    <div class="col-lg-8"><div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Servicios anteriores</div><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha</th><th>Tecnico</th><th>Diagnostico</th><th>Estado</th></tr></thead><tbody>@forelse($vehiculo->ordenesServicio as $orden)<tr><td>{{ $orden->fecha_ingreso->format('d/m/Y') }}</td><td>{{ $orden->tecnico?->nombre_completo }}</td><td>{{ $orden->diagnostico_tecnico }}</td><td>{{ $orden->estado }}</td></tr>@empty<tr><td colspan="4" class="text-muted text-center py-4">Sin historial tecnico.</td></tr>@endforelse</tbody></table></div></div></div>
</div>
@endsection
