<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Admin\Models\EmailList;
use Modules\Admin\Models\EmailListSend;
use Modules\Admin\Models\EmailTemplate;
use Modules\News\Models\News;
use Modules\Admin\Jobs\SendNewsEmailJob;

class SendNewsEmailCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'news-email:send
                            {--news= : ID tin tức cách nhau bởi dấu phẩy}
                            {--template= : ID template email}
                            {--subject= : Tiêu đề email tùy chỉnh}
                            {--delay=0 : Thời gian trễ (phút)}
                            {--admin=System : Tên admin gửi}';

    /**
     * The console command description.
     */
    protected $description = 'Gửi email tin tức qua command line';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('📧 Command gửi email tin tức');
        $this->line('─────────────────────────────');

        try {
            // Lấy tham số
            $newsIds = $this->option('news');
            $templateId = $this->option('template');
            $customSubject = $this->option('subject');
            $delayMinutes = (int) $this->option('delay');
            $adminName = $this->option('admin');

            // Validate tham số
            if (!$newsIds) {
                $this->error('❌ Vui lòng cung cấp ID tin tức (--news=1,2,3)');
                return Command::FAILURE;
            }

            if (!$templateId) {
                $this->error('❌ Vui lòng cung cấp ID template email (--template=1)');
                return Command::FAILURE;
            }

            // Parse news IDs
            $newsIdsArray = array_map('trim', explode(',', $newsIds));
            $newsIdsArray = array_filter($newsIdsArray, 'is_numeric');

            if (empty($newsIdsArray)) {
                $this->error('❌ ID tin tức không hợp lệ');
                return Command::FAILURE;
            }

            $this->info("📰 Tin tức được chọn: " . implode(', ', $newsIdsArray));

            // Kiểm tra email list
            $emailList = EmailList::getActiveEmails();
            if ($emailList->isEmpty()) {
                $this->error('❌ Không có email nào trong danh sách!');
                return Command::FAILURE;
            }

            $this->info("📮 Số email trong danh sách: " . $emailList->count());

            // Kiểm tra tin tức
            $selectedNews = News::whereIn('id', $newsIdsArray)
                ->where('is_show', 1)
                ->get();

            if ($selectedNews->isEmpty()) {
                $this->error('❌ Không tìm thấy tin tức hợp lệ!');
                return Command::FAILURE;
            }

            $this->info("✅ Tìm thấy " . $selectedNews->count() . " tin tức hợp lệ:");
            foreach ($selectedNews as $news) {
                $this->line("   - {$news->title}");
            }

            // Kiểm tra template
            $emailTemplate = EmailTemplate::find($templateId);
            if (!$emailTemplate || !$emailTemplate->is_active) {
                $this->error('❌ Template email không tồn tại hoặc không active!');
                return Command::FAILURE;
            }

            $this->info("📄 Template: {$emailTemplate->title}");

            // Tạo nội dung email
            $emailContent = $this->generateEmailContent($selectedNews, $emailTemplate);
            $emailSubject = $customSubject ?: $emailTemplate->subject ?: 'Bản tin tin tức mới nhất';

            $this->info("📧 Tiêu đề email: {$emailSubject}");

            // Xác nhận trước khi gửi
            if (!$this->confirm('Bạn có chắc chắn muốn gửi email đến ' . $emailList->count() . ' người?')) {
                $this->info('❌ Đã hủy gửi email');
                return Command::SUCCESS;
            }

            // Tạo log
            $emailLog = EmailListSend::createEmailLog(
                $emailTemplate->id,
                $emailList->pluck('email')->toArray(),
                $emailList->pluck('email')->toArray(),
                'Command: Gửi tin tức ' . $selectedNews->pluck('title')->implode(', '),
                $emailSubject,
                $emailContent,
                time()
            );

            $this->info("📝 Đã tạo log với ID: {$emailLog->id}");

            // Tạo và xử lý job
            $job = new SendNewsEmailJob(
                $emailList->toArray(),
                $emailSubject,
                $emailContent,
                $selectedNews->toArray(),
                $emailLog->id,
                $adminName
            );

            if ($delayMinutes > 0) {
                $this->info("⏰ Sẽ gửi sau {$delayMinutes} phút...");
                dispatch($job)->delay(now()->addMinutes($delayMinutes));
            } else {
                $this->info("🚀 Đang gửi email ngay...");

                // Tạo progress bar
                $bar = $this->output->createProgressBar($emailList->count());
                $bar->start();

                // Xử lý job trực tiếp
                $job->handle();

                $bar->finish();
                $this->newLine();
            }

            $this->info('✅ Đã hoàn thành!');

            Log::info('SendNewsEmailCommand executed successfully', [
                'news_ids' => $newsIdsArray,
                'template_id' => $templateId,
                'email_count' => $emailList->count(),
                'admin' => $adminName,
                'delay_minutes' => $delayMinutes
            ]);

            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error('❌ Có lỗi xảy ra: ' . $e->getMessage());

            Log::error('SendNewsEmailCommand failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return Command::FAILURE;
        }
    }

    /**
     * Tạo nội dung email từ tin tức và template
     */
    private function generateEmailContent($newsList, $emailTemplate)
    {
        $newsContent = '';

        foreach ($newsList as $news) {
            $newsUrl = route('news.detail', ['id' => $news->id]);
            $imageUrl = $news->picture ? route('uploads', $news->picture) : '';

            $newsContent .= '<div style="margin-bottom: 30px; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">';

            if ($imageUrl) {
                $newsContent .= '<div style="text-align: center; margin-bottom: 15px;">';
                $newsContent .= '<img src="' . $imageUrl . '" alt="' . htmlspecialchars($news->title) . '" style="max-width: 100%; height: auto; border-radius: 4px;">';
                $newsContent .= '</div>';
            }

            $newsContent .= '<h3 style="margin: 0 0 10px 0; color: #333;">';
            $newsContent .= '<a href="' . $newsUrl . '" style="color: #2563eb; text-decoration: none;">' . htmlspecialchars($news->title) . '</a>';
            $newsContent .= '</h3>';

            if ($news->description) {
                $newsContent .= '<p style="margin: 0 0 10px 0; color: #666; line-height: 1.5;">' . strip_tags($news->description) . '</p>';
            }

            $newsContent .= '<p style="margin: 0; text-align: right;">';
            $newsContent .= '<a href="' . $newsUrl . '" style="color: #2563eb; text-decoration: none; font-weight: bold;">Đọc tiếp →</a>';
            $newsContent .= '</p>';

            $newsContent .= '</div>';
        }

        // Thay thế biến trong template
        $variables = [
            'news_content' => $newsContent,
            'news_count' => count($newsList),
            'company_name' => config('app.name', 'WebNews'),
            'site_url' => url('/'),
            'current_date' => now()->format('d/m/Y'),
            'current_year' => now()->year,
            'unsubscribe_url' => route('admin.news-email.unsubscribe')
        ];

        $content = $emailTemplate->content;
        foreach ($variables as $key => $value) {
            $content = str_replace('@{{ ' . $key . ' }}', $value, $content);
        }

        return $content;
    }
}
