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
        Schema::create('correos_electronicos', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('correo_electronico_id');
            $table->foreignId('fk_uni_org_id');
            $table->unsignedBigInteger('pers_id');
            /**
             * Columns
             */
            $table->string('correo_electronico');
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
        Schema::dropIfExists('correos_electronicos');
    }
};
