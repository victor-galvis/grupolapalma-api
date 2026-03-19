<?php

namespace App\Http\Controllers;

use App\Models\Pago;
use App\Models\WompiTransaccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WompiController extends Controller
{
    public function crearOrden(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => [
                'wompi_public_key' => config('services.wompi.public_key'),
            ],
            'message' => 'Configuración Wompi',
            'errors' => null,
        ]);
    }

    public function webhook(Request $request)
    {
        $signature = $request->header('X-Event-Checksum');
        $payload = $request->getContent();
        $secret = config('services.wompi.events_secret');
        $expectedSignature = hash('sha256', $payload . $secret);

        if (!hash_equals($expectedSignature, $signature ?? '')) {
            Log::warning('Wompi webhook: firma inválida');
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $data = $request->json()->all();
        Log::info('Wompi webhook recibido', $data);

        $transaction = $data['data']['transaction'] ?? null;
        if (!$transaction) {
            return response()->json(['message' => 'OK']);
        }

        $wompiTx = WompiTransaccion::where('referencia_wompi', $transaction['reference'])->first();
        if (!$wompiTx) {
            return response()->json(['message' => 'OK']);
        }

        $wompiTx->update([
            'estado' => strtolower($transaction['status']),
            'metodo_pago_wompi' => $transaction['payment_method_type'] ?? null,
            'payload_webhook' => $data,
        ]);

        if (strtolower($transaction['status']) === 'approved') {
            $planPago = $wompiTx->planPago;
            if ($planPago) {
                $planPago->valor_pagado += $wompiTx->valor;
                $planPago->saldo = max(0, $planPago->valor_cuota - $planPago->valor_pagado);
                $planPago->estado = $planPago->saldo <= 0 ? 'pagado' : 'parcial';
                if ($planPago->saldo <= 0) {
                    $planPago->fecha_pago = now();
                    $planPago->metodo_pago = 'wompi';
                }
                $planPago->save();

                Pago::create([
                    'contrato_id' => $wompiTx->contrato_id,
                    'plan_pago_id' => $wompiTx->plan_pago_id,
                    'registrado_por' => $wompiTx->contrato->user_id,
                    'fecha_pago' => now(),
                    'valor' => $wompiTx->valor,
                    'metodo' => 'wompi',
                    'referencia' => $wompiTx->referencia_wompi,
                    'tipo' => 'cuota',
                ]);
            }
        }

        return response()->json(['message' => 'OK']);
    }
}
