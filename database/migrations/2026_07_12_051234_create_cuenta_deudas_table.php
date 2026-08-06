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
        // 8. create_cuentas_deuda_table
        Schema::create('cuentas_deuda', function (Blueprint $table) {
            $table->increments('ID_Cuenta');
            $table->unsignedInteger('ID_Deudor');
            $table->string('Banco_Origen', 255);
            $table->decimal('Monto_Original', 15, 2);
            $table->decimal('Saldo_Actual', 15, 2);
            $table->decimal('Saldo_Vencido', 15, 2)->nullable();
            $table->decimal('Intereses_Simples', 15, 2)->nullable();
            $table->decimal('Intereses_Moratorios', 15, 2)->nullable();
            $table->integer('Dias_Mora')->nullable();
            $table->decimal('Tasa_Interes_Ordinaria', 5, 2)->default(0.00);
            $table->decimal('Tasa_Interes_Moratoria', 5, 2)->default(0.00);
            $table->string('Frecuencia_Tasa', 30)->default('Anual');
            $table->date('Fecha_Ultimo_Calculo')->nullable();
            $table->string('Numero_Tarjeta', 255)->nullable();
            $table->string('Tipo_Tarjeta', 255)->nullable();
            $table->unsignedInteger('ID_Estatus')->nullable();
            $table->unsignedInteger('ID_Bucket')->nullable();
            $table->string('Estatus_Descripcion', 255)->nullable();
            $table->unsignedInteger('ID_Usuario_Asignado')->nullable();
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Deudor')->references('ID_Deudor')->on('deudores');
            $table->foreign('ID_Estatus')->references('ID_Estatus')->on('catalogo_estatus')->nullOnDelete();
            $table->foreign('ID_Bucket')->references('ID_Bucket')->on('catalogo_buckets')->nullOnDelete();
            $table->foreign('ID_Usuario_Asignado')->references('ID_Usuario')->on('usuarios')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cuentas_deuda');
    }
};