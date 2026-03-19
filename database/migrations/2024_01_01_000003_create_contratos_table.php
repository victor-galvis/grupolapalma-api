<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contratos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('lote_id')->constrained()->onDelete('cascade');
            $table->date('fecha_firma')->nullable();
            $table->date('fecha_inicio_pagos');

            // Valores
            $table->decimal('valor_lote', 15, 2);

            // 30% cuota inicial
            $table->integer('porcentaje_financiacion')->default(30);
            $table->decimal('valor_financiacion_30', 15, 2);

            // Descuentos aplicados al 30%
            $table->decimal('anticipo_separacion', 15, 2)->default(0);
            $table->decimal('descuento_feria', 15, 2)->default(0);
            $table->decimal('otros_descuentos', 15, 2)->default(0);
            $table->decimal('valor_a_financiar', 15, 2);

            // 70% restante
            $table->decimal('valor_restante_70', 15, 2);
            $table->decimal('descuento_restante_70', 15, 2)->default(0);
            $table->decimal('valor_restante_70_neto', 15, 2);

            // Plan de cuotas
            $table->integer('numero_cuotas');
            $table->decimal('valor_cuota_mensual', 15, 2);

            $table->enum('estado', ['activo', 'finalizado', 'cancelado'])->default('activo');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contratos');
    }
};
