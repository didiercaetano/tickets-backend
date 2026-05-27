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
        Schema::create('bitacoras', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('bitacora_id');
            /**
             * Columns
             */
            $table->ipAddress('ip')->nullable();
            $table->string('user_agent')->nullable();
            $table->tinyText('ruta');
            $table->string('metodo', 10);
            $table->unsignedTinyInteger('estado_http');
            $table->string('evento', 100);
            $table->string('modelo_id')->nullable();
            $table->string('modelo')->nullable();
            $table->json('datos_anteriores')->nullable();
            $table->json('datos_nuevos')->nullable();
            /**
             * Audits
             */
            $table->timestamp('registrado_el');

            $table->unsignedBigInteger('registrado_por');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bitacoras');
    }
};
