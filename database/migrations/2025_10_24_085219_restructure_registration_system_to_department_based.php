<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * This migration restructures the registration system to:
     * 1. Rename 'division' to 'department' in participants table
     * 2. Add new required fields: description, gender, group
     * 3. Update participant status enum to include 'present' for attendance
     */
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            // Rename division to department
            $table->renameColumn('division', 'department');

            // Add new required fields
            $table->string('description')->nullable()->after('department');
            $table->enum('gender', ['Male', 'Female'])->nullable()->after('description');
            $table->string('group')->nullable()->after('gender');
        });

        // Update status enum to include 'present' for attendance tracking
        // First, drop the existing status column index if it exists
        try {
            DB::statement('DROP INDEX IF EXISTS participants_event_id_status_index');
        } catch (\Exception $e) {
            // Index might not exist, continue
        }

        // Drop and recreate status column with new enum values
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->enum('status', ['pending', 'registered', 'matched_activated', 'duplicate', 'rejected', 'present'])
                  ->default('pending')
                  ->after('roster_data');
        });

        // Recreate the index
        Schema::table('participants', function (Blueprint $table) {
            $table->index(['event_id', 'status']);
            $table->index(['event_id', 'department']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes
        Schema::table('participants', function (Blueprint $table) {
            $table->dropIndex(['event_id', 'status']);
            $table->dropIndex(['event_id', 'department']);
        });

        // Restore original status enum
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('participants', function (Blueprint $table) {
            $table->enum('status', ['pending', 'registered', 'matched_activated', 'duplicate', 'rejected'])
                  ->default('pending')
                  ->after('roster_data');
        });

        // Remove new fields and rename department back to division
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['description', 'gender', 'group']);
            $table->renameColumn('department', 'division');
        });

        // Recreate original index
        Schema::table('participants', function (Blueprint $table) {
            $table->index(['event_id', 'status']);
        });
    }
};
