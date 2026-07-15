<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalogo_estatus', function (Blueprint $table) {
            $table->integer('ID_Estatus')->autoIncrement(); // PK personalizada
            $table->string('Nombre_Estatus');
            $table->string('Etapa'); // Ej. "Preventiva", "Mora Temprana", "Mora Tardía", "Legal"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogo_estatus');
    }
};