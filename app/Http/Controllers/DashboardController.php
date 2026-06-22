<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\Venta;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $ventasMes = Venta::whereMonth('fecha', now()->month)->whereYear('fecha', now()->year)->sum('total');

        $ordenesPorEstado = OrdenServicio::query()
            ->selectRaw('estado, count(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        $ventasUltimosMeses = Venta::query()
            ->selectRaw("DATE_FORMAT(fecha, '%Y-%m') as mes, sum(total) as total")
            ->where('fecha', '>=', Carbon::now()->subMonths(5)->startOfMonth())
            ->groupBy('mes')
            ->orderBy('mes')
            ->pluck('total', 'mes');

        return view('dashboard.index', [
            'totalClientes' => Cliente::count(),
            'totalTecnicos' => Tecnico::count(),
            'totalRepuestos' => Repuesto::count(),
            'serviciosPendientes' => OrdenServicio::whereNotIn('estado', ['Finalizado', 'Entregado'])->count(),
            'serviciosFinalizados' => OrdenServicio::whereIn('estado', ['Finalizado', 'Entregado'])->count(),
            'repuestosBajoStock' => Repuesto::bajoStock()->get(),
            'ventasMes' => $ventasMes,
            'ordenesPorEstado' => $ordenesPorEstado,
            'ventasUltimosMeses' => $ventasUltimosMeses,
        ]);
    }
}
