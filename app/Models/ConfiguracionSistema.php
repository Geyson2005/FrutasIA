<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConfiguracionSistema extends Model
{
    protected $table = 'configuraciones_sistema';

    protected $fillable = [
        'umbral_rechazo_lote',
        'dias_alerta_madurez',
        'actualizado_por',
    ];

    
    public static function activa(): self
    {
        return static::latest()->firstOrFail();
    }

    
    public function actualizadoPor()
    {
        return $this->belongsTo(User::class, 'actualizado_por');
    }
}