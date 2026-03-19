<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pago;
use App\Models\PlanPago;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index()
    {
        $pagos = Pago::with(['contrato', 'planPago', 'registradoPor'])->get();
        return response()->json(['success' => true, 'data' => $pagos, 'message' => 'Pagos obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|exists:contratos,id',
            'plan_pago_id' => 'required|exists:plan_pagos,id',
            'fecha_pago' => 'required|date',
            'valor' => 'required|numeric|min:0',
            'metodo' => 'required|in:efectivo,transferencia,tarjeta,pse,wompi',
            'tipo' => 'sometimes|in:cuota,abono,cuota_inicial,anticipo',
        ]);

        $planPago = PlanPago::findOrFail($request->plan_pago_id);

        $pago = Pago::create([
            'contrato_id' => $request->contrato_id,
            'plan_pago_id' => $request->plan_pago_id,
            'registrado_por' => $request->user()->id,
            'fecha_pago' => $request->fecha_pago,
            'valor' => $request->valor,
            'metodo' => $request->metodo,
            'referencia' => $request->referencia,
            'comprobante_url' => $request->comprobante_url,
            'notas' => $request->notas,
            'tipo' => $request->tipo ?? 'cuota',
        ]);

        // Actualizar plan pago
        $planPago->valor_pagado += $request->valor;
        $planPago->saldo = $planPago->valor_cuota - $planPago->valor_pagado;

        if ($planPago->saldo <= 0) {
            $planPago->saldo = 0;
            $planPago->estado = 'pagado';
            $planPago->fecha_pago = $request->fecha_pago;
            $planPago->metodo_pago = $request->metodo;
        } else {
            $planPago->estado = 'parcial';
        }

        $planPago->save();

        return response()->json(['success' => true, 'data' => $pago->load(['contrato', 'planPago']), 'message' => 'Pago registrado', 'errors' => null], 201);
    }

    public function show($id)
    {
        $pago = Pago::with(['contrato', 'planPago', 'registradoPor'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $pago, 'message' => 'Pago obtenido', 'errors' => null]);
    }
}
