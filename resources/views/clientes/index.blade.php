@extends('layouts.app')
@section('page-title', 'Clientes')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="buscar" class="form-control" placeholder="Buscar por DNI o nombre" value="{{ $buscar }}">
        <button class="btn btn-dark"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('clientes.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo cliente</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>DNI</th><th>Cliente</th><th>Telefono</th><th>Email</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($clientes as $cliente)
            <tr>
                <td>{{ $cliente->dni }}</td><td>{{ $cliente->nombre_completo }}</td><td>{{ $cliente->telefono }}</td><td>{{ $cliente->email }}</td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('clientes.edit', $cliente) }}"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="POST" action="{{ route('clientes.destroy', $cliente) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar cliente?')"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No hay clientes registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $clientes->links() }}</div>
@endsection
