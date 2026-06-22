<?php

namespace App\Http\Controllers;

use App\Http\Requests\VentaRequest;
use App\Models\Cliente;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Venta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class VentaController extends Controller
{
    public function index(): View
    {
        $ventas = Venta::with(['cliente', 'ordenServicio', 'pagos'])->latest()->paginate(10);

        return view('ventas.index', compact('ventas'));
    }

    public function create(): View
    {
        return view('ventas.form', [
            'venta' => new Venta(['fecha' => now(), 'tipo' => 'repuestos']),
            'clientes' => Cliente::orderBy('apellido')->get(),
            'ordenes' => OrdenServicio::with('cliente')->whereIn('estado', ['Finalizado', 'Entregado'])->latest()->get(),
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function store(VentaRequest $request): RedirectResponse
    {
        $venta = DB::transaction(function () use ($request) {
            $total = collect($request->validated('detalles'))->sum(fn ($item) => $item['cantidad'] * $item['precio_unitario']);

            $venta = Venta::create([
                ...$request->safe()->only(['cliente_id', 'orden_servicio_id', 'fecha', 'tipo']),
                'subtotal' => $total,
                'total' => $total,
                'estado' => 'pagado',
            ]);

            foreach ($request->validated('detalles') as $item) {
                if (! empty($item['repuesto_id'])) {
                    $repuesto = Repuesto::lockForUpdate()->findOrFail($item['repuesto_id']);
                    abort_if($repuesto->stock < $item['cantidad'], 422, "Stock insuficiente para {$repuesto->nombre}.");
                    $repuesto->decrement('stock', $item['cantidad']);
                }

                $venta->detalles()->create([
                    ...$item,
                    'subtotal' => $item['cantidad'] * $item['precio_unitario'],
                ]);
            }

            $venta->pagos()->create([
                'fecha_pago' => $request->date('fecha'),
                'monto' => $total,
                'metodo_pago' => $request->validated('metodo_pago'),
                'estado_pago' => 'validado',
                'estado_yape' => $request->validated('metodo_pago') === 'yape' ? $request->validated('estado_yape', 'pendiente') : null,
                'comprobante_yape' => $request->file('comprobante_yape')?->store('pagos-yape', 'public'),
                'informacion_yape' => $request->validated('metodo_pago') === 'yape' ? 'Yape Peláez Motors S.A.C. - adjuntar captura del comprobante.' : null,
            ]);

            return $venta;
        });

        return redirect()->route('ventas.show', $venta)->with('success', 'Venta y pago registrados correctamente.');
    }

    public function show(Venta $venta): View
    {
        $venta->load(['cliente', 'ordenServicio', 'detalles.repuesto', 'pagos']);

        return view('ventas.show', compact('venta'));
    }

    public function imprimir(Venta $venta): View
    {
        $venta->load(['cliente', 'ordenServicio.vehiculo', 'detalles.repuesto', 'pagos']);

        return view('ventas.print', compact('venta'));
    }
}
