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
        Schema::table('events', function (Blueprint $table) {
            $table->boolean('registration_manually_closed')->default(false)->after('allow_registration');
            $table->boolean('registration_manually_opened')->default(false)->after('registration_manually_closed');
            $table->timestamp('manual_control_updated_at')->nullable()->after('registration_manually_opened');
            $table->unsignedBigInteger('manual_control_updated_by')->nullable()->after('manual_control_updated_at');

            $table->foreign('manual_control_updated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropForeign(['manual_control_updated_by']);
            $table->dropColumn([
                'registration_manually_closed',
                'registration_manually_opened',
                'manual_control_updated_at',
                'manual_control_updated_by'
            ]);
        });
    }
};
