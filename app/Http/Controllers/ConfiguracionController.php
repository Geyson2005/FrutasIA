<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionSistema;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConfiguracionController extends Controller
{
    public function edit(): \Illuminate\View\View
    {
        $config = ConfiguracionSistema::latest()->first();
        return view('configuracion.edit', compact('config'));
    }

    public function update(Request $request): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'umbral_rechazo_lote' => ['required', 'integer', 'min:1', 'max:100'],
            'dias_alerta_madurez' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'umbral_rechazo_lote.required' => 'El umbral de rechazo es obligatorio.',
            'umbral_rechazo_lote.min'      => 'El umbral mínimo es 1%.',
            'umbral_rechazo_lote.max'      => 'El umbral máximo es 100%.',
            'dias_alerta_madurez.required' => 'Los días de alerta son obligatorios.',
            'dias_alerta_madurez.min'      => 'Mínimo 1 día de alerta.',
            'dias_alerta_madurez.max'      => 'Máximo 30 días de alerta.',
        ]);

        // Crear nuevo registro (trazabilidad de cambios)
        // Se mantiene historial de quién cambió la configuración y cuándo
        ConfiguracionSistema::create([
            'umbral_rechazo_lote' => $validated['umbral_rechazo_lote'],
            'dias_alerta_madurez' => $validated['dias_alerta_madurez'],
            'actualizado_por'     => Auth::id(),
        ]);

        return redirect()->route('configuracion.edit')
            ->with('success',
                "✅ Configuración actualizada. " .
                "Umbral: {$validated['umbral_rechazo_lote']}% · " .
                "Alerta madurez: {$validated['dias_alerta_madurez']} días."
            );
    }
}
