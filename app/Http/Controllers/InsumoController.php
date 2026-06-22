<?php

namespace App\Http\Controllers;

use App\Http\Requests\InsumoRequest;
use App\Models\Insumo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InsumoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar');
        $insumos = Insumo::query()
            ->when($buscar, fn ($query) => $query->where('nombre', 'like', "%{$buscar}%"))
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('insumos.index', compact('insumos', 'buscar'));
    }

    public function create(): View
    {
        return view('insumos.form', ['insumo' => new Insumo(['estado' => 'activo'])]);
    }

    public function show(Insumo $insumo): View
    {
        $insumo->load('ordenesServicio.cliente');

        return view('insumos.show', compact('insumo'));
    }

    public function store(InsumoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['imagen'] = $request->file('imagen')?->store('insumos', 'public');
        Insumo::create($data);

        return redirect()->route('insumos.index')->with('success', 'Insumo registrado correctamente.');
    }

    public function edit(Insumo $insumo): View
    {
        return view('insumos.form', compact('insumo'));
    }

    public function update(InsumoRequest $request, Insumo $insumo): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('imagen')) {
            $data['imagen'] = $request->file('imagen')->store('insumos', 'public');
        }
        $insumo->update($data);

        return redirect()->route('insumos.index')->with('success', 'Insumo actualizado correctamente.');
    }

    public function destroy(Insumo $insumo): RedirectResponse
    {
        $insumo->delete();

        return redirect()->route('insumos.index')->with('success', 'Insumo eliminado correctamente.');
    }
}
