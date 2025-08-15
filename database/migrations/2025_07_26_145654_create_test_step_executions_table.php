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
        Schema::create('test_step_executions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('test_execution_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('step_number');
            $table->enum('status', ['passed', 'failed', 'blocked', 'skipped']);
            $table->text('actual_result')->nullable();
            $table->text('notes')->nullable();
            $table->integer('execution_time')->nullable();
            $table->text('issues')->nullable();
            $table->json('attachments')->nullable();
            $table->timestamps();

            // Index pour améliorer les performances
            $table->index(['test_execution_id', 'step_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_step_executions');
    }
};
