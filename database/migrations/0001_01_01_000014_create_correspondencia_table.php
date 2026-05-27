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
        Schema::create('correspondencias', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('correspondencia_id');
            $table->unsignedBigInteger('id_correspondencia');
            $table->foreignId('fk_adjunto_id')->constrained('adjuntos', 'adjunto_id');
            /**
             * Columns
             */
            $table->timestamp('fecha');
            $table->string('cite', 100);
            $table->string('hoja_ruta', 10);
            $table->mediumText('referencia');
            /**
             * Audits
             */
            $table->timestamp('eliminado_el')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjunto_correspondencia');
    }
};
