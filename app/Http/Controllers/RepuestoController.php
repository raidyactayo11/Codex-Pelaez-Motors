<?php

namespace App\Http\Controllers;

use App\Http\Requests\RepuestoRequest;
use App\Models\Repuesto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepuestoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar');
        $repuestos = Repuesto::query()
            ->when($buscar, fn ($query) => $query->where('codigo', 'like', "%{$buscar}%")
                ->orWhere('nombre', 'like', "%{$buscar}%"))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('repuestos.index', compact('repuestos', 'buscar'));
    }

    public function create(): View
    {
        return view('repuestos.form', ['repuesto' => new Repuesto()]);
    }

    public function show(Repuesto $repuesto): View
    {
        $repuesto->load('detalleVentas.venta.cliente');

        return view('repuestos.show', compact('repuesto'));
    }

    public function store(RepuestoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['imagen'] = $request->file('imagen')?->store('repuestos', 'public');
        Repuesto::create($data);

        return redirect()->route('repuestos.index')->with('success', 'Repuesto registrado correctamente.');
    }

    public function edit(Repuesto $repuesto): View
    {
        return view('repuestos.form', compact('repuesto'));
    }

    public function update(RepuestoRequest $request, Repuesto $repuesto): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('repuestos', 'public');
        }
        $repuesto->update($data);

        return redirect()->route('repuestos.index')->with('success', 'Repuesto actualizado correctamente.');
    }

    public function destroy(Repuesto $repuesto): RedirectResponse
    {
        $repuesto->delete();

        return redirect()->route('repuestos.index')->with('success', 'Repuesto eliminado correctamente.');
    }
}
