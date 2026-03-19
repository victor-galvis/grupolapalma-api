<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pago extends Model
{
    use HasFactory;

    protected $fillable = [
        'contrato_id', 'plan_pago_id', 'registrado_por',
        'fecha_pago', 'valor', 'metodo', 'referencia',
        'comprobante_url', 'notas', 'tipo',
    ];

    protected $casts = [
        'fecha_pago' => 'date',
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

    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
