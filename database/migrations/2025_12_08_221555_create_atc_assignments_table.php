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
        Schema::create('atc_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulario_id')->constrained('formulario_inscripcion')->cascadeOnDelete();
            $table->foreignId('construction_entity_id')->constrained('construction_entities')->cascadeOnDelete();
            $table->text('descripcion')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Ensure one applicant can only have one active assignment
            $table->unique('formulario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atc_assignments');
    }
};
