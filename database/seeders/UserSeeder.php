<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\User\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userData = [
            [
                'full_name' => 'Nguyễn Văn A',
                'email' => 'nguyenvana@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654321',
                'address' => 'Hà Nội',
                'is_show' => 1
            ],
            [
                'full_name' => 'Trần Thị B',
                'email' => 'tranthib@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654322',
                'address' => 'Hồ Chí Minh',
                'is_show' => 1
            ],
            [
                'full_name' => 'Lê Văn C',
                'email' => 'levanc@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654323',
                'address' => 'Đà Nẵng',
                'is_show' => 1
            ],
            [
                'full_name' => 'Phạm Thị D',
                'email' => 'phamthid@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654324',
                'address' => 'Cần Thơ',
                'is_show' => 1
            ],
            [
                'full_name' => 'Hoàng Văn E',
                'email' => 'hoangvane@example.com',
                'password' => Hash::make('password123'),
                'phone' => '0987654325',
                'address' => 'Hải Phòng',
                'is_show' => 1
            ]
        ];

        foreach ($userData as $data) {
            User::create($data);
        }

        echo "Created " . count($userData) . " users successfully!\n";
    }
}
