<?php

namespace App\Http\Controllers\Cliente;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Models\Notificacion;
use App\Models\Pago;
use App\Models\PlanPago;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $user = $request->user();
        $contrato = Contrato::with(['lote', 'planPagos'])
            ->where('user_id', $user->id)
            ->where('estado', 'activo')
            ->first();

        if (!$contrato) {
            return response()->json(['success' => false, 'data' => null, 'message' => 'No tienes un contrato activo', 'errors' => null], 404);
        }

        $totalPagado = $contrato->planPagos->sum('valor_pagado');
        $cuotasPagadas = $contrato->planPagos->where('estado', 'pagado')->count();
        $saldoPendiente = $contrato->planPagos->whereIn('estado', ['pendiente', 'parcial', 'vencido'])->sum('saldo');
        $proximaCuota = $contrato->planPagos->whereIn('estado', ['pendiente', 'parcial'])->sortBy('numero_cuota')->first();

        return response()->json([
            'success' => true,
            'data' => [
                'contrato' => $contrato,
                'total_pagado' => $totalPagado,
                'cuotas_pagadas' => $cuotasPagadas,
                'saldo_pendiente' => $saldoPendiente,
                'proxima_cuota' => $proximaCuota,
            ],
            'message' => 'Dashboard obtenido',
            'errors' => null,
        ]);
    }

    public function contrato(Request $request)
    {
        $contrato = Contrato::with(['lote', 'planPagos'])
            ->where('user_id', $request->user()->id)
            ->where('estado', 'activo')
            ->firstOrFail();
        return response()->json(['success' => true, 'data' => $contrato, 'message' => 'Contrato obtenido', 'errors' => null]);
    }

    public function cuotas(Request $request)
    {
        $contrato = Contrato::where('user_id', $request->user()->id)->where('estado', 'activo')->firstOrFail();
        $cuotas = PlanPago::where('contrato_id', $contrato->id)->orderBy('numero_cuota')->get();
        return response()->json(['success' => true, 'data' => $cuotas, 'message' => 'Cuotas obtenidas', 'errors' => null]);
    }

    public function pagos(Request $request)
    {
        $contrato = Contrato::where('user_id', $request->user()->id)->where('estado', 'activo')->firstOrFail();
        $pagos = Pago::with('planPago')->where('contrato_id', $contrato->id)->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $pagos, 'message' => 'Pagos obtenidos', 'errors' => null]);
    }

    public function notificaciones(Request $request)
    {
        $notificaciones = Notificacion::where('user_id', $request->user()->id)->orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $notificaciones, 'message' => 'Notificaciones obtenidas', 'errors' => null]);
    }

    public function marcarLeida(Request $request, $id)
    {
        $notificacion = Notificacion::where('user_id', $request->user()->id)->findOrFail($id);
        $notificacion->update(['leida' => true]);
        return response()->json(['success' => true, 'data' => $notificacion, 'message' => 'Notificación marcada como leída', 'errors' => null]);
    }
}
