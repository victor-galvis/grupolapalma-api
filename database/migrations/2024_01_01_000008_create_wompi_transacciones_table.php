<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wompi_transacciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contrato_id')->constrained()->onDelete('cascade');
            $table->foreignId('plan_pago_id')->nullable()->constrained('plan_pagos')->onDelete('set null');
            $table->string('referencia_wompi')->unique();
            $table->enum('estado', ['pending', 'approved', 'declined'])->default('pending');
            $table->decimal('valor', 15, 2);
            $table->string('moneda')->default('COP');
            $table->string('metodo_pago_wompi')->nullable();
            $table->json('payload_webhook')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wompi_transacciones');
    }
};
