<?php

namespace App\Http\Controllers;

use App\Models\FrutaCatalogo;
use App\Models\ConfiguracionSistema;
use App\Models\Lote;
use App\Models\HistorialAnalisi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FrutaCatalogoController extends Controller
{
    // esta funcion nos muestra la lista de frutas en el catalogo y las ordena por nombre y variedad

    public function index(): \Illuminate\View\View
    {
        $frutas = FrutaCatalogo::orderBy('nombre_fruta')->orderBy('variedad')->paginate(15);
        return view('catalogo.index', compact('frutas'));
    }


    public function create(): \Illuminate\View\View
    {
        return view('catalogo.create');
    }

    //valida y guarda una nueva fruta en el catalogo y si todo esta bien guarda la fruta con estado activo

    public function store(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'nombre_fruta'   => ['required', 'string', 'max:100'],
            'variedad'       => ['required', 'string', 'max:100'],
            'precio_promedio_kilo' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'peso_promedio_unidad_gramos' => ['required', 'numeric', 'min:1', 'max:9999'],
        ], [
            'nombre_fruta.required'   => 'El nombre de la fruta es obligatorio.',
            'variedad.required'       => 'La variedad es obligatoria.',
            'precio_promedio_kilo.required' => 'El precio por kilo es obligatorio.',
            'peso_promedio_unidad_gramos.required' => 'El peso promedio es obligatorio.',

        ]);

        //verificamos duplicado de nombre y variedad

        $existe = FrutaCatalogo::where('nombre_fruta', $validated['nombre_fruta'])
                                ->where('variedad', $validated['variedad'])
                                ->exists();
        
        if ($existe) {
            return back()->withInput()
                        ->withErrors(['variedad' => "Ya existe {$validated['nombre_fruta']}  {$validated['variedad']} en el catalogo."]);                      
        }                        

        FrutaCatalogo::create(array_merge($validated, ['activo' => true]));

        return redirect()->route('catalogo.index')
                ->with('success', "{$validated['nombre_fruta']} {$validated['variedad']} agregado al catalogo correctamente.");
    }

    public function edit(FrutaCatalogo $catalogo): \Illuminate\View\View
    {
        return view('catalogo.edit', compact('catalogo'));
    }


    // valida y actualiza la fruta en el catalogo

    public function update(Request $request, FrutaCatalogo $catalogo): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'nombre_fruta'   => ['required', 'string', 'max:100'],
            'variedad'       => ['required', 'string', 'max:100'],
            'precio_promedio_kilo' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'peso_promedio_unidad_gramos' => ['required', 'numeric', 'min:1', 'max:9999'],
            'activo'         => ['boolean'],
        ]);

        $existe = FrutaCatalogo::where('nombre_fruta', $validated['nombre_fruta'])
                                ->where('variedad', $validated['variedad'])
                                ->where('id', '!=', $catalogo->id)
                                ->exists();

        if ($existe) {
            return back()->withInput()
                        ->withErrors(['variedad' => "Ya existe {$validated['nombre_fruta']} . {$validated['variedad']} en el catalogo."]);                      
        }

        $catalogo->update([
            'nombre_fruta'   => $validated['nombre_fruta'],
            'variedad'       => $validated['variedad'],
            'precio_promedio_kilo' => $validated['precio_promedio_kilo'],
            'peso_promedio_unidad_gramos' => $validated['peso_promedio_unidad_gramos'],
            'activo'         => $request->boolean('activo'),
        ]);

        return redirect()->route('catalogo.index')
                ->with('success', "{$catalogo->nombre_completo} actualizado correctamente.");
    }

    //si la fruta esta registrada en un analisis no la borra sino la desactiva y si nunca fue usada la elimina

    public function destroy(FrutaCatalogo $catalogo): \Illuminate\Http\RedirectResponse
    {
        $enUso = $catalogo->historialAnalisis()->exists();

        if ($enUso) {
            $catalogo->update(['activo' => false]);

            return redirect()->route('catalogo.index')
                    ->with('success', "{$catalogo->nombre_completo} desactivado (tiene analisis registrados, no se puede eliminar)");
        }

        $nombre = $catalogo->nombre_completo;
        $catalogo->delete();

        return redirect()->route('catalogo.index')
                ->with('success', "{$nombre} eliminado correctamente.");
    }

    //cambia el esatdo de la fruta de activo y inactivo

    public function toggleActivo(FrutaCatalogo $catalogo): \Illuminate\Http\JsonResponse
    {
        $catalogo->update(['activo' => !$catalogo->activo]);

        return response()->json([
            'ok'             => true,
            'activo'         => $catalogo->activo,
            'nombre'         => $catalogo->nombre_completo,
        ]);
    }
}