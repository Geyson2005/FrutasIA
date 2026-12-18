<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistema IA') — FrutasIA Piura</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --verde-oscuro:   #1a4731;
            --verde-medio:    #2d6a4f;
            --verde-vivo:     #40916c;
            --verde-claro:    #74c69d;
            --verde-menta:    #d8f3dc;
            --amarillo-fruta: #f4a261;
            --rojo-podrida:   #e63946;
            --azul-info:      #457b9d;
            --gris-sidebar:   #f8fafb;
            --gris-texto:     #4a5568;
            --blanco:         #ffffff;
            --sombra-card:    0 2px 16px rgba(26,71,49,.08);
            --sidebar-w:      260px;
            --topbar-h:       64px;
            --radio-card:     14px;
            --transicion:     all .2s ease;
        }

        *, *::before, *::after { box-sizing: border-box; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f0f4f2;
            color: var(--gris-texto);
            min-height: 100vh;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        #sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar-w); height: 100vh;
            background: var(--verde-oscuro);
            display: flex; flex-direction: column;
            z-index: 1000; transition: var(--transicion);
        }

        .sidebar-brand { padding: 24px 20px 20px; border-bottom: 1px solid rgba(255,255,255,.1); }
        .sidebar-brand .brand-icon { width:42px; height:42px; background:var(--verde-vivo); border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; margin-bottom:10px; }
        .sidebar-brand h1 { font-family:'Sora',sans-serif; font-size:1.15rem; font-weight:700; color:var(--blanco); margin:0; line-height:1.2; }
        .sidebar-brand p  { font-size:.72rem; color:var(--verde-claro); margin:3px 0 0; letter-spacing:.04em; text-transform:uppercase; }

        .sidebar-nav { flex:1; padding:16px 12px; overflow-y:auto; }

        .nav-section-label { font-size:.68rem; font-weight:600; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.35); padding:12px 10px 6px; }

        .sidebar-link { display:flex; align-items:center; gap:12px; padding:11px 14px; border-radius:10px; color:rgba(255,255,255,.75); text-decoration:none; font-size:.88rem; font-weight:400; transition:var(--transicion); margin-bottom:2px; }
        .sidebar-link i { font-size:1.05rem; min-width:20px; }
        .sidebar-link:hover { background:rgba(255,255,255,.1); color:var(--blanco); }
        .sidebar-link.active { background:var(--verde-vivo); color:var(--blanco); font-weight:500; }
        .sidebar-link .badge-soon { margin-left:auto; font-size:.62rem; background:rgba(255,255,255,.15); color:rgba(255,255,255,.6); padding:2px 7px; border-radius:20px; }

        .sidebar-footer { padding:16px 12px; border-top:1px solid rgba(255,255,255,.1); }

        .user-card { display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px; background:rgba(255,255,255,.07); }
        .user-avatar { width:36px; height:36px; border-radius:50%; background:var(--verde-vivo); display:flex; align-items:center; justify-content:center; font-family:'Sora',sans-serif; font-weight:700; font-size:.9rem; color:var(--blanco); flex-shrink:0; }
        .user-info h6 { font-size:.82rem; font-weight:600; color:var(--blanco); margin:0; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:140px; }
        .user-info span { font-size:.7rem; color:var(--verde-claro); text-transform:capitalize; }
        .btn-logout { background:none; border:none; color:rgba(255,255,255,.45); font-size:1rem; padding:4px; margin-left:auto; cursor:pointer; transition:color .2s; }
        .btn-logout:hover { color:var(--rojo-podrida); }

        /* ── TOPBAR ── */
        #topbar { position:fixed; top:0; left:var(--sidebar-w); right:0; height:var(--topbar-h); background:var(--blanco); border-bottom:1px solid #e8ede9; display:flex; align-items:center; padding:0 28px; z-index:900; gap:16px; }
        .topbar-title { font-family:'Sora',sans-serif; font-weight:700; font-size:1.05rem; color:var(--verde-oscuro); margin:0; }
        .topbar-breadcrumb { font-size:.78rem; color:#9aada2; margin:0; }
        .topbar-right { margin-left:auto; display:flex; align-items:center; gap:12px; }
        .topbar-badge-role { font-size:.72rem; font-weight:600; padding:4px 12px; border-radius:20px; letter-spacing:.03em; text-transform:uppercase; }
        .role-admin    { background:#fef3c7; color:#92400e; }
        .role-operador { background:var(--verde-menta); color:var(--verde-oscuro); }

        /* ── CONTENIDO ── */
        #main-content { margin-left:var(--sidebar-w); padding-top:calc(var(--topbar-h) + 28px); padding-left:28px; padding-right:28px; padding-bottom:40px; min-height:100vh; }

        .card-ia { background:var(--blanco); border:none; border-radius:var(--radio-card); box-shadow:var(--sombra-card); }

        /* ── ALERTAS FLASH ── */
        .alert-flash { position:fixed; top:calc(var(--topbar-h) + 12px); right:20px; z-index:9999; min-width:280px; border-radius:10px; box-shadow:0 4px 20px rgba(0,0,0,.12); animation:slideIn .3s ease; }
        @keyframes slideIn { from{opacity:0;transform:translateX(20px)} to{opacity:1;transform:translateX(0)} }
    </style>

    @stack('styles')
</head>
<body>

<!-- SIDEBAR -->
<nav id="sidebar">
    <div class="sidebar-brand">
        <div class="brand-icon">🍋</div>
        <h1>FrutasIA</h1>
        <p>Sistema de Clasificación · Piura</p>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section-label">Principal</div>

        <a href="{{ route('dashboard') }}"
           class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>

        <div class="nav-section-label mt-2">Operaciones</div>

        <a href="{{ route('captura.index') }}"
           class="sidebar-link {{ request()->routeIs('captura.*') ? 'active' : '' }}">
            <i class="bi bi-camera-fill"></i> Módulo de Captura
        </a>

        <a href="{{ route('lotes.index') }}"
           class="sidebar-link {{ request()->routeIs('lotes.*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i> Gestión de Lotes
        </a>

        <a href="{{ route('historial.index') }}"
           class="sidebar-link {{ request()->routeIs('historial.*') ? 'active' : '' }}">
            <i class="bi bi-clock-history"></i> Historial de Análisis
        </a>

        <a href="{{ route('sesiones.index') }}"
           class="sidebar-link {{ request()->routeIs('sesiones.*') ? 'active' : '' }}">
            <i class="bi bi-person-badge-fill"></i> Sesiones de Turno
        </a>

        <div class="nav-section-label mt-2">Reportería</div>

        <a href="{{ route('reportes.index') }}"
           class="sidebar-link {{ request()->routeIs('reportes.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i> Reportes y Estadísticas
        </a>

        @if(Auth::user()->isAdmin())
        <div class="nav-section-label mt-2">Administración</div>

        <a href="{{ route('catalogo.index') }}"
           class="sidebar-link {{ request()->routeIs('catalogo.*') ? 'active' : '' }}">
            <i class="bi bi-tag-fill"></i> Catálogo de Frutas
        </a>

        <a href="{{ route('usuarios.index') }}"
           class="sidebar-link {{ request()->routeIs('usuarios.*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Usuarios
        </a>

        <a href="{{ route('configuracion.edit') }}"
           class="sidebar-link {{ request()->routeIs('configuracion.*') ? 'active' : '' }}">
            <i class="bi bi-sliders"></i> Configuración
        </a>
        @endif
    </div>

    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="user-info">
                <h6>{{ Auth::user()->name }}</h6>
                <span>{{ Auth::user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                @csrf
                <button type="submit" class="btn-logout" title="Cerrar sesión">
                    <i class="bi bi-box-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>
</nav>

<!-- TOPBAR -->
<header id="topbar">
    <div>
        <p class="topbar-title">@yield('page-title', 'Dashboard')</p>
        <p class="topbar-breadcrumb">@yield('breadcrumb', 'FrutasIA / Inicio')</p>
    </div>
    <div class="topbar-right">
        <span class="topbar-badge-role role-{{ Auth::user()->role }}">
            {{ Auth::user()->role }}
        </span>
        <span style="font-size:.82rem;color:#9aada2;">{{ now()->format('d M Y') }}</span>
    </div>
</header>

<!-- ALERTAS FLASH -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible alert-flash" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {!! session('success') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible alert-flash" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- CONTENIDO -->
<main id="main-content">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('.alert-flash').forEach(el => {
        setTimeout(() => bootstrap.Alert.getOrCreateInstance(el).close(), 4500);
    });
</script>

@stack('scripts')
</body>
</html>
