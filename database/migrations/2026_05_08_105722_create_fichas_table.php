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
        Schema::create('fichas', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('ficha_id');
            $table->foreignId('fk_sesion_id')->constrained('sesiones', 'sesion_id');
            $table->foreignId('fk_servicio_id')->constrained('servicios', 'servicio_id');
            $table->foreignId('fk_dominio_estado_id')->constrained('dominios', 'dominio_id');
            $table->foreignId('fk_asignacion_id')->nullable()->constrained('asignaciones', 'asignacion_id');
            /**
             * Columns
             */
            $table->integer('numero')->unsigned();
            $table->boolean('prioritario')->default(false);
            /**
             * Audits
             */
            $table->timestamp('registrado_el')->default(now());
            $table->timestamp('atendido_el')->nullable();
            $table->timestamp('finalizado_el')->nullable();
            $table->timestamp('actualizado_el')->nullable();

            $table->unsignedBigInteger('registrado_por')->nullable();
            $table->unsignedBigInteger('actualizado_por')->nullable();
            /**
             * Indices
             */
            $table->unique([
                'fk_sesion_id',
                'fk_servicio_id',
                'numero',
                'prioritario',
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fichas');
    }
};
