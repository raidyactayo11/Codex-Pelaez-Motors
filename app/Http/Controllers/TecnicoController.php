<?php

namespace App\Http\Controllers;

use App\Http\Requests\TecnicoRequest;
use App\Models\Tecnico;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TecnicoController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = $request->string('buscar');
        $tecnicos = Tecnico::query()
            ->when($buscar, fn ($query) => $query->where('nombre', 'like', "%{$buscar}%")
                ->orWhere('apellido', 'like', "%{$buscar}%")
                ->orWhere('especialidad', 'like', "%{$buscar}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('tecnicos.index', compact('tecnicos', 'buscar'));
    }

    public function create(): View
    {
        return view('tecnicos.form', ['tecnico' => new Tecnico(), 'usuarios' => User::where('role', 'tecnico')->get()]);
    }

    public function store(TecnicoRequest $request): RedirectResponse
    {
        Tecnico::create($request->validated());

        return redirect()->route('tecnicos.index')->with('success', 'Tecnico registrado correctamente.');
    }

    public function edit(Tecnico $tecnico): View
    {
        return view('tecnicos.form', ['tecnico' => $tecnico, 'usuarios' => User::where('role', 'tecnico')->get()]);
    }

    public function update(TecnicoRequest $request, Tecnico $tecnico): RedirectResponse
    {
        $tecnico->update($request->validated());

        return redirect()->route('tecnicos.index')->with('success', 'Tecnico actualizado correctamente.');
    }

    public function destroy(Tecnico $tecnico): RedirectResponse
    {
        $tecnico->delete();

        return redirect()->route('tecnicos.index')->with('success', 'Tecnico eliminado correctamente.');
    }
}
