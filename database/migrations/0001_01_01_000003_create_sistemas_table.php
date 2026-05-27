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
        Schema::create('sistemas', function (Blueprint $table) {
            /**
             * Referencia
             */
            $table->increments('sistema_id');
            /**
             * Column
             */
            $table->string('nombre_completo', 100);
            $table->string('api_token', 250)->nullable();
            /**
             * Log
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
        Schema::dropIfExists('users');
    }
};
