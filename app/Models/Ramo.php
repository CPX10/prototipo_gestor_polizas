<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ramo extends Model
{
    use HasFactory;

    protected $table = 'ramos';

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'activo'
    ];

    protected $casts = [
        'activo' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con las pólizas del ramo
     */
    public function polizas(): HasMany
    {
        return $this->hasMany(Poliza::class);
    }

    /**
     * Obtener el número total de pólizas del ramo
     */
    public function getTotalPolizasAttribute(): int
    {
        return $this->polizas()->count();
    }

    /**
     * Obtener el total de primas del ramo
     */
    public function getTotalPrimasAttribute(): float
    {
        return $this->polizas()->sum('prima');
    }

    /**
     * Scope para filtrar solo ramos activos
     */
    public function scopeActivos($query)
    {
        return $query->where('activo', true);
    }

    /**
     * Scope para buscar por nombre o código
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre', 'like', "%{$termino}%")
              ->orWhere('codigo', 'like', "%{$termino}%");
        });
    }
}
