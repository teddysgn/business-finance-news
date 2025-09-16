<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('news_group', function (Blueprint $table) {
            $table->id();
            $table->integer('group_id')->unique();
            $table->string('group_nav');
            $table->tinyInteger('group_level')->default(1);
            $table->integer('parent_id')->default(0);
            $table->text('group_related')->nullable();
            $table->string('picture')->nullable();
            $table->string('title');
            $table->text('short')->nullable();
            $table->text('content')->nullable();
            $table->string('friendly_link')->unique();
            $table->string('meta_title')->nullable();
            $table->string('meta_key')->nullable();
            $table->text('meta_desc')->nullable();
            $table->string('pic_show')->default('grid');
            $table->string('type_show')->default('list_item');
            $table->boolean('home_show')->default(false);
            $table->string('home_color')->default('#000000');
            $table->integer('num_show')->default(10);
            $table->boolean('is_focus')->default(false);
            $table->boolean('is_show_menu')->default(true);
            $table->float('show_order')->default(0);
            $table->boolean('is_show')->default(true);
            $table->string('lang', 2)->default('vi');
            $table->integer('admin_id')->nullable();
            $table->string('admin_full_name')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('news_group');
    }
};
