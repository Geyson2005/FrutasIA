<?php

namespace App\Http\Controllers;

use App\Models\SesionTurno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SesionTurnoController extends Controller
{
    public function index(): \Illuminate\View\View
    {
        $user = Auth::user();
        $query = $user->isAdmin()
            ? SesionTurno::with('usuario')
            : SesionTurno::where('user_id', $user->id)->with('usuario');

        $sesiones = $query->latest('iniciado_en')->paginate(20);

        return view('sesiones.index', compact('sesiones'));
    }

    public function show(SesionTurno $sesion): \Illuminate\View\View
    {
        if (Auth::user()->isOperador() && $sesion->user_id !== Auth::id()) {
            abort(403);
        }

        $sesion->load(['usuario', 'lotes', 'historialAnalisis.fruta']);

        return view('sesiones.show', compact('sesion'));
    }

    public function abrir(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'turno'    => 'required|in:mañana,tarde,noche',
            'observaciones' => 'nullable|string',
        ]);

        $user = Auth::user();

        $sesionActiva = SesionTurno::activaDe($user->id);

        if ($sesionActiva){
            return back()->with('error', 
                "Ya tienes el turno de {$sesionActiva->turno} activo"
            );
        }

        $sesion = SesionTurno::create([
            'user_id'        => $user->id,
            'turno'          => $request->turno,
        ]);

        return redirect()->route('captura.index')
            ->with('success', "Turno de {$sesion->turno} iniciado");
        
    }

    public function cerrar(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'sesion_id'    => 'required|exists:sesiones_turno,id',
            'observaciones' => 'nullable|string',
        ]);

        $sesion = SesionTurno::findOrFail($request->sesion_id);

        if ($sesion->user_id !== Auth::id()) {
            abort(403, 'No puedes cerrar una sesion que no es tuya.');
        }

        if (! $sesion->estaActiva()) {
            return back()->with('error', 'Esta sesion ya fue cerrada.');
        }

        $sesion->cerrar($request->observaciones);

        return redirect()->route('sesiones.show', $sesion)
            ->with('success', 
                    "Turno de {$sesion->turno} cerrado." .
                    "Duracion: {$sesion->duracionMinutos()} minutos ·" .
                    "{$sesion->total_analisis} analisis ·" .
                    "Pérdida: s/. {$sesion->perdida_turno_soles}"
            );
    }
}