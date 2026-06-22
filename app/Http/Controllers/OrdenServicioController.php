<?php

namespace App\Http\Controllers;

use App\Http\Requests\OrdenServicioRequest;
use App\Models\Cliente;
use App\Models\OrdenServicio;
use App\Models\Repuesto;
use App\Models\Tecnico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrdenServicioController extends Controller
{
    public function index(): View
    {
        $ordenes = OrdenServicio::with(['cliente', 'tecnico'])->latest()->paginate(10);

        return view('ordenes.index', compact('ordenes'));
    }

    public function create(): View
    {
        return view('ordenes.form', [
            'orden' => new OrdenServicio(['fecha_ingreso' => now(), 'estado' => 'Pendiente']),
            'clientes' => Cliente::orderBy('apellido')->get(),
            'tecnicos' => Tecnico::where('estado', 'activo')->orderBy('apellido')->get(),
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function store(OrdenServicioRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $orden = OrdenServicio::create($request->safe()->except('repuestos'));
            $this->sincronizarRepuestos($orden, $request->validated('repuestos', []));
        });

        return redirect()->route('ordenes.index')->with('success', 'Orden de servicio registrada correctamente.');
    }

    public function show(OrdenServicio $ordene): View
    {
        $ordene->load(['cliente', 'tecnico', 'repuestos', 'venta.pagos', 'informeTecnico']);

        return view('ordenes.show', ['orden' => $ordene]);
    }

    public function edit(OrdenServicio $ordene): View
    {
        $ordene->load('repuestos');

        return view('ordenes.form', [
            'orden' => $ordene,
            'clientes' => Cliente::orderBy('apellido')->get(),
            'tecnicos' => Tecnico::where('estado', 'activo')->orderBy('apellido')->get(),
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function update(OrdenServicioRequest $request, OrdenServicio $ordene): RedirectResponse
    {
        DB::transaction(function () use ($request, $ordene) {
            $this->devolverStockAnterior($ordene);
            $ordene->update($request->safe()->except('repuestos'));
            $this->sincronizarRepuestos($ordene, $request->validated('repuestos', []));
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

    private function devolverStockAnterior(OrdenServicio $orden): void
    {
        $orden->load('repuestos');

        foreach ($orden->repuestos as $repuesto) {
            $repuesto->increment('stock', $repuesto->pivot->cantidad);
        }

        $orden->repuestos()->detach();
    }
}
