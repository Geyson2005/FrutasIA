@extends('layouts.app')

@section('title', 'Configuración del Sistema')
@section('page-title', 'Configuración del Sistema')
@section('breadcrumb', 'FrutasIA / Administración / Configuración')

@push('styles')
<style>
    .config-layout { display: grid; grid-template-columns: 1fr 340px; gap: 20px; align-items: start; }

    .form-card { background: #fff; border-radius: 16px; box-shadow: 0 2px 20px rgba(26,71,49,.08); overflow: hidden; }
    .form-header { background: linear-gradient(135deg, #1a4731, #2d6a4f); padding: 22px 28px; display: flex; align-items: center; gap: 14px; }
    .form-header .hicon { width: 48px; height: 48px; background: rgba(255,255,255,.15); border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
    .form-header h5 { font-family: 'Sora', sans-serif; font-weight: 700; font-size: 1.1rem; color: #fff; margin: 0 0 3px; }
    .form-header p  { font-size: .75rem; color: rgba(255,255,255,.65); margin: 0; }
    .form-body { padding: 28px; }

    .field-group { margin-bottom: 28px; }
    .field-label { display: block; font-size: .85rem; font-weight: 700; color: #1a4731; margin-bottom: 6px; }
    .field-desc  { font-size: .78rem; color: #8a9e96; margin-bottom: 12px; line-height: 1.5; }

    /* Slider de umbral */
    .slider-wrap { position: relative; }
    .slider-value {
        font-family: 'Sora', sans-serif; font-size: 2.5rem; font-weight: 800;
        color: #1a4731; text-align: center; margin-bottom: 8px;
        transition: color .3s;
    }
    .slider-value.warning { color: #f59e0b; }
    .slider-value.danger  { color: #ef4444; }

    input[type="range"] {
        width: 100%; height: 8px; border-radius: 10px;
        appearance: none; background: #e4ede8; outline: none; cursor: pointer;
    }
    input[type="range"]::-webkit-slider-thumb {
        appearance: none; width: 22px; height: 22px;
        border-radius: 50%; background: #40916c;
        cursor: pointer; box-shadow: 0 2px 6px rgba(64,145,108,.4);
        transition: background .2s;
    }
    input[type="range"]::-webkit-slider-thumb:hover { background: #2d6a4f; }

    .slider-labels { display: flex; justify-content: space-between; font-size: .72rem; color: #9aada2; margin-top: 6px; }

    /* Zonas de color en el slider */
    .slider-zones { display: flex; height: 6px; border-radius: 10px; overflow: hidden; margin-top: 8px; }
    .zona-verde  { background: #40916c; }
    .zona-ambar  { background: #f59e0b; }
    .zona-rojo   { background: #ef4444; }

    /* Input numérico de días */
    .dias-input-wrap { display: flex; align-items: center; gap: 12px; }
    .dias-btn {
        width: 38px; height: 38px; border: 1.5px solid #dde8e3; border-radius: 10px;
        background: #f8fafb; font-size: 1.2rem; cursor: pointer; display: flex;
        align-items: center; justify-content: center; transition: all .2s; color: #1a4731;
    }
    .dias-btn:hover { background: #d8f3dc; border-color: #40916c; }
    .dias-display {
        font-family: 'Sora', sans-serif; font-size: 1.5rem; font-weight: 800;
        color: #1a4731; min-width: 60px; text-align: center;
    }
    .dias-label { font-size: .78rem; color: #8a9e96; }
    input[type="hidden"] {}

    /* Botón guardar */
    .btn-guardar {
        width: 100%; background: #40916c; color: #fff; border: none; border-radius: 10px;
        padding: 13px; font-family: 'Sora', sans-serif; font-size: .95rem; font-weight: 700;
        cursor: pointer; transition: background .2s; display: flex; align-items: center;
        justify-content: center; gap: 8px; margin-top: 8px;
    }
    .btn-guardar:hover { background: #2d6a4f; }

    /* Panel lateral de info */
    .info-panel { display: flex; flex-direction: column; gap: 14px; }

    .info-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 16px rgba(26,71,49,.07); padding: 18px; }
    .info-card h6 { font-family: 'Sora', sans-serif; font-size: .88rem; font-weight: 700; color: #1a4731; margin: 0 0 12px; display: flex; align-items: center; gap: 7px; }

    /* Historial de cambios */
    .cambio-item { display: flex; align-items: flex-start; gap: 10px; padding: 10px 0; border-bottom: 1px solid #f0f4f2; }
    .cambio-item:last-child { border-bottom: none; }
    .cambio-dot { width: 8px; height: 8px; border-radius: 50%; background: #40916c; margin-top: 4px; flex-shrink: 0; }
    .cambio-info { font-size: .78rem; color: #5a7a6a; }
    .cambio-info strong { color: #1a4731; font-weight: 600; display: block; margin-bottom: 2px; }
    .cambio-fecha { font-size: .7rem; color: #9aada2; }

    /* Explicación de niveles */
    .nivel-item { display: flex; align-items: center; gap: 10px; padding: 8px 0; border-bottom: 1px solid #f0f4f2; font-size: .8rem; }
    .nivel-item:last-child { border-bottom: none; }
    .nivel-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    @media (max-width: 900px) { .config-layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

<div class="config-layout">

    {{-- Formulario principal --}}
    <div class="form-card">
        <div class="form-header">
            <div class="hicon">⚙️</div>
            <div>
                <h5>Parámetros del Sistema</h5>
                <p>Los cambios aplican a todos los lotes y análisis futuros.</p>
            </div>
        </div>
        <div class="form-body">
            <form method="POST" action="{{ route('configuracion.update') }}">
                @csrf
                @method('PUT')

                {{-- Umbral de rechazo --}}
                <div class="field-group">
                    <label class="field-label">
                        <i class="bi bi-percent me-1" style="color:#ef4444;"></i>
                        Umbral de rechazo de lote
                    </label>
                    <p class="field-desc">
                        Porcentaje máximo de frutas podridas permitido en un lote.
                        Si se supera al cerrar el lote, este queda como <strong>Rechazado</strong>
                        y las alertas en tiempo real se activarán antes de llegar a este límite.
                    </p>

                    <div class="slider-wrap">
                        <div class="slider-value" id="umbralDisplay">
                            {{ old('umbral_rechazo_lote', $config?->umbral_rechazo_lote ?? 20) }}%
                        </div>
                        <input type="range" name="umbral_rechazo_lote" id="umbralSlider"
                               min="1" max="100" step="1"
                               value="{{ old('umbral_rechazo_lote', $config?->umbral_rechazo_lote ?? 20) }}">
                        <div class="slider-labels">
                            <span>1% (muy estricto)</span>
                            <span>50%</span>
                            <span>100% (sin límite)</span>
                        </div>
                        <div class="slider-zones mt-2">
                            <div class="zona-verde" style="flex:2"></div>
                            <div class="zona-ambar" style="flex:1"></div>
                            <div class="zona-rojo"  style="flex:1"></div>
                        </div>
                        <div class="slider-labels" style="margin-top:3px;">
                            <span style="color:#40916c;">✅ Aprobado</span>
                            <span style="color:#f59e0b;">⚠️ Alerta</span>
                            <span style="color:#ef4444;">❌ Rechazado</span>
                        </div>
                    </div>

                    @error('umbral_rechazo_lote')
                        <div style="font-size:.75rem;color:#dc2626;margin-top:6px;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Días de alerta de madurez --}}
                <div class="field-group">
                    <label class="field-label">
                        <i class="bi bi-calendar-check me-1" style="color:#f59e0b;"></i>
                        Días de anticipación para alerta de madurez
                    </label>
                    <p class="field-desc">
                        Con cuántos días de anticipación el sistema debe alertar sobre
                        frutas clasificadas como <strong>Maduras</strong> que están próximas
                        a deteriorarse. Útil para priorizar la venta o procesamiento.
                    </p>

                    @php $diasActual = old('dias_alerta_madurez', $config?->dias_alerta_madurez ?? 3); @endphp

                    <div class="dias-input-wrap">
                        <button type="button" class="dias-btn" id="diasMenos">−</button>
                        <div>
                            <div class="dias-display" id="diasDisplay">{{ $diasActual }}</div>
                            <div class="dias-label" style="text-align:center;">días</div>
                        </div>
                        <button type="button" class="dias-btn" id="diasMas">+</button>
                        <input type="hidden" name="dias_alerta_madurez" id="diasInput" value="{{ $diasActual }}">
                    </div>

                    @error('dias_alerta_madurez')
                        <div style="font-size:.75rem;color:#dc2626;margin-top:6px;">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn-guardar">
                    <i class="bi bi-check-circle-fill"></i> Guardar Configuración
                </button>
            </form>
        </div>
    </div>

    {{-- Panel lateral --}}
    <div class="info-panel">

        {{-- Config actual --}}
        <div class="info-card">
            <h6><i class="bi bi-info-circle-fill" style="color:#40916c;"></i> Configuración Activa</h6>
            @if($config)
                <div style="background:#f0faf4;border-radius:10px;padding:14px;text-align:center;margin-bottom:12px;">
                    <div style="font-family:'Sora',sans-serif;font-size:2rem;font-weight:800;color:#1a4731;">
                        {{ $config->umbral_rechazo_lote }}%
                    </div>
                    <div style="font-size:.75rem;color:#5a7a6a;">Umbral de rechazo actual</div>
                </div>
                <div style="font-size:.8rem;color:#5a7a6a;text-align:center;">
                    Alerta de madurez: <strong>{{ $config->dias_alerta_madurez }} días</strong><br>
                    <span style="font-size:.72rem;color:#9aada2;">
                        Actualizado {{ $config->updated_at->diffForHumans() }}
                        por {{ $config->actualizadoPor->name ?? '—' }}
                    </span>
                </div>
            @else
                <p style="font-size:.82rem;color:#9aada2;text-align:center;margin:0;">
                    Sin configuración registrada. Se usarán los valores por defecto.
                </p>
            @endif
        </div>

        {{-- Explicación de alertas --}}
        <div class="info-card">
            <h6><i class="bi bi-bell-fill" style="color:#f59e0b;"></i> Niveles de Alerta en Captura</h6>
            <div class="nivel-item">
                <div class="nivel-dot" style="background:#40916c;"></div>
                <div style="font-size:.78rem;">
                    <strong style="color:#1a4731;">Normal</strong> — Desperdicio menor al 50% del umbral
                </div>
            </div>
            <div class="nivel-item">
                <div class="nivel-dot" style="background:#f59e0b;"></div>
                <div style="font-size:.78rem;">
                    <strong style="color:#92400e;">Advertencia</strong> — Entre 50% y 85% del umbral
                </div>
            </div>
            <div class="nivel-item">
                <div class="nivel-dot" style="background:#f97316;"></div>
                <div style="font-size:.78rem;">
                    <strong style="color:#9a3412;">Peligro</strong> — Entre 85% y 100% del umbral
                </div>
            </div>
            <div class="nivel-item">
                <div class="nivel-dot" style="background:#ef4444;"></div>
                <div style="font-size:.78rem;">
                    <strong style="color:#991b1b;">Crítico</strong> — Supera el umbral → lote RECHAZADO
                </div>
            </div>
        </div>

        {{-- Historial de cambios --}}
        @php
            $historialConfig = \App\Models\ConfiguracionSistema::with('actualizadoPor')
                ->latest()->take(5)->get();
        @endphp
        @if($historialConfig->count() > 1)
        <div class="info-card">
            <h6><i class="bi bi-clock-history" style="color:#40916c;"></i> Últimos Cambios</h6>
            @foreach($historialConfig as $c)
            <div class="cambio-item">
                <div class="cambio-dot"></div>
                <div class="cambio-info">
                    <strong>Umbral {{ $c->umbral_rechazo_lote }}% · {{ $c->dias_alerta_madurez }} días</strong>
                    por {{ $c->actualizadoPor->name ?? '—' }}
                    <div class="cambio-fecha">{{ $c->created_at->format('d/m/Y H:i') }}</div>
                </div>
            </div>
            @endforeach
        </div>
        @endif

    </div>
</div>

@endsection

@push('scripts')
<script>
    // ── Slider de umbral ──
    const slider  = document.getElementById('umbralSlider');
    const display = document.getElementById('umbralDisplay');

    function actualizarSlider(val) {
        display.textContent = val + '%';
        display.className   = 'slider-value' + (val > 30 ? ' danger' : val > 15 ? ' warning' : '');
        // Actualizar color del track
        const pct = ((val - 1) / 99) * 100;
        slider.style.background = `linear-gradient(to right, #40916c ${pct}%, #e4ede8 ${pct}%)`;
    }

    slider.addEventListener('input', () => actualizarSlider(slider.value));
    actualizarSlider(slider.value); // Inicializar

    // ── Días de alerta ──
    const diasDisplay = document.getElementById('diasDisplay');
    const diasInput   = document.getElementById('diasInput');
    let diasVal = parseInt(diasInput.value);

    document.getElementById('diasMenos').addEventListener('click', () => {
        if (diasVal > 1) { diasVal--; diasDisplay.textContent = diasVal; diasInput.value = diasVal; }
    });

    document.getElementById('diasMas').addEventListener('click', () => {
        if (diasVal < 30) { diasVal++; diasDisplay.textContent = diasVal; diasInput.value = diasVal; }
    });
</script>
@endpush
