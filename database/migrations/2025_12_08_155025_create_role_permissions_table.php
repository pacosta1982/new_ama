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
        Schema::create('role_permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->string('page_route')->nullable(); // Ruta de la página permitida
            $table->json('allowed_estados')->nullable(); // IDs de estados que puede ver
            $table->boolean('can_view_all_estados')->default(false); // Si puede ver todos los estados
            $table->timestamps();

            $table->unique(['role_id', 'page_route']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
