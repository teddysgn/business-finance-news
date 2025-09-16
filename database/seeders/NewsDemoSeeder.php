<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\News\Models\News;
use Modules\News\Models\News_Group;
use App\Models\NewsTag;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class NewsDemoSeeder extends Seeder
{
    private $faker;

    public function __construct()
    {
        $this->faker = Faker::create('vi_VN'); // Vietnamese locale
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all available news groups
        $newsGroups = News_Group::where('is_show', 1)->get();

        // Get all available tags
        $tags = NewsTag::where('is_active', 1)->get();

        if ($newsGroups->isEmpty()) {
            $this->command->error('No news groups found! Please run NewsGroupDemoSeeder first.');
            return;
        }

        // Vietnamese news content templates by category
        $contentTemplates = [
            'Thời sự' => [
                'titles' => [
                    'Chính phủ công bố chính sách mới về {topic}',
                    'Cuộc họp quan trọng bàn về {topic}',
                    'Thủ tướng chỉ đạo triển khai {topic}',
                    'Quốc hội thông qua nghị quyết về {topic}',
                    'Cập nhật tình hình {topic} trên toàn quốc'
                ],
                'topics' => ['kinh tế', 'y tế', 'giáo dục', 'môi trường', 'an ninh', 'đối ngoại']
            ],
            'Kinh tế' => [
                'titles' => [
                    'Thị trường {topic} tăng trưởng mạnh trong quý này',
                    'Các doanh nghiệp {topic} báo lãi ấn tượng',
                    'Chính sách mới thúc đẩy ngành {topic}',
                    'Xuất khẩu {topic} đạt kỷ lục mới',
                    'Đầu tư vào lĩnh vực {topic} tăng đột biến'
                ],
                'topics' => ['chứng khoán', 'bất động sản', 'ngân hàng', 'công nghệ', 'nông nghiệp', 'du lịch']
            ],
            'Công nghệ' => [
                'titles' => [
                    'Công nghệ {topic} đột phá mới tại Việt Nam',
                    'Ứng dụng {topic} thay đổi cuộc sống',
                    'Startup Việt Nam phát triển {topic}',
                    'Nghiên cứu mới về {topic} gây chú ý',
                    'Triển khai {topic} trên quy mô lớn'
                ],
                'topics' => ['AI', 'blockchain', '5G', 'IoT', 'metaverse', 'robot']
            ],
            'Thể thao' => [
                'titles' => [
                    'Đội tuyển Việt Nam thắng lớn trong trận {topic}',
                    'VĐV Việt Nam giành HCV {topic}',
                    'Giải đấu {topic} sắp diễn ra tại Việt Nam',
                    'Kỷ lục mới được thiết lập tại {topic}',
                    'Đầu tư phát triển thể thao {topic}'
                ],
                'topics' => ['bóng đá', 'bơi lội', 'cầu lông', 'võ thuật', 'điền kinh', 'tennis']
            ],
            'Giải trí' => [
                'titles' => [
                    'Sao Việt {name} tỏa sáng tại {event}',
                    'Phim Việt Nam về {topic} gây sốt',
                    'Liveshow {artist} thu hút hàng nghìn khán giả',
                    'MV mới của {artist} đạt triệu view',
                    'Gameshow {topic} lên sóng với format mới'
                ],
                'topics' => ['tình yêu', 'gia đình', 'hài hước', 'âm nhạc', 'điện ảnh'],
                'names' => ['Sơn Tùng MTP', 'Đen Vâu', 'Hoà Minzy', 'Jack', 'Amee'],
                'artists' => ['Mỹ Tâm', 'Đàm Vĩnh Hưng', 'Noo Phước Thịnh', 'Bích Phương', 'Erik']
            ],
            'Sức khỏe' => [
                'titles' => [
                    'Phát hiện phương pháp điều trị {disease} hiệu quả',
                    'Bệnh viện triển khai kỹ thuật {technique} mới',
                    'Chiến dịch phòng chống {disease} trên toàn quốc',
                    'Nghiên cứu mới về tác dụng của {medicine}',
                    'Chuyên gia khuyến cáo về {topic}'
                ],
                'topics' => ['dinh dưỡng', 'tập thể dục', 'sức khỏe tâm thần', 'chăm sóc da'],
                'diseases' => ['tiểu đường', 'tim mạch', 'ung thư', 'đột quỵ', 'cao huyết áp'],
                'techniques' => ['phẫu thuật robot', 'tế bào gốc', 'gen therapy', 'laser'],
                'medicines' => ['thảo dược', 'vitamin', 'kháng sinh', 'vaccine']
            ]
        ];

        // Create 50 demo news articles
        for ($i = 1; $i <= 50; $i++) {
            $newsGroup = $newsGroups->random();
            $groupName = $newsGroup->group_nav;

            // Generate title based on category
            $title = $this->generateTitle($groupName, $contentTemplates);
            $friendlyLink = Str::slug($title);

            // Ensure unique friendly link
            $counter = 1;
            $originalFriendlyLink = $friendlyLink;
            while (News::where('friendly_link', $friendlyLink)->exists()) {
                $friendlyLink = $originalFriendlyLink . '-' . $counter;
                $counter++;
            }

            // Generate content
            $short = $this->faker->text(200);
            $content = $this->generateContent($groupName);

            // Random featured status (20% chance)
            $isFocus = rand(1, 5) == 1;

            // Random view count
            $numView = rand(100, 10000);

            $newsData = [
                'item_id' => 0,
                'group_nav' => $newsGroup->group_nav,
                'group_id' => $newsGroup->group_id,
                'group_related' => '',
                'item_related' => '',
                'picture' => 'uploads/demo.png',
                'title' => $title,
                'short' => $short,
                'content' => $content,
                'friendly_link' => $friendlyLink,
                'meta_title' => $title,
                'meta_key' => implode(', ', explode(' ', Str::limit($title, 50, ''))),
                'meta_desc' => $short,
                'num_view' => $numView,
                'tag_list' => '',
                'tag_list_link' => '',
                'source_id' => '',
                'is_approve' => 1,
                'is_focus' => $isFocus ? 1 : 0,
                'is_focus1' => 0,
                'order_focus' => $isFocus ? rand(1, 100) : 0,
                'is_focus_hot' => 0,
                'order_focus_hot' => 0,
                'is_focus_slide' => 0,
                'order_focus_slide' => 0,
                'is_focus_group' => 0,
                'order_focus_group' => 0,
                'is_focus_home' => $isFocus ? 1 : 0,
                'order_focus_home' => $isFocus ? rand(1, 100) : 0,
                'admin_id' => 1,
                'admin_username' => 'admin',
                'admin_picture' => '',
                'admin_full_name' => 'Admin Demo',
                'show_order' => rand(1, 1000),
                'is_show' => 1,
                'created_at' => $this->faker->dateTimeBetween('-3 months', 'now'),
                'updated_at' => now(),
                'lang' => 'vi'
            ];

            $news = News::create($newsData);

            // Attach random tags to this news if tags exist
            if (!$tags->isEmpty()) {
                $selectedTags = $tags->random(min(rand(1, 3), $tags->count()));
                foreach ($selectedTags as $tag) {
                    $news->tags()->attach($tag->id);
                }
            }

            // Create friendly link entry
            DB::table('friendly_link')->insert([
                'module' => 'news',
                'action' => 'detail',
                'dbtable' => 'news',
                'dbtable_id' => $news->id,
                'lang' => 'vi',
                'friendly_link' => $friendlyLink,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->command->info("Created news #{$i}: {$title} (Group: {$groupName})");
        }

        $this->command->info('News demo data created successfully!');
    }

    private function generateTitle($groupName, $templates)
    {
        if (!isset($templates[$groupName])) {
            return $this->faker->sentence(6, true);
        }

        $template = $templates[$groupName];
        $titleTemplate = $template['titles'][array_rand($template['titles'])];

        // Replace placeholders
        if (strpos($titleTemplate, '{topic}') !== false) {
            $topic = $template['topics'][array_rand($template['topics'])];
            $titleTemplate = str_replace('{topic}', $topic, $titleTemplate);
        }

        if (strpos($titleTemplate, '{name}') !== false && isset($template['names'])) {
            $name = $template['names'][array_rand($template['names'])];
            $titleTemplate = str_replace('{name}', $name, $titleTemplate);
        }

        if (strpos($titleTemplate, '{artist}') !== false && isset($template['artists'])) {
            $artist = $template['artists'][array_rand($template['artists'])];
            $titleTemplate = str_replace('{artist}', $artist, $titleTemplate);
        }

        if (strpos($titleTemplate, '{event}') !== false) {
            $events = ['Gala Âm nhạc', 'Liên hoan phim', 'Đêm hòa nhạc', 'Lễ trao giải', 'Fashion show'];
            $event = $events[array_rand($events)];
            $titleTemplate = str_replace('{event}', $event, $titleTemplate);
        }

        if (strpos($titleTemplate, '{disease}') !== false && isset($template['diseases'])) {
            $disease = $template['diseases'][array_rand($template['diseases'])];
            $titleTemplate = str_replace('{disease}', $disease, $titleTemplate);
        }

        if (strpos($titleTemplate, '{technique}') !== false && isset($template['techniques'])) {
            $technique = $template['techniques'][array_rand($template['techniques'])];
            $titleTemplate = str_replace('{technique}', $technique, $titleTemplate);
        }

        if (strpos($titleTemplate, '{medicine}') !== false && isset($template['medicines'])) {
            $medicine = $template['medicines'][array_rand($template['medicines'])];
            $titleTemplate = str_replace('{medicine}', $medicine, $titleTemplate);
        }

        return $titleTemplate;
    }

    private function generateContent($groupName)
    {
        $paragraphs = [];

        // Generate 3-5 paragraphs
        for ($i = 0; $i < rand(3, 5); $i++) {
            $paragraphs[] = '<p>' . $this->faker->paragraph(rand(4, 8)) . '</p>';
        }

        return implode("\n", $paragraphs);
    }
}
