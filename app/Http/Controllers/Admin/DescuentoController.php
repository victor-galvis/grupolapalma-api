<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Descuento;
use Illuminate\Http\Request;

class DescuentoController extends Controller
{
    public function index()
    {
        $descuentos = Descuento::with(['contrato', 'planPago', 'aplicadoPor'])->get();
        return response()->json(['success' => true, 'data' => $descuentos, 'message' => 'Descuentos obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|exists:contratos,id',
            'plan_pago_id' => 'nullable|exists:plan_pagos,id',
            'tipo' => 'required|in:separacion,feria,comercial,otro',
            'valor' => 'required|numeric|min:0',
        ]);

        $descuento = Descuento::create([
            ...$request->all(),
            'aplicado_por' => $request->user()->id,
        ]);

        return response()->json(['success' => true, 'data' => $descuento, 'message' => 'Descuento creado', 'errors' => null], 201);
    }

    public function destroy($id)
    {
        $descuento = Descuento::findOrFail($id);
        $descuento->delete();
        return response()->json(['success' => true, 'data' => null, 'message' => 'Descuento eliminado', 'errors' => null]);
    }
}
