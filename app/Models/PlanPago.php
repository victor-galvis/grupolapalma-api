<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanPago extends Model
{
    use HasFactory;

    protected $table = 'plan_pagos';

    protected $fillable = [
        'contrato_id', 'numero_cuota', 'fecha_vencimiento',
        'valor_cuota', 'valor_pagado', 'saldo', 'estado',
        'fecha_pago', 'metodo_pago', 'referencia_pago',
    ];

    protected $casts = [
        'fecha_vencimiento' => 'date',
        'fecha_pago' => 'date',
        'valor_cuota' => 'decimal:2',
        'valor_pagado' => 'decimal:2',
        'saldo' => 'decimal:2',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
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
}
