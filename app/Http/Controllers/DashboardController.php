<?php

namespace App\Http\Controllers;

use App\Models\ConfiguracionSistema;
use App\Models\HistorialAnalisi;
use App\Models\Lote;
use App\Models\SesionTurno;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $lotesQ    = $user->isAdmin() ? Lote::query()             : Lote::where('user_id', $user->id);
        $analisisQ = $user->isAdmin() ? HistorialAnalisi::query() : HistorialAnalisi::where('user_id', $user->id);

        // ── Tarjetas principales ──────────────────────────────────
        $stats = [
            'total_lotes'         => (clone $lotesQ)->count(),
            'lotes_aprobados'     => (clone $lotesQ)->where('estado_lote', 'Aprobado')->count(),
            'lotes_rechazados'    => (clone $lotesQ)->where('estado_lote', 'Rechazado')->count(),
            'total_analisis'      => (clone $analisisQ)->count(),
            'frutas_frescas'      => (clone $analisisQ)->where('estado_predicho', 'Fresca')->count(),
            'frutas_maduras'      => (clone $analisisQ)->where('estado_predicho', 'Madura')->count(),
            'frutas_podridas'     => (clone $analisisQ)->where('estado_predicho', 'Podrida')->count(),
            'perdida_total_soles' => (clone $analisisQ)->where('estado_predicho', 'Podrida')->sum('costo_estimado_perdida'),
        ];

        // Kilos salvados (Frescas + Maduras × peso promedio)
        $stats['kilos_salvados'] = (clone $analisisQ)
            ->whereIn('estado_predicho', ['Fresca', 'Madura'])
            ->with('fruta')
            ->get()
            ->sum(fn($a) => ($a->fruta->peso_promedio_unidad_gramos ?? 150) / 1000);

        // ── Análisis de hoy ───────────────────────────────────────
        $stats['analisis_hoy'] = (clone $analisisQ)->whereDate('created_at', today())->count();
        $stats['perdida_hoy']  = (clone $analisisQ)->whereDate('created_at', today())
                                                   ->where('estado_predicho', 'Podrida')
                                                   ->sum('costo_estimado_perdida');

        // ── Sesión activa del usuario ─────────────────────────────
        $sesionActiva = SesionTurno::activaDe($user->id);

        // ── Últimos 5 lotes ───────────────────────────────────────
        $ultimosLotes = (clone $lotesQ)->with('usuario')->latest()->take(5)->get();

        // ── Últimos 5 análisis ────────────────────────────────────
        $ultimosAnalisis = (clone $analisisQ)->with('fruta')->latest()->take(5)->get();

        // ── Distribución últimos 7 días para mini gráfico ─────────
        $analisisPorDia = (clone $analisisQ)
            ->select(DB::raw('DATE(created_at) as fecha'), DB::raw('COUNT(*) as total'))
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('fecha')
            ->orderBy('fecha')
            ->pluck('total', 'fecha');

        $config = ConfiguracionSistema::latest()->first();

        return view('dashboard.index', compact(
            'stats', 'ultimosLotes', 'ultimosAnalisis',
            'analisisPorDia', 'config', 'sesionActiva', 'user'
        ));
    }
}
