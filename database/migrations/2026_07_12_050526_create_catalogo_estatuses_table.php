<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 4. create_catalogo_estatus_table
        Schema::create('catalogo_estatus', function (Blueprint $table) {
            $table->increments('ID_Estatus');
            $table->string('Nombre_Estatus', 255);
            $table->unsignedInteger('ID_Etapa')->nullable();
            $table->text('Descripcion_Accion')->nullable();
            $table->timestamps();

            // Relación
            $table->foreign('ID_Etapa')->references('ID_Etapa')->on('catalogo_etapas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogo_estatus');
    }
};