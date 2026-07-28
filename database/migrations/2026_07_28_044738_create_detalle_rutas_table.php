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
        Schema::create('detalle_rutas', function (Blueprint $table) {
            $table->integer('ID_Detalle')->autoIncrement();
            
            // Claves foráneas definidas como INT para coincidir exacto
            $table->integer('ID_Ruta');
            $table->foreign('ID_Ruta')
                  ->references('ID_Ruta')
                  ->on('rutas_diarias')
                  ->onDelete('cascade');

            $table->integer('ID_Cuenta');
            $table->foreign('ID_Cuenta')
                  ->references('ID_Cuenta')
                  ->on('cuentas_deuda')
                  ->onDelete('cascade');
            
            // Campos adicionales de control
            $table->integer('Orden_Visita')->nullable();
            $table->string('Estado_Visita', 30)->default('Pendiente');
            
            $table->timestamps();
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
