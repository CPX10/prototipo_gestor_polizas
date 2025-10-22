<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Poliza extends Model
{
    use HasFactory;

    protected $table = 'polizas';

    protected $fillable = [
        'cliente_id',
        'aseguradora_id',
        'ramo_id',
        'estado_pago_id',
        'numero_poliza',
        'fecha_inicio',
        'fecha_vencimiento',
        'prima',
        'observaciones'
    ];

    protected $casts = [
        'fecha_inicio' => 'date',
        'fecha_vencimiento' => 'date',
        'prima' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el cliente
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Relación con la aseguradora
     */
    public function aseguradora(): BelongsTo
    {
        return $this->belongsTo(Aseguradora::class);
    }

    /**
     * Relación con el ramo
     */
    public function ramo(): BelongsTo
    {
        return $this->belongsTo(Ramo::class);
    }

    /**
     * Relación con el estado de pago
     */
    public function estadoPago(): BelongsTo
    {
        return $this->belongsTo(EstadoPago::class);
    }

    /**
     * Verificar si la póliza está vencida
     */
    public function getEstaVencidaAttribute(): bool
    {
        return $this->fecha_vencimiento < now();
    }

    /**
     * Verificar si la póliza está próxima a vencer (30 días)
     */
    public function getProximaVencerAttribute(): bool
    {
        return $this->fecha_vencimiento >= now() && $this->fecha_vencimiento <= now()->addDays(30);
    }

    /**
     * Días hasta el vencimiento
     */
    public function getDiasHastaVencimientoAttribute(): int
    {
        return now()->diffInDays($this->fecha_vencimiento, false);
    }

    /**
     * Scope para pólizas vencidas
     */
    public function scopeVencidas($query)
    {
        return $query->where('fecha_vencimiento', '<', now());
    }

    /**
     * Scope para pólizas próximas a vencer
     */
    public function scopeProximasVencer($query, $dias = 30)
    {
        return $query->whereBetween('fecha_vencimiento', [now(), now()->addDays($dias)]);
    }

    /**
     * Scope para filtrar por aseguradora
     */
    public function scopePorAseguradora($query, $aseguradoraId)
    {
        return $query->where('aseguradora_id', $aseguradoraId);
    }

    /**
     * Scope para filtrar por ramo
     */
    public function scopePorRamo($query, $ramoId)
    {
        return $query->where('ramo_id', $ramoId);
    }

    /**
     * Scope para filtrar por estado de pago
     */
    public function scopePorEstadoPago($query, $estadoPagoId)
    {
        return $query->where('estado_pago_id', $estadoPagoId);
    }

    /**
     * Scope para filtrar por mes de vencimiento
     */
    public function scopePorMesVencimiento($query, $mes, $año = null)
    {
        $año = $año ?? now()->year;
        return $query->whereMonth('fecha_vencimiento', $mes)
                    ->whereYear('fecha_vencimiento', $año);
    }

    /**
     * Scope para buscar por número de póliza
     */
    public function scopeBuscar($query, $termino)
    {
        return $query->where('numero_poliza', 'like', "%{$termino}%");
    }
}
