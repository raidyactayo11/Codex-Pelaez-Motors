<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Insumo;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\Venta;
use App\Models\Vehiculo;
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
            'totalVehiculos' => Vehiculo::count(),
            'totalTecnicos' => Tecnico::count(),
            'totalRepuestos' => Repuesto::count(),
            'totalInsumos' => Insumo::count(),
            'totalServicios' => OrdenServicio::count(),
            'serviciosPendientes' => OrdenServicio::where('estado', 'Pendiente')->count(),
            'serviciosEnProceso' => OrdenServicio::whereIn('estado', ['En diagnostico', 'En reparacion', 'Esperando repuestos', 'En Proceso'])->count(),
            'serviciosFinalizados' => OrdenServicio::whereIn('estado', ['Finalizado', 'Entregado'])->count(),
            'tecnicosActivos' => Tecnico::where('estado', 'activo')->count(),
            'tecnicosLibres' => Tecnico::where('estado', 'activo')->get()->filter(fn (Tecnico $tecnico) => $tecnico->disponibilidad === 'Libre')->count(),
            'tecnicosOcupados' => Tecnico::where('estado', 'activo')->get()->filter(fn (Tecnico $tecnico) => $tecnico->disponibilidad === 'Ocupado')->count(),
            'serviciosArchivados' => OrdenServicio::where('archivado', true)->count(),
            'ventasRealizadas' => Venta::count(),
            'ingresosDia' => Venta::whereDate('fecha', today())->sum('total'),
            'repuestosBajoStock' => Repuesto::bajoStock()->get(),
            'insumosBajoStock' => Insumo::bajoStock()->get(),
            'ventasMes' => $ventasMes,
            'ordenesPorEstado' => $ordenesPorEstado,
            'ventasUltimosMeses' => $ventasUltimosMeses,
        ]);
    }
}
