@extends('layouts.app')

@section('title', 'Gestión de Lotes')
@section('page-title', 'Gestión de Lotes')
@section('breadcrumb', 'FrutasIA / Lotes')

@push('styles')
<style>
    .page-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-toolbar h5 {
        font-family: 'Sora', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #1a4731;
        margin: 0;
    }

    .btn-ia {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 20px;
        border-radius: 10px;
        font-size: .88rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all .2s;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-verde  { background: #40916c; color: #fff; }
    .btn-verde:hover { background: #2d6a4f; color: #fff; }

    /* Tabla */
    .tabla-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        overflow: hidden;
    }

    .tabla-card table thead th {
        background: #f6faf7;
        color: #5a7a6a;
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        border: none;
        padding: 14px 18px;
        white-space: nowrap;
    }

    .tabla-card table tbody td {
        padding: 14px 18px;
        vertical-align: middle;
        border-color: #f0f4f2;
        font-size: .88rem;
    }

    .tabla-card table tbody tr:hover { background: #f8fafb; }

    .codigo-pill {
        font-family: 'Sora', sans-serif;
        font-size: .78rem;
        font-weight: 700;
        background: #d8f3dc;
        color: #1a4731;
        padding: 4px 11px;
        border-radius: 8px;
        white-space: nowrap;
    }

    .badge-estado {
        font-size: .72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        letter-spacing: .03em;
    }

    .badge-aprobado  { background: #d1fae5; color: #065f46; }
    .badge-rechazado { background: #fee2e2; color: #991b1b; }
    .badge-pendiente { background: #fef3c7; color: #92400e; }

    .desperdicio-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 120px;
    }

    .progress-thin {
        flex: 1;
        height: 6px;
        border-radius: 10px;
        background: #e4ede8;
        overflow: hidden;
    }

    .progress-thin-fill {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #40916c, #e63946);
    }

    .btn-ver {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 14px;
        border-radius: 8px;
        font-size: .78rem;
        font-weight: 600;
        background: #f0f4f2;
        color: #1a4731;
        text-decoration: none;
        transition: background .2s;
    }

    .btn-ver:hover { background: #d8f3dc; color: #1a4731; }

    .tabla-card .pagination {
        margin: 0;
        padding: 14px 18px;
        border-top: 1px solid #f0f4f2;
        justify-content: end;
    }

    .page-link {
        color: #40916c;
        border-color: #e4ede8;
        font-size: .82rem;
    }

    .page-item.active .page-link { background: #40916c; border-color: #40916c; }

    /* Stats top */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-mini {
        background: #fff;
        border-radius: 12px;
        padding: 16px 18px;
        box-shadow: 0 2px 12px rgba(26,71,49,.06);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .stat-mini .icon {
        font-size: 1.4rem;
        width: 40px; height: 40px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
    }

    .stat-mini h4 {
        font-family: 'Sora', sans-serif;
        font-size: 1.4rem;
        font-weight: 800;
        color: #1a4731;
        margin: 0;
        line-height: 1;
    }

    .stat-mini p { font-size: .72rem; color: #8a9e96; margin: 3px 0 0; }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #9aada2;
    }

    .empty-state i { font-size: 3rem; display: block; margin-bottom: 12px; opacity: .3; }
</style>
@endpush

@section('content')

{{-- Toolbar --}}
<div class="page-toolbar">
    <h5><i class="bi bi-boxes me-2" style="color:#40916c;"></i> Todos los Lotes</h5>
    <form method="POST" action="{{ route('lotes.abrir') }}">
        @csrf
        <button type="submit" class="btn-ia btn-verde">
            Abrir Nuevo Lote
        </button>
    </form>
</div>


<div class="stats-row">
    <div class="stat-mini">
        <div>
            <h4>{{ $lotes->total() }}</h4>
            <p>Lotes totales</p>
        </div>
    </div>
    <div class="stat-mini">
        <div>
            <h4>{{ $lotes->getCollection()->where('estado_lote', 'Aprobado')->count() }}</h4>
            <p>Aprobados</p>
        </div>
    </div>
    <div class="stat-mini">
        <div>
            <h4>{{ $lotes->getCollection()->where('estado_lote', 'Rechazado')->count() }}</h4>
            <p>Rechazados</p>
        </div>
    </div>
</div>

<div class="tabla-card">
    @if($lotes->isEmpty())
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>No hay lotes registrados aún.<br>Abre tu primer lote y comienza a analizar frutas.</p>
            <form method="POST" action="{{ route('lotes.abrir') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn-ia btn-verde">
                    <i class="bi bi-plus-circle-fill"></i> Abrir Primer Lote
                </button>
            </form>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Estado</th>
                        <th>Operador</th>
                        <th>Frutas</th>
                        <th>Podridas</th>
                        <th>Desperdicio</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lotes as $lote)
                    <tr>
                        <td><span class="codigo-pill">{{ $lote->codigo_lote }}</span></td>
                        <td>
                            <span class="badge-estado badge-{{ strtolower($lote->estado_lote) }}">
                                {{ $lote->estado_lote }}
                            </span>
                        </td>
                        <td style="color:#4a5568;">{{ $lote->usuario->name ?? '—' }}</td>
                        <td style="font-weight:600; color:#1a4731;">{{ $lote->total_frutas }}</td>
                        <td style="color:#dc2626;">{{ $lote->total_podridas }}</td>
                        <td>
                            <div class="desperdicio-wrap">
                                <div class="progress-thin">
                                    <div class="progress-thin-fill"
                                        style="width:{{ min($lote->porcentaje_desperdicio, 100) }}%"></div>
                                </div>
                                <span style="font-size:.78rem; color:#4a5568; min-width:38px;">
                                    {{ number_format($lote->porcentaje_desperdicio, 1) }}%
                                </span>
                            </div>
                        </td>
                        <td style="color:#9aada2; font-size:.8rem;">
                            {{ $lote->created_at->format('d/m/Y H:i') }}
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

        {{ $lotes->links() }}
    @endif
</div>

@endsection