<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Abono extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrato_id', 'plan_pago_id', 'fecha', 'valor', 'descripcion', 'aplicado_a',
    ];

    protected $casts = [
        'fecha' => 'date',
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
}
