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
        Schema::create('requerimientos_nofuncionales', function (Blueprint $table) {
            $table->increments('id_req');
            $table->string('requerimiento', 100);
            $table->string('numero', 150);
            $table->text('descripcion');
            $table->enum('prioridad', ['Alta', 'Media', 'Baja']);
            $table->enum('categoria', ['Usabilidad','Seguridad','Rendimiento','Disponibilidad','Mantenibilidad','Portabilidad']);
            $table->text('valor_objetivo');
            $table->text('valor_aceptable');
            $table->text('justificacion');
            $table->text('riesgos');
            $table->text('notas');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requerimientos_nofuncionales');
    }
};
