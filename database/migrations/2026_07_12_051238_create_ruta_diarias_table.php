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
        // 13. create_rutas_diarias_table
        Schema::create('rutas_diarias', function (Blueprint $table) {
            $table->increments('ID_Ruta');
            $table->unsignedInteger('ID_Usuario_Campo');
            $table->unsignedInteger('ID_Usuario_Asigno')->nullable();
            $table->date('Fecha_Asignacion');
            $table->unsignedInteger('ID_Estatus')->nullable();
            $table->string('Estado_Ruta', 255)->default('Pendiente');
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Usuario_Campo')->references('ID_Usuario')->on('usuarios');
            $table->foreign('ID_Usuario_Asigno')->references('ID_Usuario')->on('usuarios')->nullOnDelete();
            $table->foreign('ID_Estatus')->references('ID_Estatus')->on('catalogo_estatus')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rutas_diarias');
    }
};
