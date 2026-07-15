<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('ID_Usuario')->autoIncrement(); // PK personalizada
            $table->string('Nombre');
            $table->string('Correo')->unique();
            $table->string('Password');
            
            // Llave Foránea hacia Roles
            $table->integer('ID_Rol');
            $table->foreign('ID_Rol')
                  ->references('ID_Rol')
                  ->on('roles')
                  ->onDelete('restrict');
            
            $table->boolean('Activo')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
