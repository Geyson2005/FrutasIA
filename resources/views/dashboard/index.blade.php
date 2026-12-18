@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'FrutasIA / Dashboard')

@push('styles')
<style>
    
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 22px 24px;
        box-shadow: 0 2px 16px rgba(26,71,49,.07);
        display: flex;
        align-items: center;
        gap: 18px;
        transition: transform .2s, box-shadow .2s;
        border: 1px solid #eaf2ec;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 24px rgba(26,71,49,.12);
    }

    .stat-icon {
        width: 52px; height: 52px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
        flex-shrink: 0;
    }

    .stat-icon.verde  { background: #d8f3dc; }
    .stat-icon.azul   { background: #dbeafe; }
    .stat-icon.rojo   { background: #fde8e8; }
    .stat-icon.ambar  { background: #fef3c7; }

    .stat-info h3 {
        font-family: 'Sora', sans-serif;
        font-size: 1.75rem;
        font-weight: 800;
        color: #1a4731;
        margin: 0;
        line-height: 1;
    }

    .stat-info p {
        font-size: .78rem;
        color: #8a9e96;
        margin: 5px 0 0;
        font-weight: 400;
    }

    .config-banner {
        background: linear-gradient(135deg, #1a4731 0%, #2d6a4f 100%);
        border-radius: 14px;
        padding: 20px 28px;
        color: #fff;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 4px 20px rgba(26,71,49,.2);
    }

    .config-banner i { font-size: 2rem; opacity: .7; }

    .config-banner h5 {
        font-family: 'Sora', sans-serif;
        font-weight: 700;
        margin: 0 0 4px;
        font-size: 1rem;
    }

    .config-banner p {
        margin: 0;
        font-size: .83rem;
        opacity: .75;
    }

    .config-banner .badge-umbral {
        margin-left: auto;
        background: rgba(255,255,255,.2);
        border: 1px solid rgba(255,255,255,.3);
        border-radius: 30px;
        padding: 6px 18px;
        font-family: 'Sora', sans-serif;
        font-size: 1.2rem;
        font-weight: 700;
        white-space: nowrap;
    }

    
    .section-title {
        font-family: 'Sora', sans-serif;
        font-size: .95rem;
        font-weight: 700;
        color: #1a4731;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #e4ede8;
    }

    .table-lotes thead th {
        background: #f6faf7;
        color: #5a7a6a;
        font-size: .78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .06em;
        border: none;
        padding: 12px 16px;
    }

    .table-lotes tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        border-color: #f0f4f2;
        font-size: .88rem;
    }

    .table-lotes tbody tr:hover { background: #f8fafb; }

    .codigo-lote {
        font-family: 'Sora', sans-serif;
        font-size: .82rem;
        font-weight: 600;
        color: #1a4731;
        background: #d8f3dc;
        padding: 3px 10px;
        border-radius: 6px;
    }

    
    .badge-estado {
        font-size: .72rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
        letter-spacing: .03em;
    }

    .badge-aprobado  { background: #d1fae5; color: #065f46; }
    .badge-rechazado { background: #fee2e2; color: #991b1b; }
    .badge-pendiente { background: #fef3c7; color: #92400e; }

    
    .donut-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        padding: 16px 0;
    }

    
    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #9aada2;
    }

    .empty-state i { font-size: 2.5rem; opacity: .4; display: block; margin-bottom: 10px; }
    .empty-state p { font-size: .88rem; margin: 0; }
</style>
@endpush

@section('content')

<div class="row g-3 mb-4">

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-info">
                <h3>{{ number_format($stats['total_lotes']) }}</h3>
                <p>Lotes Registrados</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-info">
                <h3>{{ number_format($stats['lotes_aprobados']) }}</h3>
                <p>Lotes Aprobados</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-info">
                <h3>{{ number_format($stats['frutas_podridas']) }}</h3>
                <p>Frutas Podridas Detectadas</p>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-info">
                <h3>S/. {{ number_format($stats['perdida_total_soles'], 2) }}</h3>
                <p>Pérdida Económica Total</p>
            </div>
        </div>
    </div>

</div>


<div class="row g-3 mb-4">

    <div class="col-lg-8">
        <div class="card-ia p-4 h-100">
            <h6 class="section-title">
                <i class="bi bi-clock-history"></i>
                Lotes Recientes
            </h6>

            @if($ultimosLotes->isEmpty())
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>Aún no hay lotes registrados.<br>Comenzarás a verlos aquí desde la Fase 2.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-lotes align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Operador</th>
                                <th>Estado</th>
                                <th>Frutas</th>
                                <th>Desperdicio</th>
                                <th>Fecha</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ultimosLotes as $lote)
                            <tr>
                                <td><span class="codigo-lote">{{ $lote->codigo_lote }}</span></td>
                                <td>{{ $lote->usuario->name ?? '—' }}</td>
                                <td>
                                    <span class="badge-estado badge-{{ strtolower($lote->estado_lote) }}">
                                        {{ $lote->estado_lote }}
                                    </span>
                                </td>
                                <td>{{ $lote->total_frutas }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height:6px; border-radius:10px;">
                                            <div class="progress-bar bg-danger"
                                                style="width: {{ min($lote->porcentaje_desperdicio, 100) }}%">
                                            </div>
                                        </div>
                                        <small style="color:#8a9e96; min-width:38px;">
                                            {{ number_format($lote->porcentaje_desperdicio, 1) }}%
                                        </small>
                                    </div>
                                </td>
                                <td style="color:#9aada2; font-size:.8rem;">
                                    {{ $lote->created_at->format('d/m/Y') }}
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

</div>

@endsection


