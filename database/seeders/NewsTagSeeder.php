<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\NewsTag;

class NewsTagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = [
            [
                'title' => 'Công nghệ',
                'slug' => 'cong-nghe',
                'description' => 'Tin tức về công nghệ mới nhất',
                'color' => '#3B82F6',
                'sort_order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kinh tế',
                'slug' => 'kinh-te',
                'description' => 'Thông tin kinh tế trong nước và quốc tế',
                'color' => '#10B981',
                'sort_order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Thể thao',
                'slug' => 'the-thao',
                'description' => 'Tin tức thể thao hấp dẫn',
                'color' => '#F59E0B',
                'sort_order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Giải trí',
                'slug' => 'giai-tri',
                'description' => 'Tin tức giải trí, showbiz',
                'color' => '#EF4444',
                'sort_order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Sức khỏe',
                'slug' => 'suc-khoe',
                'description' => 'Thông tin về sức khỏe và y tế',
                'color' => '#8B5CF6',
                'sort_order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Giáo dục',
                'slug' => 'giao-duc',
                'description' => 'Tin tức giáo dục và đào tạo',
                'color' => '#06B6D4',
                'sort_order' => 6,
                'is_active' => true,
            ],
            [
                'title' => 'Du lịch',
                'slug' => 'du-lich',
                'description' => 'Thông tin du lịch và khám phá',
                'color' => '#84CC16',
                'sort_order' => 7,
                'is_active' => true,
            ],
            [
                'title' => 'Ẩm thực',
                'slug' => 'am-thuc',
                'description' => 'Tin tức về ẩm thực và món ngon',
                'color' => '#F97316',
                'sort_order' => 8,
                'is_active' => true,
            ],
            [
                'title' => 'Thời trang',
                'slug' => 'thoi-trang',
                'description' => 'Xu hướng thời trang mới nhất',
                'color' => '#EC4899',
                'sort_order' => 9,
                'is_active' => true,
            ],
            [
                'title' => 'Môi trường',
                'slug' => 'moi-truong',
                'description' => 'Tin tức về môi trường và bảo vệ thiên nhiên',
                'color' => '#22C55E',
                'sort_order' => 10,
                'is_active' => true,
            ],
            [
                'title' => 'Khoa học',
                'slug' => 'khoa-hoc',
                'description' => 'Khám phá khoa học và nghiên cứu',
                'color' => '#6366F1',
                'sort_order' => 11,
                'is_active' => true,
            ],
            [
                'title' => 'Xã hội',
                'slug' => 'xa-hoi',
                'description' => 'Tin tức xã hội và đời sống',
                'color' => '#64748B',
                'sort_order' => 12,
                'is_active' => true,
            ],
        ];

        foreach ($tags as $tag) {
            NewsTag::create($tag);
        }
    }
}
