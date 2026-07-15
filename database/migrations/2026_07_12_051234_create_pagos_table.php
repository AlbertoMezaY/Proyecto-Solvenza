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
        Schema::create('pagos', function (Blueprint $table) {
    $table->integer('ID_Pago')->autoIncrement();
    
    $table->integer('ID_Cuenta');
    $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->onDelete('cascade');
    
    $table->integer('ID_Promesa')->nullable(); // Opcional, por si cumple una promesa
    
    $table->decimal('Monto_Pagado', 15, 2);
    $table->dateTime('Fecha_Pago');
    $table->timestamps();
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
