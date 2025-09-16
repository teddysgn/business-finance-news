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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('post_id')->nullable(); // Liên kết với bài viết
            $table->unsignedBigInteger('news_id')->nullable(); // Liên kết với tin tức
            $table->unsignedBigInteger('user_id')->nullable(); // Liên kết với user
            $table->string('user_name', 255); // Tên người bình luận (cho guest)
            $table->string('user_email', 255); // Email người bình luận
            $table->string('user_avatar', 255)->nullable(); // Avatar người bình luận
            $table->text('content'); // Nội dung bình luận
            $table->string('status', 20)->default('pending'); // approved, pending, rejected, spam
            $table->string('priority', 20)->default('low'); // high, medium, low
            $table->json('sensitive_words')->nullable(); // Từ ngữ nhạy cảm được detect
            $table->unsignedInteger('likes')->default(0); // Số lượt thích
            $table->unsignedInteger('replies')->default(0); // Số lượt phản hồi
            $table->string('ip_address', 45)->nullable(); // IP address
            $table->string('user_agent', 500)->nullable(); // User agent
            $table->unsignedBigInteger('parent_id')->nullable(); // Parent comment cho reply
            $table->timestamps();

            // Indexes
            $table->index(['post_id', 'status']);
            $table->index(['news_id', 'status']);
            $table->index(['user_id']);
            $table->index(['status']);
            $table->index(['created_at']);
            $table->index(['parent_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
