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
        // create_catalogo_etapas_table
        Schema::create('catalogo_etapas', function (Blueprint $table) {
            $table->increments('ID_Etapa');
            $table->string('Nombre_Etapa', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogo_etapas');
    }
};
