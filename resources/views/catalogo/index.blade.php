@extends('layouts.app')

@section('title', 'Catálogo de Frutas')
@section('page-title', 'Catálogo de Frutas')
@section('breadcrumb', 'FrutasIA / Administración / Catálogo')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/indexCatalogo.css') }}">
@endpush

@section('content')

<div class="toolbar">
    <div class="toolbar-left">
        <h5>Catálogo de Frutas</h5>
    </div>
    <a href="{{ route('catalogo.create') }}" class="btn-ia btn-verde">
        <i class="bi bi-plus-circle-fill"></i> Agregar Fruta
    </a>
</div>

{{-- Stats --}}
<div class="stats-mini">
    <div class="stat-m">
        <div>
            <h4>{{ $frutas->total() }}</h4>
            <p>Frutas en catálogo</p>
        </div>
    </div>
</div>



{{-- Tabla --}}
<div class="tabla-card">
    @if($frutas->isEmpty())
        <div style="text-align:center; padding:60px 20px; color:#9aada2;">
            <i class="bi bi-tag" style="font-size:3rem; display:block; margin-bottom:12px; opacity:.3;"></i>
            <p style="margin:0 0 16px;">No hay frutas en el catálogo aún.</p>
            <a href="{{ route('catalogo.create') }}" class="btn-ia btn-verde">
                <i class="bi bi-plus-circle-fill"></i> Agregar primera fruta
            </a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Fruta</th>
                        <th>Precio / kg</th>
                        <th>Peso unitario</th>
                        <th>Costo pérdida/und.</th>
                        <th>Estado IA</th>
                        <th>Análisis</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($frutas as $fruta)
                    <tr id="fila-fruta-{{ $fruta->id }}">
                        <td>
                            <div class="fruta-nombre">{{ $fruta->nombre_fruta }}</div>
                            <div class="fruta-variedad">{{ $fruta->variedad }}</div>
                        </td>
                        <td>
                            <span class="precio-tag">S/. {{ number_format($fruta->precio_promedio_kilo, 2) }}</span>
                        </td>
                        <td style="color:#4a5568;">
                            {{ number_format($fruta->peso_promedio_unidad_gramos, 0) }} g
                        </td>
                        <td>
                            <span class="costo-unitario">
                                S/. {{ number_format($fruta->costo_unitario_perdida, 3) }}
                            </span>
                        </td>
                        <td>
                            <button
                                class="badge-activo {{ $fruta->activo ? 'si' : 'no' }}"
                                onclick="toggleActivo({{ $fruta->id }}, this)"
                                title="Clic para {{ $fruta->activo ? 'desactivar' : 'activar' }}"
                            >
                                <i class="bi bi-{{ $fruta->activo ? 'check-circle-fill' : 'x-circle-fill' }}"></i>
                                {{ $fruta->activo ? 'Activa' : 'Inactiva' }}
                            </button>
                        </td>
                        <td style="font-weight:600; color:#1a4731;">
                            {{ $fruta->historialAnalisis()->count() }}
                            <span style="font-size:.72rem; color:#9aada2; font-weight:400;"> análisis</span>
                        </td>
                        <td>
                            <div class="acciones">
                                <a href="{{ route('catalogo.edit', $fruta) }}" class="btn-accion btn-editar">
                                    <i class="bi bi-pencil-fill"></i> Editar
                                </a>
                                <form method="POST" action="{{ route('catalogo.destroy', $fruta) }}"
                                        onsubmit="return confirm('¿Eliminar o desactivar {{ $fruta->nombre_completo }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-accion btn-eliminar">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $frutas->links() }}
    @endif
</div>

@endsection

@push('scripts')
<script>
async function toggleActivo(id, btn) {
    btn.disabled = true;

    try {
        const resp = await fetch(`/catalogo/${id}/toggle`, {
            method: 'PATCH',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json',
            },
        });

        const data = await resp.json();

        if (data.ok) {
            // Actualizar visual del badge sin recargar
            const activo = data.activo;
            btn.className = `badge-activo ${activo ? 'si' : 'no'}`;
            btn.innerHTML = `<i class="bi bi-${activo ? 'check-circle-fill' : 'x-circle-fill'}"></i> ${activo ? 'Activa' : 'Inactiva'}`;
            btn.title = `Clic para ${activo ? 'desactivar' : 'activar'}`;
        }
    } catch (e) {
        alert('Error al cambiar estado.');
    } finally {
        btn.disabled = false;
    }
}
</script>
@endpush
