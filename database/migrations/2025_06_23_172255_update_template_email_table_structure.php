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
        Schema::table('template_email', function (Blueprint $table) {
            // Add missing columns that our model expects
            if (!Schema::hasColumn('template_email', 'slug')) {
                $table->string('slug')->nullable()->after('title');
            }

            if (!Schema::hasColumn('template_email', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('content');
            }

            if (!Schema::hasColumn('template_email', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('is_active');
            }

            if (!Schema::hasColumn('template_email', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }

            // Ensure created_at and updated_at are proper timestamps
            if (!Schema::hasColumn('template_email', 'created_at')) {
                $table->timestamps();
            } else {
                // Modify existing columns to be proper timestamps
                $table->timestamp('created_at')->nullable()->change();
                $table->timestamp('updated_at')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('template_email', function (Blueprint $table) {
            // Remove added columns
            if (Schema::hasColumn('template_email', 'slug')) {
                $table->dropColumn('slug');
            }

            if (Schema::hasColumn('template_email', 'is_active')) {
                $table->dropColumn('is_active');
            }

            if (Schema::hasColumn('template_email', 'created_by')) {
                $table->dropColumn('created_by');
            }

            if (Schema::hasColumn('template_email', 'updated_by')) {
                $table->dropColumn('updated_by');
            }
        });
    }
};
