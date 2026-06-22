@extends('layouts.app')
@section('page-title', 'Tecnicos')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET">
        <input name="buscar" class="form-control" placeholder="Buscar tecnico" value="{{ $buscar }}">
        <button class="btn btn-dark"><i class="bi bi-search"></i></button>
    </form>
    <a href="{{ route('tecnicos.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Nuevo tecnico</a>
</div>
<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table align-middle mb-0">
        <thead><tr><th>Tecnico</th><th>Especialidad</th><th>Telefono</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        @forelse($tecnicos as $tecnico)
            <tr>
                <td>{{ $tecnico->nombre_completo }}</td><td>{{ $tecnico->especialidad }}</td><td>{{ $tecnico->telefono }}</td><td><span class="badge badge-state">{{ $tecnico->estado }}</span></td>
                <td class="text-end">
                    <a class="btn btn-sm btn-outline-primary" href="{{ route('tecnicos.edit', $tecnico) }}"><i class="bi bi-pencil"></i></a>
                    <form class="d-inline" method="POST" action="{{ route('tecnicos.destroy', $tecnico) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" onclick="return confirm('Eliminar tecnico?')"><i class="bi bi-trash"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-center text-muted py-4">No hay tecnicos registrados.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $tecnicos->links() }}</div>
@endsection
