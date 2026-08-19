<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requerimientos_funcionales', function (Blueprint $table) {
            $table->increments('id_req');
            $table->string('id_requerimiento', 10);
            $table->string('nombre', 150);
            $table->text('descripcion');

            $table->enum('prioridad', [
                'Alta',
                'Media',
                'Baja'
            ]);

            $table->text('precondiciones');
            $table->text('reglas_negocio');
            $table->text('notas');
            $table->timestamp('fecha_creacion');
            $table->timestamp('fecha_modificacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requerimientos_funcionales');
    }
};