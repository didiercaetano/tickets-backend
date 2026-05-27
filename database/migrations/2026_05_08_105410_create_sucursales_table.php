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
        Schema::create('sucursales', function (Blueprint $table) {
            /**
             * References
             */
            $table->unsignedInteger('sucursal_id')->primary();
            /**
             * Columns
             */
            $table->string('nombre', 100);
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
        Schema::dropIfExists('sucursales');
    }
};
