<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta — FrutasIA Piura</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --verde-oscuro: #1a4731;
            --verde-medio:  #2d6a4f;
            --verde-vivo:   #40916c;
            --verde-claro:  #74c69d;
            --verde-menta:  #d8f3dc;
            --rojo:         #e63946;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            background: #f0f4f2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 16px;
        }

        .register-card {
            width: 100%;
            max-width: 500px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 4px 30px rgba(26,71,49,.1);
            overflow: hidden;
        }

        .register-header {
            background: var(--verde-oscuro);
            padding: 28px 36px;
            position: relative;
            overflow: hidden;
        }

        .register-header::after {
            content: '';
            position: absolute;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(64,145,108,.3);
            right: -50px; top: -60px;
        }

        .register-header .emoji { font-size: 2rem; margin-bottom: 8px; display: block; position: relative; z-index: 1; }

        .register-header h2 {
            font-family: 'Sora', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: #fff;
            margin: 0 0 4px;
            position: relative; z-index: 1;
        }

        .register-header p {
            color: rgba(255,255,255,.6);
            font-size: .85rem;
            margin: 0;
            position: relative; z-index: 1;
        }

        .register-body { padding: 32px 36px; }

        .form-label {
            font-size: .82rem;
            font-weight: 500;
            color: var(--verde-oscuro);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border: 1.5px solid #dde8e3;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--verde-vivo);
            box-shadow: 0 0 0 3px rgba(64,145,108,.12);
            outline: none;
        }

        .form-control.is-invalid,
        .form-select.is-invalid { border-color: var(--rojo); }

        .input-group-text {
            background: #f6faf7;
            border: 1.5px solid #dde8e3;
            border-right: none;
            border-radius: 10px 0 0 10px;
            color: var(--verde-vivo);
        }

        .input-group .form-control {
            border-left: none;
            border-radius: 0 10px 10px 0;
        }

        .role-selector {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 4px;
        }

        .role-option input { display: none; }

        .role-option label {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 16px 12px;
            border: 1.5px solid #dde8e3;
            border-radius: 12px;
            cursor: pointer;
            transition: all .2s;
            text-align: center;
        }

        .role-option label i { font-size: 1.5rem; color: #aac3b5; transition: color .2s; }
        .role-option label span { font-size: .82rem; font-weight: 500; color: #6b8078; }
        .role-option label small { font-size: .72rem; color: #aac3b5; }

        .role-option input:checked + label {
            border-color: var(--verde-vivo);
            background: var(--verde-menta);
        }

        .role-option input:checked + label i { color: var(--verde-vivo); }
        .role-option input:checked + label span { color: var(--verde-oscuro); }

        .password-hint {
            font-size: .75rem;
            color: #9aada2;
            margin-top: 5px;
        }

        .btn-register {
            width: 100%;
            background: var(--verde-vivo);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-family: 'Sora', sans-serif;
            font-size: .95rem;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: background .2s, transform .1s;
            margin-top: 4px;
        }

        .btn-register:hover  { background: var(--verde-medio); }
        .btn-register:active { transform: scale(.98); }

        .link-login {
            text-align: center;
            font-size: .85rem;
            color: #8a9e96;
            margin-top: 18px;
            margin-bottom: 0;
        }

        .link-login a {
            color: var(--verde-vivo);
            font-weight: 600;
            text-decoration: none;
        }

        .link-login a:hover { text-decoration: underline; }

        .invalid-feedback { font-size: .78rem; }
    </style>
</head>
<body>

<div class="register-card">
    <div class="register-header">
        <span class="emoji">🌿</span>
        <h2>Crear Cuenta</h2>
    </div>

    <div class="register-body">
        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nombre completo</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name') }}"
                        autofocus
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Correo electrónico</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <p class="password-hint">
                    <i class="bi bi-info-circle me-1"></i>
                    Debe tener al menos 8 caracteres, una mayúscula y un número.
                </p>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirmar contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                    >
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Rol en el sistema</label>
                @error('role')
                    <div class="text-danger" style="font-size:.78rem; margin-bottom:6px;">{{ $message }}</div>
                @enderror
                <div class="role-selector">
                    <div class="role-option">
                        <input type="radio" name="role" id="rol_operador" value="operador"
                            {{ old('role', 'operador') === 'operador' ? 'checked' : '' }}>
                        <label for="rol_operador">
                            <i class="bi bi-person-workspace"></i>
                            <span>Operador</span>
                        </label>
                    </div>
                    <div class="role-option">
                        <input type="radio" name="role" id="rol_admin" value="admin"
                            {{ old('role') === 'admin' ? 'checked' : '' }}>
                        <label for="rol_admin">
                            <i class="bi bi-shield-check"></i>
                            <span>Administrador</span>
                        </label>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-register">
                <i class="bi bi-person-plus-fill me-2"></i>
                Crear Cuenta
            </button>
        </form>

        <p class="link-login">
            ¿Ya tienes cuenta?
            <a href="{{ route('login') }}">Iniciar sesión</a>
        </p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
