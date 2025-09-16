<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\News\Models\News;

class NewsSeeder extends Seeder
{
    public function run()
    {
        $newsData = [
            [
                'title' => 'Công nghệ AI đang thay đổi thế giới',
                'friendly_link' => 'cong-nghe-ai-dang-thay-doi-the-gioi',
                'short' => 'Trí tuệ nhân tạo (AI) đang cách mạng hóa nhiều ngành nghề và thay đổi cách chúng ta sống.',
                'content' => 'Nội dung chi tiết về công nghệ AI...',
                'is_show' => 1,
                'group_id' => 1,
                'lang' => 'vi'
            ],
            [
                'title' => 'Kinh tế Việt Nam tăng trưởng mạnh trong năm 2024',
                'friendly_link' => 'kinh-te-viet-nam-tang-truong-manh-2024',
                'short' => 'GDP Việt Nam dự kiến sẽ tăng trưởng 6.5% trong năm 2024.',
                'content' => 'Nội dung chi tiết về kinh tế...',
                'is_show' => 1,
                'group_id' => 1,
                'lang' => 'vi'
            ],
            [
                'title' => 'Du lịch Việt Nam phục hồi mạnh mẽ',
                'friendly_link' => 'du-lich-viet-nam-phuc-hoi-manh-me',
                'short' => 'Ngành du lịch Việt Nam đang phục hồi và phát triển sau đại dịch.',
                'content' => 'Nội dung chi tiết về du lịch...',
                'is_show' => 1,
                'group_id' => 1,
                'lang' => 'vi'
            ],
            [
                'title' => 'Bóng đá Việt Nam chiến thắng ấn tượng',
                'friendly_link' => 'bong-da-viet-nam-chien-thang-an-tuong',
                'short' => 'Đội tuyển Việt Nam có chiến thắng ấn tượng trong trận đấu gần đây.',
                'content' => 'Nội dung chi tiết về bóng đá...',
                'is_show' => 1,
                'group_id' => 1,
                'lang' => 'vi'
            ],
            [
                'title' => 'Giáo dục Việt Nam đổi mới chương trình',
                'friendly_link' => 'giao-duc-viet-nam-doi-moi-chuong-trinh',
                'short' => 'Hệ thống giáo dục Việt Nam đang có những thay đổi tích cực.',
                'content' => 'Nội dung chi tiết về giáo dục...',
                'is_show' => 1,
                'group_id' => 1,
                'lang' => 'vi'
            ]
        ];

        foreach ($newsData as $data) {
            News::create($data);
        }

        echo "Created " . count($newsData) . " news articles successfully!\n";
    }
}
