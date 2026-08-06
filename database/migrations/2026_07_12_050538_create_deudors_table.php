<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // create_deudores_table
        Schema::create('deudores', function (Blueprint $table) {
            $table->increments('ID_Deudor');
            $table->string('Nombre_Completo', 255);
            $table->string('RFC_CURP', 255)->nullable();
            $table->string('Telefono_Principal', 255)->nullable();
            $table->string('Correo', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deudores');
    }
};