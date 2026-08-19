<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('req_criterios_aceptacion', function (Blueprint $table) {
            $table->increments('id');

            $table->unsignedInteger('id_req');
            $table->unsignedInteger('id_criterio');

            $table->foreign('id_req')
                  ->references('id_req')
                  ->on('requerimientos_funcionales');

            $table->foreign('id_criterio')
                  ->references('id_criterio')
                  ->on('criterios_aceptacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('req_criterios_aceptacion');
    }
};
