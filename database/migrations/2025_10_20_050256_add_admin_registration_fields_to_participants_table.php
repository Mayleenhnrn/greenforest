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
        Schema::table('participants', function (Blueprint $table) {
            $table->boolean('registered_by_admin')->default(false)->after('is_from_roster');
            $table->unsignedBigInteger('registered_by_user_id')->nullable()->after('registered_by_admin');

            $table->foreign('registered_by_user_id')->references('id')->on('users')->onDelete('set null');
            $table->index(['registered_by_admin', 'registered_by_user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('participants', function (Blueprint $table) {
            $table->dropForeign(['registered_by_user_id']);
            $table->dropIndex(['registered_by_admin', 'registered_by_user_id']);
            $table->dropColumn(['registered_by_admin', 'registered_by_user_id']);
        });
    }
};
