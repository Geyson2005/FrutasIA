@extends('layouts.app')

@section('title', 'Usuarios')
@section('page-title', 'Gestión de Usuarios')
@section('breadcrumb', 'FrutasIA / Administración / Usuarios')

@push('styles')
<style>
    .toolbar { display:flex; align-items:center; justify-content:space-between; margin-bottom:20px; flex-wrap:wrap; gap:12px; }
    .toolbar h5 { font-family:'Sora',sans-serif; font-size:1rem; font-weight:700; color:#1a4731; margin:0; }
    .btn-ia { display:inline-flex; align-items:center; gap:7px; padding:10px 20px; border-radius:10px; font-size:.88rem; font-weight:600; border:none; cursor:pointer; text-decoration:none; transition:all .2s; font-family:'DM Sans',sans-serif; }
    .btn-verde { background:#40916c; color:#fff; }
    .btn-verde:hover { background:#2d6a4f; color:#fff; }

    .tabla-card { background:#fff; border-radius:16px; box-shadow:0 2px 20px rgba(26,71,49,.07); overflow:hidden; }
    table thead th { background:#f6faf7; color:#5a7a6a; font-size:.73rem; font-weight:700; text-transform:uppercase; letter-spacing:.07em; border:none; padding:14px 18px; }
    table tbody td { padding:14px 18px; vertical-align:middle; border-color:#f0f4f2; font-size:.88rem; }
    table tbody tr:hover { background:#fafcfb; }

    .user-avatar-sm { width:36px; height:36px; border-radius:50%; background:#40916c; display:flex; align-items:center; justify-content:center; font-family:'Sora',sans-serif; font-weight:700; font-size:.9rem; color:#fff; flex-shrink:0; }
    .role-badge { font-size:.72rem; font-weight:700; padding:4px 12px; border-radius:20px; }
    .role-badge.admin    { background:#fef3c7; color:#92400e; }
    .role-badge.operador { background:#d8f3dc; color:#1a4731; }

    .btn-accion { display:inline-flex; align-items:center; gap:5px; padding:6px 12px; border-radius:8px; font-size:.78rem; font-weight:600; border:none; cursor:pointer; text-decoration:none; transition:all .2s; font-family:'DM Sans',sans-serif; }
    .btn-editar   { background:#dbeafe; color:#1e40af; }
    .btn-editar:hover   { background:#bfdbfe; color:#1e40af; }
    .btn-eliminar { background:#fee2e2; color:#991b1b; }
    .btn-eliminar:hover { background:#fecaca; color:#991b1b; }

    .yo-badge { font-size:.65rem; background:#d8f3dc; color:#1a4731; padding:2px 7px; border-radius:10px; font-weight:600; margin-left:6px; }

    .page-link { color:#40916c; border-color:#e4ede8; font-size:.82rem; }
    .page-item.active .page-link { background:#40916c; border-color:#40916c; }
    .pagination { padding:14px 18px; border-top:1px solid #f0f4f2; margin:0; justify-content:end; }
</style>
@endpush

@section('content')

<div class="toolbar">
    <h5><i class="bi bi-people-fill me-2" style="color:#40916c;"></i> Usuarios del Sistema</h5>
    <a href="{{ route('usuarios.create') }}" class="btn-ia btn-verde">
        <i class="bi bi-person-plus-fill"></i> Nuevo Usuario
    </a>
</div>

<div class="tabla-card">
    @if($usuarios->isEmpty())
        <div style="text-align:center;padding:50px;color:#9aada2;">
            <i class="bi bi-people" style="font-size:3rem;display:block;margin-bottom:12px;opacity:.3;"></i>
            <p style="margin:0;">No hay usuarios registrados.</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Lotes</th>
                        <th>Análisis</th>
                        <th>Registro</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($usuarios as $usuario)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div class="user-avatar-sm">
                                    {{ strtoupper(substr($usuario->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:600;color:#1a4731;">
                                        {{ $usuario->name }}
                                        @if($usuario->id === Auth::id())
                                            <span class="yo-badge">Tú</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td style="color:#5a7a6a;">{{ $usuario->email }}</td>
                        <td>
                            <span class="role-badge {{ $usuario->role }}">{{ ucfirst($usuario->role) }}</span>
                        </td>
                        <td style="font-weight:600;color:#1a4731;">{{ $usuario->lotes_count }}</td>
                        <td style="color:#5a7a6a;">{{ $usuario->historial_analisis_count }}</td>
                        <td style="font-size:.78rem;color:#9aada2;">
                            {{ $usuario->created_at->format('d/m/Y') }}
                        </td>
                        <td>
                            <div style="display:flex;gap:6px;">
                                <a href="{{ route('usuarios.edit', $usuario) }}" class="btn-accion btn-editar">
                                    <i class="bi bi-pencil-fill"></i> Editar
                                </a>
                                @if($usuario->id !== Auth::id())
                                <form method="POST" action="{{ route('usuarios.destroy', $usuario) }}"
                                      onsubmit="return confirm('¿Eliminar o deshabilitar a {{ $usuario->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-accion btn-eliminar">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $usuarios->links() }}
    @endif
</div>

@endsection
