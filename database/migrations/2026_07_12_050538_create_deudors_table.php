<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deudores', function (Blueprint $table) {
            $table->integer('ID_Deudor')->autoIncrement(); // PK personalizada
            $table->string('Nombre_Completo');
            $table->string('RFC_CURP')->nullable(); // Nullable por si algún registro inicial viene incompleto
            $table->string('Telefono_Principal')->nullable();
            $table->string('Correo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deudores');
    }
};
