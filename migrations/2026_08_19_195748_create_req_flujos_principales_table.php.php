<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('req_flujos_principales', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('id_req');
            $table->unsignedInteger('id_flujo');

            $table->foreign('id_req')
                  ->references('id_req')
                  ->on('requerimientos_funcionales');

            $table->foreign('id_flujo')
                  ->references('id_flujo')
                  ->on('flujos_principales');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('req_flujos_principales');
    }
};