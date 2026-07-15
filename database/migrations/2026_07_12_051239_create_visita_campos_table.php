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
        Schema::create('visitas_campo', function (Blueprint $table) {
    $table->integer('ID_Visita')->autoIncrement();
    
    $table->integer('ID_Ruta');
    $table->foreign('ID_Ruta')->references('ID_Ruta')->on('rutas_diarias')->onDelete('cascade');
    
    $table->integer('ID_Cuenta');
    $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->onDelete('cascade');
    
    $table->integer('ID_Direccion');
    $table->foreign('ID_Direccion')->references('ID_Direccion')->on('direcciones')->onDelete('restrict');
    
    $table->string('Resultado'); // Ej: Contacto exitoso, Ilocalizable, Dejó notificación
    $table->string('URL_Foto_Evidencia')->nullable();
    
    // Geolocalización de la captura en campo para auditoría
    $table->decimal('Latitud_Captura', 10, 8)->nullable();
    $table->decimal('Longitud_Captura', 11, 8)->nullable();
    
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitas_campo');
    }
};
