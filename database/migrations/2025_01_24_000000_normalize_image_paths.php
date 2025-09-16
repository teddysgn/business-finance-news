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
        // Normalize news image paths only
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'picture')) {
            DB::table('news')
                ->whereNotNull('picture')
                ->where('picture', '!=', '')
                ->update([
                    'picture' => DB::raw("
                        CASE
                            WHEN picture LIKE '/uploads/%' THEN SUBSTRING(picture, 10)
                            WHEN picture LIKE 'uploads/%' THEN SUBSTRING(picture, 9)
                            ELSE picture
                        END
                    ")
                ]);
        }

        // You can manually update other tables if needed
        // Just uncomment and modify as needed:

        /*
        if (Schema::hasTable('sys_options') && Schema::hasColumn('sys_options', 'value')) {
            DB::table('sys_options')
                ->where('option_name', 'company_logo')
                ->where(function ($query) {
                    $query->where('value', 'LIKE', '/uploads/%')
                        ->orWhere('value', 'LIKE', 'uploads/%');
                })
                ->update([
                    'value' => DB::raw("
                        CASE
                            WHEN value LIKE '/uploads/%' THEN SUBSTRING(value, 10)
                            WHEN value LIKE 'uploads/%' THEN SUBSTRING(value, 9)
                            ELSE value
                        END
                    ")
                ]);
        }
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverse normalization by adding back uploads/ prefix
        if (Schema::hasTable('news') && Schema::hasColumn('news', 'picture')) {
            DB::table('news')
                ->whereNotNull('picture')
                ->where('picture', '!=', '')
                ->where('picture', 'NOT LIKE', 'uploads/%')
                ->where('picture', 'NOT LIKE', '/uploads/%')
                ->update([
                    'picture' => DB::raw("CONCAT('uploads/', picture)")
                ]);
        }
    }
};
