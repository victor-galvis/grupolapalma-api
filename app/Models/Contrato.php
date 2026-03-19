<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contrato extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'lote_id', 'fecha_firma', 'fecha_inicio_pagos',
        'valor_lote', 'porcentaje_financiacion', 'valor_financiacion_30',
        'anticipo_separacion', 'descuento_feria', 'otros_descuentos', 'valor_a_financiar',
        'valor_restante_70', 'descuento_restante_70', 'valor_restante_70_neto',
        'numero_cuotas', 'valor_cuota_mensual', 'estado', 'observaciones',
    ];

    protected $casts = [
        'fecha_firma' => 'date',
        'fecha_inicio_pagos' => 'date',
        'valor_lote' => 'decimal:2',
        'valor_financiacion_30' => 'decimal:2',
        'anticipo_separacion' => 'decimal:2',
        'descuento_feria' => 'decimal:2',
        'otros_descuentos' => 'decimal:2',
        'valor_a_financiar' => 'decimal:2',
        'valor_restante_70' => 'decimal:2',
        'descuento_restante_70' => 'decimal:2',
        'valor_restante_70_neto' => 'decimal:2',
        'valor_cuota_mensual' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lote()
    {
        return $this->belongsTo(Lote::class);
    }

    public function planPagos()
    {
        return $this->hasMany(PlanPago::class)->orderBy('numero_cuota');
    }

    public function pagos()
    {
        return $this->hasMany(Pago::class);
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class);
    }

    public function descuentos()
    {
        return $this->hasMany(Descuento::class);
    }

    public function wompiTransacciones()
    {
        return $this->hasMany(WompiTransaccion::class);
    }

    public function calcularValores(): void
    {
        $this->valor_financiacion_30 = $this->valor_lote * ($this->porcentaje_financiacion / 100);
        $this->valor_a_financiar = $this->valor_financiacion_30
            - $this->anticipo_separacion
            - $this->descuento_feria
            - $this->otros_descuentos;
        $this->valor_cuota_mensual = $this->numero_cuotas > 0
            ? $this->valor_a_financiar / $this->numero_cuotas
            : 0;
        $this->valor_restante_70 = $this->valor_lote * 0.70;
        $this->valor_restante_70_neto = $this->valor_restante_70 - $this->descuento_restante_70;
    }

    public function generarPlanPagos(): void
    {
        $this->planPagos()->delete();
        $fechaInicio = \Carbon\Carbon::parse($this->fecha_inicio_pagos);

        for ($i = 1; $i <= $this->numero_cuotas; $i++) {
            $fechaVencimiento = $fechaInicio->copy()->addMonths($i - 1);
            PlanPago::create([
                'contrato_id' => $this->id,
                'numero_cuota' => $i,
                'fecha_vencimiento' => $fechaVencimiento,
                'valor_cuota' => $this->valor_cuota_mensual,
                'valor_pagado' => 0,
                'saldo' => $this->valor_cuota_mensual,
                'estado' => 'pendiente',
            ]);
        }
    }
}
