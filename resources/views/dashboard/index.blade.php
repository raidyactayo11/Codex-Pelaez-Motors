@extends('layouts.app')

@section('title', 'Dashboard | PELAEZ MOTORS')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Clientes', $totalClientes, 'bi-people'],
        ['Vehiculos', $totalVehiculos, 'bi-car-front'],
        ['Servicios', $totalServicios, 'bi-clipboard2-pulse'],
        ['Pendientes', $serviciosPendientes, 'bi-hourglass-split'],
        ['En proceso', $serviciosEnProceso, 'bi-gear-wide-connected'],
        ['Finalizados', $serviciosFinalizados, 'bi-check2-circle'],
        ['Archivados', $serviciosArchivados, 'bi-archive'],
        ['Tecnicos activos', $tecnicosActivos, 'bi-person-gear'],
        ['Tecnicos libres', $tecnicosLibres, 'bi-person-check'],
        ['Tecnicos ocupados', $tecnicosOcupados, 'bi-person-fill-lock'],
        ['Repuestos stock', $totalRepuestos, 'bi-nut'],
        ['Insumos stock', $totalInsumos, 'bi-droplet'],
        ['Ventas', $ventasRealizadas, 'bi-receipt'],
        ['Ingresos dia', 'S/ '.number_format($ingresosDia, 2), 'bi-cash'],
        ['Ingresos mes', 'S/ '.number_format($ventasMes, 2), 'bi-cash-coin'],
    ] as [$label, $value, $icon])
        <div class="col-12 col-md-6 col-xl-4">
            <article class="card stat-card shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">{{ $label }}</small>
                        <div class="h3 mb-0">{{ $value }}</div>
                    </div>
                    <i class="bi {{ $icon }} fs-1 text-primary"></i>
                </div>
            </article>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Ventas recientes por mes</div>
            <div class="card-body">
                <canvas id="ventasChart" height="130"></canvas>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-semibold">Repuestos con bajo stock</div>
            <div class="list-group list-group-flush">
                @forelse($repuestosBajoStock as $repuesto)
                    <div class="list-group-item d-flex justify-content-between">
                        <span>{{ $repuesto->nombre }}</span>
                        <span class="badge text-bg-warning">{{ $repuesto->stock }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-muted">No hay alertas de stock.</div>
                @endforelse
            </div>
        </div>
        <div class="card shadow-sm mt-3">
            <div class="card-header bg-white fw-semibold">Insumos con bajo stock</div>
            <div class="list-group list-group-flush">
                @forelse($insumosBajoStock as $insumo)
                    <div class="list-group-item d-flex justify-content-between"><span>{{ $insumo->nombre }}</span><span class="badge text-bg-warning">{{ $insumo->stock }}</span></div>
                @empty
                    <div class="list-group-item text-muted">No hay alertas de insumos.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('ventasChart'), {
        type: 'line',
        data: {
            labels: @json($ventasUltimosMeses->keys()),
            datasets: [{ label: 'Ventas S/', data: @json($ventasUltimosMeses->values()), borderColor: '#0d6efd', backgroundColor: 'rgba(13,110,253,.12)', tension: .35, fill: true }]
        }
    });
});
</script>
@endsection
