<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Abono;
use App\Models\Contrato;
use App\Models\PlanPago;
use Illuminate\Http\Request;

class AbonoController extends Controller
{
    public function index()
    {
        $abonos = Abono::with(['contrato', 'planPago'])->get();
        return response()->json(['success' => true, 'data' => $abonos, 'message' => 'Abonos obtenidos', 'errors' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'contrato_id' => 'required|exists:contratos,id',
            'plan_pago_id' => 'nullable|exists:plan_pagos,id',
            'fecha' => 'required|date',
            'valor' => 'required|numeric|min:0',
            'aplicado_a' => 'required|in:proxima_cuota,saldo_general',
        ]);

        $abono = Abono::create($request->all());

        if ($request->aplicado_a === 'proxima_cuota') {
            $proxima = PlanPago::where('contrato_id', $request->contrato_id)
                ->whereIn('estado', ['pendiente', 'parcial', 'vencido'])
                ->orderBy('numero_cuota')
                ->first();

            if ($proxima) {
                $proxima->saldo = max(0, $proxima->saldo - $request->valor);
                $proxima->valor_pagado += $request->valor;
                $proxima->estado = $proxima->saldo <= 0 ? 'pagado' : 'parcial';
                $proxima->save();
                $abono->plan_pago_id = $proxima->id;
                $abono->save();
            }
        } elseif ($request->aplicado_a === 'saldo_general') {
            $cuotasPendientes = PlanPago::where('contrato_id', $request->contrato_id)
                ->whereIn('estado', ['pendiente', 'parcial', 'vencido'])
                ->orderBy('numero_cuota')
                ->get();

            $valorRestante = $request->valor;
            foreach ($cuotasPendientes as $cuota) {
                if ($valorRestante <= 0) break;
                $reduccion = min($valorRestante, $cuota->saldo);
                $cuota->saldo -= $reduccion;
                $cuota->valor_pagado += $reduccion;
                $cuota->estado = $cuota->saldo <= 0 ? 'pagado' : 'parcial';
                $cuota->save();
                $valorRestante -= $reduccion;
            }
        }

        return response()->json(['success' => true, 'data' => $abono, 'message' => 'Abono aplicado', 'errors' => null], 201);
    }

    public function update(Request $request, $id)
    {
        $abono = Abono::findOrFail($id);
        $abono->update($request->all());
        return response()->json(['success' => true, 'data' => $abono, 'message' => 'Abono actualizado', 'errors' => null]);
    }
}
