@extends('layouts.app')

@section('title', 'Sesiones de Turno')
@section('page-title', 'Sesiones de Turno')
@section('breadcrumb', 'FrutasIA / Sesiones')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/indexSesiones.css') }}">
@endpush

@section('content')

@php $sesionActiva = \App\Models\SesionTurno::activaDe(Auth::id()); @endphp

{{-- Banner sesión activa + form cerrar --}}
@if($sesionActiva)
<div class="sesion-activa-card">
    <span class="icon-turno">{{ $sesionActiva->iconoTurno() }}</span>
    <div>
        <h4>Turno de {{ ucfirst($sesionActiva->turno) }} en curso</h4>
        <p>
            Iniciado {{ $sesionActiva->iniciado_en->format('d/m/Y H:i') }}
            &nbsp;·&nbsp; {{ $sesionActiva->duracionMinutos() }} minutos activo
        </p>
    </div>
    <div class="sesion-stats">
        <div class="sesion-stat">
            <strong>{{ $sesionActiva->historialAnalisis()->count() }}</strong>
            <span>Análisis</span>
        </div>
        <div class="sesion-stat">
            <strong>{{ $sesionActiva->lotes()->count() }}</strong>
            <span>Lotes</span>
        </div>
        <div class="sesion-stat">
            <strong>S/. {{ number_format($sesionActiva->historialAnalisis()->where('estado_predicho','Podrida')->sum('costo_estimado_perdida'), 2) }}</strong>
            <span>Pérdida</span>
        </div>
    </div>
    <button class="btn-cerrar-sesion" data-bs-toggle="modal" data-bs-target="#modalCerrarSesion">
        <i class="bi bi-stop-circle-fill"></i> Cerrar Turno
    </button>
</div>

{{-- Modal cerrar sesión --}}
<div class="modal fade" id="modalCerrarSesion" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ route('sesiones.cerrar') }}">
                @csrf
                <input type="hidden" name="sesion_id" value="{{ $sesionActiva->id }}">
                <div class="modal-header" style="background:linear-gradient(135deg,#7f1d1d,#dc2626);border:none;">
                    <h5 class="modal-title" style="color:#fff;font-family:'Sora',sans-serif;font-weight:700;">
                        <i class="bi bi-stop-circle me-2"></i>Cerrar Turno
                    </h5>
                    <button type="button" class="btn-close" style="filter:invert(1);" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <p style="font-size:.88rem;color:#4a5568;margin-bottom:16px;">
                        Al cerrar el turno se calculará el resumen de actividad.
                        Esta acción no puede deshacerse.
                    </p>
                    <label style="font-size:.8rem;font-weight:600;color:#1a4731;margin-bottom:6px;display:block;">
                        Observaciones del turno (opcional)
                    </label>
                    <textarea name="observaciones" rows="3"
                                style="width:100%;border:1.5px solid #dde8e3;border-radius:10px;padding:10px 13px;font-size:.88rem;font-family:'DM Sans',sans-serif;"
                                placeholder="Ej: Sin incidentes. Se detectó lote con humedad del proveedor Torres."></textarea>
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="submit"
                            style="background:#dc2626;color:#fff;border:none;border-radius:10px;padding:11px 28px;font-family:'Sora',sans-serif;font-size:.9rem;font-weight:700;cursor:pointer;">
                        <i class="bi bi-stop-circle-fill me-1"></i> Confirmar cierre de turno
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

{{-- Abrir nuevo turno (solo si no hay activo) --}}
@if(! $sesionActiva)
<div class="abrir-turno-card">
    <h6><i class="bi bi-play-circle-fill" style="color:#40916c;"></i> Iniciar Nuevo Turno</h6>
    <form method="POST" action="{{ route('sesiones.abrir') }}">
        @csrf
        <div class="turnos-grid">
            <div class="turno-opcion">
                <input type="radio" name="turno" id="t_manana" value="mañana" checked>
                <label for="t_manana">
                    <span class="turno-name">Mañana</span>
                    <span class="turno-hora">06:00 – 13:00</span>
                </label>
            </div>
            <div class="turno-opcion">
                <input type="radio" name="turno" id="t_tarde" value="tarde">
                <label for="t_tarde">
                    <span class="turno-name">Tarde</span>
                    <span class="turno-hora">13:00 – 20:00</span>
                </label>
            </div>
            <div class="turno-opcion">
                <input type="radio" name="turno" id="t_noche" value="noche">
                <label for="t_noche">
                    <span class="turno-name">Noche</span>
                    <span class="turno-hora">20:00 – 06:00</span>
                </label>
            </div>
        </div>
        <button type="submit" class="btn-abrir-turno">
            <i class="bi bi-play-fill"></i> Iniciar Turno
        </button>
    </form>
</div>
@endif

{{-- Historial de sesiones --}}
<div class="tabla-card">
    <div class="tabla-header">
        <i class="bi bi-person-badge-fill" style="color:#40916c;"></i>
        <h6>Historial de Sesiones</h6>
        <span style="margin-left:auto;font-size:.78rem;color:#9aada2;">{{ $sesiones->total() }} sesiones</span>
    </div>

    @if($sesiones->isEmpty())
        <div style="text-align:center;padding:50px 20px;color:#9aada2;">
            <i class="bi bi-person-badge" style="font-size:3rem;display:block;margin-bottom:12px;opacity:.3;"></i>
            <p style="margin:0;">No hay sesiones registradas aún.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Turno</th>
                        <th>Operador</th>
                        <th>Inicio</th>
                        <th>Duración</th>
                        <th>Análisis</th>
                        <th>Lotes</th>
                        <th>Pérdida S/.</th>
                        <th>Estado</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sesiones as $s)
                    <tr>
                        <td>
                            <span class="turno-badge {{ str_replace('ñ','n', $s->turno) }}">
                                {{ $s->iconoTurno() }} {{ ucfirst($s->turno) }}
                            </span>
                        </td>
                        <td style="color:#4a5568;">{{ $s->usuario->name ?? '—' }}</td>
                        <td style="font-size:.8rem;color:#5a7a6a;">
                            {{ $s->iniciado_en->format('d/m/Y H:i') }}
                        </td>
                        <td style="font-size:.82rem;">
                            @if($s->estaActiva())
                                <span style="color:#40916c;font-weight:600;">
                                    {{ $s->duracionMinutos() }} min
                                </span>
                            @else
                                {{ $s->duracionMinutos() }} min
                            @endif
                        </td>
                        <td style="font-weight:600;color:#1a4731;text-align:center;">
                            {{ $s->total_analisis }}
                        </td>
                        <td style="text-align:center;color:#4a5568;">{{ $s->total_lotes }}</td>
                        <td style="color:{{ $s->perdida_turno_soles > 0 ? '#dc2626' : '#9aada2' }};font-weight:600;">
                            S/. {{ number_format($s->perdida_turno_soles, 2) }}
                        </td>
                        <td>
                            <span class="estado-badge {{ $s->estaActiva() ? 'activa' : 'cerrada' }}">
                                {{ $s->estaActiva() ? '● Activa' : 'Cerrada' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('sesiones.show', $s) }}" class="btn-ver">
                                <i class="bi bi-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $sesiones->links() }}
    @endif
</div>

@endsection
