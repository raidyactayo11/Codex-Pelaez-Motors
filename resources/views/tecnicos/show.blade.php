@extends('layouts.app')
@section('page-title', 'Detalle tecnico')
@section('content')
<div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $tecnico->nombre_completo }}</h2><p>{{ $tecnico->especialidad }} | {{ $tecnico->correo }}</p><span class="badge badge-state">{{ $tecnico->estado }}</span></div></div>
<div class="card shadow-sm mt-3"><div class="card-header bg-white fw-semibold">Servicios asignados</div><div class="list-group list-group-flush">@foreach($tecnico->ordenesServicio as $orden)<a href="{{ route('ordenes.show', $orden) }}" class="list-group-item list-group-item-action">#{{ $orden->id }} - {{ $orden->cliente->nombre_completo }} - {{ $orden->estado }}</a>@endforeach</div></div>
@endsection
