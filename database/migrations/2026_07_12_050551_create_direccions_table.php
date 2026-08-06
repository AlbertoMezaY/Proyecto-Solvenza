<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 7. create_direcciones_table
        Schema::create('direcciones', function (Blueprint $table) {
            $table->increments('ID_Direccion');
            $table->unsignedInteger('ID_Deudor');
            $table->string('Calle_Numero', 255);
            $table->string('Colonia', 255);
            $table->string('CP', 255);
            $table->decimal('Latitud', 10, 8)->nullable();
            $table->decimal('Longitud', 11, 8)->nullable();
            $table->timestamps();

            // Relación (Si se borra el deudor, se borran sus direcciones)
            $table->foreign('ID_Deudor')->references('ID_Deudor')->on('deudores')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};