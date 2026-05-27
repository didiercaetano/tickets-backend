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
        Schema::create('accesos', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('acceso_id');
            $table->unsignedBigInteger('pers_id');
            /**
             * Columns
             */
            $table->mediumText('mre_jwt_token')->nullable();
            /**
             * Audits
             */
            $table->timestamp('inicio_sesion_el')->nullable();
            $table->timestamp('cerro_sesion_el')->nullable();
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
