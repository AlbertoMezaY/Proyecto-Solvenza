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
        Schema::create('rutas_diarias', function (Blueprint $table) {
    $table->integer('ID_Ruta')->autoIncrement();
    
    $table->integer('ID_Usuario_Campo'); // Gestor asignado a la ruta
    $table->foreign('ID_Usuario_Campo')->references('ID_Usuario')->on('usuarios')->onDelete('restrict');
    
    $table->date('Fecha_Asignacion');
    $table->string('Estado_Ruta')->default('Pendiente'); // Pendiente, En proceso, Finalizada
    $table->timestamps();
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
