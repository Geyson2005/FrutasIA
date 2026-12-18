<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CapturaController;
use App\Http\Controllers\ConfiguracionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FrutaCatalogoController;
use App\Http\Controllers\HistorialController;
use App\Http\Controllers\LoteController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\SesionTurnoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',    [LoginController::class, 'login']);
    Route::get('/registro',  [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/registro', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Captura
    Route::get('/captura',                   [CapturaController::class, 'index'])->name('captura.index');
    Route::post('/captura/analizar',         [CapturaController::class, 'analizar'])->name('captura.analizar');
    Route::get('/captura/estado-lote',       [CapturaController::class, 'estadoLote'])->name('captura.estadoLote');
    Route::post('/captura/registrar-accion', [CapturaController::class, 'registrarAccion'])->name('captura.registrarAccion');

    // Lotes
    Route::get('/lotes',         [LoteController::class, 'index'])->name('lotes.index');
    Route::get('/lotes/{lote}',  [LoteController::class, 'show'])->name('lotes.show');
    Route::post('/lotes/abrir',  [LoteController::class, 'abrir'])->name('lotes.abrir');
    Route::post('/lotes/cerrar', [LoteController::class, 'cerrar'])->name('lotes.cerrar');

    // Historial
    Route::get('/historial', [HistorialController::class, 'index'])->name('historial.index');

    // Sesiones
    Route::get('/sesiones',          [SesionTurnoController::class, 'index'])->name('sesiones.index');
    Route::get('/sesiones/{sesion}', [SesionTurnoController::class, 'show'])->name('sesiones.show');
    Route::post('/sesiones/abrir',   [SesionTurnoController::class, 'abrir'])->name('sesiones.abrir');
    Route::post('/sesiones/cerrar',  [SesionTurnoController::class, 'cerrar'])->name('sesiones.cerrar');

    // Reportes (accesible para todos los autenticados)
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');

    // Solo Administradores
    Route::middleware('role:admin')->group(function () {

        // Catálogo de Frutas
        Route::get('/catalogo',                     [FrutaCatalogoController::class, 'index'])->name('catalogo.index');
        Route::get('/catalogo/crear',               [FrutaCatalogoController::class, 'create'])->name('catalogo.create');
        Route::post('/catalogo',                    [FrutaCatalogoController::class, 'store'])->name('catalogo.store');
        Route::get('/catalogo/{catalogo}/editar',   [FrutaCatalogoController::class, 'edit'])->name('catalogo.edit');
        Route::put('/catalogo/{catalogo}',          [FrutaCatalogoController::class, 'update'])->name('catalogo.update');
        Route::delete('/catalogo/{catalogo}',       [FrutaCatalogoController::class, 'destroy'])->name('catalogo.destroy');
        Route::patch('/catalogo/{catalogo}/toggle', [FrutaCatalogoController::class, 'toggleActivo'])->name('catalogo.toggle');

        // Usuarios
        Route::get('/usuarios',              [UsuarioController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear',        [UsuarioController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios',             [UsuarioController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{usuario}',    [UsuarioController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{usuario}', [UsuarioController::class, 'destroy'])->name('usuarios.destroy');

        // Configuración
        Route::get('/configuracion', [ConfiguracionController::class, 'edit'])->name('configuracion.edit');
        Route::put('/configuracion', [ConfiguracionController::class, 'update'])->name('configuracion.update');
    });
});