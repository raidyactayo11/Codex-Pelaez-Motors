<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('usuarios.index', ['usuarios' => User::latest()->paginate(10)]);
    }

    public function create(): View
    {
        return view('usuarios.form', ['usuario' => new User(['activo' => true])]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        User::create($request->safe()->merge(['activo' => $request->boolean('activo')])->all());

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado correctamente.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.form', compact('usuario'));
    }

    public function update(UserRequest $request, User $usuario): RedirectResponse
    {
        $data = $request->safe()->except('password');
        $data['activo'] = $request->boolean('activo');

        if ($request->filled('password')) {
            $data['password'] = $request->validated('password');
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Usuario actualizado correctamente.');
    }

    public function destroy(User $usuario): RedirectResponse
    {
        $usuario->update(['activo' => false]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario desactivado correctamente.');
    }
}
