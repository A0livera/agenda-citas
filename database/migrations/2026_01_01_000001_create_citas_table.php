<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->uuid('codigo')->unique();
            $table->foreignId('servicio_id')->constrained('servicios')->restrictOnDelete();
            $table->string('nombre');
            $table->string('correo');
            $table->string('telefono', 20);
            $table->dateTime('inicio');
            $table->dateTime('fin');
            $table->string('estado', 20);
            $table->timestamps();

            $table->index(['inicio', 'fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
