<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plan_pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained()->onDelete('cascade');
            $table->integer('numero_cuota');
            $table->date('fecha_vencimiento');
            $table->decimal('valor_cuota', 15, 2);
            $table->decimal('valor_pagado', 15, 2)->default(0);
            $table->decimal('saldo', 15, 2);
            $table->enum('estado', ['pendiente', 'pagado', 'vencido', 'parcial'])->default('pendiente');
            $table->date('fecha_pago')->nullable();
            $table->string('metodo_pago')->nullable();
            $table->string('referencia_pago')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_pagos');
    }
};
