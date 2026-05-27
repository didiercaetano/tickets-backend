<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('pers_id')->primary();
            $table->unsignedInteger('fk_sucursal_id');
            /**
             * Columns
             */
            $table->string('usuario', 15)->nullable();
            $table->string('nombre_completo', 150);
            $table->string('correo_electronico', 50)->nullable();
            $table->boolean('activo')->default(true);
            $table->boolean('es_desarrollador')->default(false);
            /**
             * Audits
             */
            $table->timestamp('registrado_el')->defaultnow();
            $table->timestamp('actualizado_el')->nullable();

            $table->unsignedBigInteger('registrado_por')->nullable();
            $table->unsignedBigInteger('actualizado_por')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
