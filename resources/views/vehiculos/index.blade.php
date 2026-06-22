@extends('layouts.app')
@section('page-title', 'Vehiculos')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="GET" class="d-flex gap-2"><input name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Buscar placa, marca o modelo"><button class="btn btn-dark"><i class="bi bi-search"></i></button></form>
    <a href="{{ route('vehiculos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo vehiculo</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Placa</th><th>Vehiculo</th><th>Cliente</th><th>Color</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>@forelse($vehiculos as $vehiculo)<tr><td>{{ $vehiculo->placa }}</td><td>{{ $vehiculo->marca }} {{ $vehiculo->modelo }} {{ $vehiculo->anio }}</td><td>{{ $vehiculo->cliente->nombre_completo }}</td><td>{{ $vehiculo->color }}</td><td class="text-end"><a class="btn btn-sm btn-outline-dark" href="{{ route('vehiculos.show', $vehiculo) }}"><i class="bi bi-clock-history"></i></a><a class="btn btn-sm btn-outline-primary" href="{{ route('vehiculos.edit', $vehiculo) }}"><i class="bi bi-pencil"></i></a><form class="d-inline" method="POST" action="{{ route('vehiculos.destroy', $vehiculo) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar vehiculo?')"><i class="bi bi-trash"></i></button></form></td></tr>@empty<tr><td colspan="5" class="text-center text-muted py-4">No hay vehiculos registrados.</td></tr>@endforelse</tbody>
    </table>
</div>
<div class="mt-3">{{ $vehiculos->links() }}</div>
@endsection
