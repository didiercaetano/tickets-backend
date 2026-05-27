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
        Schema::create('archivos', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('archivo_id');

            $table->foreignId('fk_adjunto_id')->constrained('adjuntos', 'adjunto_id');
            /**
             * Columns
             */
            $table->tinyInteger('gestion');
            $table->string('mes', 10);
            $table->string('nombre_hash', 250);
            $table->string('nombre_original', 250);
            $table->tinyText('ubicacion');
            $table->string('extension', 10);
            $table->string('mime_type', 30);
            $table->tinyInteger('tamano')->unsigned();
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
        Schema::dropIfExists('adjunto_archivo');
    }
};
