<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialAnalisi extends Model
{
    protected $table = 'historial_analisis';

    protected $fillable = [
        'user_id',
        'lote_id',
        'sesion_id',
        'fruta_id',
        'estado_predicho',
        'confianza_ia',
        'recomendacion_accion',
        'ruta_imagen',
        'costo_estimado_perdida',
        'accion_tomada',
        'accion_confirmada_en',
    ];

    protected $casts = [
        'confianza_ia'           => 'decimal:2',
        'costo_estimado_perdida' => 'decimal:2',
        'creado_en'              => 'datetime',
        'accion_confirmada_en'   => 'datetime',
    ];

    
    const ESTADO_FRESCA  = 'Fresca';
    const ESTADO_MADURA  = 'Madura';
    const ESTADO_PODRIDA = 'Podrida';

    const RECOMENDACIONES = [
        self::ESTADO_FRESCA  => 'Lista para venta',
        self::ESTADO_MADURA  => 'Consumir pronto',
        self::ESTADO_PODRIDA => 'Desechar producto',
    ];

    // Acciones disponibles por estado predicho
    const ACCIONES_POR_ESTADO = [
        self::ESTADO_FRESCA  => ['vendido', 'pendiente'],
        self::ESTADO_MADURA  => ['consumo_rapido', 'procesado', 'pendiente'],
        self::ESTADO_PODRIDA => ['desechado', 'devuelto', 'pendiente'],
    ];

    const ACCIONES_LABELS = [
        'vendido'       => 'Vendido',
        'consumo_rapido'=> 'Consumo rápido / Descuento',
        'procesado'     => 'Procesado (jugos / mermelada)',
        'desechado'     => 'Desechado',
        'devuelto'      => 'Devuelto al proveedor',
        'pendiente'     => 'Pendiente',
    ];

    
    public function estaPodrida(): bool
    {
        return $this->estado_predicho === self::ESTADO_PODRIDA;
    }

    public function accionConfirmada(): bool
    {
        return ! is_null($this->accion_tomada)
            && $this->accion_tomada !== 'pendiente';
    }

    public function labelAccion(): string
    {
        return self::ACCIONES_LABELS[$this->accion_tomada] ?? '—';
    }

    public static function recomendacionPara(string $estado): string
    {
        return self::RECOMENDACIONES[$estado] ?? 'Sin recomendación';
    }

    public static function accionesPara(string $estado): array
    {
        return self::ACCIONES_POR_ESTADO[$estado] ?? ['pendiente'];
    }

    // ── Relaciones ────────────────────────────────────────────────
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lote()
    {
        return $this->belongsTo(Lote::class, 'lote_id');
    }

    public function sesion()
    {
        return $this->belongsTo(SesionTurno::class, 'sesion_id');
    }

    public function fruta()
    {
        return $this->belongsTo(FrutaCatalogo::class, 'fruta_id');
    }
}