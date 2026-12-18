<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — FrutasIA Piura</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --verde-oscuro:  #1a4731;
            --verde-medio:   #2d6a4f;
            --verde-vivo:    #40916c;
            --verde-claro:   #74c69d;
            --verde-menta:   #d8f3dc;
            --amarillo:      #f4a261;
            --rojo:          #e63946;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            background: #f0f4f2;
        }

        
        .panel-deco {
            width: 45%;
            background: var(--verde-oscuro);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 56px;
            overflow: hidden;
        }

        .panel-deco::before {
            content: '';
            position: absolute;
            width: 420px; height: 420px;
            border-radius: 50%;
            background: rgba(64,145,108,.25);
            top: -80px; right: -120px;
        }

        .panel-deco::after {
            content: '';
            position: absolute;
            width: 260px; height: 260px;
            border-radius: 50%;
            background: rgba(116,198,157,.15);
            bottom: 40px; left: -60px;
        }

        .deco-emoji {
            font-size: 3.2rem;
            margin-bottom: 24px;
            position: relative; z-index: 1;
        }

        .deco-titulo {
            font-family: 'Sora', sans-serif;
            font-size: 2.4rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.15;
            margin: 0 0 16px;
            position: relative; z-index: 1;
        }

        .deco-titulo span { color: var(--verde-claro); }

        .deco-sub {
            font-size: .95rem;
            color: rgba(255,255,255,.6);
            line-height: 1.6;
            max-width: 320px;
            position: relative; z-index: 1;
        }
        
        .panel-form {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .form-card {
            width: 100%;
            max-width: 420px;
        }

        .form-card h2 {
            font-family: 'Sora', sans-serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--verde-oscuro);
            margin-bottom: 6px;
        }

        .form-card p.subtitle {
            color: #8a9e96;
            font-size: .9rem;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: .82rem;
            font-weight: 500;
            color: var(--verde-oscuro);
            margin-bottom: 6px;
        }

        .form-control {
            border: 1.5px solid #dde8e3;
            border-radius: 10px;
            padding: 11px 14px;
            font-size: .9rem;
            transition: border-color .2s, box-shadow .2s;
            background: #fff;
        }

        .form-control:focus {
            border-color: var(--verde-vivo);
            box-shadow: 0 0 0 3px rgba(64,145,108,.12);
            outline: none;
        }

        .form-control.is-invalid { border-color: var(--rojo); }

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

        .btn-login {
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
            margin-top: 8px;
        }

        .btn-login:hover  { background: var(--verde-medio); }
        .btn-login:active { transform: scale(.98); }

        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
            color: #b8ccc3;
            font-size: .8rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e4ede8;
        }

        .link-registro {
            text-align: center;
            font-size: .85rem;
            color: #8a9e96;
        }

        .link-registro a {
            color: var(--verde-vivo);
            font-weight: 600;
            text-decoration: none;
        }

        .link-registro a:hover { text-decoration: underline; }

        .invalid-feedback { font-size: .78rem; }

        
        @media (max-width: 768px) {
            .panel-deco { display: none; }
            .panel-form { padding: 24px 16px; }
        }
    </style>
</head>
<body>


<div class="panel-deco">
    
    <h1 class="deco-titulo">
        Clasificación<br>
        de Frutas con <span>IA</span>
    </h1>
    <p class="deco-sub">
        Sistema inteligente para reducir desperdicios agrícolas y optimizar la cadena de valor en Piura.
    </p>
</div>


<div class="panel-form">
    <div class="form-card">
        <h2>Bienvenido</h2>
        <p class="subtitle">Ingresa tus credenciales para acceder al sistema.</p>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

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
                        autocomplete="email"
                        autofocus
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
                        autocomplete="current-password"
                    >
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Iniciar Sesión
            </button>
        </form>

        

        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
