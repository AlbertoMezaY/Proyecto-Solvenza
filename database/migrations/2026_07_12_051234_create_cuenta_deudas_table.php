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
    
    $table->integer('ID_Deudor');
    $table->foreign('ID_Deudor')->references('ID_Deudor')->on('deudores')->onDelete('restrict');
    
    $table->string('Banco_Origen');
    $table->decimal('Monto_Original', 15, 2);
    $table->decimal('Saldo_Actual', 15, 2);
    
    $table->integer('ID_Estatus');
    $table->foreign('ID_Estatus')->references('ID_Estatus')->on('catalogo_estatus')->onDelete('restrict');
    
    $table->integer('ID_Usuario_Asignado');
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
