<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Esta función crea la tabla 'productos' con los campos requeridos.
     */
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();  // Campo id autoincremental (primary key)
            $table->string('nombre');  // Campo nombre (string)
            $table->text('descripcion');  // Campo descripcion (text para textos largos)
            $table->decimal('precio', 8, 2);  // Campo precio (decimal con 8 dígitos totales, 2 decimales)
            $table->integer('stock');  // Campo stock (integer)
            $table->timestamps();  // Campos created_at y updated_at automáticos
        });
    }

    /**
     * Reverse the migrations.
     * Esta función elimina la tabla 'productos' si se revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
