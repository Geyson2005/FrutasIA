@extends('layouts.app')

@section('title', 'Editar ' . $usuario->name)
@section('page-title', 'Editar Usuario')
@section('breadcrumb', 'FrutasIA / Usuarios / Editar')

@push('styles')
<style>
    .form-card { background:#fff; border-radius:16px; box-shadow:0 2px 20px rgba(26,71,49,.08); overflow:hidden; max-width:560px; }
    .form-header { background:linear-gradient(135deg,#1e3a5f,#2563eb); padding:22px 28px; display:flex; align-items:center; gap:14px; }
    .form-header .hicon { width:48px; height:48px; background:rgba(255,255,255,.15); border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; }
    .form-header h5 { font-family:'Sora',sans-serif; font-weight:700; font-size:1.1rem; color:#fff; margin:0 0 3px; }
    .form-header p  { font-size:.75rem; color:rgba(255,255,255,.65); margin:0; }
    .form-body { padding:28px; }
    .field-group { margin-bottom:20px; }
    .field-label { display:block; font-size:.8rem; font-weight:600; color:#1a4731; margin-bottom:6px; }
    .input-ia { width:100%; border:1.5px solid #dde8e3; border-radius:10px; padding:10px 13px; font-size:.9rem; color:#1a4731; background:#f8fafb; transition:border-color .2s; font-family:'DM Sans',sans-serif; }
    .input-ia:focus { outline:none; border-color:#40916c; background:#fff; box-shadow:0 0 0 3px rgba(64,145,108,.1); }
    .input-ia.is-invalid { border-color:#dc2626; }
    .error-msg { font-size:.75rem; color:#dc2626; margin-top:4px; display:flex; align-items:center; gap:4px; }
    .hint { font-size:.72rem; color:#9aada2; margin-top:4px; }
    .role-grid { display:grid; grid-template-columns:1fr 1fr; gap:10px; }
    .role-opt input { display:none; }
    .role-opt label { display:flex; flex-direction:column; align-items:center; gap:5px; padding:14px 10px; border:1.5px solid #dde8e3; border-radius:12px; cursor:pointer; transition:all .2s; text-align:center; }
    .role-opt label i { font-size:1.4rem; color:#aac3b5; }
    .role-opt label span { font-size:.82rem; font-weight:600; color:#6b8078; }
    .role-opt label small { font-size:.7rem; color:#aac3b5; }
    .role-opt input:checked + label { border-color:#40916c; background:#f0faf4; }
    .role-opt input:checked + label i { color:#40916c; }
    .role-opt input:checked + label span { color:#1a4731; }
    .form-footer { display:flex; gap:10px; padding-top:8px; border-top:1px solid #f0f4f2; margin-top:8px; }
    .btn-guardar { background:#2563eb; color:#fff; border:none; border-radius:10px; padding:11px 26px; font-family:'Sora',sans-serif; font-size:.92rem; font-weight:700; cursor:pointer; transition:background .2s; display:flex; align-items:center; gap:7px; }
    .btn-guardar:hover { background:#1d4ed8; }
    .btn-cancelar { background:#f0f4f2; color:#4a5568; border:none; border-radius:10px; padding:11px 18px; font-size:.88rem; cursor:pointer; text-decoration:none; display:flex; align-items:center; gap:6px; transition:background .2s; font-family:'DM Sans',sans-serif; }
    .btn-cancelar:hover { background:#e4ede8; color:#1a4731; }
    .divider { border-top:1px dashed #dde8e3; margin:20px 0; }
    .stats-row { display:grid; grid-template-columns:repeat(3,1fr); gap:10px; margin-bottom:20px; }
    .stat-box { background:#f8fafb; border-radius:10px; padding:12px; text-align:center; }
    .stat-box strong { font-family:'Sora',sans-serif; font-size:1.2rem; font-weight:800; color:#1a4731; display:block; }
    .stat-box span { font-size:.72rem; color:#9aada2; }
</style>
@endpush

@section('content')

<a href="{{ route('usuarios.index') }}" style="display:inline-flex;align-items:center;gap:6px;font-size:.83rem;color:#5a7a6a;text-decoration:none;margin-bottom:18px;">
    <i class="bi bi-arrow-left"></i> Volver a usuarios
</a>

<div class="form-card">
    <div class="form-header">
        <div class="hicon">✏️</div>
        <div>
            <h5>Editando: {{ $usuario->name }}</h5>
            <p>{{ $usuario->email }} · Registrado {{ $usuario->created_at->format('d/m/Y') }}</p>
        </div>
    </div>
    <div class="form-body">

        {{-- Stats del usuario --}}
        <div class="stats-row">
            <div class="stat-box">
                <strong>{{ $usuario->lotes()->count() }}</strong>
                <span>Lotes</span>
            </div>
            <div class="stat-box">
                <strong>{{ $usuario->historialAnalisis()->count() }}</strong>
                <span>Análisis</span>
            </div>
            <div class="stat-box">
                <strong>{{ \App\Models\SesionTurno::where('user_id', $usuario->id)->count() }}</strong>
                <span>Turnos</span>
            </div>
        </div>

        <form method="POST" action="{{ route('usuarios.update', $usuario) }}" novalidate>
            @csrf
            @method('PUT')

            <div class="field-group">
                <label class="field-label">Nombre completo</label>
                <input type="text" name="name" class="input-ia @error('name') is-invalid @enderror"
                       value="{{ old('name', $usuario->name) }}">
                @error('name') <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
            </div>

            <div class="field-group">
                <label class="field-label">Correo electrónico</label>
                <input type="email" name="email" class="input-ia @error('email') is-invalid @enderror"
                       value="{{ old('email', $usuario->email) }}">
                @error('email') <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
            </div>

            <div class="field-group">
                <label class="field-label">Rol en el sistema</label>
                <div class="role-grid">
                    <div class="role-opt">
                        <input type="radio" name="role" id="r_operador" value="operador"
                               {{ old('role', $usuario->role) === 'operador' ? 'checked' : '' }}>
                        <label for="r_operador">
                            <i class="bi bi-person-workspace"></i>
                            <span>Operador</span>
                            <small>Captura y análisis</small>
                        </label>
                    </div>
                    <div class="role-opt">
                        <input type="radio" name="role" id="r_admin" value="admin"
                               {{ old('role', $usuario->role) === 'admin' ? 'checked' : '' }}>
                        <label for="r_admin">
                            <i class="bi bi-shield-check"></i>
                            <span>Administrador</span>
                            <small>Acceso total</small>
                        </label>
                    </div>
                </div>
            </div>

            <div class="divider"></div>

            <div class="field-group">
                <label class="field-label">Nueva contraseña <span style="font-weight:400;color:#9aada2;">(dejar vacío para no cambiar)</span></label>
                <input type="password" name="password" class="input-ia @error('password') is-invalid @enderror"
                       placeholder="Solo si deseas cambiarla">
                @error('password') <div class="error-msg"><i class="bi bi-exclamation-circle"></i> {{ $message }}</div> @enderror
            </div>

            <div class="field-group">
                <label class="field-label">Confirmar nueva contraseña</label>
                <input type="password" name="password_confirmation" class="input-ia" placeholder="Repite la nueva contraseña">
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-guardar">
                    <i class="bi bi-check-circle-fill"></i> Guardar Cambios
                </button>
                <a href="{{ route('usuarios.index') }}" class="btn-cancelar">
                    <i class="bi bi-x-circle"></i> Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
