<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UsuarioController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $usuarios = User::withCount(['lotes', 'historialAnalisis'])
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15);

        return view('usuarios.index', compact('usuarios'));
    }

    public function create(): \Illuminate\View\View
    {
        return view('usuarios.create');
    }

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
            'role'     => ['required', 'in:admin,operador'],
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => $validated['role'],
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', "✅ Usuario {$validated['name']} creado correctamente.");
    }

    public function edit(User $usuario): \Illuminate\View\View
    {
        // No permitir editar al propio admin logueado desde aquí
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario): \Illuminate\Http\RedirectResponse
    {
        $rules = [
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', "unique:users,email,{$usuario->id}"],
            'role'  => ['required', 'in:admin,operador'],
        ];

        // Contraseña solo si se provee
        if ($request->filled('password')) {
            $rules['password'] = ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()];
        }

        $validated = $request->validate($rules);

        $datos = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'role'  => $validated['role'],
        ];

        if ($request->filled('password')) {
            $datos['password'] = Hash::make($validated['password']);
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')
            ->with('success', "✅ Usuario {$usuario->name} actualizado correctamente.");
    }

    public function destroy(User $usuario): \Illuminate\Http\RedirectResponse
    {
        // No permitir que el admin se elimine a sí mismo
        if ($usuario->id === Auth::id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // Si tiene datos asociados, desactivar en lugar de eliminar
        $tieneHistorial = $usuario->historialAnalisis()->exists();
        $tieneLotes     = $usuario->lotes()->exists();

        if ($tieneHistorial || $tieneLotes) {
            return back()->with('error',
                "No se puede eliminar a {$usuario->name} porque tiene lotes o análisis registrados. " .
                "Puedes cambiar su contraseña para revocar su acceso."
            );
        }

        $nombre = $usuario->name;
        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', "🗑️ Usuario {$nombre} eliminado.");
    }
}
