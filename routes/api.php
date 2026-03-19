<?php

use App\Http\Controllers\Admin\AbonoController;
use App\Http\Controllers\Admin\ContratoController;
use App\Http\Controllers\Admin\DescuentoController;
use App\Http\Controllers\Admin\LoteController;
use App\Http\Controllers\Admin\PagoController as AdminPagoController;
use App\Http\Controllers\Admin\ReporteController;
use App\Http\Controllers\Admin\UsuarioController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Cliente\DashboardController;
use App\Http\Controllers\Cliente\PagoController as ClientePagoController;
use App\Http\Controllers\WompiController;
use Illuminate\Support\Facades\Route;

// Auth públicas
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// Wompi (público con verificación interna)
Route::prefix('wompi')->group(function () {
    Route::post('/crear-orden', [WompiController::class, 'crearOrden']);
    Route::post('/webhook', [WompiController::class, 'webhook']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [ReporteController::class, 'dashboard']);

    // Usuarios
    Route::apiResource('usuarios', UsuarioController::class);

    // Lotes
    Route::apiResource('lotes', LoteController::class);

    // Contratos
    Route::get('/contratos', [ContratoController::class, 'index']);
    Route::post('/contratos', [ContratoController::class, 'store']);
    Route::get('/contratos/{id}', [ContratoController::class, 'show']);
    Route::put('/contratos/{id}', [ContratoController::class, 'update']);
    Route::get('/contratos/{id}/plan-pagos', [ContratoController::class, 'planPagos']);
    Route::post('/contratos/{id}/generar-plan', [ContratoController::class, 'generarPlan']);

    // Pagos
    Route::get('/pagos', [AdminPagoController::class, 'index']);
    Route::post('/pagos', [AdminPagoController::class, 'store']);
    Route::get('/pagos/{id}', [AdminPagoController::class, 'show']);

    // Abonos
    Route::get('/abonos', [AbonoController::class, 'index']);
    Route::post('/abonos', [AbonoController::class, 'store']);
    Route::put('/abonos/{id}', [AbonoController::class, 'update']);

    // Descuentos
    Route::get('/descuentos', [DescuentoController::class, 'index']);
    Route::post('/descuentos', [DescuentoController::class, 'store']);
    Route::delete('/descuentos/{id}', [DescuentoController::class, 'destroy']);

    // Reportes
    Route::get('/reportes/cartera', [ReporteController::class, 'cartera']);
    Route::get('/reportes/pagos-mes', [ReporteController::class, 'pagosMes']);
    Route::get('/reportes/cuotas-vencidas', [ReporteController::class, 'cuotasVencidas']);
});

// Cliente routes
Route::middleware(['auth:sanctum', 'role:cliente'])->prefix('cliente')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard']);
    Route::get('/contrato', [DashboardController::class, 'contrato']);
    Route::get('/cuotas', [DashboardController::class, 'cuotas']);
    Route::get('/pagos', [DashboardController::class, 'pagos']);
    Route::post('/pagar', [ClientePagoController::class, 'iniciarPago']);
    Route::get('/notificaciones', [DashboardController::class, 'notificaciones']);
    Route::put('/notificaciones/{id}/leer', [DashboardController::class, 'marcarLeida']);
});
