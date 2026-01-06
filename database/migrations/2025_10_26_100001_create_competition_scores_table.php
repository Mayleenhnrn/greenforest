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
        Schema::create('competition_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_id')->constrained()->onDelete('cascade');
            $table->foreignId('participant_id')->nullable()->constrained()->onDelete('cascade'); // For individual competitions
            $table->string('team_group')->nullable(); // For team competitions (stores group name)
            $table->decimal('score', 10, 2)->nullable(); // Numeric score (points, time, etc.)
            $table->integer('rank')->nullable(); // Calculated rank
            $table->text('notes')->nullable(); // Additional notes
            $table->json('metadata')->nullable(); // Additional data (e.g., time breakdown, bonus points)
            $table->timestamps();

            // Indexes
            $table->index(['competition_id', 'participant_id']);
            $table->index(['competition_id', 'team_group']);
            $table->index(['competition_id', 'rank']);
            
            // Ensure either participant_id or team_group is set, but not both
            $table->unique(['competition_id', 'participant_id'], 'unique_competition_participant');
            $table->unique(['competition_id', 'team_group'], 'unique_competition_team');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competition_scores');
    }
};

