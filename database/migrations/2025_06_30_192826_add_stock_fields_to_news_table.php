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
        Schema::table('news', function (Blueprint $table) {
            $table->string('stock_symbol')->nullable()->after('lang')->comment('Mã chứng khoán');
            $table->enum('stock_type', ['vietnam-stocks', 'global-stocks', 'crypto', 'gold'])->nullable()->after('stock_symbol')->comment('Loại mã chứng khoán');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('news', function (Blueprint $table) {
            $table->dropColumn(['stock_symbol', 'stock_type']);
        });
    }
};
