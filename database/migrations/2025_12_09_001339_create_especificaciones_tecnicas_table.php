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
        Schema::create('especificaciones_tecnicas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('formulario_id')->constrained('formulario_inscripcion')->cascadeOnDelete();
            $table->foreignId('rubro_id')->constrained('rubros')->cascadeOnDelete();
            $table->decimal('cantidad', 10, 2); // cantidad del rubro a utilizar
            $table->decimal('precio_actual', 10, 2); // precio actual en el mercado
            $table->text('observaciones')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Evitar duplicados del mismo rubro para el mismo applicant
            $table->unique(['formulario_id', 'rubro_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('especificaciones_tecnicas');
    }
};
