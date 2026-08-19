<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('flujos_principales', function (Blueprint $table) {
            $table->increments('id_flujo');
            $table->text('flujo_principal');
            $table->timestamp('fecha_creacion');
            $table->timestamp('fecha_modificacion');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flujos_principales');
    }
};