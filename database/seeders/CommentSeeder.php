<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comment;
use Modules\News\Models\News;
use Carbon\Carbon;

class CommentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing comments
        Comment::truncate();

        // Get some news articles to attach comments to
        $newsArticles = News::limit(5)->get();

        if ($newsArticles->isEmpty()) {
            $this->command->info('No news articles found. Please seed news first.');
            return;
        }

        $comments = [
            [
                'user_name' => 'Nguyễn Văn A',
                'user_email' => 'nguyenvana@email.com',
                'content' => 'Bài viết rất hay và bổ ích. Cảm ơn tác giả đã chia sẻ những thông tin quý báu về AI. Tôi nghĩ rằng AI sẽ thay đổi hoàn toàn cách chúng ta làm việc trong tương lai.',
                'status' => Comment::STATUS_APPROVED,
                'priority' => Comment::PRIORITY_LOW,
                'likes' => 12,
                'replies' => 3,
                'created_at' => Carbon::now()->subDays(1),
            ],
            [
                'user_name' => 'Trần Thị B',
                'user_email' => 'tranthib@email.com',
                'content' => 'Thông tin rất cập nhật và chính xác. Tôi rất quan tâm đến vấn đề này và mong muốn được đọc thêm nhiều bài viết tương tự.',
                'status' => Comment::STATUS_APPROVED,
                'priority' => Comment::PRIORITY_LOW,
                'likes' => 8,
                'replies' => 1,
                'created_at' => Carbon::now()->subDays(2),
            ],
            [
                'user_name' => 'Lê Văn C',
                'user_email' => 'levanc@email.com',
                'content' => 'Những địa điểm du lịch được giới thiệu rất hấp dẫn! Tôi đã lưu lại để tham khảo cho chuyến đi sắp tới. Cảm ơn admin đã chia sẻ.',
                'status' => Comment::STATUS_PENDING,
                'priority' => Comment::PRIORITY_MEDIUM,
                'likes' => 15,
                'replies' => 2,
                'created_at' => Carbon::now()->subHours(6),
            ],
            [
                'user_name' => 'Phạm Thị D',
                'user_email' => 'phamthid@email.com',
                'content' => 'Bài viết này thật là tệ và vô nghĩa. Tác giả không hiểu gì cả. Đây là rác rưởi và spam hoàn toàn.',
                'status' => Comment::STATUS_REJECTED,
                'priority' => Comment::PRIORITY_HIGH,
                'sensitive_words' => ['tệ', 'vô nghĩa', 'rác rưởi', 'spam'],
                'likes' => 0,
                'replies' => 0,
                'created_at' => Carbon::now()->subDays(3),
            ],
            [
                'user_name' => 'Hoàng Văn E',
                'user_email' => 'hoangvane@email.com',
                'content' => 'Trận đấu thật sự tuyệt vời! Đội tuyển Việt Nam đã chơi rất hay và xứng đáng với chiến thắng này.',
                'status' => Comment::STATUS_APPROVED,
                'priority' => Comment::PRIORITY_LOW,
                'likes' => 25,
                'replies' => 5,
                'created_at' => Carbon::now()->subDays(4),
            ],
            [
                'user_name' => 'Ngô Thị F',
                'user_email' => 'ngothif@email.com',
                'content' => 'Chính phủ đang làm rất tốt trong việc phát triển kinh tế. Tuy nhiên, cần chú ý thêm về vấn đề môi trường.',
                'status' => Comment::STATUS_PENDING,
                'priority' => Comment::PRIORITY_MEDIUM,
                'likes' => 6,
                'replies' => 2,
                'created_at' => Carbon::now()->subDays(5),
            ],
            [
                'user_name' => 'Đặng Văn G',
                'user_email' => 'dangvang@email.com',
                'content' => 'Tôi ghét những bài viết như thế này. Hoàn toàn vô dụng và lãng phí thời gian. Đừng đăng những thứ như vậy nữa.',
                'status' => Comment::STATUS_SPAM,
                'priority' => Comment::PRIORITY_HIGH,
                'sensitive_words' => ['ghét', 'vô dụng', 'lãng phí'],
                'likes' => 0,
                'replies' => 0,
                'created_at' => Carbon::now()->subDays(6),
            ],
            [
                'user_name' => 'Vũ Thị H',
                'user_email' => 'vuthih@email.com',
                'content' => 'AI thực sự là một công nghệ đầy tiềm năng. Tôi hy vọng Việt Nam sẽ sớm ứng dụng rộng rãi trong các lĩnh vực.',
                'status' => Comment::STATUS_APPROVED,
                'priority' => Comment::PRIORITY_LOW,
                'likes' => 18,
                'replies' => 4,
                'created_at' => Carbon::now()->subDays(7),
            ],
            [
                'user_name' => 'Phan Văn I',
                'user_email' => 'phanvani@email.com',
                'content' => 'Cảm ơn bạn đã chia sẻ thông tin hữu ích. Tôi sẽ theo dõi trang web để cập nhật thêm tin tức mới.',
                'status' => Comment::STATUS_APPROVED,
                'priority' => Comment::PRIORITY_LOW,
                'likes' => 9,
                'replies' => 1,
                'created_at' => Carbon::now()->subHours(12),
            ],
            [
                'user_name' => 'Đinh Thị K',
                'user_email' => 'dinhthik@email.com',
                'content' => 'Bài viết có nội dung tốt nhưng cần bổ sung thêm ví dụ cụ thể để dễ hiểu hơn.',
                'status' => Comment::STATUS_PENDING,
                'priority' => Comment::PRIORITY_MEDIUM,
                'likes' => 4,
                'replies' => 0,
                'created_at' => Carbon::now()->subHours(3),
            ],
        ];

        foreach ($comments as $index => $commentData) {
            // Randomly assign to news articles
            $newsArticle = $newsArticles->get($index % $newsArticles->count());

            $commentData['news_id'] = $newsArticle->id;
            $commentData['ip_address'] = $this->generateRandomIp();
            $commentData['user_agent'] = $this->generateRandomUserAgent();

            Comment::create($commentData);
        }

        $this->command->info('Created ' . count($comments) . ' sample comments');
    }

    /**
     * Generate random IP address
     */
    private function generateRandomIp(): string
    {
        return rand(1, 255) . '.' . rand(1, 255) . '.' . rand(1, 255) . '.' . rand(1, 255);
    }

    /**
     * Generate random user agent
     */
    private function generateRandomUserAgent(): string
    {
        $userAgents = [
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/14.1.1 Safari/605.1.15',
            'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Edge/91.0.864.59',
            'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
        ];

        return $userAgents[array_rand($userAgents)];
    }
}
