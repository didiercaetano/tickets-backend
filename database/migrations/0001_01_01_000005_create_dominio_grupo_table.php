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
        Schema::create('dominio_grupo', function (Blueprint $table) {
            /**
             * References
             */
            $table->increments('dominio_grupo_id');
            /**
             * Columns
             */
            $table->string('nombre', 30);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dominio_grupo');
    }
};
