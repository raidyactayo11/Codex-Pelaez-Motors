<?php

namespace App\Http\Controllers;

use App\Models\InformeTecnico;
use App\Models\OrdenServicio;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class InformeTecnicoController extends Controller
{
    public function index(): View
    {
        $informes = InformeTecnico::with(['ordenServicio.cliente', 'tecnico'])->latest()->paginate(10);

        return view('informes.index', compact('informes'));
    }

    public function store(OrdenServicio $orden): RedirectResponse
    {
        abort_unless(in_array($orden->estado, ['Finalizado', 'Entregado'], true), 422, 'La orden debe estar finalizada para generar informe.');

        $orden->load(['cliente', 'tecnico', 'repuestos']);

        $resumen = "Motivo: {$orden->motivo_ingreso}\nDiagnostico: {$orden->diagnostico_tecnico}\nTrabajo: {$orden->trabajo_realizado}\nObservaciones: {$orden->observaciones}";

        $informe = InformeTecnico::firstOrCreate(
            ['orden_servicio_id' => $orden->id],
            [
                'tecnico_id' => $orden->tecnico_id,
                'fecha' => now(),
                'resumen' => $resumen,
                'estado_final' => $orden->estado,
            ]
        );

        return redirect()->route('informes.show', $informe)->with('success', 'Informe tecnico generado correctamente.');
    }

    public function show(InformeTecnico $informe): View
    {
        $informe->load(['ordenServicio.cliente', 'ordenServicio.vehiculo', 'ordenServicio.repuestos', 'ordenServicio.insumos', 'tecnico']);

        return view('informes.show', compact('informe'));
    }

    public function imprimir(InformeTecnico $informe): View
    {
        $informe->load(['ordenServicio.cliente', 'ordenServicio.vehiculo', 'ordenServicio.repuestos', 'ordenServicio.insumos', 'ordenServicio.evidencias', 'tecnico']);

        return view('informes.print', compact('informe'));
    }
}
