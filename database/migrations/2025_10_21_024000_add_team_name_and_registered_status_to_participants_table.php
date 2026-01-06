<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add team_name column if it doesn't exist
        if (!Schema::hasColumn('participants', 'team_name')) {
            Schema::table('participants', function (Blueprint $table) {
                $table->string('team_name')->nullable()->after('phone');
            });
        }

        // Update the status enum to include 'registered' if not already updated
        // Check database driver to use appropriate query
        $driver = DB::getDriverName();
        
        if ($driver === 'sqlite') {
            $statusColumn = DB::select("PRAGMA table_info(participants)");
            $statusInfo = collect($statusColumn)->firstWhere('name', 'status');
            $needsUpdate = $statusInfo && !str_contains($statusInfo->type, 'registered');
        } else {
            // For MySQL, check column type
            $statusColumn = DB::select("SHOW COLUMNS FROM participants WHERE Field = 'status'");
            $needsUpdate = !empty($statusColumn) && !str_contains($statusColumn[0]->Type, 'registered');
        }

        if ($needsUpdate) {
            // Drop any indexes that reference the status column
            try {
                if ($driver === 'sqlite') {
                    DB::statement('DROP INDEX IF EXISTS participants_event_id_status_index');
                } else {
                    DB::statement('DROP INDEX participants_event_id_status_index ON participants');
                }
            } catch (\Exception $e) {
                // Index might not exist, continue
            }

            Schema::table('participants', function (Blueprint $table) {
                $table->dropColumn('status');
            });

            Schema::table('participants', function (Blueprint $table) {
                $table->enum('status', ['pending', 'registered', 'matched_activated', 'duplicate', 'rejected'])
                      ->default('pending')
                      ->after('roster_data');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn(['team_name', 'status']);
        });

        // Restore original status enum
        Schema::table('participants', function (Blueprint $table) {
            $table->enum('status', ['pending', 'matched_activated', 'duplicate', 'rejected'])
                  ->default('pending')
                  ->after('roster_data');
        });
    }
};
