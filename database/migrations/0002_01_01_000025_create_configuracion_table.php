<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('configuracion', function (Blueprint $table) {
            $table->string('institucion',191)->nullable();
            $table->text('descripcion')->nullable();
            $table->text('objetivos')->nullable();
            $table->string('color_1',191)->nullable();
            $table->string('color_2',191)->nullable();
            $table->string('color_3',191)->nullable();
            $table->string('color_4',191)->nullable();
            $table->string('color_5',191)->nullable();
            $table->string('color_6',191)->nullable();
            $table->string('color_7',191)->nullable();
            $table->string('color_8',191)->nullable();
            $table->string('color_9',191)->nullable();
            $table->string('color_10',191)->nullable();
            $table->string('icono')->nullable();
            $table->string('logo_principal')->nullable();
            $table->string('logo_secundario')->nullable();
            $table->string('logo_terciario')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('configuracion');
    }
};
