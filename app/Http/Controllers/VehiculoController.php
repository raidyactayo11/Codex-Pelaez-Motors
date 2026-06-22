<?php

namespace App\Http\Controllers;

use App\Http\Requests\VehiculoRequest;
use App\Models\Cliente;
use App\Models\Vehiculo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VehiculoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar');
        $vehiculos = Vehiculo::with('cliente')
            ->when($buscar, fn ($query) => $query->where('placa', 'like', "%{$buscar}%")
                ->orWhere('marca', 'like', "%{$buscar}%")
                ->orWhere('modelo', 'like', "%{$buscar}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('vehiculos.index', compact('vehiculos', 'buscar'));
    }

    public function create(): View
    {
        return view('vehiculos.form', ['vehiculo' => new Vehiculo(), 'clientes' => Cliente::orderBy('apellido')->get()]);
    }

    public function store(VehiculoRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['foto'] = $request->file('foto')?->store('vehiculos', 'public');
        Vehiculo::create($data);

        return redirect()->route('vehiculos.index')->with('success', 'Vehiculo registrado correctamente.');
    }

    public function show(Vehiculo $vehiculo): View
    {
        $vehiculo->load(['cliente', 'ordenesServicio.tecnico', 'ordenesServicio.repuestos', 'ordenesServicio.insumos']);

        return view('vehiculos.show', compact('vehiculo'));
    }

    public function edit(Vehiculo $vehiculo): View
    {
        return view('vehiculos.form', ['vehiculo' => $vehiculo, 'clientes' => Cliente::orderBy('apellido')->get()]);
    }

    public function update(VehiculoRequest $request, Vehiculo $vehiculo): RedirectResponse
    {
        $data = $request->validated();
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('vehiculos', 'public');
        }
        $vehiculo->update($data);

        return redirect()->route('vehiculos.index')->with('success', 'Vehiculo actualizado correctamente.');
    }

    public function destroy(Vehiculo $vehiculo): RedirectResponse
    {
        $vehiculo->delete();

        return redirect()->route('vehiculos.index')->with('success', 'Vehiculo eliminado correctamente.');
    }
}
