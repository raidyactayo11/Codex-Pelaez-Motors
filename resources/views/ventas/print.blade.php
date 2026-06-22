<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Comprobante #{{ $venta->id }}</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-white p-4">
<main class="container bg-white">
    <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
        <div><h1 class="h3">PELAEZ MOTORS S.A.C.</h1><p class="mb-0">Comprobante interno de pago</p></div>
        <div class="text-end"><strong>#{{ str_pad($venta->id, 6, '0', STR_PAD_LEFT) }}</strong><br>{{ $venta->fecha->format('d/m/Y') }}</div>
    </div>
    <p><strong>Cliente:</strong> {{ $venta->cliente->nombre_completo }}</p>
    <p><strong>Vehiculo:</strong> {{ $venta->ordenServicio?->vehiculo?->descripcion ?? 'No asociado' }}</p>
    <p><strong>Servicio:</strong> {{ $venta->ordenServicio?->tipo_servicio ?? 'Venta de repuestos' }}</p>
    <table class="table table-bordered"><thead><tr><th>Detalle</th><th>Cantidad</th><th>Precio</th><th>Total</th></tr></thead><tbody>@foreach($venta->detalles as $detalle)<tr><td>{{ $detalle->descripcion }}</td><td>{{ $detalle->cantidad }}</td><td>S/ {{ number_format($detalle->precio_unitario, 2) }}</td><td>S/ {{ number_format($detalle->subtotal, 2) }}</td></tr>@endforeach</tbody></table>
    <div class="text-end fs-4"><strong>Total: S/ {{ number_format($venta->total, 2) }}</strong></div>
    <p><strong>Metodo de pago:</strong> {{ $venta->pagos->first()?->metodo_pago }}</p>
    <button class="btn btn-primary d-print-none" onclick="window.print()"><i class="bi bi-printer"></i> Imprimir / Guardar PDF</button>
</main>
</body>
</html>
