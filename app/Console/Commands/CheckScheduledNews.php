<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\News\Models\News;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CheckScheduledNews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:check-scheduled {--upcoming : Chỉ hiển thị bài viết sắp đăng}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kiểm tra trạng thái các bài viết đã lên lịch';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== KIỂM TRA BÀI VIẾT ĐÃ LÊN LỊCH ===');

        $now = Carbon::now();
        $this->line("Thời gian hiện tại: " . $now->format('Y-m-d H:i:s'));
        $this->newLine();

        // Lấy tất cả bài viết đã lên lịch
        $query = News::whereNotNull('published_at')
            ->orderBy('published_at', 'asc');

        if ($this->option('upcoming')) {
            $query->where('published_at', '>', $now);
        }

        $scheduledNews = $query->get();

        if ($scheduledNews->isEmpty()) {
            $this->info('Không có bài viết nào đã lên lịch.');
            return 0;
        }

        $this->info("Tìm thấy {$scheduledNews->count()} bài viết đã lên lịch:");
        $this->newLine();

        $headers = ['ID', 'Tiêu đề', 'Trạng thái', 'Thời gian hẹn giờ', 'Thời gian còn lại'];
        $rows = [];

        foreach ($scheduledNews as $news) {
            $status = $news->is_show ? 'Đã đăng' : 'Chưa đăng';

            $scheduledTime = $news->published_at->format('Y-m-d H:i:s');

            if ($news->published_at > $now) {
                $timeRemaining = $news->published_at->diffForHumans();
            } else {
                $timeRemaining = 'Đã quá hạn ' . $now->diffForHumans($news->published_at, ['parts' => 2]);
            }

            $rows[] = [
                $news->id,
                Str::limit($news->title, 40),
                $status,
                $scheduledTime,
                $timeRemaining
            ];
        }

        $this->table($headers, $rows);

        // Thống kê
        $this->newLine();
        $this->info("=== THỐNG KÊ ===");

        $total = $scheduledNews->count();
        $published = $scheduledNews->where('is_show', 1)->count();
        $pending = $scheduledNews->where('is_show', 0)->count();
        $overdue = $scheduledNews->where('is_show', 0)->where('published_at', '<', $now)->count();
        $upcoming = $scheduledNews->where('is_show', 0)->where('published_at', '>', $now)->count();

        $this->line("Tổng số bài viết đã lên lịch: {$total}");
        $this->line("Đã đăng: {$published}");
        $this->line("Chưa đăng: {$pending}");
        $this->line("Quá hạn: {$overdue}");
        $this->line("Sắp đăng: {$upcoming}");

        if ($overdue > 0) {
            $this->newLine();
            $this->warn("⚠️  Có {$overdue} bài viết đã quá hạn đăng!");
            $this->line("Chạy lệnh: php artisan news:publish-scheduled");
        }

        return 0;
    }
}
