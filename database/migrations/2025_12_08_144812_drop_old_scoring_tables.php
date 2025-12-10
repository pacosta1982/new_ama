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
        // Drop old scoring tables from previous migration
        Schema::dropIfExists('applicant_scores');
        Schema::dropIfExists('scoring_ranges');
        Schema::dropIfExists('scoring_options');
        Schema::dropIfExists('scoring_criteria');
        Schema::dropIfExists('scoring_categories');
        Schema::dropIfExists('scorings');
        Schema::dropIfExists('scoring_configs');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No need to recreate old tables
    }
};
