<?php

namespace App\Http\Controllers;

use App\Models\OrdenServicio;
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
            ->latest()
            ->paginate(10);

        return view('tecnico.servicios.index', compact('servicios'));
    }

    public function show(OrdenServicio $orden): View
    {
        $this->authorizeTecnico($orden);
        $orden->load(['cliente', 'vehiculo.ordenesServicio.repuestos', 'tecnico', 'repuestos', 'insumos', 'evidencias']);

        return view('tecnico.servicios.show', compact('orden'));
    }

    public function update(Request $request, OrdenServicio $orden): RedirectResponse
    {
        $this->authorizeTecnico($orden);

        $data = $request->validate([
            'estado' => ['required', 'in:Pendiente,En Proceso,Finalizado'],
            'diagnostico_tecnico' => ['nullable', 'string'],
            'trabajo_realizado' => ['nullable', 'string'],
            'observaciones' => ['nullable', 'string'],
            'recomendaciones' => ['nullable', 'string'],
            'observaciones_finales' => ['nullable', 'string'],
            'evidencias' => ['nullable', 'array'],
            'evidencias.*.tipo' => ['required_with:evidencias', 'in:antes,durante,despues'],
            'evidencias.*.imagen' => ['required_with:evidencias', 'image', 'max:4096'],
            'evidencias.*.descripcion' => ['nullable', 'string', 'max:200'],
        ]);

        DB::transaction(function () use ($request, $orden, $data) {
            $orden->update(collect($data)->except('evidencias')->all());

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

    private function tecnicoActual(): ?Tecnico
    {
        return Tecnico::where('user_id', Auth::id())->first();
    }

    private function authorizeTecnico(OrdenServicio $orden): void
    {
        abort_unless($orden->tecnico_id === $this->tecnicoActual()?->id, 403);
    }
}
