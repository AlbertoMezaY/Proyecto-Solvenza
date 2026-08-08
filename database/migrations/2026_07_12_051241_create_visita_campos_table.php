<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitas_campo', function (Blueprint $table) {
            // PK como Unsigned Integer
            $table->increments('ID_Visita');
            
            
            $table->unsignedInteger('ID_Detalle');
           
            $table->unsignedInteger('ID_Direccion');
            
            
            $table->unsignedInteger('ID_Resultado')->nullable();

            $table->string('URL_Firma_Digital')->nullable();
            $table->text('Observaciones')->nullable();
            
            // Geolocalización
            $table->decimal('Latitud_Captura', 10, 8)->nullable();
            $table->decimal('Longitud_Captura', 11, 8)->nullable();
            
            $table->timestamps();

            // Definición de Claves Foráneas
            $table->foreign('ID_Detalle')->references('ID_Detalle')->on('detalle_rutas')->cascadeOnDelete();
            
            $table->foreign('ID_Direccion')->references('ID_Direccion')->on('direcciones')->onDelete('restrict');
            $table->foreign('ID_Resultado')->references('ID_Estatus')->on('catalogo_estatus')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitas_campo');
    }
};
