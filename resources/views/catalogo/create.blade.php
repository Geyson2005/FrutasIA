@extends('layouts.app')

@section('title', 'Agregar Fruta')
@section('page-title', 'Agregar Fruta al Catálogo')
@section('breadcrumb', 'FrutasIA / Catálogo / Agregar')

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
        background: linear-gradient(135deg, #1a4731, #2d6a4f);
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
        letter-spacing: .02em;
    }

    .field-label span {
        color: #dc2626;
        margin-left: 2px;
    }

    .field-hint {
        font-size: .72rem;
        color: #9aada2;
        margin-top: 5px;
    }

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

    .input-prefix-wrap {
        position: relative;
    }

    .input-prefix {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: .82rem;
        font-weight: 700;
        color: #40916c;
        pointer-events: none;
    }

    .input-prefix-wrap .input-ia {
        padding-left: 38px;
    }

    .input-suffix-wrap {
        position: relative;
    }

    .input-suffix {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        font-size: .78rem;
        color: #8a9e96;
        pointer-events: none;
    }

    .input-suffix-wrap .input-ia {
        padding-right: 50px;
    }

    .error-msg {
        font-size: .75rem;
        color: #dc2626;
        margin-top: 5px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    /* Preview de costo */
    .costo-preview {
        background: #f0faf4;
        border: 1.5px solid #b7e4c7;
        border-radius: 12px;
        padding: 16px 20px;
        margin-top: 22px;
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

    .costo-preview .formula {
        font-size: .72rem;
        color: #5a7a6a;
        margin-top: 2px;
    }

    /* Botones */
    .form-footer {
        display: flex;
        gap: 10px;
        padding-top: 8px;
        border-top: 1px solid #f0f4f2;
        margin-top: 8px;
    }

    .btn-guardar {
        background: #40916c;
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

    .btn-guardar:hover { background: #2d6a4f; }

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
            <h5>Nueva Fruta en el Catálogo</h5>
        </div>
    </div>

    <div class="form-body">
        <form method="POST" action="{{ route('catalogo.store') }}" novalidate>
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="field-group">
                        <label class="field-label">Nombre de la fruta <span>*</span></label>
                        <input type="text" name="nombre_fruta"
                            class="input-ia @error('nombre_fruta') is-invalid @enderror"
                            value="{{ old('nombre_fruta') }}"
                            >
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
                            value="{{ old('variedad') }}"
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
                                   value="{{ old('precio_promedio_kilo') }}"
                                   placeholder="0.00" step="0.01" min="0.01">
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
                                   value="{{ old('peso_promedio_unidad_gramos') }}"
                                   placeholder="0" step="0.1" min="1">
                            <span class="input-suffix">gramos</span>
                        </div>
                        @error('peso_promedio_unidad_gramos')
                            <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Preview costo de pérdida calculado en tiempo real --}}
            <div class="costo-preview">
                <div>
                    <h6>Costo estimado de pérdida por unidad podrida</h6>
                    <div class="valor" id="previewCosto">S/. 0.000</div>
                    <div class="formula" id="previewFormula">= (peso g ÷ 1000) × precio S/./kg</div>
                </div>
            </div>

            <div class="form-footer mt-4">
                <button type="submit" class="btn-guardar">
                    <i class="bi bi-plus-circle-fill"></i> Agregar al Catálogo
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

        previewEl.textContent  = `S/. ${costo.toFixed(3)}`;
        formulaEl.textContent  = `= (${peso}g ÷ 1000) × S/. ${precio.toFixed(2)}/kg`;
    }

    inputPrecio.addEventListener('input', calcularCosto);
    inputPeso.addEventListener('input', calcularCosto);
</script>
@endpush
