@extends('layouts.app')

@section('title', 'Sesión ' . ucfirst($sesion->turno))
@section('page-title', 'Detalle de Sesión')
@section('breadcrumb', 'FrutasIA / Sesiones / ' . ucfirst($sesion->turno))

@push('styles')
<style>
    .back-link { display:inline-flex; align-items:center; gap:6px; font-size:.83rem; color:#5a7a6a; text-decoration:none; margin-bottom:18px; }
    .back-link:hover { color:#1a4731; }

    /* Header de sesión */
    .sesion-header {
        background: #fff; border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        padding: 24px 28px; margin-bottom: 20px;
        display: flex; align-items: center; gap: 20px; flex-wrap: wrap;
    }

    .sesion-icon {
        width: 70px; height: 70px; border-radius: 18px;
        background: #d8f3dc; display: flex; align-items: center;
        justify-content: center; font-size: 2.2rem; flex-shrink: 0;
    }

    .sesion-info h2 {
        font-family: 'Sora', sans-serif; font-size: 1.4rem;
        font-weight: 800; color: #1a4731; margin: 0 0 5px;
    }

    .sesion-meta { display:flex; gap:14px; font-size:.8rem; color:#8a9e96; flex-wrap:wrap; }
    .sesion-meta span { display:flex; align-items:center; gap:4px; }

    .badge-estado-sesion {
        font-size: .8rem; font-weight: 700; padding: 6px 16px; border-radius: 20px;
    }
    .badge-estado-sesion.activa  { background:#d1fae5; color:#065f46; }
    .badge-estado-sesion.cerrada { background:#f3f4f6; color:#6b7280; }

    /* Stats grid */
    .stats-sesion {
        display: grid; grid-template-columns: repeat(4,1fr);
        gap: 14px; margin-bottom: 20px;
    }

    .stat-s {
        background: #fff; border-radius: 12px;
        box-shadow: 0 2px 12px rgba(26,71,49,.06);
        padding: 18px; text-align: center;
    }

    .stat-s h3 {
        font-family: 'Sora', sans-serif; font-size: 1.7rem;
        font-weight: 800; margin: 0 0 4px; color: #1a4731;
    }

    .stat-s p { font-size: .72rem; color: #8a9e96; margin: 0; }

    /* Observaciones */
    .obs-card {
        background: #fef9c3; border: 1.5px solid #fbbf24;
        border-radius: 12px; padding: 14px 18px;
        margin-bottom: 20px; font-size: .85rem; color: #78350f;
        display: flex; gap: 10px; align-items: flex-start;
    }

    /* Tabla de lotes */
    .section-card {
        background: #fff; border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        overflow: hidden; margin-bottom: 20px;
    }

    .section-card-header {
        padding: 14px 20px; border-bottom: 1px solid #f0f4f2;
        display: flex; align-items: center; gap: 8px;
    }

    .section-card-header h6 {
        font-family: 'Sora', sans-serif; font-size: .9rem;
        font-weight: 700; color: #1a4731; margin: 0;
    }

    table thead th {
        background: #f6faf7; color: #5a7a6a; font-size: .73rem;
        font-weight: 700; text-transform: uppercase; letter-spacing: .07em;
        border: none; padding: 12px 16px;
    }

    table tbody td {
        padding: 12px 16px; vertical-align: middle;
        border-color: #f0f4f2; font-size: .85rem;
    }

    table tbody tr:hover { background: #fafcfb; }

    .codigo-pill { font-family:'Sora',sans-serif; font-size:.78rem; font-weight:700; background:#d8f3dc; color:#1a4731; padding:3px 10px; border-radius:8px; }
    .badge-aprobado  { background:#d1fae5; color:#065f46; font-size:.72rem; font-weight:700; padding:3px 10px; border-radius:20px; }
    .badge-rechazado { background:#fee2e2; color:#991b1b; font-size:.72rem; font-weight:700; padding:3px 10px; border-radius:20px; }
    .badge-pendiente { background:#fef3c7; color:#92400e; font-size:.72rem; font-weight:700; padding:3px 10px; border-radius:20px; }

    .badge-fresca  { background:#d1fae5; color:#065f46; font-size:.68rem; font-weight:700; padding:2px 8px; border-radius:20px; }
    .badge-madura  { background:#fef3c7; color:#92400e; font-size:.68rem; font-weight:700; padding:2px 8px; border-radius:20px; }
    .badge-podrida { background:#fee2e2; color:#991b1b; font-size:.68rem; font-weight:700; padding:2px 8px; border-radius:20px; }

    .accion-chip {
        font-size: .7rem; background: #ede9fe; color: #5b21b6;
        padding: 2px 8px; border-radius: 20px; font-weight: 600;
    }

    .proveedor-tag {
        font-size: .72rem; background: #f0f4f2; color: #4a5568;
        padding: 2px 8px; border-radius: 6px;
    }

    .btn-ver { display:inline-flex; align-items:center; gap:5px; padding:5px 12px; border-radius:8px; font-size:.78rem; font-weight:600; background:#f0f4f2; color:#1a4731; text-decoration:none; transition:background .2s; }
    .btn-ver:hover { background:#d8f3dc; color:#1a4731; }

    /* Resumen de acciones tomadas */
    .acciones-resumen {
        display: grid; grid-template-columns: repeat(3,1fr); gap: 10px;
        padding: 16px 20px;
    }

    .accion-item {
        background: #f8fafb; border-radius: 10px;
        padding: 12px 14px; text-align: center;
    }

    .accion-item .accion-count {
        font-family: 'Sora', sans-serif; font-size: 1.4rem;
        font-weight: 800; color: #1a4731; display: block;
    }

    .accion-item .accion-name { font-size: .75rem; color: #8a9e96; }

    @media (max-width:768px) {
        .stats-sesion { grid-template-columns: repeat(2,1fr); }
        .acciones-resumen { grid-template-columns: repeat(2,1fr); }
    }
</style>
@endpush

@section('content')

<a href="{{ route('sesiones.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i> Volver a Sesiones
</a>

{{-- Header --}}
<div class="sesion-header">
    
    <div class="sesion-info">
        <h2>Turno {{ ucfirst($sesion->turno) }}</h2>
        <div class="sesion-meta">
            <span><i class="bi bi-person"></i> {{ $sesion->usuario->name }}</span>
            <span><i class="bi bi-calendar3"></i> {{ $sesion->iniciado_en->format('d/m/Y') }}</span>
            <span><i class="bi bi-clock"></i> {{ $sesion->iniciado_en->format('H:i') }}
                @if($sesion->cerrado_en) → {{ $sesion->cerrado_en->format('H:i') }} @endif
            </span>
            <span><i class="bi bi-hourglass-split"></i> {{ $sesion->duracionMinutos() }} minutos</span>
        </div>
    </div>
    <div class="ms-auto">
        <span class="badge-estado-sesion {{ $sesion->estaActiva() ? 'activa' : 'cerrada' }}">
            {{ $sesion->estaActiva() ? '● En curso' : 'Cerrada' }}
        </span>
    </div>
</div>

{{-- Observaciones --}}
@if($sesion->observaciones)
<div class="obs-card">
    <i class="bi bi-chat-quote-fill" style="font-size:1.1rem;margin-top:1px;"></i>
    <div>
        <strong>Observaciones del operador:</strong><br>
        {{ $sesion->observaciones }}
    </div>
</div>
@endif

{{-- Stats --}}
@php
    $totalAnalisis = $sesion->historialAnalisis->count();
    $frescas       = $sesion->historialAnalisis->where('estado_predicho','Fresca')->count();
    $maduras       = $sesion->historialAnalisis->where('estado_predicho','Madura')->count();
    $podridas      = $sesion->historialAnalisis->where('estado_predicho','Podrida')->count();
    $perdidaTotal  = $sesion->historialAnalisis->sum('costo_estimado_perdida');
    $accionesConf  = $sesion->historialAnalisis->filter(fn($a) => $a->accionConfirmada())->count();
@endphp

<div class="stats-sesion">
    <div class="stat-s">
        <h3>{{ $totalAnalisis }}</h3>
        <p>Análisis realizados</p>
    </div>
    <div class="stat-s">
        <h3 style="color:#dc2626;">{{ $podridas }}</h3>
        <p>Frutas podridas</p>
    </div>
    <div class="stat-s">
        <h3 style="color:#b45309;">S/. {{ number_format($perdidaTotal,2) }}</h3>
        <p>Pérdida económica</p>
    </div>
    <div class="stat-s">
        <h3 style="color:#7c3aed;">{{ $accionesConf }}/{{ $totalAnalisis }}</h3>
        <p>Acciones confirmadas</p>
    </div>
</div>

{{-- Lotes de la sesión --}}
<div class="section-card">
    <div class="section-card-header">
        <i class="bi bi-boxes" style="color:#40916c;"></i>
        <h6>Lotes de este turno</h6>
        <span style="margin-left:auto;font-size:.78rem;color:#9aada2;">{{ $sesion->lotes->count() }} lotes</span>
    </div>

    @if($sesion->lotes->isEmpty())
        <div style="text-align:center;padding:30px;color:#9aada2;font-size:.85rem;">
            No se abrieron lotes durante este turno.
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estado</th>
                        <th>Proveedor</th>
                        <th>Frutas</th>
                        <th>Desperdicio</th>
                        <th>Pérdida S/.</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sesion->lotes as $lote)
                    <tr>
                        <td><span class="codigo-pill">{{ $lote->codigo_lote }}</span></td>
                        <td>
                            <span class="badge-{{ strtolower($lote->estado_lote) }}">
                                {{ $lote->estado_lote }}
                            </span>
                        </td>
                        <td>
                            @if($lote->proveedor_nombre)
                                <div style="font-weight:500;color:#1a4731;">{{ $lote->proveedor_nombre }}</div>
                                @if($lote->proveedor_procedencia)
                                    <span class="proveedor-tag">{{ $lote->proveedor_procedencia }}</span>
                                @endif
                            @else
                                <span style="color:#c4d9cc;font-size:.78rem;">Sin proveedor</span>
                            @endif
                        </td>
                        <td style="font-weight:600;color:#1a4731;">{{ $lote->total_frutas }}</td>
                        <td style="font-size:.82rem;">
                            {{ number_format($lote->porcentaje_desperdicio,1) }}%
                        </td>
                        <td style="color:{{ $lote->historialAnalisis->sum('costo_estimado_perdida') > 0 ? '#dc2626' : '#9aada2' }};font-weight:600;">
                            S/. {{ number_format($lote->historialAnalisis->sum('costo_estimado_perdida'),2) }}
                        </td>
                        <td>
                            <a href="{{ route('lotes.show', $lote) }}" class="btn-ver">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Resumen de acciones tomadas --}}
<div class="section-card">
    <div class="section-card-header">
        <i class="bi bi-check2-square" style="color:#40916c;"></i>
        <h6>Acciones Tomadas en el Turno</h6>
    </div>
    <div class="acciones-resumen">
        @php
            $accionesCounts = $sesion->historialAnalisis
                ->groupBy('accion_tomada')
                ->map->count();
        @endphp

        @foreach(\App\Models\HistorialAnalisi::ACCIONES_LABELS as $key => $label)
            @if(isset($accionesCounts[$key]) || $key !== 'pendiente')
            <div class="accion-item">
                <span class="accion-count">{{ $accionesCounts[$key] ?? 0 }}</span>
                <span class="accion-name">{{ $label }}</span>
            </div>
            @endif
        @endforeach
    </div>
</div>

{{-- Últimos análisis del turno --}}
<div class="section-card">
    <div class="section-card-header">
        <i class="bi bi-clock-history" style="color:#40916c;"></i>
        <h6>Análisis del turno</h6>
        <span style="margin-left:auto;font-size:.78rem;color:#9aada2;">{{ $totalAnalisis }} registros</span>
    </div>

    @if($sesion->historialAnalisis->isEmpty())
        <div style="text-align:center;padding:30px;color:#9aada2;font-size:.85rem;">
            Sin análisis en este turno.
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Fruta</th>
                        <th>Estado IA</th>
                        <th>Confianza</th>
                        <th>Acción tomada</th>
                        <th>Pérdida S/.</th>
                        <th>Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sesion->historialAnalisis->sortByDesc('created_at')->take(50) as $analisis)
                    <tr>
                        <td style="font-weight:500;color:#1a4731;">
                            {{ $analisis->fruta?->nombre_completo ?? '—' }}
                        </td>
                        <td>
                            <span class="badge-{{ strtolower($analisis->estado_predicho) }}">
                                {{ $analisis->estado_predicho }}
                            </span>
                        </td>
                        <td style="font-size:.8rem;color:#5a7a6a;">{{ $analisis->confianza_ia }}%</td>
                        <td>
                            @if($analisis->accionConfirmada())
                                <span class="accion-chip">{{ $analisis->labelAccion() }}</span>
                            @else
                                <span style="color:#c4d9cc;font-size:.75rem;">⏳ Pendiente</span>
                            @endif
                        </td>
                        <td style="font-size:.8rem;font-weight:600;color:{{ $analisis->costo_estimado_perdida > 0 ? '#dc2626' : '#9aada2' }};">
                            {{ $analisis->costo_estimado_perdida > 0 ? 'S/. '.number_format($analisis->costo_estimado_perdida,2) : '—' }}
                        </td>
                        <td style="font-size:.75rem;color:#9aada2;">
                            {{ $analisis->created_at->format('H:i:s') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
