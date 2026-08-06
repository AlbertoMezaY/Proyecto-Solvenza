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
        // 15. create_evidencias_visita_table
        Schema::create('evidencias_visita', function (Blueprint $table) {
            $table->increments('ID_Evidencia');
            $table->unsignedInteger('ID_Visita'); // Referencia a ID_Detalle en detalle_rutas
            $table->string('URL_Foto', 255);
            $table->string('Tipo_Evidencia', 255)->nullable();
            $table->timestamps();

            // Relación
            $table->foreign('ID_Visita')->references('ID_Detalle')->on('detalle_rutas')->cascadeOnDelete();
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