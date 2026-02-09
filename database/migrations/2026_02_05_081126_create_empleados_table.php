<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleados', function (Blueprint $table) {
        $table->id();

        $table->foreignId('user_id')->constrained()->cascadeOnDelete();

        $table->string('nombre');
        $table->string('email')->unique();
        $table->string('puesto');

        $table->string('telefono')->nullable();
        $table->string('calle')->nullable();
        $table->string('numero')->nullable();
        $table->string('colonia')->nullable();
        $table->string('codigo_postal')->nullable();
        $table->string('ciudad')->nullable();
        $table->string('estado')->nullable();
        $table->string('pais')->nullable();
        $table->string('departamento')->nullable();
        $table->date('fecha_ingreso')->nullable();

        $table->enum('status', ['activo', 'inactivo'])->default('activo');

        $table->timestamps();
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('empleados');
    }
};
