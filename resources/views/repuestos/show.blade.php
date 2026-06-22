@extends('layouts.app')
@section('page-title', 'Detalle repuesto')
@section('content')
<div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $repuesto->nombre }}</h2><p>Codigo: {{ $repuesto->codigo }} | Categoria: {{ $repuesto->categoria }}</p><p>Stock: {{ $repuesto->stock }} | Precio: S/ {{ number_format($repuesto->precio, 2) }}</p>@if($repuesto->imagen)<img src="{{ asset('storage/'.$repuesto->imagen) }}" class="img-thumbnail" style="max-width:160px">@endif</div></div>
@endsection
