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
        // create_catalogo_buckets_table
        Schema::create('catalogo_buckets', function (Blueprint $table) {
            $table->increments('ID_Bucket');
            $table->string('Nombre_Bucket', 255);
            $table->integer('Rango_Dias_Min')->nullable();
            $table->integer('Rango_Dias_Max')->nullable();
            $table->decimal('Condonacion_Intereses_Min', 5, 2)->default(0.00)->nullable();
            $table->decimal('Condonacion_Intereses_Max', 5, 2)->default(0.00)->nullable();
            $table->decimal('Descuento_Capital_Min', 5, 2)->default(0.00)->nullable();
            $table->decimal('Descuento_Capital_Max', 5, 2)->default(0.00)->nullable();
            $table->text('Estrategia_Despacho')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('catalogo_buckets');
    }
};
