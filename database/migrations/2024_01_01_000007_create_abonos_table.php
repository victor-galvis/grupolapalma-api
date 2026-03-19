<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_pago_id')->nullable()->constrained('plan_pagos')->onDelete('set null');
            $table->date('fecha');
            $table->decimal('valor', 15, 2);
            $table->text('descripcion')->nullable();
            $table->enum('aplicado_a', ['proxima_cuota', 'saldo_general']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonos');
    }
};
