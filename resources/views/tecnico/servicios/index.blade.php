@extends('layouts.app')
@section('page-title', 'Mis servicios')
@section('content')
<div class="table-responsive bg-white shadow-sm rounded"><table class="table align-middle mb-0"><thead><tr><th>#</th><th>Cliente</th><th>Vehiculo</th><th>Estado</th><th>Ingreso</th><th></th></tr></thead><tbody>@forelse($servicios as $orden)<tr><td>{{ $orden->id }}</td><td>{{ $orden->cliente->nombre_completo }}</td><td>{{ $orden->vehiculo?->descripcion }}</td><td>{{ $orden->estado }}</td><td>{{ $orden->fecha_ingreso->format('d/m/Y') }}</td><td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('tecnico.servicios.show', $orden) }}"><i class="bi bi-pencil-square"></i></a></td></tr>@empty<tr><td colspan="6" class="text-center text-muted py-4">No tienes servicios asignados.</td></tr>@endforelse</tbody></table></div><div class="mt-3">{{ $servicios->links() }}</div>
@endsection
