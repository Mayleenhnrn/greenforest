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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('slug')->unique();
            $table->datetime('event_date');
            $table->string('venue');
            $table->text('venue_address')->nullable();
            $table->json('registration_fields'); // Dynamic fields for registration
            $table->string('csv_template_path')->nullable(); // Path to CSV template
            $table->datetime('registration_start')->nullable();
            $table->datetime('registration_end')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('allow_registration')->default(false);
            $table->integer('max_participants')->nullable();
            $table->text('instructions')->nullable(); // Instructions for participants
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
