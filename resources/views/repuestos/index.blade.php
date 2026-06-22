@extends('layouts.app')
@section('page-title', 'Repuestos')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="buscar" class="form-control" placeholder="Buscar codigo o nombre" value="{{ $buscar }}">
        <button class="btn btn-dark"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('repuestos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo repuesto</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Codigo</th><th>Repuesto</th><th>Stock</th><th>Precio</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($repuestos as $repuesto)
            <tr>
                <td>{{ $repuesto->codigo }}</td><td>{{ $repuesto->nombre }}</td><td><span class="badge {{ $repuesto->stock <= $repuesto->stock_minimo ? 'text-bg-warning' : 'text-bg-secondary' }}">{{ $repuesto->stock }}</span></td><td>S/ {{ number_format($repuesto->precio, 2) }}</td><td>{{ $repuesto->estado }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('repuestos.edit', $repuesto) }}"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="POST" action="{{ route('repuestos.destroy', $repuesto) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar repuesto?')"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">No hay repuestos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $repuestos->links() }}</div>
@endsection
