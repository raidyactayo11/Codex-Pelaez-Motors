@extends('layouts.app')
@section('page-title', 'Comprobante interno #'.$venta->id)
@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
            <div><h2 class="h4 mb-0">PELAEZ MOTORS S.A.C.</h2><small class="text-muted">Comprobante interno de pago</small></div>
            <div class="text-end"><strong>#{{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</strong><br>{{ $venta->fecha->format('d/m/Y') }}</div>
        </div>
        <p><strong>Cliente:</strong> {{ $venta->cliente->nombre_completo }}</p>
        @if($venta->ordenServicio)<p><strong>Orden de servicio:</strong> #{{ $venta->ordenServicio->id }}</p>@endif
        <div class="table-responsive">
            <table class="table">
                <thead><tr><th>Detalle</th><th>Cantidad</th><th>Precio</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>@foreach($venta->detalles as $detalle)<tr><td>{{ $detalle->descripcion }}</td><td>{{ $detalle->cantidad }}</td><td>S/ {{ number_format($detalle->precio_unitario, 2) }}</td><td class="text-end">S/ {{ number_format($detalle->subtotal, 2) }}</td></tr>@endforeach</tbody>
            </table>
        </div>
        <div class="text-end fs-5"><div>Subtotal: S/ {{ number_format($venta->subtotal, 2) }}</div><strong>Total: S/ {{ number_format($venta->total, 2) }}</strong></div>
        <p class="mt-3"><strong>Metodo de pago:</strong> {{ $venta->pagos->first()?->metodo_pago }}</p>
        @if($venta->pagos->first()?->metodo_pago === 'yape')
            <p><strong>Estado Yape:</strong> {{ $venta->pagos->first()?->estado_yape }}</p>
            @if($venta->pagos->first()?->comprobante_yape)<img src="{{ asset('storage/'.$venta->pagos->first()->comprobante_yape) }}" class="img-thumbnail" style="max-width: 220px;">@endif
        @endif
        <div class="mt-3 d-flex gap-2"><a href="{{ route('ventas.imprimir', $venta) }}" class="btn btn-dark"><i class="bi bi-printer"></i> Vista previa / PDF</a></div>
    </div>
</div>
@endsection
