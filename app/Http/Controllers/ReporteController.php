<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\DetalleVenta;
use App\Models\Insumo;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\Venta;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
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
            'inventarioRepuestos' => Repuesto::orderBy('nombre')->get(),
            'inventarioInsumos' => Insumo::orderBy('nombre')->get(),
            'repuestosMasVendidos' => $repuestosMasVendidos,
            'clientesFrecuentes' => $clientesFrecuentes,
            'tecnicos' => Tecnico::orderBy('apellido')->get(),
            'desde' => $desde,
            'hasta' => $hasta,
        ]);
    }

    public function exportarExcel(Request $request): StreamedResponse
    {
        $ventas = Venta::with('cliente')->latest()->get();

        return response()->streamDownload(function () use ($ventas) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Cliente', 'Fecha', 'Tipo', 'Total']);
            foreach ($ventas as $venta) {
                fputcsv($out, [$venta->cliente->nombre_completo, $venta->fecha->format('Y-m-d'), $venta->tipo, $venta->total]);
            }
            fclose($out);
        }, 'reporte-ventas.csv', ['Content-Type' => 'text/csv']);
    }

    public function exportarPdf(Request $request): View
    {
        return $this->index($request)->with('modoImpresion', true);
    }
}
