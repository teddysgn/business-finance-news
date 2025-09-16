<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\News\Models\News;
use Carbon\Carbon;

class PublishScheduledNews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:publish-scheduled';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Đăng các bài viết đã đến thời gian hẹn giờ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Bắt đầu quét bài viết hẹn giờ...');

        $now = Carbon::now();

        // Lấy các bài viết chưa đăng (is_show = 0) và đã đến thời gian hẹn giờ
        $scheduledNews = News::where('is_show', 0)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', $now)
            ->orderBy('published_at', 'asc')
            ->get();

        $this->info("Tìm thấy {$scheduledNews->count()} bài viết cần đăng...");

        if ($scheduledNews->isEmpty()) {
            $this->info('Không có bài viết nào cần đăng lúc này.');
            return 0;
        }

        $count = 0;
        $publishedTitles = [];
        $errors = [];

        foreach ($scheduledNews as $news) {
            try {
                $this->line("Đang xử lý: {$news->title} (ID: {$news->id})");
                $this->line("  - Thời gian hẹn giờ: " . $news->published_at->format('Y-m-d H:i:s'));
                $this->line("  - Thời gian hiện tại: " . $now->format('Y-m-d H:i:s'));

                // Cập nhật trạng thái đăng bài
                $news->is_show = 1;
                $news->save();

                $count++;
                $publishedTitles[] = $news->title;

                $this->info("✓ Đã đăng thành công: {$news->title}");

                Log::info('Bài viết hẹn giờ đã được đăng tự động', [
                    'news_id' => $news->id,
                    'title' => $news->title,
                    'scheduled_time' => $news->published_at->toDateTimeString(),
                    'published_time' => $now->toDateTimeString(),
                    'delay_minutes' => $now->diffInMinutes($news->published_at)
                ]);
            } catch (\Exception $e) {
                $errorMsg = "Lỗi khi đăng bài viết '{$news->title}': " . $e->getMessage();
                $this->error("✗ {$errorMsg}");
                $errors[] = $errorMsg;

                Log::error('Lỗi khi đăng bài viết hẹn giờ', [
                    'news_id' => $news->id,
                    'title' => $news->title,
                    'scheduled_time' => $news->published_at ? $news->published_at->toDateTimeString() : 'null',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }

        // Tóm tắt kết quả
        $this->newLine();
        $this->info("=== TÓM TẮT KẾT QUẢ ===");
        $this->info("Tổng số bài viết cần đăng: {$scheduledNews->count()}");
        $this->info("Đăng thành công: {$count}");
        $this->info("Lỗi: " . count($errors));

        if ($count > 0) {
            $this->info("Danh sách bài viết đã đăng:");
            foreach ($publishedTitles as $title) {
                $this->line("  ✓ {$title}");
            }
        }

        if (!empty($errors)) {
            $this->error("Danh sách lỗi:");
            foreach ($errors as $error) {
                $this->line("  ✗ {$error}");
            }
        }

        Log::info('Command publish scheduled news completed', [
            'total_scheduled' => $scheduledNews->count(),
            'published_count' => $count,
            'error_count' => count($errors),
            'published_titles' => $publishedTitles,
            'errors' => $errors,
            'executed_at' => $now->toDateTimeString()
        ]);

        return 0;
    }
}
