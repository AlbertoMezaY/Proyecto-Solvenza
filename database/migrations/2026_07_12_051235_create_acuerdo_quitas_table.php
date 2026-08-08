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
        // 9. create_acuerdos_quita_table
        Schema::create('acuerdos_quita', function (Blueprint $table) {
            $table->increments('ID_Quita');
            $table->unsignedInteger('ID_Cuenta');
            $table->decimal('Monto_Descuento', 15, 2);
            $table->decimal('Porcentaje', 5, 2);
            $table->string('Archivo_Carta_Convenio', 255)->nullable();
            $table->timestamps();

            // Relación
            $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acuerdos_quita');
    }
};
