<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    protected $table = 'lotes';

    protected $fillable = [
        'codigo_lote',
        'user_id',
        'sesion_id',
        'estado_lote',
        'total_frutas',
        'total_podridas',
        'porcentaje_desperdicio',
        'proveedor_nombre',
        'proveedor_contacto',
        'proveedor_procedencia',
        'proveedor_notas',
    ];

    protected $casts = [
        'porcentaje_desperdicio' => 'decimal:2',
    ];

    
    protected static function booted(): void
    {
        static::creating(function (Lote $lote) {
            if (empty($lote->codigo_lote)) {
                $lote->codigo_lote = self::generarCodigo();
            }
        });
    }

    public static function generarCodigo(): string
    {
        $anio        = now()->year;
        $correlativo = static::whereYear('created_at', $anio)->count() + 1;
        return sprintf('LOTE-%d-%04d', $anio, $correlativo);
    }

    
    public function estaAprobado(): bool  { return $this->estado_lote === 'Aprobado'; }
    public function estaRechazado(): bool { return $this->estado_lote === 'Rechazado'; }
    public function estaPendiente(): bool { return $this->estado_lote === 'Pendiente'; }

    public function tieneProveedor(): bool
    {
        return ! empty($this->proveedor_nombre);
    }

    public function recalcularDesperdicio(): void
    {
        $this->porcentaje_desperdicio = $this->total_frutas > 0
            ? round(($this->total_podridas / $this->total_frutas) * 100, 2)
            : 0.00;
        $this->save();
    }

    
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function sesion()
    {
        return $this->belongsTo(SesionTurno::class, 'sesion_id');
    }

    public function historialAnalisis()
    {
        return $this->hasMany(HistorialAnalisi::class, 'lote_id');
    }
}