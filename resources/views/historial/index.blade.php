@extends('layouts.app')

@section('title', 'Historial de Análisis')
@section('page-title', 'Historial de Análisis')
@section('breadcrumb', 'FrutasIA / Historial')

@push('styles')
<style>
    /* Filtros */
    .filtros-card {
        background: #fff;
        border-radius: 14px;
        padding: 18px 22px;
        box-shadow: 0 2px 16px rgba(26,71,49,.07);
        margin-bottom: 20px;
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-end;
    }

    .filtro-group { display: flex; flex-direction: column; gap: 5px; }

    .filtro-group label {
        font-size: .73rem;
        font-weight: 600;
        color: #5a7a6a;
        text-transform: uppercase;
        letter-spacing: .06em;
    }

    .filtro-input {
        border: 1.5px solid #dde8e3;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: .85rem;
        color: #1a4731;
        background: #f8fafb;
        transition: border-color .2s;
        min-width: 160px;
    }

    .filtro-input:focus { outline: none; border-color: #40916c; background: #fff; }

    .btn-filtrar {
        background: #40916c;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 9px 20px;
        font-size: .88rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .2s;
        display: flex;
        align-items: center;
        gap: 6px;
        font-family: 'DM Sans', sans-serif;
        align-self: flex-end;
    }

    .btn-filtrar:hover { background: #2d6a4f; }

    .btn-limpiar {
        background: #f0f4f2;
        color: #4a5568;
        border: none;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: .85rem;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 5px;
        align-self: flex-end;
        transition: background .2s;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-limpiar:hover { background: #e4ede8; color: #1a4731; }

    /* Tabla */
    .tabla-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.07);
        overflow: hidden;
    }

    .tabla-header {
        padding: 16px 22px;
        border-bottom: 1px solid #f0f4f2;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .tabla-header h6 {
        font-family: 'Sora', sans-serif;
        font-size: .9rem;
        font-weight: 700;
        color: #1a4731;
        margin: 0;
    }

    .tabla-header .total-badge {
        margin-left: auto;
        background: #d8f3dc;
        color: #1a4731;
        font-size: .72rem;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
    }

    table thead th {
        background: #f6faf7;
        color: #5a7a6a;
        font-size: .73rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .07em;
        border: none;
        padding: 13px 16px;
        white-space: nowrap;
    }

    table tbody td {
        padding: 12px 16px;
        vertical-align: middle;
        border-color: #f0f4f2;
        font-size: .85rem;
    }

    table tbody tr:hover { background: #fafcfb; }

    .thumb {
        width: 44px; height: 44px;
        border-radius: 8px;
        object-fit: cover;
    }

    .thumb-ph {
        width: 44px; height: 44px;
        border-radius: 8px;
        background: #f0f4f2;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.1rem;
    }

    .badge-s {
        font-size: .68rem;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 20px;
    }

    .badge-s.fresca  { background: #d1fae5; color: #065f46; }
    .badge-s.madura  { background: #fef3c7; color: #92400e; }
    .badge-s.podrida { background: #fee2e2; color: #991b1b; }

    .lote-link {
        font-family: 'Sora', sans-serif;
        font-size: .72rem;
        background: #d8f3dc;
        color: #1a4731;
        padding: 2px 8px;
        border-radius: 6px;
        text-decoration: none;
        font-weight: 600;
    }

    .lote-link:hover { background: #b7e4c7; color: #1a4731; }

    .conf-mini {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .conf-track-mini {
        width: 60px;
        height: 4px;
        border-radius: 10px;
        background: #e4ede8;
        overflow: hidden;
    }

    .conf-fill-mini {
        height: 100%;
        border-radius: 10px;
        background: linear-gradient(90deg, #40916c, #74c69d);
    }

    .page-link { color: #40916c; border-color: #e4ede8; font-size: .82rem; }
    .page-item.active .page-link { background: #40916c; border-color: #40916c; }

    .pagination { padding: 14px 16px; border-top: 1px solid #f0f4f2; margin: 0; justify-content: end; }

    /* Chips de filtros activos */
    .filtros-activos {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .chip-filtro {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #d8f3dc;
        color: #1a4731;
        font-size: .75rem;
        font-weight: 600;
        padding: 4px 12px;
        border-radius: 20px;
    }
</style>
@endpush

@section('content')

{{-- Filtros activos --}}
@if(request()->hasAny(['estado', 'fruta_id', 'fecha']))
<div class="filtros-activos">
    <span style="font-size:.78rem; color:#8a9e96; align-self:center;">Filtros activos:</span>
    @if(request('estado'))
        <span class="chip-filtro"><i class="bi bi-funnel-fill"></i> Estado: {{ request('estado') }}</span>
    @endif
    @if(request('fruta_id'))
        <span class="chip-filtro"><i class="bi bi-funnel-fill"></i> Fruta: {{ $frutas->find(request('fruta_id'))?->nombre_completo }}</span>
    @endif
    @if(request('fecha'))
        <span class="chip-filtro"><i class="bi bi-funnel-fill"></i> Fecha: {{ request('fecha') }}</span>
    @endif
</div>
@endif

{{-- Barra de filtros --}}
<form method="GET" action="{{ route('historial.index') }}">
    <div class="filtros-card">

        <div class="filtro-group">
            <label>Estado IA</label>
            <select name="estado" class="filtro-input">
                <option value="">Todos los estados</option>
                <option value="Fresca"  {{ request('estado') === 'Fresca'  ? 'selected' : '' }}>🟢 Fresca</option>
                <option value="Madura"  {{ request('estado') === 'Madura'  ? 'selected' : '' }}>🟡 Madura</option>
                <option value="Podrida" {{ request('estado') === 'Podrida' ? 'selected' : '' }}>🔴 Podrida</option>
            </select>
        </div>

        <div class="filtro-group">
            <label>Fruta</label>
            <select name="fruta_id" class="filtro-input">
                <option value="">Todas las frutas</option>
                @foreach($frutas as $fruta)
                    <option value="{{ $fruta->id }}" {{ request('fruta_id') == $fruta->id ? 'selected' : '' }}>
                        {{ $fruta->nombre_completo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filtro-group">
            <label>Fecha</label>
            <input type="date" name="fecha" class="filtro-input"
                   value="{{ request('fecha') }}" max="{{ now()->format('Y-m-d') }}">
        </div>

        <button type="submit" class="btn-filtrar">
            <i class="bi bi-search"></i> Filtrar
        </button>

        <a href="{{ route('historial.index') }}" class="btn-limpiar">
            <i class="bi bi-x-circle"></i> Limpiar
        </a>
    </div>
</form>

{{-- Tabla principal --}}
<div class="tabla-card">
    <div class="tabla-header">
        <i class="bi bi-clock-history" style="color:#40916c;"></i>
        <h6>Todos los Análisis</h6>
        <span class="total-badge">{{ $historial->total() }} registros</span>
    </div>

    @if($historial->isEmpty())
        <div style="text-align:center; padding:60px 20px; color:#9aada2;">
            <i class="bi bi-inbox" style="font-size:3rem; display:block; margin-bottom:12px; opacity:.3;"></i>
            <p style="margin:0;">No se encontraron análisis con los filtros aplicados.</p>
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
                        <th>Lote</th>
                        <th>Operador</th>
                        <th>Pérdida S/.</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($historial as $analisis)
                    <tr>
                        <td style="color:#c4d9cc; font-size:.75rem;">{{ $analisis->id }}</td>
                        <td>
                            @if($analisis->ruta_imagen && \Illuminate\Support\Facades\Storage::disk('public')->exists($analisis->ruta_imagen))
                                <img src="{{ Storage::url($analisis->ruta_imagen) }}" class="thumb" alt="img">
                            @else
                                <div class="thumb-ph"></div>
                            @endif
                        </td>
                        <td style="font-weight:500; color:#1a4731;">
                            {{ $analisis->fruta?->nombre_completo ?? '—' }}
                        </td>
                        <td>
                            <span class="badge-s {{ strtolower($analisis->estado_predicho) }}">
                                {{ $analisis->estado_predicho }}
                            </span>
                        </td>
                        <td>
                            <div class="conf-mini">
                                <div class="conf-track-mini">
                                    <div class="conf-fill-mini" style="width:{{ $analisis->confianza_ia }}%"></div>
                                </div>
                                <span style="font-size:.75rem; color:#5a7a6a;">{{ $analisis->confianza_ia }}%</span>
                            </div>
                        </td>
                        <td style="font-size:.78rem; color:#5a7a6a;">
                            {{ $analisis->recomendacion_accion }}
                        </td>
                        <td>
                            @if($analisis->lote)
                                <a href="{{ route('lotes.show', $analisis->lote) }}" class="lote-link">
                                    {{ $analisis->lote->codigo_lote }}
                                </a>
                            @else
                                <span style="color:#c4d9cc; font-size:.78rem;">—</span>
                            @endif
                        </td>
                        <td style="font-size:.78rem; color:#8a9e96;">
                            {{ $analisis->usuario?->name ?? '—' }}
                        </td>
                        <td style="font-size:.8rem; font-weight:600; color:{{ $analisis->costo_estimado_perdida > 0 ? '#dc2626' : '#9aada2' }};">
                            {{ $analisis->costo_estimado_perdida > 0 ? 'S/. ' . number_format($analisis->costo_estimado_perdida, 2) : '—' }}
                        </td>
                        <td style="font-size:.75rem; color:#9aada2; white-space:nowrap;">
                            {{ $analisis->created_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        
    @endif
</div>

@endsection