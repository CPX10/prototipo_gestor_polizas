<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aseguradora extends Model
{
    use HasFactory;

    protected $table = 'aseguradoras';

    protected $fillable = [
        'nombre',
        'codigo',
        'descripcion',
        'activa'
    ];

    protected $casts = [
        'activa' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con las pólizas de la aseguradora
     */
    public function polizas(): HasMany
    {
        return $this->hasMany(Poliza::class);
    }

    /**
     * Obtener el número total de pólizas de la aseguradora
     */
    public function getTotalPolizasAttribute(): int
    {
        return $this->polizas()->count();
    }

    /**
     * Obtener el total de primas de la aseguradora
     */
    public function getTotalPrimasAttribute(): float
    {
        return $this->polizas()->sum('prima');
    }

    /**
     * Scope para filtrar solo aseguradoras activas
     */
    public function scopeActivas($query)
    {
        return $query->where('activa', true);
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
