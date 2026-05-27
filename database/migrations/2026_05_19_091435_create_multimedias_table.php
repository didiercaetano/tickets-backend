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
        Schema::create('multimedias', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('multimedia_id');
            $table->foreignId('fk_sucursal_id')->constrained('sucursales', 'sucursal_id');
            $table->foreignId('fk_dominio_tipo_id')->constrained('dominios', 'dominio_id');
            /**
             * Columns
             */
            $table->string('nombre', 100);
            $table->tinyText('path');
            $table->boolean('activo')->default(true);
            /**
             * Audits
             */
            $table->timestamp('registrado_el')->default(now());
            $table->timestamp('actualizado_el')->nullable();
            $table->softDeletes('eliminado_el');

            $table->unsignedBigInteger('registrado_por')->nullable();
            $table->unsignedBigInteger('actualizado_por')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('multimedias');
    }
};
