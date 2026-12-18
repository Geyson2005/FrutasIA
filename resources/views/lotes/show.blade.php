@extends('layouts.app')

@section('title', 'Lote ' . $lote->codigo_lote)
@section('page-title', 'Detalle del Lote')
@section('breadcrumb', 'FrutasIA / Lotes / ' . $lote->codigo_lote)

@push('styles')
<style>
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .83rem;
        color: #5a7a6a;
        text-decoration: none;
        margin-bottom: 18px;
        transition: color .2s;
    }
    .back-link:hover { color: #1a4731; }

    .lote-header {
        background: #fff;
        border-radius: 16px;
        padding: 24px 28px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .lote-estado-icon {
        width: 64px; height: 64px;
        border-radius: 18px;
        display: flex; align-items: center; justify-content: center;
        font-size: 2rem;
        flex-shrink: 0;
    }

    .lote-estado-icon.aprobado  { background: #d1fae5; }
    .lote-estado-icon.rechazado { background: #fee2e2; }
    .lote-estado-icon.pendiente { background: #fef3c7; }

    .lote-titulo h2 {
        font-family: 'Sora', sans-serif;
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a4731;
        margin: 0 0 6px;
    }

    .lote-meta {
        display: flex;
        gap: 16px;
        font-size: .8rem;
        color: #8a9e96;
        flex-wrap: wrap;
    }

    .lote-meta span { display: flex; align-items: center; gap: 4px; }

    .badge-estado-lg {
        font-size: .8rem;
        font-weight: 700;
        padding: 6px 18px;
        border-radius: 20px;
        letter-spacing: .03em;
    }

    .badge-aprobado  { background: #d1fae5; color: #065f46; }
    .badge-rechazado { background: #fee2e2; color: #991b1b; }
    .badge-pendiente { background: #fef3c7; color: #92400e; }

    /* Stats cards del lote */
    .lote-stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .lote-stat {
        background: #fff;
        border-radius: 12px;
        padding: 18px;
        box-shadow: 0 2px 12px rgba(26,71,49,.06);
        text-align: center;
    }

    .lote-stat h3 {
        font-family: 'Sora', sans-serif;
        font-size: 1.8rem;
        font-weight: 800;
        margin: 0 0 4px;
        color: #1a4731;
    }

    .lote-stat p { font-size: .72rem; color: #8a9e96; margin: 0; }

    /* Tabla de analisis */
    .analisis-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        overflow: hidden;
    }

    .analisis-card .card-header-ia {
        padding: 16px 22px;
        border-bottom: 1px solid #f0f4f2;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .analisis-card .card-header-ia h6 {
        font-family: 'Sora', sans-serif;
        font-size: .92rem;
        font-weight: 700;
        color: #1a4731;
        margin: 0;
    }

    .analisis-card table thead th {
        background: #f6faf7;
        color: #5a7a6a;
        font-size: .73rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        border: none;
        padding: 12px 16px;
    }

    .analisis-card table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-color: #f0f4f2;
        font-size: .85rem;
    }

    .thumb-img {
        width: 48px; height: 48px;
        border-radius: 8px;
        object-fit: cover;
        background: #f0f4f2;
    }

    .thumb-placeholder {
        width: 48px; height: 48px;
        border-radius: 8px;
        background: #f0f4f2;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.2rem;
    }

    .badge-mini {
        font-size: .68rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }

    .badge-fresca  { background: #d1fae5; color: #065f46; }
    .badge-madura  { background: #fef3c7; color: #92400e; }
    .badge-podrida { background: #fee2e2; color: #991b1b; }

    .conf-bar-inline {
        display: flex;
        align-items: center;
        gap: 7px;
        min-width: 110px;
    }

    .conf-track {
        flex: 1;
        height: 5px;
        border-radius: 10px;
        background: #e4ede8;
        overflow: hidden;
    }

    .conf-fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #40916c, #74c69d);
    }

    /* Cerrar lote (si pendiente) */
    .cerrar-banner {
        background: linear-gradient(135deg, #1a4731, #2d6a4f);
        border-radius: 14px;
        padding: 18px 24px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
    }

    .cerrar-banner p { margin: 0; font-size: .88rem; opacity: .8; }
    .cerrar-banner strong { font-size: 1rem; font-family: 'Sora', sans-serif; }

    .btn-cerrar-lote {
        margin-left: auto;
        background: #dc2626;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 10px 22px;
        font-size: .88rem;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 7px;
        white-space: nowrap;
        transition: background .2s;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-cerrar-lote:hover { background: #b91c1c; }

    @media (max-width: 768px) {
        .lote-stats-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')

<a href="{{ route('lotes.index') }}" class="back-link">
    <i class="bi bi-arrow-left"></i> Volver a Lotes
</a>

@if($lote->estaPendiente())
<div class="cerrar-banner">
    <i class="bi bi-hourglass-split" style="font-size:1.8rem;"></i>
    <div>
        <strong>Lote en curso</strong>
        <p>Este lote está pendiente. Ciérralo cuando termines de analizar las frutas.</p>
    </div>
    <form method="POST" action="{{ route('lotes.cerrar') }}">
        @csrf
        <input type="hidden" name="lote_id" value="{{ $lote->id }}">
        <button type="submit" class="btn-cerrar-lote">
            <i class="bi bi-lock-fill"></i> Cerrar y Evaluar
        </button>
    </form>
</div>
@endif


<div class="lote-header">
    @php
        $estadoLow = strtolower($lote->estado_lote);
        $iconos = ['aprobado', 'rechazado', 'pendiente'];
    @endphp

    
    <div class="lote-titulo">
        <h2>{{ $lote->codigo_lote }}</h2>
        <div class="lote-meta">
            <span><i class="bi bi-person"></i> {{ $lote->usuario->name }}</span>
            <span><i class="bi bi-calendar3"></i> {{ $lote->created_at->format('d/m/Y H:i') }}</span>
            @if($lote->updated_at->ne($lote->created_at))
            <span><i class="bi bi-check2-circle"></i> Cerrado: {{ $lote->updated_at->format('d/m/Y H:i') }}</span>
            @endif
        </div>
    </div>

    <div class="ms-auto">
        <span class="badge-estado-lg badge-{{ $estadoLow }}">{{ $lote->estado_lote }}</span>
    </div>
</div>


<div class="lote-stats-grid">
    <div class="lote-stat">
        <h3>{{ $lote->total_frutas }}</h3>
        <p>Frutas analizadas</p>
    </div>
    <div class="lote-stat">
        <h3 style="color:#dc2626;">{{ $lote->total_podridas }}</h3>
        <p>Frutas podridas</p>
    </div>
    <div class="lote-stat">
        <h3 style="color:{{ $lote->porcentaje_desperdicio > 20 ? '#dc2626' : '#2d6a4f' }};">
            {{ number_format($lote->porcentaje_desperdicio, 1) }}%
        </h3>
        <p>% de desperdicio</p>
    </div>
    <div class="lote-stat">
        <h3 style="color:#b45309;">
            S/. {{ number_format($lote->historialAnalisis->sum('costo_estimado_perdida'), 2) }}
        </h3>
        <p>Pérdida estimada</p>
    </div>
</div>


<div class="analisis-card">
    <div class="card-header-ia">
        <i class="bi bi-list-check" style="color:#40916c;"></i>
        <h6>Historial de Análisis del Lote</h6>
        <span style="margin-left:auto; font-size:.78rem; color:#9aada2;">
            {{ $lote->historialAnalisis->count() }} registros
        </span>
    </div>

    @if($lote->historialAnalisis->isEmpty())
        <div style="text-align:center; padding:50px 20px; color:#c4d9cc;">
            <i class="bi bi-inbox" style="font-size:2.5rem; display:block; margin-bottom:10px;"></i>
            <p style="margin:0; font-size:.88rem;">No hay análisis registrados en este lote.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Imagen</th>
                        <th>Fruta</th>
                        <th>Estado IA</th>
                        <th>Confianza</th>
                        <th>Recomendación</th>
                        <th>Pérdida (S/.)</th>
                        <th>Hora</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lote->historialAnalisis as $i => $analisis)
                    <tr>
                        <td style="color:#9aada2; font-size:.78rem;">{{ $i + 1 }}</td>
                        <td>
                            @if($analisis->ruta_imagen && \Illuminate\Support\Facades\Storage::disk('public')->exists($analisis->ruta_imagen))
                                <img src="{{ Storage::url($analisis->ruta_imagen) }}"
                                    class="thumb-img" alt="captura">
                            @else
                                <div class="thumb-placeholder">--</div>
                            @endif
                        </td>
                        <td style="font-weight:500; color:#1a4731;">
                            {{ $analisis->fruta->nombre_completo ?? '—' }}
                        </td>
                        <td>
                            <span class="badge-mini badge-{{ strtolower($analisis->estado_predicho) }}">
                                {{ $analisis->estado_predicho }}
                            </span>
                        </td>
                        <td>
                            <div class="conf-bar-inline">
                                <div class="conf-track">
                                    <div class="conf-fill" style="width:{{ $analisis->confianza_ia }}%"></div>
                                </div>
                                <span style="font-size:.75rem; color:#5a7a6a;">{{ $analisis->confianza_ia }}%</span>
                            </div>
                        </td>
                        <td style="font-size:.8rem; color:#5a7a6a;">
                            {{ $analisis->recomendacion_accion }}
                        </td>
                        <td style="font-size:.82rem; color:{{ $analisis->costo_estimado_perdida > 0 ? '#dc2626' : '#9aada2' }}; font-weight:600;">
                            {{ $analisis->costo_estimado_perdida > 0 ? 'S/. ' . number_format($analisis->costo_estimado_perdida, 2) : '—' }}
                        </td>
                        <td style="font-size:.75rem; color:#9aada2;">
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