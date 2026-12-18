@extends('layouts.app')

@section('title', 'Editar ' . $catalogo->nombre_completo)
@section('page-title', 'Editar Fruta del Catálogo')
@section('breadcrumb', 'FrutasIA / Catálogo / Editar')

@push('styles')
<style>
    .form-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 2px 20px rgba(26,71,49,.08);
        overflow: hidden;
        max-width: 680px;
    }

    .form-card-header {
        background: linear-gradient(135deg, #1e3a5f, #2563eb);
        padding: 22px 28px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .form-card-header .header-icon {
        width: 48px; height: 48px;
        background: rgba(255,255,255,.15);
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.6rem;
    }

    .form-card-header h5 {
        font-family: 'Sora', sans-serif;
        font-weight: 700;
        font-size: 1.1rem;
        color: #fff;
        margin: 0 0 4px;
    }

    .form-card-header p {
        font-size: .78rem;
        color: rgba(255,255,255,.65);
        margin: 0;
    }

    .form-body { padding: 28px; }

    .field-group { margin-bottom: 22px; }

    .field-label {
        display: block;
        font-size: .8rem;
        font-weight: 600;
        color: #1a4731;
        margin-bottom: 7px;
    }

    .field-label span { color: #dc2626; margin-left: 2px; }

    .field-hint { font-size: .72rem; color: #9aada2; margin-top: 5px; }

    .input-ia {
        width: 100%;
        border: 1.5px solid #dde8e3;
        border-radius: 10px;
        padding: 11px 14px;
        font-size: .9rem;
        color: #1a4731;
        background: #f8fafb;
        transition: border-color .2s, box-shadow .2s;
        font-family: 'DM Sans', sans-serif;
    }

    .input-ia:focus {
        outline: none;
        border-color: #40916c;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(64,145,108,.1);
    }

    .input-ia.is-invalid { border-color: #dc2626; }

    .input-prefix-wrap { position: relative; }
    .input-prefix {
        position: absolute;
        left: 14px; top: 50%;
        transform: translateY(-50%);
        font-size: .82rem;
        font-weight: 700;
        color: #40916c;
        pointer-events: none;
    }
    .input-prefix-wrap .input-ia { padding-left: 38px; }

    .input-suffix-wrap { position: relative; }
    .input-suffix {
        position: absolute;
        right: 14px; top: 50%;
        transform: translateY(-50%);
        font-size: .78rem;
        color: #8a9e96;
        pointer-events: none;
    }
    .input-suffix-wrap .input-ia { padding-right: 50px; }

    .error-msg { font-size: .75rem; color: #dc2626; margin-top: 5px; display: flex; align-items: center; gap: 4px; }

    /* Toggle activo */
    .toggle-activo-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 14px 16px;
        background: #f8fafb;
        border-radius: 10px;
        border: 1.5px solid #dde8e3;
    }

    .toggle-switch {
        position: relative;
        width: 44px; height: 24px;
        flex-shrink: 0;
    }

    .toggle-switch input { opacity: 0; width: 0; height: 0; }

    .toggle-track {
        position: absolute;
        inset: 0;
        background: #e4ede8;
        border-radius: 24px;
        cursor: pointer;
        transition: background .25s;
    }

    .toggle-track::before {
        content: '';
        position: absolute;
        width: 18px; height: 18px;
        left: 3px; top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: transform .25s;
        box-shadow: 0 1px 4px rgba(0,0,0,.2);
    }

    .toggle-switch input:checked + .toggle-track { background: #40916c; }
    .toggle-switch input:checked + .toggle-track::before { transform: translateX(20px); }

    .toggle-label { font-size: .85rem; color: #4a5568; }
    .toggle-label strong { color: #1a4731; }

    /* Info de uso */
    .uso-info {
        background: #fef3c7;
        border-radius: 10px;
        padding: 12px 16px;
        margin-bottom: 22px;
        font-size: .8rem;
        color: #92400e;
        display: flex;
        align-items: flex-start;
        gap: 8px;
    }

    /* Preview costo */
    .costo-preview {
        background: #f0faf4;
        border: 1.5px solid #b7e4c7;
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .costo-preview .preview-icon { font-size: 1.8rem; }

    .costo-preview h6 {
        font-family: 'Sora', sans-serif;
        font-size: .8rem;
        font-weight: 700;
        color: #1a4731;
        margin: 0 0 4px;
    }

    .costo-preview .valor {
        font-family: 'Sora', sans-serif;
        font-size: 1.3rem;
        font-weight: 800;
        color: #dc2626;
    }

    /* Botones */
    .form-footer { display: flex; gap: 10px; padding-top: 8px; border-top: 1px solid #f0f4f2; margin-top: 8px; }

    .btn-guardar {
        background: #2563eb;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 12px 28px;
        font-family: 'Sora', sans-serif;
        font-size: .92rem;
        font-weight: 700;
        cursor: pointer;
        transition: background .2s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-guardar:hover { background: #1d4ed8; }

    .btn-cancelar {
        background: #f0f4f2;
        color: #4a5568;
        border: none;
        border-radius: 10px;
        padding: 12px 20px;
        font-size: .88rem;
        cursor: pointer;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 7px;
        transition: background .2s;
        font-family: 'DM Sans', sans-serif;
    }

    .btn-cancelar:hover { background: #e4ede8; color: #1a4731; }
</style>
@endpush

@section('content')

<a href="{{ route('catalogo.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:.83rem;color:#5a7a6a;text-decoration:none;margin-bottom:18px;">
    <i class="bi bi-arrow-left"></i> Volver al catálogo
</a>

<div class="form-card">
    <div class="form-card-header">
        <div>
            <h5>Editando: {{ $catalogo->nombre_completo }}</h5>
            <p>
                {{ $catalogo->historialAnalisis()->count() }} análisis registrados con esta fruta ·
                ID del catálogo: #{{ $catalogo->id }}
            </p>
        </div>
    </div>

    <div class="form-body">

        @if($catalogo->historialAnalisis()->count() > 0)
        <div class="uso-info">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <div>
                <strong>Esta fruta tiene {{ $catalogo->historialAnalisis()->count() }} análisis registrados.</strong>
                Puedes editar precio y peso (afectarán nuevos análisis). Para retirarla del módulo de captura
                sin perder el historial, desactívala con el toggle de abajo.
            </div>
        </div>
        @endif

        <form method="POST" action="{{ route('catalogo.update', $catalogo) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6">
                    <div class="field-group">
                        <label class="field-label">Nombre de la fruta <span>*</span></label>
                        <input type="text" name="nombre_fruta"
                            class="input-ia @error('nombre_fruta') is-invalid @enderror"
                            value="{{ old('nombre_fruta', $catalogo->nombre_fruta) }}"
                            placeholder="Ej: Mango, Limón, Banano">
                        @error('nombre_fruta')
                            <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="field-group">
                        <label class="field-label">Variedad <span>*</span></label>
                        <input type="text" name="variedad"
                            class="input-ia @error('variedad') is-invalid @enderror"
                            value="{{ old('variedad', $catalogo->variedad) }}"
                            >
                        @error('variedad')
                            <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="field-group">
                        <label class="field-label">Precio promedio por kilo <span>*</span></label>
                        <div class="input-prefix-wrap">
                            <span class="input-prefix">S/.</span>
                            <input type="number" name="precio_promedio_kilo" id="inputPrecio"
                                class="input-ia @error('precio_promedio_kilo') is-invalid @enderror"
                                value="{{ old('precio_promedio_kilo', $catalogo->precio_promedio_kilo) }}"
                                step="0.01" min="0.01">
                        </div>
                        @error('precio_promedio_kilo')
                            <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="field-group">
                        <label class="field-label">Peso promedio por unidad <span>*</span></label>
                        <div class="input-suffix-wrap">
                            <input type="number" name="peso_promedio_unidad_gramos" id="inputPeso"
                                class="input-ia @error('peso_promedio_unidad_gramos') is-invalid @enderror"
                                value="{{ old('peso_promedio_unidad_gramos', $catalogo->peso_promedio_unidad_gramos) }}"
                                step="0.1" min="1">
                            <span class="input-suffix">gramos</span>
                        </div>
                        @error('peso_promedio_unidad_gramos')
                            <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Preview costo --}}
            <div class="costo-preview mb-4">
                <div>
                    <h6>Costo de pérdida por unidad podrida</h6>
                    <div class="valor" id="previewCosto">S/. {{ number_format($catalogo->costo_unitario_perdida, 3) }}</div>
                    <div style="font-size:.72rem;color:#5a7a6a;" id="previewFormula">
                        = ({{ $catalogo->peso_promedio_unidad_gramos }}g ÷ 1000) × S/. {{ $catalogo->precio_promedio_kilo }}/kg
                    </div>
                </div>
            </div>

            {{-- Toggle activo --}}
            <div class="field-group">
                <label class="field-label">Disponibilidad en el sistema</label>
                <div class="toggle-activo-wrap">
                    <label class="toggle-switch">
                        <input type="checkbox" name="activo" value="1"
                            {{ old('activo', $catalogo->activo) ? 'checked' : '' }}>
                        <span class="toggle-track"></span>
                    </label>
                    <div class="toggle-label">
                        Desactívala para ocultarla sin eliminar su historial.
                    </div>
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-guardar">
                    <i class="bi bi-check-circle-fill"></i> Guardar Cambios
                </button>
                <a href="{{ route('catalogo.index') }}" class="btn-cancelar">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const inputPrecio = document.getElementById('inputPrecio');
    const inputPeso   = document.getElementById('inputPeso');
    const previewEl   = document.getElementById('previewCosto');
    const formulaEl   = document.getElementById('previewFormula');

    function calcularCosto() {
        const precio = parseFloat(inputPrecio.value) || 0;
        const peso   = parseFloat(inputPeso.value)   || 0;
        const costo  = (peso / 1000) * precio;
        previewEl.textContent = `S/. ${costo.toFixed(3)}`;
        formulaEl.textContent = `= (${peso}g ÷ 1000) × S/. ${precio.toFixed(2)}/kg`;
    }

    inputPrecio.addEventListener('input', calcularCosto);
    inputPeso.addEventListener('input', calcularCosto);
</script>
@endpush
