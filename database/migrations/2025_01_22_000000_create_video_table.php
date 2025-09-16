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
        Schema::create('video', function (Blueprint $table) {
            $table->id();
            $table->integer('item_id');
            $table->unsignedInteger('group_id');
            $table->text('group_nav');
            $table->text('group_related');
            $table->string('picture'); // thumbnail
            $table->string('video_type', 50)->default('youtube_url');
            $table->string('video_file');
            $table->string('video');
            $table->string('title');
            $table->text('short');
            $table->text('content');
            $table->string('friendly_link');
            $table->string('meta_title');
            $table->text('meta_key');
            $table->text('meta_desc');
            $table->tinyInteger('is_focus')->default(0);
            $table->float('show_order');
            $table->tinyInteger('is_show')->default(1);
            $table->string('lang', 4)->default('vi');
            $table->integer('admin_id');
            $table->string('admin_full_name');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video');
    }
};
