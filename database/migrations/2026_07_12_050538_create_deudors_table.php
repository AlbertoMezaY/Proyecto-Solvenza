<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deudores', function (Blueprint $table) {
            $table->integer('ID_Deudor')->autoIncrement(); // PK personalizada
            $table->string('Nombre_Completo');
            $table->string('RFC_CURP')->nullable();
            $table->string('Telefono_Principal')->nullable();
            $table->string('Correo')->nullable();
            
            // NUEVOS CAMPOS DEL EXCEL (Datos de ubicación)
            $table->string('Calle_Numero')->nullable();
            $table->string('Colonia')->nullable();
            $table->string('CP')->nullable();
            $table->decimal('Latitud', 10, 8)->nullable(); // Decimal para coordenadas
            $table->decimal('Longitud', 11, 8)->nullable(); // Decimal para coordenadas

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deudores');
    }
};