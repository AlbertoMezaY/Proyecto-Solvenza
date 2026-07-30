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
        Schema::create('cuentas_deuda', function (Blueprint $table) {
            $table->integer('ID_Cuenta')->autoIncrement();
            
            // Llave foránea del deudor (Se llenará automáticamente en el Import)
            $table->integer('ID_Deudor');
            $table->foreign('ID_Deudor')->references('ID_Deudor')->on('deudores')->onDelete('restrict');
            
            // Datos generales de la cuenta
            $table->string('Banco_Origen');
            $table->decimal('Monto_Original', 15, 2);
            $table->decimal('Saldo_Actual', 15, 2);
            
            // NUEVOS CAMPOS FINANCIEROS (Basados en el Excel de Banorte)
            $table->decimal('Saldo_Vencido', 15, 2)->nullable();
            $table->decimal('Intereses_Simples', 15, 2)->nullable();
            $table->decimal('Intereses_Moratorios', 15, 2)->nullable();
            $table->integer('Dias_Mora')->nullable();
            $table->string('Bucket_Mora')->nullable();
            $table->string('Numero_Tarjeta')->nullable();
            $table->string('Tipo_Tarjeta')->nullable();
            
            // CAMPOS VACÍOS EN EL EXCEL (Configurados como nullable)
            $table->integer('ID_Estatus')->nullable();
            $table->foreign('ID_Estatus')->references('ID_Estatus')->on('catalogo_estatus')->onDelete('restrict');
            
            $table->string('Estatus_Descripcion')->nullable();
            
            $table->integer('ID_Usuario_Asignado')->nullable();
            $table->foreign('ID_Usuario_Asignado')->references('ID_Usuario')->on('usuarios')->onDelete('restrict');
            
            $table->timestamps();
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