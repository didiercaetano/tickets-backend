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
        Schema::create('dominios', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('dominio_id');
            $table->foreignId('fk_dominio_grupo_id')->constrained('dominio_grupo', 'dominio_grupo_id');
            $table->foreignId('fk_dominio_id')->nullable()->constrained('dominios', 'dominio_id');
            /**
             * Columnas
             */
            $table->string('nombre', 250);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dominios');
    }
};
