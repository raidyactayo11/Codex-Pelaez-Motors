@extends('layouts.app')
@section('page-title', 'Registrar venta')
@section('content')
<form method="POST" action="{{ route('ventas.store') }}" class="form-section p-4">
    @csrf
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label">Cliente</label><select name="cliente_id" class="form-select">@foreach($clientes as $cliente)<option value="{{ $cliente->id }}">{{ $cliente->nombre_completo }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label">Orden asociada</label><select name="orden_servicio_id" class="form-select"><option value="">Venta independiente</option>@foreach($ordenes as $orden)<option value="{{ $orden->id }}">#{{ $orden->id }} - {{ $orden->cliente->nombre_completo }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label">Fecha</label><input type="date" name="fecha" value="{{ now()->format('Y-m-d') }}" class="form-control"></div>
        <div class="col-md-2"><label class="form-label">Tipo</label><select name="tipo" class="form-select"><option value="repuestos">Repuestos</option><option value="servicio">Servicio</option><option value="mixto">Mixto</option></select></div>
        <div class="col-md-4"><label class="form-label">Metodo de pago</label><select name="metodo_pago" class="form-select">@foreach(['efectivo','tarjeta','transferencia','yape','plin'] as $metodo)<option value="{{ $metodo }}">{{ ucfirst($metodo) }}</option>@endforeach</select></div>
    </div>
    <hr>
    <h2 class="h6">Detalle</h2>
    <div class="row g-2">
        @for($i = 0; $i < 6; $i++)
            <div class="col-md-4"><select name="detalles[{{ $i }}][repuesto_id]" class="form-select"><option value="">Servicio / item manual</option>@foreach($repuestos as $repuesto)<option value="{{ $repuesto->id }}">{{ $repuesto->nombre }} - S/ {{ number_format($repuesto->precio, 2) }}</option>@endforeach</select></div>
            <div class="col-md-4"><input name="detalles[{{ $i }}][descripcion]" class="form-control" placeholder="Descripcion"></div>
            <div class="col-md-2"><input type="number" min="1" name="detalles[{{ $i }}][cantidad]" class="form-control" placeholder="Cant."></div>
            <div class="col-md-2"><input type="number" step="0.01" min="0" name="detalles[{{ $i }}][precio_unitario]" class="form-control" placeholder="Precio"></div>
        @endfor
    </div>
    <div class="mt-4 d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-save"></i> Registrar venta</button><a href="{{ route('ventas.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
