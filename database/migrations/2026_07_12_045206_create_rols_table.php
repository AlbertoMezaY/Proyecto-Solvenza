<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
        // Se cambia a increments() para que sea UNSIGNED INT
        $table->increments('ID_Rol'); 
        $table->string('Nombre_Rol');
        $table->text('Permisos')->nullable(); 
        $table->timestamps();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
