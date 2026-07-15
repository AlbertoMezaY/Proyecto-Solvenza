<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('direcciones', function (Blueprint $table) {
            $table->integer('ID_Direccion')->autoIncrement(); // PK personalizada
            
            // FK hacia Deudores
            $table->integer('ID_Deudor');
            $table->foreign('ID_Deudor')
                  ->references('ID_Deudor')
                  ->on('deudores')
                  ->onDelete('cascade'); // Si se elimina un deudor, se eliminan sus direcciones
                  
            $table->string('Calle_Numero');
            $table->string('Colonia');
            $table->string('CP');
            
            // Coordenadas con precisión geográfica (10,8 para latitud y 11,8 para longitud)
            $table->decimal('Latitud', 10, 8)->nullable();
            $table->decimal('Longitud', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};