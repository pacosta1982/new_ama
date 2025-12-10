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
        Schema::create('scheduled_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulario_id')->constrained('formulario_inscripcion')->cascadeOnDelete();
            $table->foreignId('construction_entity_id')->constrained('construction_entities')->cascadeOnDelete();
            $table->dateTime('scheduled_date');
            $table->string('status')->default('pending'); // pending, completed, cancelled
            $table->text('purpose')->nullable();
            $table->text('notes')->nullable();
            $table->text('completion_notes')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->foreignId('scheduled_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_visits');
    }
};
