@extends('layouts.app')
@section('page-title', 'Informes tecnicos')
@section('content')
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Orden</th><th>Cliente</th><th>Tecnico</th><th>Fecha</th><th>Estado final</th><th></th></tr></thead>
        <tbody>@forelse($informes as $informe)<tr><td>{{ $informe->id }}</td><td>#{{ $informe->orden_servicio_id }}</td><td>{{ $informe->ordenServicio->cliente->nombre_completo }}</td><td>{{ $informe->tecnico?->nombre_completo }}</td><td>{{ $informe->fecha->format('d/m/Y') }}</td><td>{{ $informe->estado_final }}</td><td class="text-end"><a class="btn btn-sm btn-outline-dark" href="{{ route('informes.show', $informe) }}"><i class="bi bi-eye"></i></a></td></tr>@empty<tr><td colspan="7" class="text-center text-muted py-4">No hay informes generados.</td></tr>@endforelse</tbody>
    </table>
</div>
<div class="mt-3">{{ $informes->links() }}</div>
@endsection
