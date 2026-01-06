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
        Schema::create('competitions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g., "Quiz Competition", "Sports Competition"
            $table->text('description')->nullable();
            $table->enum('scoring_type', ['points', 'ranking', 'time', 'custom'])->default('points');
            $table->enum('competition_level', ['individual', 'team'])->default('individual');
            $table->integer('max_score')->nullable(); // For points-based competitions
            $table->string('time_unit')->nullable(); // For time-based: 'seconds', 'minutes', 'hours'
            $table->boolean('lower_is_better')->default(false); // For time-based competitions
            $table->integer('display_order')->default(0); // Order in which competitions are displayed
            $table->boolean('is_published')->default(false); // Draft vs Published
            $table->boolean('is_public')->default(false); // Public access
            $table->json('settings')->nullable(); // Additional settings
            $table->timestamps();

            // Indexes
            $table->index(['event_id', 'display_order']);
            $table->index(['event_id', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('competitions');
    }
};

