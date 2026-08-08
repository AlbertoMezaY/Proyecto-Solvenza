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
        // 10. create_promesas_pago_table
        Schema::create('promesas_pago', function (Blueprint $table) {
            $table->increments('ID_Promesa');
            $table->unsignedInteger('ID_Cuenta');
            $table->unsignedInteger('ID_Quita')->nullable();
            $table->decimal('Monto_Acordado', 15, 2);
            $table->date('Fecha_Limite');
            $table->boolean('Cumplida')->default(false);
            $table->timestamps();

            // Relaciones
            $table->foreign('ID_Cuenta')->references('ID_Cuenta')->on('cuentas_deuda')->cascadeOnDelete();
            $table->foreign('ID_Quita')->references('ID_Quita')->on('acuerdos_quita')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promesas_pago');
    }
};
