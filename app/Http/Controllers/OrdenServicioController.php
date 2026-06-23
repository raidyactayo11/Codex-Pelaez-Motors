<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrdenServicioRequest;
use App\Models\Cliente;
use App\Models\Insumo;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Tecnico;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrdenServicioController extends Controller
{
    public function index(): View
    {
        $ordenes = OrdenServicio::with(['cliente', 'vehiculo', 'tecnico'])->activas()->latest()->paginate(10);

        return view('ordenes.index', compact('ordenes'));
    }

    public function create(): View
    {
        return view('ordenes.form', [
            'orden' => new OrdenServicio(['fecha_ingreso' => now(), 'estado' => 'Pendiente']),
            'clientes' => Cliente::orderBy('apellido')->get(),
            'vehiculos' => Vehiculo::with('cliente')->orderBy('placa')->get(),
            'tecnicos' => Tecnico::where('estado', 'activo')->with('ordenesServicio')->orderBy('apellido')->get(),
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
            'insumos' => Insumo::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function store(OrdenServicioRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $data = $request->safe()->except([
                'repuestos',
                'insumos',
                'evidencias',
                'firma_digital',
                'diagnostico_tecnico',
                'trabajo_realizado',
                'observaciones',
                'recomendaciones',
                'observaciones_finales',
            ]);
            $orden = OrdenServicio::create($data);
        });

        return redirect()->route('ordenes.index')->with('success', 'Orden de servicio registrada correctamente.');
    }

    public function show(OrdenServicio $ordene): View
    {
        $ordene->load(['cliente', 'vehiculo', 'tecnico', 'repuestos', 'insumos', 'evidencias', 'venta.pagos', 'informeTecnico']);

        return view('ordenes.show', ['orden' => $ordene]);
    }

    public function edit(OrdenServicio $ordene): View
    {
        $ordene->load(['repuestos', 'insumos']);

        return view('ordenes.form', [
            'orden' => $ordene,
            'clientes' => Cliente::orderBy('apellido')->get(),
            'vehiculos' => Vehiculo::with('cliente')->orderBy('placa')->get(),
            'tecnicos' => Tecnico::where('estado', 'activo')->with('ordenesServicio')->orderBy('apellido')->get(),
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
            'insumos' => Insumo::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function update(OrdenServicioRequest $request, OrdenServicio $ordene): RedirectResponse
    {
        DB::transaction(function () use ($request, $ordene) {
            $data = $request->safe()->except([
                'repuestos',
                'insumos',
                'evidencias',
                'firma_digital',
                'diagnostico_tecnico',
                'trabajo_realizado',
                'observaciones',
                'recomendaciones',
                'observaciones_finales',
            ]);
            $ordene->update($data);
        });

        return redirect()->route('ordenes.index')->with('success', 'Orden de servicio actualizada correctamente.');
    }

    public function destroy(OrdenServicio $ordene): RedirectResponse
    {
        DB::transaction(function () use ($ordene) {
            $this->devolverStockAnterior($ordene);
            $ordene->delete();
        });

        return redirect()->route('ordenes.index')->with('success', 'Orden de servicio eliminada correctamente.');
    }

    public function archivadas(): View
    {
        $ordenes = OrdenServicio::with(['cliente', 'vehiculo', 'tecnico'])->archivadas()->latest('fecha_archivado')->paginate(10);

        return view('ordenes.archivadas', compact('ordenes'));
    }

    public function archivar(OrdenServicio $orden): RedirectResponse
    {
        abort_unless(in_array($orden->estado, ['Finalizado', 'Entregado'], true), 422, 'Solo se pueden archivar servicios finalizados o entregados.');

        $orden->update([
            'archivado' => true,
            'fecha_archivado' => now(),
            'estado' => $orden->estado === 'Finalizado' ? 'Entregado' : $orden->estado,
        ]);

        return redirect()->route('ordenes.index')->with('success', 'Servicio archivado en el historial del cliente y vehiculo.');
    }

    private function sincronizarRepuestos(OrdenServicio $orden, array $items): void
    {
        $sync = [];

        foreach ($items as $item) {
            if (empty($item['id']) || empty($item['cantidad'])) {
                continue;
            }

            $repuesto = Repuesto::lockForUpdate()->findOrFail($item['id']);
            abort_if($repuesto->stock < $item['cantidad'], 422, "Stock insuficiente para {$repuesto->nombre}.");

            $repuesto->decrement('stock', $item['cantidad']);
            $sync[$repuesto->id] = [
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $repuesto->precio,
                'subtotal' => $repuesto->precio * $item['cantidad'],
            ];
        }

        $orden->repuestos()->sync($sync);
    }

    private function sincronizarInsumos(OrdenServicio $orden, array $items): void
    {
        $sync = [];

        foreach ($items as $item) {
            if (empty($item['id']) || empty($item['cantidad'])) {
                continue;
            }

            $insumo = Insumo::lockForUpdate()->findOrFail($item['id']);
            abort_if($insumo->stock < $item['cantidad'], 422, "Stock insuficiente para {$insumo->nombre}.");

            $insumo->decrement('stock', $item['cantidad']);
            $sync[$insumo->id] = [
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $insumo->precio,
                'subtotal' => $insumo->precio * $item['cantidad'],
            ];
        }

        $orden->insumos()->sync($sync);
    }

    private function guardarEvidencias(OrdenServicio $orden, OrdenServicioRequest $request): void
    {
        foreach ($request->file('evidencias', []) as $evidencia) {
            if (! empty($evidencia['imagen'])) {
                $orden->evidencias()->create([
                    'tipo' => $evidencia['tipo'],
                    'imagen' => $evidencia['imagen']->store('evidencias', 'public'),
                    'descripcion' => $evidencia['descripcion'] ?? null,
                ]);
            }
        }
    }

    private function devolverStockAnterior(OrdenServicio $orden): void
    {
        $orden->load('repuestos');

        foreach ($orden->repuestos as $repuesto) {
            $repuesto->increment('stock', $repuesto->pivot->cantidad);
        }

        $orden->load('insumos');

        foreach ($orden->insumos as $insumo) {
            $insumo->increment('stock', $insumo->pivot->cantidad);
        }

        $orden->repuestos()->detach();
        $orden->insumos()->detach();
    }
}
