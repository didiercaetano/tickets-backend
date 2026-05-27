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
        Schema::create('asignaciones', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('asignacion_id');
            $table->foreignId('fk_ventanilla_id')->constrained('ventanillas', 'ventanilla_id');
            $table->foreignId('fk_usuario_id')->constrained('usuarios', 'pers_id');
            /**
             * Audits
             */
            $table->timestamp('registrado_el')->default(now());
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
        Schema::dropIfExists('asignaciones');
    }
};
