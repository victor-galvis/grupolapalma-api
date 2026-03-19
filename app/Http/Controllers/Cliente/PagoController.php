<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Models\WompiTransaccion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PagoController extends Controller
{
    public function iniciarPago(Request $request)
    {
        $request->validate([
            'plan_pago_id' => 'required|exists:plan_pagos,id',
            'metodo' => 'required|in:pse,tarjeta,wompi',
        ]);

        $contrato = Contrato::where('user_id', $request->user()->id)->where('estado', 'activo')->firstOrFail();
        $planPago = $contrato->planPagos()->findOrFail($request->plan_pago_id);

        $referencia = 'GLP-' . strtoupper(Str::random(10));

        $transaccion = WompiTransaccion::create([
            'contrato_id' => $contrato->id,
            'plan_pago_id' => $planPago->id,
            'referencia_wompi' => $referencia,
            'estado' => 'pending',
            'valor' => $planPago->saldo,
            'moneda' => 'COP',
            'metodo_pago_wompi' => $request->metodo,
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'referencia' => $referencia,
                'valor' => $planPago->saldo,
                'transaccion' => $transaccion,
                'wompi_public_key' => config('services.wompi.public_key'),
            ],
            'message' => 'Orden de pago creada',
            'errors' => null,
        ]);
    }
}
