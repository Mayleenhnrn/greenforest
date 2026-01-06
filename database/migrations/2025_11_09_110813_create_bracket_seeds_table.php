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
        Schema::create('bracket_seeds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bracket_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('participant_id')->nullable();
            $table->enum('participant_type', ['participant', 'team']);
            $table->string('participant_name');
            $table->integer('seed_position');
            $table->timestamps();

            // Unique constraint
            $table->unique(['bracket_id', 'seed_position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bracket_seeds');
    }
};
