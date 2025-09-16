<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\News\Models\News_Group;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class NewsGroupDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsGroups = [
            [
                'group_nav' => 'Thời sự',
                'title' => 'Thời sự',
                'short' => 'Tin tức thời sự trong nước và quốc tế',
                'content' => '<p>Cập nhật những tin tức thời sự mới nhất trong nước và quốc tế. Theo dõi các sự kiện quan trọng đang diễn ra.</p>',
                'home_color' => '#ef4444'
            ],
            [
                'group_nav' => 'Kinh tế',
                'title' => 'Kinh tế',
                'short' => 'Tin tức kinh tế, tài chính, thị trường',
                'content' => '<p>Thông tin về tình hình kinh tế, thị trường tài chính, chứng khoán và các chính sách kinh tế mới.</p>',
                'home_color' => '#10b981'
            ],
            [
                'group_nav' => 'Công nghệ',
                'title' => 'Công nghệ',
                'short' => 'Tin tức công nghệ, khoa học kỹ thuật',
                'content' => '<p>Cập nhật những xu hướng công nghệ mới nhất, khám phá khoa học và đổi mới sáng tạo.</p>',
                'home_color' => '#3b82f6'
            ],
            [
                'group_nav' => 'Thể thao',
                'title' => 'Thể thao',
                'short' => 'Tin tức thể thao trong nước và quốc tế',
                'content' => '<p>Tin tức về các giải đấu thể thao, kết quả thi đấu và thành tích của các vận động viên.</p>',
                'home_color' => '#f59e0b'
            ],
            [
                'group_nav' => 'Giải trí',
                'title' => 'Giải trí',
                'short' => 'Tin tức giải trí, showbiz, văn hóa',
                'content' => '<p>Thông tin về làng giải trí, showbiz, các sự kiện văn hóa và nghệ thuật.</p>',
                'home_color' => '#ec4899'
            ],
            [
                'group_nav' => 'Sức khỏe',
                'title' => 'Sức khỏe',
                'short' => 'Tin tức y tế, sức khỏe cộng đồng',
                'content' => '<p>Thông tin y tế, các mẹo chăm sóc sức khỏe và tin tức về sức khỏe cộng đồng.</p>',
                'home_color' => '#06b6d4'
            ],
            [
                'group_nav' => 'Giáo dục',
                'title' => 'Giáo dục',
                'short' => 'Tin tức giáo dục, đào tạo',
                'content' => '<p>Cập nhật các chính sách giáo dục, thông tin tuyển sinh và các hoạt động đào tạo.</p>',
                'home_color' => '#8b5cf6'
            ],
            [
                'group_nav' => 'Du lịch',
                'title' => 'Du lịch',
                'short' => 'Tin tức du lịch, khám phá địa điểm',
                'content' => '<p>Khám phá những điểm du lịch hấp dẫn, kinh nghiệm du lịch và thông tin về các tour.</p>',
                'home_color' => '#14b8a6'
            ]
        ];

        // Get the next available group_id
        $lastGroupId = News_Group::max('group_id') ?? 0;

        foreach ($newsGroups as $index => $group) {
            $groupId = $lastGroupId + $index + 1;
            $friendlyLink = Str::slug($group['group_nav']);

            // Check if friendly_link already exists
            $counter = 1;
            $originalFriendlyLink = $friendlyLink;
            while (News_Group::where('friendly_link', $friendlyLink)->exists()) {
                $friendlyLink = $originalFriendlyLink . '-' . $counter;
                $counter++;
            }

            $newsGroup = News_Group::create([
                'group_id' => $groupId,
                'group_nav' => $group['group_nav'],
                'group_level' => 1,
                'parent_id' => 0,
                'group_related' => '',
                'picture' => 'uploads/demo.png',
                'title' => $group['title'],
                'short' => $group['short'],
                'content' => $group['content'],
                'friendly_link' => $friendlyLink,
                'meta_title' => $group['title'],
                'meta_key' => str_replace(' ', ', ', $group['group_nav']),
                'meta_desc' => $group['short'],
                'pic_show' => 'grid',
                'type_show' => 'list_item',
                'home_show' => 1,
                'home_color' => $group['home_color'],
                'num_show' => 10,
                'is_focus' => false,
                'is_show_menu' => true,
                'show_order' => $index,
                'is_show' => true,
                'lang' => 'vi',
                'admin_id' => 1,
                'admin_full_name' => 'Admin Demo'
            ]);

            // Create friendly link entry
            DB::table('friendly_link')->insert([
                'module' => 'news',
                'action' => 'detail',
                'dbtable' => 'news_group',
                'dbtable_id' => $groupId,
                'lang' => 'vi',
                'friendly_link' => $friendlyLink,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $this->command->info("Created news group: {$group['title']} (ID: {$groupId})");
        }

        $this->command->info('News groups demo data created successfully!');
    }
}
