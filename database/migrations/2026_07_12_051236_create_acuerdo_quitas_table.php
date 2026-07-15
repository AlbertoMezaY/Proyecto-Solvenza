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
        Schema::create('acuerdos_quita', function (Blueprint $table) {
    $table->integer('ID_Quita')->autoIncrement();
    
    $table->integer('ID_Cuenta');
    $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->onDelete('cascade');
    
    $table->decimal('Monto_Descuento', 15, 2);
    $table->decimal('Porcentaje', 5, 2); // Permite porcentajes como 35.50%
    $table->string('Archivo_Carta_Convenio')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acuerdos_quita');
    }
};
