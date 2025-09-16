<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NewsTag;
use Illuminate\Support\Str;

class TagsDemoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            [
                'title' => 'Nóng',
                'color' => '#ef4444',
                'description' => 'Tin nóng, tin tức hot trong ngày'
            ],
            [
                'title' => 'Độc quyền',
                'color' => '#dc2626',
                'description' => 'Tin tức độc quyền, độc đáo'
            ],
            [
                'title' => 'Mới nhất',
                'color' => '#16a34a',
                'description' => 'Cập nhật tin tức mới nhất'
            ],
            [
                'title' => 'Thời sự',
                'color' => '#2563eb',
                'description' => 'Tin tức thời sự chính trị'
            ],
            [
                'title' => 'Kinh tế',
                'color' => '#0891b2',
                'description' => 'Tin tức về kinh tế, tài chính'
            ],
            [
                'title' => 'Xã hội',
                'color' => '#7c3aed',
                'description' => 'Tin tức xã hội, đời sống'
            ],
            [
                'title' => 'Công nghệ',
                'color' => '#059669',
                'description' => 'Tin tức về công nghệ, khoa học'
            ],
            [
                'title' => 'Thể thao',
                'color' => '#ea580c',
                'description' => 'Tin tức thể thao, thành tích'
            ],
            [
                'title' => 'Giải trí',
                'color' => '#ec4899',
                'description' => 'Tin tức giải trí, showbiz'
            ],
            [
                'title' => 'Sức khỏe',
                'color' => '#14b8a6',
                'description' => 'Tin tức y tế, sức khỏe'
            ],
            [
                'title' => 'Giáo dục',
                'color' => '#8b5cf6',
                'description' => 'Tin tức giáo dục, đào tạo'
            ],
            [
                'title' => 'Du lịch',
                'color' => '#10b981',
                'description' => 'Tin tức du lịch, khám phá'
            ],
            [
                'title' => 'Quốc tế',
                'color' => '#6366f1',
                'description' => 'Tin tức quốc tế, thế giới'
            ],
            [
                'title' => 'Văn hóa',
                'color' => '#f59e0b',
                'description' => 'Tin tức văn hóa, nghệ thuật'
            ],
            [
                'title' => 'Môi trường',
                'color' => '#22c55e',
                'description' => 'Tin tức về môi trường, khí hậu'
            ],
            [
                'title' => 'Pháp luật',
                'color' => '#374151',
                'description' => 'Tin tức pháp luật, luật pháp'
            ],
            [
                'title' => 'Ô tô',
                'color' => '#6b7280',
                'description' => 'Tin tức về ô tô, xe cộ'
            ],
            [
                'title' => 'Bất động sản',
                'color' => '#fbbf24',
                'description' => 'Tin tức bất động sản, nhà đất'
            ],
            [
                'title' => 'Startup',
                'color' => '#f97316',
                'description' => 'Tin tức startup, khởi nghiệp'
            ],
            [
                'title' => 'Blockchain',
                'color' => '#8b5cf6',
                'description' => 'Tin tức blockchain, crypto'
            ]
        ];

        foreach ($tags as $tagData) {
            $slug = Str::slug($tagData['title']);

            // Check if tag already exists
            if (NewsTag::where('slug', $slug)->exists()) {
                continue;
            }

            NewsTag::create([
                'title' => $tagData['title'],
                'slug' => $slug,
                'color' => $tagData['color'],
                'description' => $tagData['description'],
                'is_active' => true,
                'sort_order' => 0
            ]);

            $this->command->info("Created tag: {$tagData['title']}");
        }

        $this->command->info('Tags demo data created successfully!');
    }
}
