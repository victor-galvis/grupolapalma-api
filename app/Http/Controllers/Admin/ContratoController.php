<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Models\Lote;
use Illuminate\Http\Request;

class ContratoController extends Controller
{
    public function index()
    {
        $contratos = Contrato::with(['user', 'lote'])->get();
        return response()->json(['success' => true, 'data' => $contratos, 'message' => 'Contratos obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'lote_id' => 'required|exists:lotes,id',
            'fecha_inicio_pagos' => 'required|date',
            'valor_lote' => 'required|numeric|min:0',
            'numero_cuotas' => 'required|integer|min:1',
            'porcentaje_financiacion' => 'sometimes|integer|min:1|max:100',
            'anticipo_separacion' => 'sometimes|numeric|min:0',
            'descuento_feria' => 'sometimes|numeric|min:0',
            'otros_descuentos' => 'sometimes|numeric|min:0',
            'descuento_restante_70' => 'sometimes|numeric|min:0',
        ]);

        $contrato = new Contrato($request->all());
        $contrato->calcularValores();
        $contrato->save();

        // Marcar lote como vendido
        Lote::where('id', $request->lote_id)->update(['estado' => 'vendido']);

        // Generar plan de pagos
        $contrato->generarPlanPagos();

        return response()->json([
            'success' => true,
            'data' => $contrato->load(['user', 'lote', 'planPagos']),
            'message' => 'Contrato creado y plan de pagos generado',
            'errors' => null,
        ], 201);
    }

    public function show($id)
    {
        $contrato = Contrato::with(['user', 'lote', 'planPagos', 'pagos', 'abonos', 'descuentos'])->findOrFail($id);
        return response()->json(['success' => true, 'data' => $contrato, 'message' => 'Contrato obtenido', 'errors' => null]);
    }

    public function update(Request $request, $id)
    {
        $contrato = Contrato::findOrFail($id);
        $contrato->update($request->all());
        return response()->json(['success' => true, 'data' => $contrato->load(['user', 'lote']), 'message' => 'Contrato actualizado', 'errors' => null]);
    }

    public function planPagos($id)
    {
        $contrato = Contrato::findOrFail($id);
        $plan = $contrato->planPagos()->get();
        return response()->json(['success' => true, 'data' => $plan, 'message' => 'Plan de pagos obtenido', 'errors' => null]);
    }

    public function generarPlan($id)
    {
        $contrato = Contrato::findOrFail($id);
        $contrato->generarPlanPagos();
        return response()->json([
            'success' => true,
            'data' => $contrato->planPagos()->get(),
            'message' => 'Plan de pagos generado',
            'errors' => null,
        ]);
    }
}
