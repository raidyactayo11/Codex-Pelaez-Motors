<?php

namespace App\Http\Controllers;

use App\Models\OrdenServicio;
use App\Models\InformeTecnico;
use App\Models\Insumo;
use App\Models\Repuesto;
use App\Models\Tecnico;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TecnicoDashboardController extends Controller
{
    public function index(): View
    {
        $tecnico = $this->tecnicoActual();
        $servicios = OrdenServicio::with(['cliente', 'vehiculo'])
            ->where('tecnico_id', $tecnico?->id)
            ->where('archivado', false)
            ->latest()
            ->get();

        return view('tecnico.dashboard', [
            'tecnico' => $tecnico,
            'serviciosAsignados' => $servicios->count(),
            'serviciosPendientes' => $servicios->where('estado', 'Pendiente')->count(),
            'serviciosCompletados' => $servicios->whereIn('estado', ['Finalizado', 'Entregado'])->count(),
            'vehiculosAtendidos' => $servicios->pluck('vehiculo_id')->filter()->unique()->count(),
            'servicios' => $servicios->take(8),
        ]);
    }

    public function servicios(): View
    {
        $tecnico = $this->tecnicoActual();
        $servicios = OrdenServicio::with(['cliente', 'vehiculo', 'repuestos', 'insumos'])
            ->where('tecnico_id', $tecnico?->id)
            ->where('archivado', false)
            ->latest()
            ->paginate(10);

        return view('tecnico.servicios.index', compact('servicios'));
    }

    public function show(OrdenServicio $orden): View
    {
        $this->authorizeTecnico($orden);
        $orden->load(['cliente', 'vehiculo.ordenesServicio.repuestos', 'vehiculo.ordenesServicio.insumos', 'tecnico', 'repuestos', 'insumos', 'evidencias']);

        return view('tecnico.servicios.show', [
            'orden' => $orden,
            'repuestos' => Repuesto::where('estado', 'activo')->orderBy('nombre')->get(),
            'insumos' => Insumo::where('estado', 'activo')->orderBy('nombre')->get(),
        ]);
    }

    public function update(Request $request, OrdenServicio $orden): RedirectResponse
    {
        $this->authorizeTecnico($orden);

        $data = $request->validate([
            'estado' => ['required', 'in:Pendiente,En Proceso'],
            'diagnostico_tecnico' => ['nullable', 'string'],
            'trabajo_realizado' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
            'observaciones_finales' => ['nullable', 'string'],
            'usa_repuestos' => ['nullable', 'boolean'],
            'usa_insumos' => ['nullable', 'boolean'],
            'repuestos' => ['nullable', 'array'],
            'repuestos.*.id' => ['required_with:repuestos', 'exists:repuestos,id'],
            'repuestos.*.cantidad' => ['required_with:repuestos', 'integer', 'min:1'],
            'insumos' => ['nullable', 'array'],
            'insumos.*.id' => ['required_with:insumos', 'exists:insumos,id'],
            'insumos.*.cantidad' => ['required_with:insumos', 'integer', 'min:1'],
            'evidencias' => ['nullable', 'array'],
            'evidencias.*.tipo' => ['required_with:evidencias', 'in:antes,durante,despues'],
            'evidencias.*.imagen' => ['required_with:evidencias', 'image', 'max:4096'],
            'evidencias.*.descripcion' => ['nullable', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($request, $orden, $data) {
            $orden->update(collect($data)->except(['evidencias', 'repuestos', 'insumos', 'usa_repuestos', 'usa_insumos'])->all());
            $this->sincronizarMateriales($orden, $request);

            foreach ($request->file('evidencias', []) as $evidencia) {
                if (! empty($evidencia['imagen'])) {
                    $orden->evidencias()->create([
                        'tipo' => $evidencia['tipo'],
                        'imagen' => $evidencia['imagen']->store('evidencias', 'public'),
                        'descripcion' => $evidencia['descripcion'] ?? null,
                    ]);
                }
            }
        });

        return back()->with('success', 'Servicio actualizado correctamente.');
    }

    public function iniciar(OrdenServicio $orden): RedirectResponse
    {
        $this->authorizeTecnico($orden);

        $orden->update([
            'estado' => 'En Proceso',
            'fecha_inicio_tecnico' => $orden->fecha_inicio_tecnico ?? now(),
        ]);

        return back()->with('success', 'Servicio iniciado. El tecnico figura como ocupado.');
    }

    public function finalizar(Request $request, OrdenServicio $orden): RedirectResponse
    {
        $this->authorizeTecnico($orden);

        $data = $request->validate([
            'diagnostico_tecnico' => ['nullable', 'string'],
            'trabajo_realizado' => ['nullable', 'string'],
            'observaciones_finales' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($orden, $data) {
            $data = [
                'diagnostico_tecnico' => $data['diagnostico_tecnico'] ?: $orden->diagnostico_tecnico,
                'trabajo_realizado' => $data['trabajo_realizado'] ?: $orden->trabajo_realizado,
                'observaciones_finales' => $data['observaciones_finales'] ?: $orden->observaciones_finales,
                'recomendaciones' => $data['recomendaciones'] ?: $orden->recomendaciones,
            ];

            abort_if(blank($data['diagnostico_tecnico']) || blank($data['trabajo_realizado']), 422, 'Completa y guarda el diagnostico y trabajo realizado antes de finalizar.');

            $orden->update([
                ...$data,
                'estado' => 'Finalizado',
                'fecha_salida' => now(),
                'fecha_fin_tecnico' => now(),
            ]);

            InformeTecnico::updateOrCreate(
                ['orden_servicio_id' => $orden->id],
                [
                    'tecnico_id' => $orden->tecnico_id,
                    'fecha' => now(),
                    'resumen' => "Diagnostico: {$orden->diagnostico_tecnico}\nTrabajo: {$orden->trabajo_realizado}\nObservaciones finales: {$orden->observaciones_finales}",
                    'estado_final' => 'Finalizado',
                ]
            );
        });

        return redirect()->route('tecnico.servicios.index')->with('success', 'Servicio finalizado. El tecnico queda libre para una nueva asignacion.');
    }

    private function sincronizarMateriales(OrdenServicio $orden, Request $request): void
    {
        $this->devolverStockAnterior($orden);

        $repuestos = $request->boolean('usa_repuestos') ? collect($request->input('repuestos', []))->filter(fn ($item) => ! empty($item['id']) && ! empty($item['cantidad'])) : collect();
        $insumos = $request->boolean('usa_insumos') ? collect($request->input('insumos', []))->filter(fn ($item) => ! empty($item['id']) && ! empty($item['cantidad'])) : collect();

        $syncRepuestos = [];
        foreach ($repuestos as $item) {
            $repuesto = Repuesto::lockForUpdate()->findOrFail($item['id']);
            abort_if($repuesto->stock < $item['cantidad'], 422, "Stock insuficiente para {$repuesto->nombre}.");
            $repuesto->decrement('stock', $item['cantidad']);
            $syncRepuestos[$repuesto->id] = [
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $repuesto->precio,
                'subtotal' => $repuesto->precio * $item['cantidad'],
            ];
        }

        $syncInsumos = [];
        foreach ($insumos as $item) {
            $insumo = Insumo::lockForUpdate()->findOrFail($item['id']);
            abort_if($insumo->stock < $item['cantidad'], 422, "Stock insuficiente para {$insumo->nombre}.");
            $insumo->decrement('stock', $item['cantidad']);
            $syncInsumos[$insumo->id] = [
                'cantidad' => $item['cantidad'],
                'precio_unitario' => $insumo->precio,
                'subtotal' => $insumo->precio * $item['cantidad'],
            ];
        }

        $orden->repuestos()->sync($syncRepuestos);
        $orden->insumos()->sync($syncInsumos);
    }

    private function devolverStockAnterior(OrdenServicio $orden): void
    {
        $orden->load(['repuestos', 'insumos']);

        foreach ($orden->repuestos as $repuesto) {
            $repuesto->increment('stock', $repuesto->pivot->cantidad);
        }

        foreach ($orden->insumos as $insumo) {
            $insumo->increment('stock', $insumo->pivot->cantidad);
        }
    }

    private function tecnicoActual(): ?Tecnico
    {
        return Tecnico::where('user_id', Auth::id())->first();
    }

    private function authorizeTecnico(OrdenServicio $orden): void
    {
        abort_unless($orden->tecnico_id === $this->tecnicoActual()?->id, 403);
    }
}
