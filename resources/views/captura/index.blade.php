@extends('layouts.app')

@section('title', 'Módulo de Captura')
@section('page-title', 'Módulo de Captura')
@section('breadcrumb', 'FrutasIA / Captura')


@push('styles')
<link rel="stylesheet" href="{{ asset('css/captura.css') }}">
@endpush

@section('content')

{{-- Forms ocultos --}}
@if($loteActivo)
<form id="formCerrarLote" method="POST" action="{{ route('lotes.cerrar') }}" style="display:none;">
    @csrf
    <input type="hidden" name="lote_id" value="{{ $loteActivo->id }}">
</form>
@endif

{{-- ══ BANNER SESIÓN ACTIVA ══ --}}
@if($sesionActiva)
<div class="sesion-banner activa">
    <span style="font-size:1.3rem;">{{ $sesionActiva->iconoTurno() }}</span>
    <div>
        <strong>Turno de {{ $sesionActiva->turno }} activo</strong>
        &nbsp;·&nbsp; Iniciado {{ $sesionActiva->iniciado_en->diffForHumans() }}
        &nbsp;·&nbsp; {{ $sesionActiva->historialAnalisis()->count() }} análisis en este turno
    </div>
    <div class="ms-auto">
        <a href="{{ route('sesiones.index') }}" style="font-size:.78rem;color:#1a4731;font-weight:600;text-decoration:none;">
            Ver sesiones <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
@else
@endif

{{-- ══ ALERTA DINÁMICA ══ --}}
<div id="alertaBarra">
    <span class="alerta-icono" id="alertaIcono"></span>
    <div class="alerta-texto">
        <strong id="alertaTitulo"></strong>
        <span id="alertaMensaje"></span>
    </div>
</div>

{{-- ══ MEDIDOR DE DESPERDICIO ══ --}}
@if($loteActivo)
<div class="medidor-wrap" id="medidorWrap">
    <div class="medidor-header">
        <span class="medidor-label">
            Lote <strong>{{ $loteActivo->codigo_lote }}</strong>
            @if($loteActivo->proveedor_nombre)
                &nbsp;·&nbsp;
                <span style="color:#5a7a6a;">{{ $loteActivo->proveedor_nombre }}</span>
                @if($loteActivo->proveedor_procedencia)
                    <span style="color:#9aada2;font-size:.72rem;"> · {{ $loteActivo->proveedor_procedencia }}</span>
                @endif
            @endif
        </span>
        <span class="medidor-pct" id="medidorPct">{{ $loteActivo->porcentaje_desperdicio }}%</span>
    </div>
    <div class="medidor-track">
        <div class="medidor-fill" id="medidorFill"
            style="width:{{ min($loteActivo->porcentaje_desperdicio, 100) }}%"></div>
        <div class="umbral-marker" style="left:{{ $umbral }}%" "></div>
    </div>
    <div class="medidor-stats">
        <span>
            <strong id="medidorPodridas">{{ $loteActivo->total_podridas }}</strong> podridas de
            <strong id="medidorTotal">{{ $loteActivo->total_frutas }}</strong> analizadas
        </span>
        <span>Pérdida acumulada: <strong id="medidorPerdida">S/. 0.00</strong></span>
    </div>
</div>
@endif

<div class="captura-grid">

    {{-- ══ WEBCAM ══ --}}
    <div>
        <div class="webcam-card">
            <div class="webcam-header">
                <i class="bi bi-camera-video-fill" style="color:#40916c;"></i>
                <h5>Cámara en Vivo</h5>
                <span id="statusText" style="font-size:.73rem;color:#9aada2;margin-left:4px;">Inactiva</span>
                <div class="status-dot" id="statusDot"></div>
            </div>
            <div class="video-wrapper">
                <video id="videoFeed" autoplay playsinline muted></video>
                <div id="capturaFlash"></div>
                <div id="previewWrapper">
                    <img id="previewImg" src="" alt="Captura">
                    <span class="preview-label">Imagen capturada</span>
                </div>
            </div>
            <div class="webcam-controls">
                <button class="btn-cam btn-iniciar" id="btnIniciarCam">
                    <i class="bi bi-camera-video"></i> Iniciar Cámara
                </button>
                
                <button class="btn-cam btn-capturar" id="btnCapturar" disabled>
                    <i class="bi bi-camera"></i> Capturar y Analizar
                </button>
                <button class="btn-cam btn-retomar" id="btnRetomar" style="display:none;">
                    <i class="bi bi-arrow-counterclockwise"></i> Nueva Captura
                </button>
                <span style="margin-left:auto;font-size:.73rem;color:#9aada2;" id="contadorCapturas">
                    0 capturas en sesión
                </span>
            </div>
        </div>
    </div>

    {{-- ══ PANEL DERECHO ══ --}}
    <div class="panel-right">

        {{-- Fruta + Lote --}}
        <div class="config-card">
            <h6><i class="bi bi-sliders"></i> Configuración del Análisis</h6>

            <div class="mb-3">
                <label class="form-label-sm">Tipo de fruta a analizar</label>
                <select id="selectFruta" class="form-select-ia">
                    @foreach($frutas as $fruta)
                        <option value="{{ $fruta->id }}">
                            {{ $fruta->nombre_fruta }} · {{ $fruta->variedad }}
                            (S/. {{ number_format($fruta->precio_promedio_kilo,2) }}/kg)
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="form-label-sm">Lote activo</label>

                @if($loteActivo)
                    <div class="lote-activo-banner">
                        <i class="bi bi-box-seam" style="color:#40916c;font-size:1.1rem;"></i>
                        <div>
                            <strong>{{ $loteActivo->codigo_lote }}</strong>
                            @if($loteActivo->proveedor_nombre)
                                <div style="font-size:.7rem;color:#5a7a6a;">
                                    {{ $loteActivo->proveedor_nombre }}
                                </div>
                            @endif
                            <div style="font-size:.7rem;color:#9aada2;">Umbral: {{ $umbral }}%</div>
                        </div>
                        <div class="lote-stats">
                            <span id="loteStatFrutas">{{ $loteActivo->total_frutas }} frutas</span>
                            <span id="loteStatDesperdicio">{{ $loteActivo->porcentaje_desperdicio }}% desperdicio</span>
                        </div>
                    </div>
                    <button type="button" class="btn-lote cerrar"
                            onclick="document.getElementById('formCerrarLote').submit()">
                        <i class="bi bi-lock-fill"></i> Cerrar y Evaluar Lote
                    </button>
                @else
                    <div class="sin-lote">
                        <i class="bi bi-inbox" style="display:block;font-size:1.3rem;margin-bottom:3px;opacity:.4;"></i>
                        Sin lote activo. Los análisis se guardarán individualmente.
                    </div>
                    <button type="button" class="btn-lote abrir" data-bs-toggle="modal" data-bs-target="#modalAbrirLote">
                        <i class="bi bi-plus-circle-fill"></i> Abrir Nuevo Lote
                    </button>
                @endif
            </div>
        </div>

        {{-- Resultado IA --}}
        <div class="resultado-card" id="resultadoCard">
            <div id="resultadoVacio">
                <div class="resultado-vacio">
                    <i class="bi bi-cpu"></i>
                    <p>Captura una fruta para ver el resultado de la IA.</p>
                </div>
            </div>
            <div class="analizando" id="resultadoAnalizando">
                <div class="spinner-border text-success" role="status"></div>
                <p>Analizando imagen con IA...</p>
            </div>
            <div id="resultadoDatos" style="display:none;width:100%;text-align:center;">
                
                <p class="resultado-estado" id="resEstado">—</p>
                <p class="resultado-recomendacion" id="resRecomendacion">—</p>
                <div class="confianza-bar-wrap">
                    <div class="confianza-label">
                        <span>Confianza IA</span>
                        <span id="resConfianzaText">—</span>
                    </div>
                    <div class="confianza-bar">
                        <div class="confianza-fill" id="resConfianzaBar" style="width:0%"></div>
                    </div>
                </div>
                <div id="resCostoPerdida" class="costo-perdida" style="display:none;"></div>

                {{-- Acciones tomadas --}}
                <div class="acciones-wrap" id="accionesWrap" style="display:none;">
                    <div class="acciones-label">¿Qué hiciste con esta fruta?</div>
                    <div class="acciones-grid" id="accionesGrid"></div>
                    <div class="accion-confirmada" id="accionConfirmada" style="display:none;">
                        <i class="bi bi-check-circle-fill"></i> <span id="accionConfirmadaTexto"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Mini historial de sesión --}}
        <div class="mini-historial">
            <h6><i class="bi bi-list-check me-1"></i> Capturas de esta sesión</h6>
            <div id="miniHistorialLista">
                <p style="font-size:.76rem;color:#c4d9cc;text-align:center;margin:10px 0;">Sin capturas aún.</p>
            </div>
        </div>

    </div>
</div>

{{-- Canvas oculto --}}
<canvas id="canvasCaptura" style="display:none;"></canvas>

{{-- ══ MODAL ABRIR LOTE CON PROVEEDOR ══ --}}
<div class="modal fade modal-proveedor" id="modalAbrirLote" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <form method="POST" action="{{ route('lotes.abrir') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-plus-circle me-2"></i>Abrir Nuevo Lote
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    {{-- Sección proveedor --}}
                    <div style="background:#f6faf7;border-radius:12px;padding:16px;margin-bottom:16px;">
                        <div style="font-size:.8rem;font-weight:700;color:#1a4731;margin-bottom:12px;display:flex;align-items:center;gap:6px;">
                            <i class="bi bi-truck"></i> Datos del Proveedor
                            <span style="font-weight:400;color:#9aada2;font-size:.72rem;">(opcional pero recomendado)</span>
                        </div>

                        <div class="mb-3">
                            <label class="label-modal">Nombre del proveedor / chacra</label>
                            <input type="text" name="proveedor_nombre" class="input-modal"
                                >
                            <p class="hint-modal">Permitirá comparar calidad por proveedor en los reportes.</p>
                        </div>

                        <div class="row">
                            <div class="col-6">
                                <label class="label-modal">Contacto / RUC</label>
                                <input type="text" name="proveedor_contacto" class="input-modal"
                                    >
                            </div>
                            <div class="col-6">
                                <label class="label-modal">Procedencia</label>
                                <input type="text" name="proveedor_procedencia" class="input-modal"
                                    >
                            </div>
                        </div>

                        <div class="mt-3">
                            <label class="label-modal">Observaciones de la carga</label>
                            <textarea name="proveedor_notas" class="input-modal" rows="2"
                                    ></textarea>
                        </div>
                    </div>

                    @if($sesionActiva)
                    <div style="background:#d8f3dc;border-radius:10px;padding:10px 14px;font-size:.8rem;color:#1a4731;display:flex;align-items:center;gap:8px;">
                        <i class="bi bi-check-circle-fill"></i>
                        Este lote quedará vinculado al turno de <strong>{{ $sesionActiva->turno }}</strong> activo.
                    </div>
                    @else
                    <div style="background:#fef9c3;border-radius:10px;padding:10px 14px;font-size:.8rem;color:#78350f;display:flex;align-items:center;gap:8px;">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        No hay turno activo. El lote no quedará vinculado a ningún turno.
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-0 pt-0 px-4 pb-4">
                    <button type="submit" class="btn-modal-abrir">
                        <i class="bi bi-play-fill me-1"></i> Abrir Lote y Comenzar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const UMBRAL         = @json($umbral);
const LOTE_ACTIVO_ID = @json($loteActivo?->id);
const CSRF           = document.querySelector('meta[name="csrf-token"]').content;

const estado = {
    stream: null, imagenBase64: null,
    contadorSesion: 0, analizando: false,
    analisisActualId: null,
};

// ── DOM ──
const video          = document.getElementById('videoFeed');
const canvas         = document.getElementById('canvasCaptura');
const previewWrapper = document.getElementById('previewWrapper');
const previewImg     = document.getElementById('previewImg');
const capturaFlash   = document.getElementById('capturaFlash');
const btnIniciar     = document.getElementById('btnIniciarCam');
const btnCapturar    = document.getElementById('btnCapturar');
const btnRetomar     = document.getElementById('btnRetomar');
const statusDot      = document.getElementById('statusDot');
const statusText     = document.getElementById('statusText');
const contadorEl     = document.getElementById('contadorCapturas');

// ── 1. CÁMARA ──
btnIniciar.addEventListener('click', async () => {
    try {
        estado.stream = await navigator.mediaDevices.getUserMedia({
            video: { 
                width:  { ideal: 1280 }, 
                height: { ideal: 720  }, 
                facingMode: { exact: 'environment' }  // cámara trasera
            },
            audio: false,
        });
        video.srcObject = estado.stream;
        statusDot.classList.add('activo');
        statusText.textContent = 'Activa';
        btnIniciar.disabled  = true;
        btnCapturar.disabled = false;
    } catch (err) {
        statusDot.classList.add('error');
        statusText.textContent = 'Error';
        alert('No se pudo acceder a la cámara: ' + err.message);
    }
});

// ── 2. CAPTURAR ──
btnCapturar.addEventListener('click', () => {
    if (estado.analizando) return;
    canvas.width  = video.videoWidth  || 640;
    canvas.height = video.videoHeight || 480;
    canvas.getContext('2d').drawImage(video, 0, 0);
    estado.imagenBase64 = canvas.toDataURL('image/jpeg', 0.85);
    previewImg.src = estado.imagenBase64;
    previewWrapper.style.display = 'flex';
    capturaFlash.style.opacity = '1';
    setTimeout(() => capturaFlash.style.opacity = '0', 150);
    btnCapturar.style.display = 'none';
    btnRetomar.style.display  = 'flex';
    enviarAnalisis();
});

// ── 3. RETOMAR ──
btnRetomar.addEventListener('click', () => {
    previewWrapper.style.display = 'none';
    btnCapturar.style.display    = '';
    btnRetomar.style.display     = 'none';
    estado.imagenBase64          = null;
    estado.analisisActualId      = null;
});

// ── 4. ENVIAR ANÁLISIS ──
async function enviarAnalisis() {
    estado.analizando = true;
    mostrarAnalizando();
    ocultarAcciones();

    try {
        const resp = await fetch('{{ route("captura.analizar") }}', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF, 'Accept':'application/json' },
            body: JSON.stringify({
                imagen_base64: estado.imagenBase64,
                fruta_id:      parseInt(document.getElementById('selectFruta').value),
                lote_id:       LOTE_ACTIVO_ID,
            }),
        });

        const data = await resp.json();

        if (data.ok) {
            estado.analisisActualId = data.analisis_id;
            mostrarResultado(data);
            mostrarAcciones(data.acciones_sugeridas, data.analisis_id);
            agregarMiniHistorial(data);
            estado.contadorSesion++;
            contadorEl.textContent = `${estado.contadorSesion} captura${estado.contadorSesion !== 1 ? 's' : ''} en sesión`;
            if (data.estado_lote) {
                actualizarMedidor(data.estado_lote);
                actualizarAlerta(data.estado_lote);
                actualizarBannerLote(data.estado_lote);
            }
        } else {
            mostrarVacio();
        }
    } catch (err) {
        alert('Error de conexión: ' + err.message);
        mostrarVacio();
    } finally {
        estado.analizando = false;
    }
}

// ── 5. ACCIONES TOMADAS ──
const ACCIONES_LABELS = {
    'vendido':        'Vendido',
    'consumo_rapido': 'Consumo rápido',
    'procesado':      'Procesado',
    'desechado':      'Desechado',
    'devuelto':       'Devuelto',
    'pendiente':      'Pendiente',
};

function mostrarAcciones(acciones, analisisId) {
    const wrap  = document.getElementById('accionesWrap');
    const grid  = document.getElementById('accionesGrid');
    const conf  = document.getElementById('accionConfirmada');

    conf.style.display = 'none';
    grid.innerHTML = '';

    acciones.forEach(accion => {
        if (accion === 'pendiente') return; // No mostrar "pendiente" como botón
        const btn = document.createElement('button');
        btn.className   = 'btn-accion-tomada';
        btn.textContent = ACCIONES_LABELS[accion] || accion;
        btn.onclick     = () => registrarAccion(accion, analisisId, btn);
        grid.appendChild(btn);
    });

    wrap.style.display = 'block';
}

async function registrarAccion(accion, analisisId, btnEl) {
    // Marcar botón activo visualmente
    document.querySelectorAll('.btn-accion-tomada').forEach(b => b.classList.remove('activa'));
    btnEl.classList.add('activa');

    try {
        const resp = await fetch('{{ route("captura.registrarAccion") }}', {
            method: 'POST',
            headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN':CSRF, 'Accept':'application/json' },
            body: JSON.stringify({ analisis_id: analisisId, accion_tomada: accion }),
        });

        const data = await resp.json();

        if (data.ok) {
            const conf = document.getElementById('accionConfirmada');
            document.getElementById('accionConfirmadaTexto').textContent =
                `${data.label} — confirmado a las ${data.confirmado_en}`;
            conf.style.display = 'block';
        }
    } catch (err) {
        console.error('Error al registrar acción:', err);
    }
}

function ocultarAcciones() {
    const wrap = document.getElementById('accionesWrap');
    if (wrap) wrap.style.display = 'none';
}

// ── 6. MEDIDOR Y ALERTAS ──
function actualizarMedidor(lote) {
    const fill = document.getElementById('medidorFill');
    const pct  = document.getElementById('medidorPct');
    const pod  = document.getElementById('medidorPodridas');
    const tot  = document.getElementById('medidorTotal');
    const per  = document.getElementById('medidorPerdida');
    if (!fill) return;
    const p = lote.porcentaje_desperdicio;
    fill.style.width = `${Math.min(p,100)}%`;
    if (pct) pct.textContent = `${p}%`;
    if (pod) pod.textContent = lote.total_podridas;
    if (tot) tot.textContent = lote.total_frutas;
    if (per) per.textContent = `S/. ${lote.perdida_acumulada}`;
    fill.className = 'medidor-fill' + (lote.nivel_alerta === 'critico' ? ' critico' : lote.nivel_alerta === 'peligro' ? ' peligro' : '');
}

function actualizarAlerta(lote) {
    const barra   = document.getElementById('alertaBarra');
    const icono   = document.getElementById('alertaIcono');
    const titulo  = document.getElementById('alertaTitulo');
    const mensaje = document.getElementById('alertaMensaje');
    if (!barra) return;
    if (!lote.mensaje_alerta) { barra.style.display='none'; return; }
    const cfg = {
        advertencia: { clase:'advertencia', icono:'', titulo:'Atención — Desperdicio en aumento' },
        peligro:     { clase:'peligro',     icono:'', titulo:'Alerta — Riesgo de rechazo' },
        critico:     { clase:'critico',     icono:'', titulo:'CRÍTICO — Lote será RECHAZADO' },
    };
    const c = cfg[lote.nivel_alerta];
    if (!c) { barra.style.display='none'; return; }
    barra.className      = c.clase;
    barra.id             = 'alertaBarra';
    icono.textContent    = c.icono;
    titulo.textContent   = c.titulo;
    mensaje.textContent  = lote.mensaje_alerta;
}

function actualizarBannerLote(lote) {
    const s1 = document.getElementById('loteStatFrutas');
    const s2 = document.getElementById('loteStatDesperdicio');
    if (s1) s1.textContent = `${lote.total_frutas} frutas`;
    if (s2) s2.textContent = `${lote.porcentaje_desperdicio}% desperdicio`;
}

// ── 7. UI RESULTADO ──
const EMOJIS = { 'Fresca':'🍃', 'Madura':'🟠', 'Podrida':'🦠' };

function mostrarResultado(data) {
    document.getElementById('resultadoVacio').style.display      = 'none';
    document.getElementById('resultadoAnalizando').style.display = 'none';
    document.getElementById('resultadoDatos').style.display      = 'block';
    document.getElementById('resEstado').textContent             = data.estado;
    document.getElementById('resEstado').className               = `resultado-estado ${data.estado.toLowerCase()}`;
    document.getElementById('resRecomendacion').textContent       = `${data.recomendacion}`;
    document.getElementById('resConfianzaText').textContent       = `${data.confianza}%`;
    document.getElementById('resConfianzaBar').style.width        = `${data.confianza}%`;
    const cost = document.getElementById('resCostoPerdida');
    if (data.estado === 'Podrida' && parseFloat(data.costo_perdida) > 0) {
        cost.style.display = 'block';
        cost.textContent   = `Pérdida estimada: S/. ${data.costo_perdida}`;
    } else {
        cost.style.display = 'none';
    }
}

function mostrarAnalizando() {
    document.getElementById('resultadoVacio').style.display      = 'none';
    document.getElementById('resultadoAnalizando').style.display = 'flex';
    document.getElementById('resultadoDatos').style.display      = 'none';
}

function mostrarVacio() {
    document.getElementById('resultadoVacio').style.display      = 'block';
    document.getElementById('resultadoAnalizando').style.display = 'none';
    document.getElementById('resultadoDatos').style.display      = 'none';
}

function agregarMiniHistorial(data) {
    const lista = document.getElementById('miniHistorialLista');
    const ph    = lista.querySelector('p');
    if (ph) ph.remove();
    const item = document.createElement('div');
    item.className = 'mini-item';
    item.innerHTML = `
        <span>${EMOJIS[data.estado]}</span>
        <span style="flex:1;color:#1a4731;">${data.fruta_nombre}</span>
        <span class="mini-badge ${data.estado.toLowerCase()}">${data.estado}</span>
        <span style="color:#9aada2;min-width:42px;text-align:right;">${data.confianza}%</span>
    `;
    lista.prepend(item);
}
</script>
@endpush
