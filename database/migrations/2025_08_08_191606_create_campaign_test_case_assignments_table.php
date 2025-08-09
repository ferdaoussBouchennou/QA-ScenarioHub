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
        Schema::create('campaign_test_case_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained('test_campaigns')->onDelete('cascade');
            $table->foreignId('test_case_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamp('assigned_at')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();

            // Index pour les performances
            $table->index(['campaign_id', 'user_id'], 'campaign_user_assignments_idx');
            $table->index(['test_case_id', 'user_id'], 'test_case_user_assignments_idx');
            
            // Éviter les doublons
            $table->unique(['campaign_id', 'test_case_id', 'user_id'], 'unique_campaign_test_case_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_test_case_assignments');
    }
};
