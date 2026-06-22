<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\OrdenServicio;
use App\Models\Tecnico;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReporteController extends Controller
{
    public function index(Request $request): View
    {
        $desde = $request->date('desde')?->toDateString();
        $hasta = $request->date('hasta')?->toDateString();

        $servicios = OrdenServicio::with(['cliente', 'tecnico'])
            ->when($desde, fn ($query) => $query->whereDate('fecha_ingreso', '>=', $desde))
            ->when($hasta, fn ($query) => $query->whereDate('fecha_ingreso', '<=', $hasta))
            ->when($request->tecnico_id, fn ($query) => $query->where('tecnico_id', $request->tecnico_id))
            ->latest()
            ->limit(50)
            ->get();

        $ventas = Venta::with('cliente')
            ->when($desde, fn ($query) => $query->whereDate('fecha', '>=', $desde))
            ->when($hasta, fn ($query) => $query->whereDate('fecha', '<=', $hasta))
            ->latest()
            ->limit(50)
            ->get();

        $repuestosMasVendidos = DetalleVenta::query()
            ->selectRaw('descripcion, sum(cantidad) as cantidad_total, sum(subtotal) as total')
            ->groupBy('descripcion')
            ->orderByDesc('cantidad_total')
            ->limit(10)
            ->get();

        $clientesFrecuentes = Cliente::withCount(['ventas', 'ordenesServicio'])
            ->orderByRaw('(ventas_count + ordenes_servicio_count) desc')
            ->limit(10)
            ->get();

        return view('reportes.index', [
            'servicios' => $servicios,
            'ventas' => $ventas,
            'repuestosMasVendidos' => $repuestosMasVendidos,
            'clientesFrecuentes' => $clientesFrecuentes,
            'tecnicos' => Tecnico::orderBy('apellido')->get(),
            'desde' => $desde,
            'hasta' => $hasta,
        ]);
    }
}
