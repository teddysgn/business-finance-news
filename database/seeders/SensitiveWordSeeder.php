<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SensitiveWord;

class SensitiveWordSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear existing sensitive words
        SensitiveWord::truncate();

        $sensitiveWords = [
            [
                'word' => 'tệ',
                'description' => 'Từ ngữ tiêu cực, chỉ trích',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'vô nghĩa',
                'description' => 'Từ ngữ phủ định giá trị',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'rác rưởi',
                'description' => 'Từ ngữ xúc phạm, coi thường',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'spam',
                'description' => 'Từ ngữ chỉ nội dung không mong muốn',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'ghét',
                'description' => 'Từ ngữ thể hiện cảm xúc tiêu cực mạnh',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'vô dụng',
                'description' => 'Từ ngữ phủ định giá trị',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'lãng phí',
                'description' => 'Từ ngữ chỉ trích sự không hiệu quả',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'ngu',
                'description' => 'Từ ngữ xúc phạm trí tuệ',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'đần',
                'description' => 'Từ ngữ xúc phạm trí tuệ',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'khốn',
                'description' => 'Từ ngữ nguyền rủa',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'chết',
                'description' => 'Từ ngữ liên quan đến cái chết',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'giết',
                'description' => 'Từ ngữ bạo lực',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'đồ chó',
                'description' => 'Từ ngữ xúc phạm nặng',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'thằng ngu',
                'description' => 'Từ ngữ xúc phạm cá nhân',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'con điên',
                'description' => 'Từ ngữ xúc phạm tinh thần',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
            [
                'word' => 'mất dạy',
                'description' => 'Từ ngữ chỉ trích đạo đức',
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1
            ],
        ];

        foreach ($sensitiveWords as $wordData) {
            SensitiveWord::create($wordData);
        }

        $this->command->info('Created ' . count($sensitiveWords) . ' sensitive words');
    }
}
