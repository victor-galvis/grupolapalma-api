<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_pago_id')->nullable()->constrained('plan_pagos')->onDelete('set null');
            $table->foreignId('registrado_por')->constrained('users')->onDelete('cascade');
            $table->date('fecha_pago');
            $table->decimal('valor', 15, 2);
            $table->enum('metodo', ['efectivo', 'transferencia', 'tarjeta', 'pse', 'wompi']);
            $table->string('referencia')->nullable();
            $table->string('comprobante_url')->nullable();
            $table->text('notas')->nullable();
            $table->enum('tipo', ['cuota', 'abono', 'cuota_inicial', 'anticipo'])->default('cuota');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
