<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contrato;
use App\Models\Pago;
use App\Models\PlanPago;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReporteController extends Controller
{
    public function dashboard()
    {
        $clientesActivos = User::role('cliente')->where('active', true)->count();
        $contratosActivos = Contrato::where('estado', 'activo')->count();
        $cuotasVencidas = PlanPago::where('estado', 'vencido')->count();
        $recaudadoMes = Pago::whereMonth('fecha_pago', Carbon::now()->month)
            ->whereYear('fecha_pago', Carbon::now()->year)
            ->sum('valor');

        $contratosRecientes = Contrato::with(['user', 'lote'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'clientes_activos' => $clientesActivos,
                'contratos_activos' => $contratosActivos,
                'cuotas_vencidas' => $cuotasVencidas,
                'recaudado_mes' => $recaudadoMes,
                'contratos_recientes' => $contratosRecientes,
            ],
            'message' => 'Dashboard obtenido',
            'errors' => null,
        ]);
    }

    public function cartera()
    {
        $contratos = Contrato::with(['user', 'lote', 'planPagos'])->where('estado', 'activo')->get();
        $data = $contratos->map(function ($contrato) {
            $cuotasPendientes = $contrato->planPagos->whereIn('estado', ['pendiente', 'parcial', 'vencido']);
            $totalPendiente = $cuotasPendientes->sum('saldo');
            $cuotasVencidas = $contrato->planPagos->where('estado', 'vencido')->count();
            return [
                'contrato' => $contrato,
                'total_pendiente' => $totalPendiente,
                'cuotas_vencidas' => $cuotasVencidas,
            ];
        });
        return response()->json(['success' => true, 'data' => $data, 'message' => 'Cartera obtenida', 'errors' => null]);
    }

    public function pagosMes()
    {
        $pagos = Pago::with(['contrato.user', 'planPago'])
            ->whereMonth('fecha_pago', Carbon::now()->month)
            ->whereYear('fecha_pago', Carbon::now()->year)
            ->get();
        return response()->json(['success' => true, 'data' => $pagos, 'message' => 'Pagos del mes obtenidos', 'errors' => null]);
    }

    public function cuotasVencidas()
    {
        $cuotas = PlanPago::with('contrato.user')
            ->where('estado', 'vencido')
            ->orderBy('fecha_vencimiento')
            ->get();
        return response()->json(['success' => true, 'data' => $cuotas, 'message' => 'Cuotas vencidas obtenidas', 'errors' => null]);
    }
}
