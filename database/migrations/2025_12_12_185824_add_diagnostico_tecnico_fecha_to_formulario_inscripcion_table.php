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
        Schema::table('formulario_inscripcion', function (Blueprint $table) {
            $table->timestamp('diagnostico_tecnico_fecha')->nullable()->after('diagnostico_tecnico');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formulario_inscripcion', function (Blueprint $table) {
            $table->dropColumn('diagnostico_tecnico_fecha');
        });
    }
};
