@extends('layouts.app')

@section('title', 'Reportes y Estadísticas')
@section('page-title', 'Reportes y Estadísticas')
@section('breadcrumb', 'FrutasIA / Reportes')

@push('styles')
<style>
    /* Filtro de período */
    .filtro-periodo {
        background: #fff; border-radius: 14px;
        box-shadow: 0 2px 16px rgba(26,71,49,.07);
        padding: 16px 22px; margin-bottom: 20px;
        display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap;
    }

    .filtro-group { display: flex; flex-direction: column; gap: 5px; }
    .filtro-group label { font-size: .75rem; font-weight: 600; color: #5a7a6a; text-transform: uppercase; letter-spacing: .06em; }
    .filtro-input { border: 1.5px solid #dde8e3; border-radius: 8px; padding: 8px 12px; font-size: .85rem; color: #1a4731; background: #f8fafb; }
    .filtro-input:focus { outline: none; border-color: #40916c; }

    .btn-filtrar { background: #40916c; color: #fff; border: none; border-radius: 8px; padding: 9px 20px; font-size: .88rem; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 6px; transition: background .2s; font-family: 'DM Sans', sans-serif; align-self: flex-end; }
    .btn-filtrar:hover { background: #2d6a4f; }
    .btn-limpiar { background: #f0f4f2; color: #4a5568; border: none; border-radius: 8px; padding: 9px 14px; font-size: .85rem; cursor: pointer; text-decoration: none; display: flex; align-items: center; gap: 5px; transition: background .2s; font-family: 'DM Sans', sans-serif; align-self: flex-end; }
    .btn-limpiar:hover { background: #e4ede8; color: #1a4731; }

    .periodo-badge { margin-left: auto; align-self: center; background: #d8f3dc; color: #1a4731; font-size: .78rem; font-weight: 600; padding: 6px 14px; border-radius: 20px; white-space: nowrap; }

    /* Tarjetas de impacto */
    .impacto-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }

    .impacto-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 16px rgba(26,71,49,.07); padding: 20px; position: relative; overflow: hidden; }
    .impacto-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
    .impacto-card.verde::before  { background: #40916c; }
    .impacto-card.azul::before   { background: #3b82f6; }
    .impacto-card.rojo::before   { background: #ef4444; }
    .impacto-card.ambar::before  { background: #f59e0b; }

    .impacto-card .ic-emoji { font-size: 1.8rem; margin-bottom: 8px; display: block; }
    .impacto-card h3 { font-family: 'Sora', sans-serif; font-size: 1.7rem; font-weight: 800; color: #1a4731; margin: 0 0 3px; line-height: 1; }
    .impacto-card p  { font-size: .75rem; color: #8a9e96; margin: 0; }
    .impacto-card .sub { font-size: .72rem; color: #9aada2; margin-top: 6px; }

    /* Gráficos */
    .graficos-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; margin-bottom: 20px; }
    .grafico-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 16px rgba(26,71,49,.07); padding: 20px; }
    .grafico-card h6 { font-family: 'Sora', sans-serif; font-size: .88rem; font-weight: 700; color: #1a4731; margin: 0 0 16px; display: flex; align-items: center; gap: 7px; }

    /* Tablas de análisis */
    .tabla-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 16px rgba(26,71,49,.07); overflow: hidden; margin-bottom: 16px; }
    .tabla-header { padding: 14px 20px; border-bottom: 1px solid #f0f4f2; display: flex; align-items: center; gap: 8px; }
    .tabla-header h6 { font-family: 'Sora', sans-serif; font-size: .88rem; font-weight: 700; color: #1a4731; margin: 0; }
    .tabla-header .count { margin-left: auto; font-size: .75rem; color: #9aada2; }

    table thead th { background: #f6faf7; color: #5a7a6a; font-size: .72rem; font-weight: 700; text-transform: uppercase; letter-spacing: .07em; border: none; padding: 11px 16px; white-space: nowrap; }
    table tbody td { padding: 12px 16px; vertical-align: middle; border-color: #f0f4f2; font-size: .84rem; }
    table tbody tr:hover { background: #fafcfb; }

    /* Barra de progreso inline */
    .bar-wrap { display: flex; align-items: center; gap: 8px; }
    .bar-track { flex: 1; height: 6px; border-radius: 10px; background: #e4ede8; overflow: hidden; min-width: 80px; }
    .bar-fill  { height: 100%; border-radius: 10px; }
    .bar-fill.verde  { background: #40916c; }
    .bar-fill.rojo   { background: #ef4444; }
    .bar-fill.ambar  { background: #f59e0b; }

    /* Badges */
    .badge-fruta { background: #ede9fe; color: #5b21b6; font-size: .72rem; font-weight: 600; padding: 3px 9px; border-radius: 20px; }
    .badge-estado { font-size: .7rem; font-weight: 700; padding: 2px 8px; border-radius: 20px; }
    .badge-estado.fresca  { background: #d1fae5; color: #065f46; }
    .badge-estado.madura  { background: #fef3c7; color: #92400e; }
    .badge-estado.podrida { background: #fee2e2; color: #991b1b; }

    /* Acciones resumen */
    .acciones-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; padding: 16px 20px; }
    .accion-item   { background: #f8fafb; border-radius: 10px; padding: 12px; text-align: center; }
    .accion-item .n { font-family: 'Sora', sans-serif; font-size: 1.5rem; font-weight: 800; color: #1a4731; display: block; }
    .accion-item .l { font-size: .72rem; color: #8a9e96; }

    @media (max-width: 1200px) { .impacto-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 900px)  { .graficos-grid { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

{{-- Filtro de período --}}
<form method="GET" action="{{ route('reportes.index') }}">
    <div class="filtro-periodo">
        <div class="filtro-group">
            <label>Desde</label>
            <input type="date" name="desde" class="filtro-input"
                   value="{{ request('desde', $desde->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}">
        </div>
        <div class="filtro-group">
            <label>Hasta</label>
            <input type="date" name="hasta" class="filtro-input"
                   value="{{ request('hasta', $hasta->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}">
        </div>
        <button type="submit" class="btn-filtrar">
            <i class="bi bi-search"></i> Aplicar
        </button>
        <a href="{{ route('reportes.index') }}" class="btn-limpiar">
            <i class="bi bi-x-circle"></i> Limpiar
        </a>
        <span class="periodo-badge">
            📅 {{ $desde->format('d/m/Y') }} → {{ $hasta->format('d/m/Y') }}
        </span>
    </div>
</form>

{{-- Tarjetas de impacto --}}
<div class="impacto-grid">
    <div class="impacto-card verde">
        <span class="ic-emoji">🍃</span>
        <h3>{{ number_format($kilosSalvados, 1) }} kg</h3>
        <p>Fruta salvada (Fresca + Madura)</p>
        <div class="sub">{{ $totalFrescas }} frescas · {{ $totalMaduras }} maduras</div>
    </div>
    <div class="impacto-card azul">
        <span class="ic-emoji">📦</span>
        <h3>{{ $totalLotes }}</h3>
        <p>Lotes procesados en el período</p>
        <div class="sub">{{ $lotesAprobados }} aprobados · {{ $lotesRechazados }} rechazados</div>
    </div>
    <div class="impacto-card rojo">
        <span class="ic-emoji">🦠</span>
        <h3>{{ $totalPodridas }}</h3>
        <p>Frutas podridas detectadas</p>
        <div class="sub">{{ $totalAnalisis > 0 ? round(($totalPodridas / $totalAnalisis) * 100, 1) : 0 }}% del total analizado</div>
    </div>
    <div class="impacto-card ambar">
        <span class="ic-emoji">💸</span>
        <h3>S/. {{ number_format($perdidaTotal, 2) }}</h3>
        <p>Pérdida económica total</p>
        <div class="sub">{{ $totalAnalisis }} análisis realizados</div>
    </div>
</div>

{{-- Gráficos --}}
<div class="graficos-grid">

    {{-- Línea: Pérdida por día --}}
    <div class="grafico-card">
        <h6><i class="bi bi-graph-down-arrow" style="color:#ef4444;"></i> Pérdida Económica por Día (S/.)</h6>
        <canvas id="chartPerdidaDia" height="90"></canvas>
    </div>

    {{-- Dona: distribución de estados --}}
    <div class="grafico-card">
        <h6><i class="bi bi-pie-chart-fill" style="color:#40916c;"></i> Distribución de Estados IA</h6>
        <canvas id="chartDistribucion" height="160"></canvas>
        <div style="display:flex;justify-content:center;gap:16px;margin-top:12px;font-size:.78rem;">
            <span><span style="color:#40916c;">●</span> Fresca: <strong>{{ $totalFrescas }}</strong></span>
            <span><span style="color:#f59e0b;">●</span> Madura: <strong>{{ $totalMaduras }}</strong></span>
            <span><span style="color:#ef4444;">●</span> Podrida: <strong>{{ $totalPodridas }}</strong></span>
        </div>
    </div>
</div>

{{-- Barras: por fruta --}}
@if($porFruta->isNotEmpty())
<div class="grafico-card" style="margin-bottom:16px;">
    <h6><i class="bi bi-bar-chart-fill" style="color:#40916c;"></i> Análisis por Tipo de Fruta</h6>
    <canvas id="chartPorFruta" height="70"></canvas>
</div>
@endif

{{-- Dos columnas: ranking proveedores + rendimiento por operador --}}
<div class="row g-3 mb-3">

    {{-- Ranking proveedores --}}
    <div class="col-lg-6">
        <div class="tabla-card">
            <div class="tabla-header">
                <i class="bi bi-truck" style="color:#40916c;"></i>
                <h6>Ranking de Proveedores por Desperdicio</h6>
                <span class="count">{{ $rankingProveedores->count() }} proveedores</span>
            </div>
            @if($rankingProveedores->isEmpty())
                <div style="text-align:center;padding:30px;color:#9aada2;font-size:.84rem;">
                    No hay datos de proveedores en este período.<br>
                    Agrega el proveedor al abrir un lote.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Proveedor</th>
                                <th>Lotes</th>
                                <th>Desperdicio</th>
                                <th>Pérdida S/.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rankingProveedores as $prov)
                            <tr>
                                <td style="font-weight:500;color:#1a4731;">{{ $prov->proveedor_nombre }}</td>
                                <td style="color:#5a7a6a;">{{ $prov->total_lotes }}</td>
                                <td>
                                    <div class="bar-wrap">
                                        <div class="bar-track">
                                            <div class="bar-fill {{ $prov->promedio_desperdicio > 20 ? 'rojo' : ($prov->promedio_desperdicio > 10 ? 'ambar' : 'verde') }}"
                                                 style="width:{{ min($prov->promedio_desperdicio, 100) }}%"></div>
                                        </div>
                                        <span style="font-size:.78rem;font-weight:600;min-width:38px;color:{{ $prov->promedio_desperdicio > 20 ? '#ef4444' : '#5a7a6a' }};">
                                            {{ $prov->promedio_desperdicio }}%
                                        </span>
                                    </div>
                                </td>
                                <td style="color:#ef4444;font-weight:600;font-size:.82rem;">
                                    S/. {{ number_format($prov->perdida_total ?? 0, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- Rendimiento por operador --}}
    <div class="col-lg-6">
        <div class="tabla-card">
            <div class="tabla-header">
                <i class="bi bi-person-workspace" style="color:#40916c;"></i>
                <h6>Rendimiento por Operador</h6>
                <span class="count">{{ $porOperador->count() }} operadores</span>
            </div>
            @if($porOperador->isEmpty())
                <div style="text-align:center;padding:30px;color:#9aada2;font-size:.84rem;">
                    Sin datos en el período seleccionado.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Operador</th>
                                <th>Análisis</th>
                                <th>% Podridas</th>
                                <th>Confianza IA</th>
                                <th>Pérdida S/.</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($porOperador as $op)
                            @php $pctPod = $op->total_analisis > 0 ? round(($op->podridas / $op->total_analisis) * 100, 1) : 0; @endphp
                            <tr>
                                <td style="font-weight:500;color:#1a4731;">
                                    {{ $op->usuario->name ?? '—' }}
                                    <div style="font-size:.7rem;color:#9aada2;">{{ $op->usuario->role ?? '' }}</div>
                                </td>
                                <td style="font-weight:600;">{{ $op->total_analisis }}</td>
                                <td>
                                    <span style="font-size:.8rem;font-weight:600;color:{{ $pctPod > 20 ? '#ef4444' : '#5a7a6a' }};">
                                        {{ $pctPod }}%
                                    </span>
                                </td>
                                <td style="font-size:.8rem;color:#5a7a6a;">{{ $op->confianza_promedio }}%</td>
                                <td style="color:#ef4444;font-weight:600;font-size:.82rem;">
                                    S/. {{ number_format($op->perdida, 2) }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Peores lotes --}}
<div class="tabla-card mb-3">
    <div class="tabla-header">
        <i class="bi bi-exclamation-triangle-fill" style="color:#f59e0b;"></i>
        <h6>Lotes con Mayor Desperdicio</h6>
        <span class="count">Top {{ $peoresLotes->count() }}</span>
    </div>
    @if($peoresLotes->isEmpty())
        <div style="text-align:center;padding:30px;color:#9aada2;font-size:.84rem;">Sin lotes en el período.</div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Operador</th>
                        <th>Proveedor</th>
                        <th>Total Frutas</th>
                        <th>Desperdicio</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peoresLotes as $lote)
                    <tr>
                        <td>
                            <a href="{{ route('lotes.show', $lote) }}"
                               style="font-family:'Sora',sans-serif;font-size:.78rem;font-weight:700;background:#d8f3dc;color:#1a4731;padding:3px 10px;border-radius:8px;text-decoration:none;">
                                {{ $lote->codigo_lote }}
                            </a>
                        </td>
                        <td style="font-size:.82rem;color:#4a5568;">{{ $lote->usuario->name ?? '—' }}</td>
                        <td style="font-size:.78rem;color:#5a7a6a;">{{ $lote->proveedor_nombre ?? '—' }}</td>
                        <td style="font-weight:600;">{{ $lote->total_frutas }}</td>
                        <td>
                            <div class="bar-wrap">
                                <div class="bar-track">
                                    <div class="bar-fill rojo" style="width:{{ min($lote->porcentaje_desperdicio, 100) }}%"></div>
                                </div>
                                <span style="font-size:.78rem;font-weight:700;color:#ef4444;">
                                    {{ number_format($lote->porcentaje_desperdicio, 1) }}%
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="badge-estado {{ strtolower($lote->estado_lote) }}">
                                {{ $lote->estado_lote }}
                            </span>
                        </td>
                        <td style="font-size:.75rem;color:#9aada2;">{{ $lote->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Resumen de acciones tomadas --}}
<div class="tabla-card">
    <div class="tabla-header">
        <i class="bi bi-check2-square" style="color:#40916c;"></i>
        <h6>Resumen de Acciones Tomadas por los Operadores</h6>
    </div>
    <div class="acciones-grid">
        @foreach(\App\Models\HistorialAnalisi::ACCIONES_LABELS as $key => $label)
        <div class="accion-item">
            <span class="n">{{ $accionesTomadas[$key] ?? 0 }}</span>
            <span class="l">{{ $label }}</span>
        </div>
        @endforeach
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.font.family = "'DM Sans', sans-serif";
Chart.defaults.color       = '#8a9e96';

// ── 1. Pérdida económica por día ──────────────────────────────
const perdidaDia = @json($perdidaPorDia);
new Chart(document.getElementById('chartPerdidaDia'), {
    type: 'line',
    data: {
        labels: perdidaDia.map(d => d.fecha),
        datasets: [{
            label: 'Pérdida S/.',
            data: perdidaDia.map(d => parseFloat(d.total_perdida)),
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239,68,68,.08)',
            borderWidth: 2,
            pointRadius: 4,
            pointBackgroundColor: '#ef4444',
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, grid: { color: '#f0f4f2' }, ticks: { callback: v => 'S/. ' + v.toFixed(2) } },
            x: { grid: { display: false } },
        }
    }
});

// ── 2. Distribución de estados ────────────────────────────────
new Chart(document.getElementById('chartDistribucion'), {
    type: 'doughnut',
    data: {
        labels: ['Fresca', 'Madura', 'Podrida'],
        datasets: [{
            data: [{{ $totalFrescas }}, {{ $totalMaduras }}, {{ $totalPodridas }}],
            backgroundColor: ['#40916c', '#f59e0b', '#ef4444'],
            borderWidth: 0,
            hoverOffset: 6,
        }]
    },
    options: {
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});

// ── 3. Por fruta ──────────────────────────────────────────────
@if($porFruta->isNotEmpty())
const porFruta = @json($porFruta);
new Chart(document.getElementById('chartPorFruta'), {
    type: 'bar',
    data: {
        labels: porFruta.map(f => f.fruta ? f.fruta.nombre_fruta + ' ' + f.fruta.variedad : 'Sin nombre'),
        datasets: [
            { label: 'Frescas',  data: porFruta.map(f => f.frescas),  backgroundColor: '#40916c' },
            { label: 'Maduras',  data: porFruta.map(f => f.maduras),  backgroundColor: '#f59e0b' },
            { label: 'Podridas', data: porFruta.map(f => f.podridas), backgroundColor: '#ef4444' },
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            x: { stacked: false, grid: { display: false } },
            y: { beginAtZero: true, grid: { color: '#f0f4f2' } },
        }
    }
});
@endif
</script>
@endpush
