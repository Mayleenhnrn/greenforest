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
        Schema::create('matches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bracket_id')->constrained()->onDelete('cascade');
            $table->integer('round_number');
            $table->integer('match_number');
            $table->integer('position');
            $table->unsignedBigInteger('participant1_id')->nullable();
            $table->enum('participant1_type', ['participant', 'team'])->nullable();
            $table->string('participant1_name')->nullable();
            $table->unsignedBigInteger('participant2_id')->nullable();
            $table->enum('participant2_type', ['participant', 'team'])->nullable();
            $table->string('participant2_name')->nullable();
            $table->unsignedBigInteger('winner_id')->nullable();
            $table->enum('winner_type', ['participant', 'team'])->nullable();
            $table->string('score1', 50)->nullable();
            $table->string('score2', 50)->nullable();
            $table->boolean('is_bye')->default(false);
            $table->foreignId('next_match_id')->nullable()->constrained('matches')->onDelete('set null');
            $table->enum('status', ['pending', 'in_progress', 'completed'])->default('pending');
            $table->timestamp('played_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('bracket_id');
            $table->index('round_number');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matches');
    }
};
