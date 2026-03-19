<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WompiTransaccion extends Model
{
    use HasFactory;

    protected $table = 'wompi_transacciones';

    protected $fillable = [
        'contrato_id', 'plan_pago_id', 'referencia_wompi', 'estado',
        'valor', 'moneda', 'metodo_pago_wompi', 'payload_webhook',
    ];

    protected $casts = [
        'valor' => 'decimal:2',
        'payload_webhook' => 'array',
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
