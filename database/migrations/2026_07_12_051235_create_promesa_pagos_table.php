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
        Schema::create('promesas_pago', function (Blueprint $table) {
    $table->integer('ID_Promesa')->autoIncrement();
    
    $table->integer('ID_Cuenta');
    $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->onDelete('cascade');
    
    $table->decimal('Monto_Acordado', 15, 2);
    $table->date('Fecha_Limite');
    $table->boolean('Cumplida')->default(false);
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promesas_pago');
    }
};
