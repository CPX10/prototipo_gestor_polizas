<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre_razon_social',
        'dni_ruc',
        'email',
        'telefono',
        'direccion',
        'tipo'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con las pólizas del cliente
     */
    public function polizas(): HasMany
    {
        return $this->hasMany(Poliza::class);
    }

    /**
     * Obtener el número total de pólizas del cliente
     */
    public function getTotalPolizasAttribute(): int
    {
        return $this->polizas()->count();
    }

    /**
     * Obtener el total de primas del cliente
     */
    public function getTotalPrimasAttribute(): float
    {
        return $this->polizas()->sum('prima');
    }

    /**
     * Obtener pólizas vencidas del cliente
     */
    public function polizasVencidas(): HasMany
    {
        return $this->polizas()->where('fecha_vencimiento', '<', now());
    }

    /**
     * Obtener pólizas próximas a vencer (30 días)
     */
    public function polizasProximasVencer(): HasMany
    {
        return $this->polizas()->whereBetween('fecha_vencimiento', [now(), now()->addDays(30)]);
    }

    /**
     * Scope para filtrar por tipo de cliente
     */
    public function scopePorTipo($query, $tipo)
    {
        return $query->where('tipo', $tipo);
    }

    /**
     * Scope para buscar por nombre o DNI/RUC
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where(function ($q) use ($termino) {
            $q->where('nombre_razon_social', 'like', "%{$termino}%")
              ->orWhere('dni_ruc', 'like', "%{$termino}%");
        });
    }
}
