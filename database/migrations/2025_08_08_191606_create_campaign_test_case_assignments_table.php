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
            $table->foreignId('test_case_id')->constrained('test_cases')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamp('assigned_at')->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
            $table->timestamps();

            // Index composé pour éviter les doublons et améliorer les performances
            $table->unique(['campaign_id', 'test_case_id', 'user_id'], 'campaign_testcase_user_unique');
            
            // Index pour les requêtes fréquentes
            $table->index(['campaign_id', 'user_id'], 'campaign_user_idx');
            $table->index(['test_case_id', 'user_id'], 'testcase_user_idx');
            $table->index(['assigned_at'], 'assigned_at_idx');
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
