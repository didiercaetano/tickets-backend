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
        Schema::create('adjuntos', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('adjunto_id');

            $table->foreignId('fk_example_id')->nullable()
                ->constrained('examples', 'example_id');

            $table->foreignId('fk_tipo_id')->constrained('dominios', 'dominio_id');
            /**
             * Columns
             */
            $table->mediumText('observacion');
            /**
             * Audits
             */
            $table->timestamp('registrado_el')->default(now());
            $table->timestamp('actualizado_el')->nullable();
            $table->softDeletes('eliminado_el');

            $table->unsignedBigInteger('registrado_por');
            $table->unsignedBigInteger('actualizado_por')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('adjuntos');
    }
};
