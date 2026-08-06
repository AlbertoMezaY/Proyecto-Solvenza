<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 11. create_pagos_table
        Schema::create('pagos', function (Blueprint $table) {
            $table->increments('ID_Pago');
            $table->unsignedInteger('ID_Cuenta');
            $table->unsignedInteger('ID_Promesa')->nullable();
            $table->decimal('Monto_Pagado', 15, 2);
            $table->dateTime('Fecha_Pago');
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->cascadeOnDelete();
            $table->foreign('ID_Promesa')->references('ID_Promesa')->on('promesas_pago')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
