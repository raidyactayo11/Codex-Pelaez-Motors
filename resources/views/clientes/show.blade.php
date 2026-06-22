@extends('layouts.app')
@section('page-title', 'Detalle de cliente')
@section('content')
<div class="card shadow-sm mb-3"><div class="card-body"><h2 class="h5">{{ $cliente->nombre_completo }}</h2><p>DNI: {{ $cliente->dni }}</p><p>Telefono: {{ $cliente->telefono }} | Correo: {{ $cliente->email }}</p>@if($cliente->foto)<img src="{{ asset('storage/'.$cliente->foto) }}" class="img-thumbnail" style="max-width:160px">@endif</div></div>
<div class="card shadow-sm"><div class="card-header bg-white fw-semibold">Vehiculos</div><div class="list-group list-group-flush">@foreach($cliente->vehiculos as $vehiculo)<a class="list-group-item list-group-item-action" href="{{ route('vehiculos.show', $vehiculo) }}">{{ $vehiculo->descripcion }} - {{ $vehiculo->ordenesServicio->count() }} servicios</a>@endforeach</div></div>
@endsection
