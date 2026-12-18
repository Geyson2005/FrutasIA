<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionSistema;
use App\Models\FrutaCatalogo;
use App\Models\HistorialAnalisi;
use App\Models\Lote;
use App\Models\SesionTurno;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CapturaController extends Controller
{
    private function urlMicroservicio(): string
    {
        return rtrim(config('services.ia.url', 'http://localhost:8001'), '/');
    }

    public function index(): \Illuminate\View\View
    {
        $user         = Auth::user();
        $frutas       = FrutaCatalogo::where('activo', true)->orderBy('nombre_fruta')->get();
        $loteActivo   = Lote::where('user_id', $user->id)->where('estado_lote', 'Pendiente')->latest()->first();
        $sesionActiva = SesionTurno::activaDe($user->id);
        $config       = ConfiguracionSistema::latest()->first();
        $umbral       = $config ? $config->umbral_rechazo_lote : 20;
        $iaDisponible = $this->verificarMicroservicio();

        return view('captura.index', compact('frutas', 'loteActivo', 'sesionActiva', 'umbral', 'iaDisponible'));
    }

    public function analizar(Request $request): JsonResponse
    {
        $request->validate([
            'imagen_base64' => ['required', 'string'],
            'fruta_id'      => ['required', 'exists:frutas_catalogos,id'],
            'lote_id'       => ['nullable', 'exists:lotes,id'],
        ]);

        $user         = Auth::user();
        $sesionActiva = SesionTurno::activaDe($user->id);
        $rutaImagen   = $this->guardarImagenBase64($request->imagen_base64);
        $prediccion   = $this->obtenerPrediccion($request->imagen_base64, $request->fruta_id);

        $fruta         = FrutaCatalogo::find($request->fruta_id);
        $costoEstimado = 0.00;

        if ($prediccion['estado'] === HistorialAnalisi::ESTADO_PODRIDA) {
            $costoEstimado = ($fruta->peso_promedio_unidad_gramos / 1000) * $fruta->precio_promedio_kilo;
        }

        $analisis = HistorialAnalisi::create([
            'user_id'                => $user->id,
            'lote_id'                => $request->lote_id,
            'sesion_id'              => $sesionActiva?->id,
            'fruta_id'               => $request->fruta_id,
            'estado_predicho'        => $prediccion['estado'],
            'confianza_ia'           => $prediccion['confianza'],
            'recomendacion_accion'   => HistorialAnalisi::recomendacionPara($prediccion['estado']),
            'ruta_imagen'            => $rutaImagen,
            'costo_estimado_perdida' => $costoEstimado,
            'accion_tomada'          => 'pendiente',
        ]);

        $estadoLote = null;
        if ($request->lote_id) {
            $lote = Lote::find($request->lote_id);
            if ($sesionActiva && is_null($lote->sesion_id)) {
                $lote->sesion_id = $sesionActiva->id;
            }
            $lote->increment('total_frutas');
            if ($prediccion['estado'] === HistorialAnalisi::ESTADO_PODRIDA) {
                $lote->increment('total_podridas');
            }
            $lote->recalcularDesperdicio();
            $lote->refresh();
            $estadoLote = $this->buildEstadoLote($lote);
        }

        return response()->json([
            'ok'                => true,
            'estado'            => $prediccion['estado'],
            'confianza'         => $prediccion['confianza'],
            'recomendacion'     => $analisis->recomendacion_accion,
            'costo_perdida'     => number_format($costoEstimado, 2),
            'fruta_nombre'      => $fruta->nombre_completo,
            'analisis_id'       => $analisis->id,
            'estado_lote'       => $estadoLote,
            'acciones_sugeridas'=> HistorialAnalisi::accionesPara($prediccion['estado']),
            'fuente_ia'         => $prediccion['fuente'],
            'detalle_ia'        => $prediccion['detalle'] ?? null,
        ]);
    }

    public function registrarAccion(Request $request): JsonResponse
    {
        $request->validate([
            'analisis_id'   => ['required', 'exists:historial_analisis,id'],
            'accion_tomada' => ['required', 'in:vendido,consumo_rapido,procesado,desechado,devuelto,pendiente'],
        ]);

        $analisis = HistorialAnalisi::findOrFail($request->analisis_id);

        if ($analisis->user_id !== Auth::id()) {
            return response()->json(['ok' => false, 'error' => 'Sin permisos.'], 403);
        }

        $analisis->update([
            'accion_tomada'        => $request->accion_tomada,
            'accion_confirmada_en' => now(),
        ]);

        return response()->json([
            'ok'           => true,
            'accion'       => $request->accion_tomada,
            'label'        => HistorialAnalisi::ACCIONES_LABELS[$request->accion_tomada],
            'confirmado_en'=> now()->format('H:i:s'),
        ]);
    }

    public function estadoLote(Request $request): JsonResponse
    {
        $loteId = $request->query('lote_id');
        if (! $loteId) return response()->json(['lote' => null]);
        $lote = Lote::find($loteId);
        if (! $lote || $lote->user_id !== Auth::id()) return response()->json(['lote' => null]);
        return response()->json(['lote' => $this->buildEstadoLote($lote)]);
    }

    // ── Núcleo de predicción ───────────────────────────────────────

    private function obtenerPrediccion(string $imagenBase64, int $frutaId): array
    {
        try {
            $response = Http::timeout(10)->post($this->urlMicroservicio() . '/predict', [
                'imagen_base64' => $imagenBase64,
                'fruta_id'      => $frutaId,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['estado'], $data['confianza'])) {
                    Log::info('FrutasIA: prediccion real', ['estado' => $data['estado'], 'confianza' => $data['confianza']]);
                    return ['estado' => $data['estado'], 'confianza' => $data['confianza'], 'fuente' => 'microservicio', 'detalle' => $data['detalle'] ?? null];
                }
            }
        } catch (\Exception $e) {
            Log::warning('FrutasIA: microservicio no disponible, usando simulacion', ['error' => $e->getMessage()]);
        }

        return $this->simularPrediccionIA($frutaId);
    }

    private function verificarMicroservicio(): bool
    {
        try {
            $response = Http::timeout(2)->get($this->urlMicroservicio() . '/health');
            return $response->successful() && ($response->json('ok') === true);
        } catch (\Exception) {
            return false;
        }
    }

    private function buildEstadoLote(Lote $lote): array
    {
        $config = ConfiguracionSistema::latest()->first();
        $umbral = $config ? $config->umbral_rechazo_lote : 20;
        $pct    = (float) $lote->porcentaje_desperdicio;

        if ($pct >= $umbral) {
            $nivelAlerta = 'critico'; $mensajeAlerta = "Desperdicio al {$pct}% supera el umbral de {$umbral}%. El lote sera RECHAZADO.";
        } elseif ($pct >= $umbral * 0.85) {
            $nivelAlerta = 'peligro'; $mensajeAlerta = "Alerta alta: {$pct}% de desperdicio. Limite: {$umbral}%.";
        } elseif ($pct >= $umbral * 0.50) {
            $nivelAlerta = 'advertencia'; $mensajeAlerta = "Atencion: {$pct}% de desperdicio. Umbral: {$umbral}%.";
        } else {
            $nivelAlerta = 'normal'; $mensajeAlerta = null;
        }

        return [
            'id' => $lote->id, 'codigo_lote' => $lote->codigo_lote,
            'total_frutas' => $lote->total_frutas, 'total_podridas' => $lote->total_podridas,
            'porcentaje_desperdicio' => $pct, 'umbral' => $umbral,
            'nivel_alerta' => $nivelAlerta, 'mensaje_alerta' => $mensajeAlerta,
            'perdida_acumulada' => number_format(
                HistorialAnalisi::where('lote_id', $lote->id)->where('estado_predicho', 'Podrida')->sum('costo_estimado_perdida'), 2
            ),
        ];
    }

    private function guardarImagenBase64(string $base64): string
    {
        $base64Limpio = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
        $imageData    = base64_decode($base64Limpio);
        $nombre       = 'captura_' . now()->format('Ymd_His') . '_' . Str::random(6) . '.jpg';
        Storage::disk('public')->put('capturas/' . $nombre, $imageData);
        return 'capturas/' . $nombre;
    }

    
}
