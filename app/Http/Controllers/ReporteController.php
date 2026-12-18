<?php

namespace App\Http\Controllers;

use App\Models\FrutaCatalogo;
use App\Models\HistorialAnalisi;
use App\Models\Lote;
use App\Models\SesionTurno;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    public function index(Request $request): \Illuminate\View\View
    {
        // Período de filtro (default: últimos 30 días)
        $desde = $request->filled('desde')
            ? \Carbon\Carbon::parse($request->desde)->startOfDay()
            : now()->subDays(30)->startOfDay();

        $hasta = $request->filled('hasta')
            ? \Carbon\Carbon::parse($request->hasta)->endOfDay()
            : now()->endOfDay();

        // ── Totales generales ──────────────────────────────────────
        $totalAnalisis  = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])->count();
        $totalFrescas   = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])->where('estado_predicho', 'Fresca')->count();
        $totalMaduras   = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])->where('estado_predicho', 'Madura')->count();
        $totalPodridas  = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])->where('estado_predicho', 'Podrida')->count();
        $perdidaTotal   = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])->where('estado_predicho', 'Podrida')->sum('costo_estimado_perdida');

        // Kilos salvados: (Frescas + Maduras) × peso promedio / 1000
        $kilosSalvados  = HistorialAnalisi::whereBetween('created_at', [$desde, $hasta])
            ->whereIn('estado_predicho', ['Fresca', 'Madura'])
            ->with('fruta')
            ->get()
            ->sum(fn($a) => ($a->fruta->peso_promedio_unidad_gramos ?? 150) / 1000);

        // ── Lotes ─────────────────────────────────────────────────
        $totalLotes     = Lote::whereBetween('created_at', [$desde, $hasta])->count();
        $lotesAprobados = Lote::whereBetween('created_at', [$desde, $hasta])->where('estado_lote', 'Aprobado')->count();
        $lotesRechazados= Lote::whereBetween('created_at', [$desde, $hasta])->where('estado_lote', 'Rechazado')->count();

        // ── Gráfico 1: Pérdida económica por día (últimos 14 días) ─
        $perdidaPorDia = HistorialAnalisi::select(
                DB::raw('DATE(created_at) as fecha'),
                DB::raw('SUM(costo_estimado_perdida) as total_perdida'),
                DB::raw('COUNT(*) as total_analisis')
            )
            ->whereBetween('created_at', [$desde, $hasta])
            ->where('estado_predicho', 'Podrida')
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->get();

        // ── Gráfico 2: Distribución por fruta ─────────────────────
        $porFruta = HistorialAnalisi::select(
                'fruta_id',
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(CASE WHEN estado_predicho = "Fresca"  THEN 1 ELSE 0 END) as frescas'),
                DB::raw('SUM(CASE WHEN estado_predicho = "Madura"  THEN 1 ELSE 0 END) as maduras'),
                DB::raw('SUM(CASE WHEN estado_predicho = "Podrida" THEN 1 ELSE 0 END) as podridas'),
                DB::raw('SUM(costo_estimado_perdida) as perdida')
            )
            ->whereBetween('created_at', [$desde, $hasta])
            ->with('fruta')
            ->groupBy('fruta_id')
            ->orderByDesc('total')
            ->get();

        // ── Gráfico 3: Análisis por día de la semana ──────────────
        $porDiaSemana = HistorialAnalisi::select(
                DB::raw('DAYOFWEEK(created_at) as dia'),
                DB::raw('COUNT(*) as total'),
                DB::raw('SUM(costo_estimado_perdida) as perdida')
            )
            ->whereBetween('created_at', [$desde, $hasta])
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        // ── Tabla: Ranking de proveedores con mayor desperdicio ────
        $rankingProveedores = Lote::select(
                'proveedor_nombre',
                DB::raw('COUNT(*) as total_lotes'),
                DB::raw('SUM(total_frutas) as total_frutas'),
                DB::raw('SUM(total_podridas) as total_podridas'),
                DB::raw('ROUND(AVG(porcentaje_desperdicio), 2) as promedio_desperdicio'),
                DB::raw('SUM((SELECT SUM(costo_estimado_perdida) FROM historial_analisis WHERE lote_id = lotes.id AND estado_predicho = "Podrida")) as perdida_total')
            )
            ->whereBetween('created_at', [$desde, $hasta])
            ->whereNotNull('proveedor_nombre')
            ->groupBy('proveedor_nombre')
            ->orderByDesc('promedio_desperdicio')
            ->limit(10)
            ->get();

        // ── Tabla: Rendimiento por operador ───────────────────────
        $porOperador = HistorialAnalisi::select(
                'user_id',
                DB::raw('COUNT(*) as total_analisis'),
                DB::raw('SUM(CASE WHEN estado_predicho = "Podrida" THEN 1 ELSE 0 END) as podridas'),
                DB::raw('SUM(costo_estimado_perdida) as perdida'),
                DB::raw('ROUND(AVG(confianza_ia), 1) as confianza_promedio')
            )
            ->whereBetween('created_at', [$desde, $hasta])
            ->with('usuario')
            ->groupBy('user_id')
            ->orderByDesc('total_analisis')
            ->get();

        // ── Tabla: Peores lotes del período ───────────────────────
        $peoresLotes = Lote::with(['usuario'])
            ->whereBetween('created_at', [$desde, $hasta])
            ->where('total_frutas', '>', 0)
            ->orderByDesc('porcentaje_desperdicio')
            ->limit(8)
            ->get();

        // ── Acciones tomadas ──────────────────────────────────────
        $accionesTomadas = HistorialAnalisi::select('accion_tomada', DB::raw('COUNT(*) as total'))
            ->whereBetween('created_at', [$desde, $hasta])
            ->whereNotNull('accion_tomada')
            ->groupBy('accion_tomada')
            ->get()
            ->pluck('total', 'accion_tomada');

        return view('reportes.index', compact(
            'desde', 'hasta',
            'totalAnalisis', 'totalFrescas', 'totalMaduras', 'totalPodridas',
            'perdidaTotal', 'kilosSalvados',
            'totalLotes', 'lotesAprobados', 'lotesRechazados',
            'perdidaPorDia', 'porFruta', 'porDiaSemana',
            'rankingProveedores', 'porOperador', 'peoresLotes',
            'accionesTomadas'
        ));
    }
}