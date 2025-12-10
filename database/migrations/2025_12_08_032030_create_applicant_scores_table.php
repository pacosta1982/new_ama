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
        Schema::create('applicant_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulario_id')->constrained('formulario_inscripcion')->cascadeOnDelete();
            $table->decimal('puntaje_total', 8, 2)->default(0);
            $table->json('detalle_puntajes'); // Desglose de puntos por criterio
            $table->timestamp('calculado_at')->nullable();
            $table->timestamps();

            $table->unique('formulario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applicant_scores');
    }
};
