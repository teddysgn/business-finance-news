<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Log;

class ProcessNewsEmailQueue extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'news-email:process
                            {--timeout=300 : Thời gian timeout (giây)}
                            {--sleep=3 : Thời gian nghỉ giữa các job (giây)}';

    /**
     * The console command description.
     */
    protected $description = 'Xử lý queue gửi email tin tức với cronjob';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🚀 Bắt đầu xử lý queue gửi email tin tức...');

        $timeout = $this->option('timeout');
        $sleep = $this->option('sleep');

        $this->info("⏱️  Timeout: {$timeout}s, Sleep: {$sleep}s");

        Log::info('ProcessNewsEmailQueue command started', [
            'timeout' => $timeout,
            'sleep' => $sleep,
            'started_at' => now()
        ]);

        try {
            // Sử dụng queue worker để xử lý job
            $this->call('queue:work', [
                '--queue' => 'default',
                '--timeout' => $timeout,
                '--sleep' => $sleep,
                '--tries' => 3,
                '--max-jobs' => 10, // Giới hạn số job tối đa
                '--max-time' => $timeout,
                '--stop-when-empty' => true // Dừng khi hết job
            ]);

            $this->info('✅ Hoàn thành xử lý queue!');

            Log::info('ProcessNewsEmailQueue command completed successfully');
        } catch (\Exception $e) {
            $this->error('❌ Có lỗi xảy ra: ' . $e->getMessage());

            Log::error('ProcessNewsEmailQueue command failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
