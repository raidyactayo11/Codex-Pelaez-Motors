@extends('layouts.app')
@section('page-title', 'Detalle insumo')
@section('content')
<div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $insumo->nombre }}</h2><p>Stock: {{ $insumo->stock }} | Precio: S/ {{ number_format($insumo->precio, 2) }}</p>@if($insumo->imagen)<img src="{{ asset('storage/'.$insumo->imagen) }}" class="img-thumbnail" style="max-width:160px">@endif</div></div>
@endsection
