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
        // 12. create_historial_gestiones_table
        Schema::create('historial_gestiones', function (Blueprint $table) {
            $table->increments('ID_Gestion');
            $table->unsignedInteger('ID_Cuenta');
            $table->unsignedInteger('ID_Usuario');
            $table->timestamp('Fecha_Hora')->useCurrent();
            $table->string('Tipo_Contacto', 255);
            $table->string('comentarios', 1000);
            $table->unsignedInteger('id_estatus_inicial')->nullable();
            $table->unsignedInteger('id_estatus_final');
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->cascadeOnDelete();
            $table->foreign('ID_Usuario')->references('ID_Usuario')->on('usuarios');
            $table->foreign('id_estatus_inicial')->references('ID_Estatus')->on('catalogo_estatus')->nullOnDelete();
            $table->foreign('id_estatus_final')->references('ID_Estatus')->on('catalogo_estatus');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('historial_gestiones');
    }
};
