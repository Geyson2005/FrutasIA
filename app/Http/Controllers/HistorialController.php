<?php

namespace App\Http\Controllers;

use App\Models\FrutaCatalogo;
use App\Models\HistorialAnalisi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistorialController extends Controller
{

    // aqui nos muestra el historial de analisis de acuerdo al usuario con filtros opcionales
    public function index(Request $request): \Illuminate\View\View
    {
        $user = Auth::user();

        $query = $user->isAdmin()
            ? HistorialAnalisi::with(['usuario', 'fruta', 'lote'])
            : HistorialAnalisi::where('user_id', $user->id)->with(['usuario', 'fruta', 'lote']);


        if ($request->filled('estado')){
            $query->where('estado_predicho', $request->estado);
        }

        if ($request->filled('fruta_id')){
            $query->where('fruta_id', $request->fruta_id);
        }

        if ($request->filled('fecha')){
            $query->whereDate('created_at', $request->fecha);
        }

        $historial = $query->latest()->paginate(20)->withQueryString();
        $frutas    = FrutaCatalogo::orderBy('nombre_fruta')->get();

        return view('historial.index', compact('historial', 'frutas'));
    }
}