<?php

namespace Database\Seeders;

use App\Models\Abono;
use App\Models\Contrato;
use App\Models\Lote;
use App\Models\PlanPago;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ClienteSeeder extends Seeder
{
    public function run(): void
    {
        // Cliente Tony Quevedo
        $cliente = User::firstOrCreate(
            ['email' => 'tquevedo@kokopelipr.com'],
            [
                'name' => 'Tony Quevedo',
                'password' => Hash::make('Cliente2024*'),
                'phone' => '+1 787-717-0380',
                'active' => true,
            ]
        );
        $cliente->assignRole('cliente');

        // Lote V3
        $lote = Lote::firstOrCreate(
            ['codigo' => 'V3'],
            [
                'nombre' => 'Villa 3',
                'proyecto' => 'Villas de Loma Hermosa',
                'etapa' => '2',
                'area_m2' => null,
                'valor_total' => 434400000,
                'fecha_estimada_entrega' => '2028-10-15',
                'estado' => 'vendido',
            ]
        );

        // Contrato
        $fechaInicio = Carbon::today();
        $contrato = Contrato::firstOrCreate(
            ['user_id' => $cliente->id, 'lote_id' => $lote->id],
            [
                'fecha_inicio_pagos' => $fechaInicio,
                'valor_lote' => 434400000,
                'porcentaje_financiacion' => 30,
                'valor_financiacion_30' => 130320000,
                'anticipo_separacion' => 5000000,
                'descuento_feria' => 5000000,
                'otros_descuentos' => 0,
                'valor_a_financiar' => 120320000,
                'valor_restante_70' => 304080000,
                'descuento_restante_70' => 5000000,
                'valor_restante_70_neto' => 299080000,
                'numero_cuotas' => 36,
                'valor_cuota_mensual' => 3481111,
                'estado' => 'activo',
            ]
        );

        // Generar plan de pagos si no existe
        if ($contrato->planPagos()->count() === 0) {
            $contrato->generarPlanPagos();
        }

        // Marcar cuota 1 y 2 como pagadas
        $cuota1 = $contrato->planPagos()->where('numero_cuota', 1)->first();
        if ($cuota1 && $cuota1->estado !== 'pagado') {
            $cuota1->update([
                'valor_pagado' => $cuota1->valor_cuota,
                'saldo' => 0,
                'estado' => 'pagado',
                'fecha_pago' => $fechaInicio,
                'metodo_pago' => 'transferencia',
            ]);
        }

        $cuota2 = $contrato->planPagos()->where('numero_cuota', 2)->first();
        if ($cuota2 && $cuota2->estado !== 'pagado') {
            $cuota2->update([
                'valor_pagado' => $cuota2->valor_cuota,
                'saldo' => 0,
                'estado' => 'pagado',
                'fecha_pago' => $fechaInicio->copy()->addMonth(),
                'metodo_pago' => 'transferencia',
            ]);
        }
    }
}
