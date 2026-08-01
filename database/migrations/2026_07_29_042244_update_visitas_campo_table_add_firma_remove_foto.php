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
        Schema::table('visitas_campo', function (Blueprint $table) {
            // 1. Eliminar la columna vieja si existe
            if (Schema::hasColumn('visitas_campo', 'URL_Foto_Evidencia')) {
                $table->dropColumn('URL_Foto_Evidencia');
            }

            // 2. Agregar la nueva columna para la Firma Digital
            if (!Schema::hasColumn('visitas_campo', 'URL_Firma_Digital')) {
                $table->string('URL_Firma_Digital')->nullable()->after('Resultado');
            }

            // 3. Agregar Observaciones por si aún no estaba en la tabla
            if (!Schema::hasColumn('visitas_campo', 'Observaciones')) {
                $table->text('Observaciones')->nullable()->after('URL_Firma_Digital');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visitas_campo', function (Blueprint $table) {
            // Revertir los cambios en caso de un rollback futuro
            if (Schema::hasColumn('visitas_campo', 'URL_Firma_Digital')) {
                $table->dropColumn('URL_Firma_Digital');
            }

            if (Schema::hasColumn('visitas_campo', 'Observaciones')) {
                $table->dropColumn('Observaciones');
            }

            if (!Schema::hasColumn('visitas_campo', 'URL_Foto_Evidencia')) {
                $table->string('URL_Foto_Evidencia')->nullable()->after('Resultado');
            }
        });
    }
};