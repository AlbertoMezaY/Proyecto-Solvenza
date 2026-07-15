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
        Schema::create('historial_gestiones', function (Blueprint $table) {
    $table->integer('ID_Gestion')->autoIncrement();
    
    $table->integer('ID_Cuenta');
    $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->onDelete('cascade');
    
    $table->integer('ID_Usuario'); // Gestor que realizó la acción
    $table->foreign('ID_Usuario')->references('ID_Usuario')->on('usuarios')->onDelete('restrict');
    
    $table->dateTime('Fecha_Hora');
    $table->string('Tipo_Contacto'); // Ej: Telefónico, WhatsApp, Correo, Campo
    $table->text('Notas');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_gestiones');
    }
};
