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
        Schema::table('clients', function (Blueprint $table) {
            // Drop indexes first if they exist - wrapped in try-catch won't work in migration
            // Check if index exists before dropping
            if (Schema::hasColumn('clients', 'is_active') && Schema::hasColumn('clients', 'field_template_updated_at')) {
                // Skip dropping index as it may not exist
            }

            // Drop foreign key if it exists
            if (Schema::hasColumn('clients', 'field_template_updated_by')) {
                try {
                    $table->dropForeign(['field_template_updated_by']);
                } catch (\Exception $e) {
                    // Foreign key might not exist, continue
                }
            }

            // Remove field template columns if they exist
            if (Schema::hasColumn('clients', 'registration_field_template')) {
                $table->dropColumn('registration_field_template');
            }
            if (Schema::hasColumn('clients', 'field_template_notes')) {
                $table->dropColumn('field_template_notes');
            }
            if (Schema::hasColumn('clients', 'field_template_updated_at')) {
                $table->dropColumn('field_template_updated_at');
            }
            if (Schema::hasColumn('clients', 'field_template_updated_by')) {
                $table->dropColumn('field_template_updated_by');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clients', function (Blueprint $table) {
            $table->json('registration_field_template')->nullable()->after('is_active');
            $table->text('field_template_notes')->nullable()->after('registration_field_template');
            $table->timestamp('field_template_updated_at')->nullable()->after('field_template_notes');
            $table->unsignedBigInteger('field_template_updated_by')->nullable()->after('field_template_updated_at');

            $table->foreign('field_template_updated_by')->references('id')->on('users')->onDelete('set null');
            $table->index(['is_active', 'field_template_updated_at']);
        });
    }
};
