<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SesionTurno extends Model
{
    protected $table = 'sesiones_turno';

    protected $fillable = [
        'user_id',
        'turno',
        'iniciado_en',
        'cerrado_en',
        'total_analisis',
        'total_lotes',
        'perdida_turno_soles',
        'observaciones',
    ];

    protected $casts = [
        'iniciado_en'         => 'datetime',
        'cerrado_en'          => 'datetime',
        'perdida_turno_soles' => 'decimal:2',
    ];

    
    const TURNOS = ['mañana', 'tarde', 'noche'];

    const TURNO_ICONOS = [
        'mañana' => '',
        'tarde'  => '',
        'noche'  => '',
    ];


    public function estaActiva(): bool
    {
        return is_null($this->cerrado_en);
    }

    public function duracionMinutos(): ?int
    {
        if (! $this->cerrado_en) {
            return (int) $this->iniciado_en->diffInMinutes(now());
        }

        return (int) $this->iniciado_en->diffInMinutes($this->cerrado_en);
    }

    public function iconoTurno(): string
    {
        return self::TURNO_ICONOS[$this->turno] ?? '🕐';
    }

    /**
     * Turno activo del usuario (si existe uno sin cerrar).
     */
    public static function activaDe(int $userId): ?self
    {
        return static::where('user_id', $userId)
                    ->whereNull('cerrado_en')
                    ->latest()
                    ->first();
    }

    /**
     * Calcula y persiste el resumen al cerrar el turno.
     */
    public function cerrar(string $observaciones = null): void
    {
        $this->total_analisis      = $this->historialAnalisis()->count();
        $this->total_lotes         = $this->lotes()->count();
        $this->perdida_turno_soles = $this->historialAnalisis()
                                        ->where('estado_predicho', 'Podrida')
                                        ->sum('costo_estimado_perdida');
        $this->cerrado_en          = now();
        $this->observaciones       = $observaciones;
        $this->save();
    }


    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function lotes()
    {
        return $this->hasMany(Lote::class, 'sesion_id');
    }

    public function historialAnalisis()
    {
        return $this->hasMany(HistorialAnalisi::class, 'sesion_id');
    }
}