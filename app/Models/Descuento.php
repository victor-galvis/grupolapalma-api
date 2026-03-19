<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Descuento extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrato_id', 'plan_pago_id', 'tipo', 'valor', 'motivo', 'aplicado_por',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
    ];

    public function contrato()
    {
        return $this->belongsTo(Contrato::class);
    }

    public function planPago()
    {
        return $this->belongsTo(PlanPago::class);
    }

    public function aplicadoPor()
    {
        return $this->belongsTo(User::class, 'aplicado_por');
    }
}
