@extends('layouts.app')
@section('page-title', 'Servicios archivados')
@section('content')
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Cliente / Vehiculo</th><th>Tecnico</th><th>Finalizado</th><th>Archivado</th><th></th></tr></thead>
        <tbody>
        @forelse($ordenes as $orden)
            <tr>
                <td>{{ $orden->id }}</td>
                <td>{{ $orden->cliente->nombre_completo }}<br><small class="text-muted">{{ $orden->vehiculo?->descripcion }}</small></td>
                <td>{{ $orden->tecnico?->nombre_completo }}</td>
                <td>{{ $orden->fecha_salida?->format('d/m/Y') }}</td>
                <td>{{ $orden->fecha_archivado?->format('d/m/Y H:i') }}</td>
                <td class="text-end"><a class="btn btn-sm btn-outline-dark" href="{{ route('ordenes.show', $orden) }}"><i class="bi bi-eye"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No hay servicios archivados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $ordenes->links() }}</div>
@endsection
