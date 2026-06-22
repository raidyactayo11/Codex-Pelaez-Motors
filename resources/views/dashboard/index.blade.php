@extends('layouts.app')

@section('title', 'Dashboard | PELAEZ MOTORS')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach([
        ['Clientes', $totalClientes, 'bi-people'],
        ['Tecnicos', $totalTecnicos, 'bi-person-gear'],
        ['Repuestos', $totalRepuestos, 'bi-nut'],
        ['Pendientes', $serviciosPendientes, 'bi-hourglass-split'],
        ['Finalizados', $serviciosFinalizados, 'bi-check2-circle'],
        ['Ventas del mes', 'S/ '.number_format($ventasMes, 2), 'bi-cash-coin'],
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
