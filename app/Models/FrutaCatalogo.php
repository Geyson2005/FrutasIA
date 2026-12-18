<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrutaCatalogo extends Model
{
    protected $table = 'frutas_catalogos';

    protected $fillable = [
        'nombre_fruta',
        'variedad',
        'precio_promedio_kilo',
        'peso_promedio_unidad_gramos',
        'activo',
    ];

    protected $casts = [
        'precio_promedio_kilo'        => 'decimal:2',
        'peso_promedio_unidad_gramos' => 'decimal:2',
        'activo'                      => 'boolean',
    ];

    
    public function scopeActivas($query)
    {
        return $query->where('activo', true);
    }

    
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre_fruta} {$this->variedad}";
    }

    public function getCostoUnitarioPerdidaAttribute(): float
    {
        return ($this->peso_promedio_unidad_gramos / 1000) * $this->precio_promedio_kilo;
    }

    
    public function historialAnalisis()
    {
        return $this->hasMany(HistorialAnalisi::class, 'fruta_id');
    }
}
