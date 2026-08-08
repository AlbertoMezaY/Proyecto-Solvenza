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
        // 14. create_detalle_rutas_table
        Schema::create('detalle_rutas', function (Blueprint $table) {
            $table->increments('ID_Detalle');
            $table->unsignedInteger('ID_Ruta');
            $table->unsignedInteger('ID_Cuenta');
            $table->unsignedInteger('ID_Usuario_Asigno')->nullable();
            $table->integer('Orden_Visita')->nullable();
            $table->unsignedInteger('ID_Quita')->nullable();
            $table->text('Comentarios')->nullable();
            $table->string('Estado_Visita', 30)->default('Pendiente');
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Ruta')->references('ID_Ruta')->on('rutas_diarias')->cascadeOnDelete();
            $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda');
            $table->foreign('ID_Usuario_Asigno')->references('ID_Usuario')->on('usuarios')->nullOnDelete();
            $table->foreign('ID_Quita')->references('ID_Quita')->on('acuerdos_quita')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detalle_rutas');
    }
};
