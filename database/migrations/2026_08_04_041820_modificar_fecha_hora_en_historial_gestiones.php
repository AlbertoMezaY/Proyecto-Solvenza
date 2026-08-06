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
        Schema::table('historial_gestiones', function (Blueprint $table) {
            // Utilizamos useCurrent() para que MySQL ponga la fecha y hora actual automáticamente
            // El método change() le dice a Laravel que estamos modificando una columna que ya existe
            $table->dateTime('Fecha_Hora')->useCurrent()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('historial_gestiones', function (Blueprint $table) {
            // Si hacemos un rollback, le quitamos el valor por defecto
            // (Reemplaza 'dateTime' por 'timestamp' si tu columna original es de ese tipo)
            $table->dateTime('Fecha_Hora')->nullable(false)->change();
        });
    }
};
