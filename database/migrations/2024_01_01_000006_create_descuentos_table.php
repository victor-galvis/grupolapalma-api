<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('descuentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_pago_id')->nullable()->constrained('plan_pagos')->onDelete('set null');
            $table->enum('tipo', ['separacion', 'feria', 'comercial', 'otro']);
            $table->decimal('valor', 15, 2);
            $table->text('motivo')->nullable();
            $table->foreignId('aplicado_por')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('descuentos');
    }
};
