<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotes', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->string('proyecto');
            $table->string('etapa')->nullable();
            $table->decimal('area_m2', 10, 2)->nullable();
            $table->string('ubicacion')->nullable();
            $table->decimal('valor_total', 15, 2);
            $table->date('fecha_estimada_entrega')->nullable();
            $table->enum('estado', ['disponible', 'vendido', 'reservado'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotes');
    }
};
