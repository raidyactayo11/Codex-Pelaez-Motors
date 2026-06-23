@extends('layouts.app')
@section('page-title', 'Ordenes de servicio')
@section('content')
<div class="text-end mb-3"><a href="{{ route('ordenes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva orden</a></div>
<div class="table-responsive bg-white shadow-sm rounded">
    <div class="p-3 text-end"><a href="{{ route('ordenes.archivadas') }}" class="btn btn-outline-dark btn-sm"><i class="bi bi-archive"></i> Ver archivados</a></div>
    <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Cliente</th><th>Tecnico</th><th>Ingreso</th><th>Estado</th><th>Total</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($ordenes as $orden)
            <tr>
                <td>{{ $orden->id }}</td><td>{{ $orden->cliente->nombre_completo }}<br><small class="text-muted">{{ $orden->vehiculo?->descripcion }}</small></td><td>{{ $orden->tecnico?->nombre_completo ?? 'Sin asignar' }}</td><td>{{ $orden->fecha_ingreso->format('d/m/Y') }}</td><td><span class="badge badge-state">{{ $orden->estado }}</span></td><td>S/ {{ number_format($orden->costo_mano_obra, 2) }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-dark" href="{{ route('ordenes.show', $orden) }}"><i class="bi bi-eye"></i></a>
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('ordenes.edit', $orden) }}"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="POST" action="{{ route('ordenes.destroy', $orden) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar orden?')"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No hay ordenes registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $ordenes->links() }}</div>
@endsection
