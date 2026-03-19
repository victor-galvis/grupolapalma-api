<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model
{
    use HasFactory;

    protected $fillable = [
        'codigo', 'nombre', 'descripcion', 'proyecto', 'etapa',
        'area_m2', 'ubicacion', 'valor_total', 'fecha_estimada_entrega', 'estado',
    ];

    protected $casts = [
        'fecha_estimada_entrega' => 'date',
        'valor_total' => 'decimal:2',
        'area_m2' => 'decimal:2',
    ];

    public function contratos()
    {
        return $this->hasMany(Contrato::class);
    }
}
