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
        Schema::create('evidencias_visita', function (Blueprint $table) {
            $table->integer('ID_Evidencia')->autoIncrement();
            
            // Llave foránea hacia visitas_campo
            $table->integer('ID_Visita');
            $table->foreign('ID_Visita')->references('ID_Visita')->on('visitas_campo')->onDelete('cascade');
            
            $table->string('URL_Foto'); // Ruta del archivo guardado en servidor/storage
            $table->string('Tipo_Evidencia')->nullable(); // Ej: 'Fachada', 'Notificación', 'Documento', 'Otro'
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evidencias_visita');
    }
};