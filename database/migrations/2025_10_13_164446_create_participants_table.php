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
        Schema::create('participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('registration_data'); // Dynamic data based on event fields
            $table->json('roster_data')->nullable(); // Original data from client roster
            $table->enum('status', ['pending', 'matched_activated', 'duplicate', 'rejected'])->default('pending');
            $table->string('ticket_token')->nullable()->unique(); // For magic link
            $table->string('qr_code_path')->nullable(); // Path to QR code image
            $table->datetime('ticket_sent_at')->nullable();
            $table->datetime('registered_at')->nullable();
            $table->float('match_score')->nullable(); // Matching algorithm score
            $table->text('match_notes')->nullable(); // Notes from matching process
            $table->boolean('is_from_roster')->default(false); // True if uploaded by client
            $table->timestamps();

            // Indexes for better performance
            $table->index(['event_id', 'email']);
            $table->index(['event_id', 'status']);
            $table->index('ticket_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('participants');
    }
};
