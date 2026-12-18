<?php 

namespace App\Http\Controllers;

use App\Models\ConfiguracionSistema;
use App\Models\Lote;
use App\Models\SesionTurno;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoteController extends Controller
{
    // en esta funcion se muestra la lista de lotes, si el usuario es admin consulta todos los lotes, si es operador solo consullta los que le pertenecen a el.
    public function index(): \Illuminate\View\View
    {
        $user   = Auth::user();
        $query  = $user->isAdmin()
                ? Lote::with(['usuario', 'sesion'])
                : Lote::where('user_id', $user->id) -> with(['usuario', 'sesion']);
            
            $lotes = $query->latest()->paginate(15);

        return view('lotes.index', compact('lotes'));
    }

    // esta funcion nos va a permitir ver el detalle de un lote en especifico
    // el operador solo puede ver el lote que le pertenece a él y el admin puede ver cualquier lote
    public function show(Lote $lote): \Illuminate\View\View
    {
        if(Auth::user()->isOperador() && $lote->user_id !== Auth::id()){
            abort(403, 'No tienes acceso a este lote');
        }

        $lote->load(['usuario', 'sesion', 'historialAnalisis.fruta']);

        return view('lotes.show', compact('lote'));
    }

    // esta funcion nos permitira crear un lote en estado pendiente y si el usurio ya tiene tiene un lote en pendiente nos dara un mensaje de error
    public function abrir( Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate([
            'proveedor_nombre'   => ['nullable', 'string', 'max:150'],
            'proveedor_contacto'  => ['nullable', 'string', 'max:150'],
            'proveedor_procedencia' => ['nullable', 'string', 'max:150'],
            'proveedor_notas'     => ['nullable', 'string', 'max:150'],
        ]);

        $user = Auth::user();

        $loteExistente = Lote::where('user_id', $user->id)
                            ->where('estado_lote', 'Pendiente')
                            ->first();

        if ($loteExistente) {
            return redirect()->route('captura.index')
                ->with('error', "Ya tienes el lote {$loteExistente->codigo_lote} abierto. Ciérralo primero.");
        }

        $sesion = SesionTurno::activaDe($user->id);



        $lote = Lote::create([
            'user_id' => $user->id,
            'sesion_id' => $sesion?->id,
            'estado_lote' => 'Pendiente',
            'proveedor_nombre' => $request->proveedor_nombre,
            'proveedor_contacto' => $request->proveedor_contacto,
            'proveedor_procedencia' => $request->proveedor_procedencia,
            'proveedor_notas' => $request->proveedor_notas,
        ]);

        $msg = "Lote {$lote->codigo_lote} abierto.";
        if ($lote->proveedor_nombre) {
            $msg .= " Proveedor: {$lote->proveedor_nombre}";
        }

        return redirect()->route('captura.index')
                ->with('success', $msg);
    }

    //esta funcion sera para cerrar un lote, y se evaluara si tiene mas del 20% de frutas podridas se rechazara el lote
    public function cerrar(Request $request): \Illuminate\Http\RedirectResponse
    {
        $request->validate(['lote_id' => ['required', 'exists:lotes,id']]);

        $lote = Lote::findOrFail($request->lote_id);

        if ($lote->user_id !== Auth::id()) {
            abort(403, 'No tienes acceso a este lote');
        }

        if (! $lote->estaPendiente()) {
            return redirect()-route('lotes.index')
                ->with('error', 'Este lote ya fue cerrado.');
        }

        if ($lote->total_frutas === 0) {
            return redirect()->route('captura.index')
                ->with('error', 'No puedes cerrar un lote sin analisis, Analiza al menos una fruta.');
        }

        $config = ConfiguracionSistema::latest()->first();
        $umbral = $config ? $config->umbral_rechazo_lote : 20;

        $lote->estado_lote = $lote->porcentaje_desperdicio > $umbral ? 'Rechazado' : 'Aprobado';
        $lote->save();

        $mensaje = "Lote {$lote->codigo_lote} cerrado como {$lote->estado_lote}. "
            . "Desperdicio: {$lote->porcentaje_desperdicio}% (umbral: {$umbral}%)";

        return redirect()->route('lotes.index', $lote)->with('success', $mensaje);

    }
}