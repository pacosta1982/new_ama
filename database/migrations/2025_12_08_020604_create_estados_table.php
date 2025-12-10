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
        Schema::create('estados', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('color')->default('#6B7280'); // Color for UI display
            $table->text('descripcion')->nullable();
            $table->integer('orden')->default(0); // Order for workflow
            $table->boolean('es_inicial')->default(false); // Is initial state
            $table->boolean('es_final')->default(false); // Is final state
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });

        // Create pivot table for estado transitions (workflow)
        Schema::create('estado_transiciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('estado_origen_id')->constrained('estados')->cascadeOnDelete();
            $table->foreignId('estado_destino_id')->constrained('estados')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estado_transiciones');
        Schema::dropIfExists('estados');
    }
};
