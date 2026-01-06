<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add sport_category field to participants table for sport selection during registration.
     */
    public function up(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->string('sport_category')->nullable()->after('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropColumn('sport_category');
        });
    }
};

