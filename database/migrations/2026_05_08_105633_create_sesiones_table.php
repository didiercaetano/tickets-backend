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
        Schema::create('sesiones', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('sesion_id');
            $table->foreignId('fk_sucursal_id')->constrained('sucursales', 'sucursal_id');
            /**
             * Audits
             */
            $table->timestamp('abierto_el')->default(now());
            $table->timestamp('cerrado_el')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesiones');
    }
};
