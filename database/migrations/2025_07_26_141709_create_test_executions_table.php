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
        Schema::create('test_executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_case_id')->constrained()->onDelete('cascade');
            $table->foreignId('campaign_id')->nullable()->constrained('test_campaigns')->onDelete('cascade');
            $table->foreignId('executed_by')->constrained('users')->onDelete('cascade');
            $table->timestamp('executed_at');
            $table->enum('status', ['passed', 'failed', 'blocked', 'skipped']);
            $table->text('notes')->nullable();
            $table->integer('execution_time')->nullable(); // en secondes
            $table->text('environment_info')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['test_case_id', 'executed_at']);
            $table->index(['campaign_id', 'status']);
            $table->index(['executed_by', 'executed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_executions');
    }
};
