@extends('layouts.app')
@section('page-title', 'Ventas')
@section('content')
<div class="text-end mb-3"><a href="{{ route('ventas.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nueva venta</a></div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Cliente</th><th>Fecha</th><th>Tipo</th><th>Total</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($ventas as $venta)
            <tr><td>{{ $venta->id }}</td><td>{{ $venta->cliente->nombre_completo }}</td><td>{{ $venta->fecha->format('d/m/Y') }}</td><td>{{ $venta->tipo }}</td><td>S/ {{ number_format($venta->total, 2) }}</td><td>{{ $venta->estado }}</td><td class="text-end"><a class="btn btn-sm btn-outline-dark" href="{{ route('ventas.show', $venta) }}"><i class="bi bi-receipt"></i></a></td></tr>
        @empty
            <tr><td colspan="7" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $ventas->links() }}</div>
@endsection
