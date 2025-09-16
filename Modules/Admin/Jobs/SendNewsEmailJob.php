<?php

namespace Modules\Admin\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Modules\Admin\Models\EmailListSend;

class SendNewsEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $emailList;
    protected $subject;
    protected $content;
    protected $newsList;
    protected $emailLogId;
    protected $adminName;

    /**
     * Số lần thử lại tối đa
     */
    public $tries = 3;

    /**
     * Thời gian timeout (phút)
     */
    public $timeout = 300; // 5 phút

    /**
     * Create a new job instance.
     */
    public function __construct($emailList, $subject, $content, $newsList, $emailLogId, $adminName = 'Admin')
    {
        $this->emailList = $emailList;
        $this->subject = $subject;
        $this->content = $content;
        $this->newsList = $newsList;
        $this->emailLogId = $emailLogId;
        $this->adminName = $adminName;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        try {
            Log::info('Starting SendNewsEmailJob', [
                'email_count' => count($this->emailList),
                'news_count' => count($this->newsList),
                'admin' => $this->adminName,
                'sample_email_data' => isset($this->emailList[0]) ? $this->emailList[0] : null
            ]);

            $successCount = 0;
            $failCount = 0;
            $errors = [];

            foreach ($this->emailList as $emailData) {
                try {
                    // Kiểm tra định dạng email data
                    if (!is_array($emailData) || !isset($emailData['email'])) {
                        Log::warning('Invalid email data structure', ['data' => $emailData]);
                        $failCount++;
                        continue;
                    }

                    // Tạo nội dung email cá nhân hóa
                    $personalizedContent = $this->personalizeContent($emailData);

                    // Gửi email
                    Mail::send([], [], function ($message) use ($emailData, $personalizedContent) {
                        $recipientEmail = $emailData['email'];

                        $message->to($recipientEmail)
                            ->subject($this->subject)
                            ->html($personalizedContent);

                        // Thiết lập người gửi từ config
                        $senderEmail = config('mail.from.address', 'noreply@webnews.com');
                        $senderName = config('mail.from.name', 'WebNews');
                        $message->from($senderEmail, $senderName);
                    });

                    $successCount++;

                    Log::info('Email sent successfully', [
                        'email' => $emailData['email'],
                        'job_id' => $this->job ? $this->job->getJobId() : 'unknown'
                    ]);

                    // Thêm delay nhỏ giữa các email để tránh spam
                    sleep(1);
                } catch (\Throwable $e) {
                    $failCount++;
                    $emailAddress = isset($emailData['email']) ? $emailData['email'] : 'unknown';
                    $errors[] = [
                        'email' => $emailAddress,
                        'error' => $e->getMessage()
                    ];

                    Log::error('Failed to send email', [
                        'email' => $emailAddress,
                        'error' => $e->getMessage(),
                        'error_type' => get_class($e),
                        'job_id' => $this->job ? $this->job->getJobId() : 'unknown'
                    ]);
                }
            }

            // Cập nhật log gửi email
            $this->updateEmailLog($successCount, $failCount, $errors);

            Log::info('SendNewsEmailJob completed', [
                'success_count' => $successCount,
                'fail_count' => $failCount,
                'total_emails' => count($this->emailList)
            ]);
        } catch (\Throwable $e) {
            Log::error('SendNewsEmailJob failed completely', [
                'error' => $e->getMessage(),
                'error_type' => get_class($e),
                'trace' => $e->getTraceAsString()
            ]);

            // Đánh dấu job failed
            $this->fail($e);
        }
    }

    /**
     * Cá nhân hóa nội dung email
     */
    private function personalizeContent($emailData)
    {
        $content = $this->content;

        // Đảm bảo $emailData là array
        if (!is_array($emailData)) {
            Log::warning('Invalid email data format', ['data' => $emailData]);
            return $content;
        }

        // Lấy email và tên an toàn
        $email = $emailData['email'] ?? 'unknown@email.com';
        $userName = $emailData['fullname'] ?? $emailData['admin_full_name'] ?? $email;

        // Thay thế các biến người dùng
        $replacements = [
            '@{{ user_email }}' => $email,
            '@{{ user_name }}' => $userName,
            '@{{ current_date }}' => now()->format('d/m/Y'),
            '@{{ current_year }}' => now()->year
        ];

        foreach ($replacements as $placeholder => $value) {
            $content = str_replace($placeholder, $value, $content);
        }

        return $content;
    }

    /**
     * Cập nhật log gửi email
     */
    private function updateEmailLog($successCount, $failCount, $errors)
    {
        try {
            $emailLog = EmailListSend::find($this->emailLogId);

            if ($emailLog) {
                // Cập nhật thông tin kết quả
                $mailSent = json_decode($emailLog->mail_sent, true) ?: [];
                $mailSent['success_count'] = $successCount;
                $mailSent['fail_count'] = $failCount;
                $mailSent['errors'] = $errors;
                $mailSent['completed_at'] = now()->toDateTimeString();
                $mailSent['admin_name'] = $this->adminName;

                $emailLog->update([
                    'mail_sent' => json_encode($mailSent),
                    'updated_at' => time()
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to update email log', [
                'email_log_id' => $this->emailLogId,
                'error' => $e->getMessage(),
                'error_type' => get_class($e)
            ]);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception)
    {
        Log::error('SendNewsEmailJob permanently failed', [
            'email_log_id' => $this->emailLogId,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString()
        ]);

        // Cập nhật log với trạng thái failed
        try {
            $emailLog = EmailListSend::find($this->emailLogId);
            if ($emailLog) {
                $mailSent = json_decode($emailLog->mail_sent, true) ?: [];
                $mailSent['status'] = 'failed';
                $mailSent['error'] = $exception->getMessage();
                $mailSent['failed_at'] = now()->toDateTimeString();

                $emailLog->update([
                    'mail_sent' => json_encode($mailSent),
                    'updated_at' => time()
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Failed to update email log on job failure', [
                'email_log_id' => $this->emailLogId,
                'error' => $e->getMessage(),
                'error_type' => get_class($e)
            ]);
        }
    }
}
