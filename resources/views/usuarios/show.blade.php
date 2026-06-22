@extends('layouts.app')
@section('page-title', 'Detalle usuario')
@section('content')
<div class="card shadow-sm"><div class="card-body"><h2 class="h5">{{ $usuario->name }}</h2><p>{{ $usuario->email }} | {{ $usuario->username }}</p><span class="badge badge-state">{{ $usuario->role }}</span></div></div>
@endsection
