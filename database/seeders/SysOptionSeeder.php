<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SysOption;

class SysOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultOptions = [
            'company_name' => [
                'value' => 'WebNews Company',
                'type' => 'string',
                'description' => 'Tên công ty'
            ],
            'company_email' => [
                'value' => 'contact@webnews.com',
                'type' => 'string',
                'description' => 'Email liên hệ công ty'
            ],
            'company_phone' => [
                'value' => '0123 456 789',
                'type' => 'string',
                'description' => 'Số điện thoại công ty'
            ],
            'company_address' => [
                'value' => '123 Đường ABC, Quận XYZ, TP. Hồ Chí Minh',
                'type' => 'string',
                'description' => 'Địa chỉ công ty'
            ],
            'company_logo' => [
                'value' => '',
                'type' => 'string',
                'description' => 'Logo công ty'
            ],
            'sender_name' => [
                'value' => 'WebNews Support',
                'type' => 'string',
                'description' => 'Tên người gửi email'
            ],
            'sender_email' => [
                'value' => 'noreply@webnews.com',
                'type' => 'string',
                'description' => 'Email người gửi'
            ],
            'email_subject' => [
                'value' => 'Cảm ơn bạn đã liên hệ với chúng tôi',
                'type' => 'string',
                'description' => 'Chủ đề email mặc định'
            ],
            'email_content' => [
                'value' => '<p>Xin chào,</p><p>Cảm ơn bạn đã liên hệ với chúng tôi. Chúng tôi sẽ phản hồi trong thời gian sớm nhất.</p><p>Trân trọng,<br><strong>Đội ngũ hỗ trợ WebNews</strong></p>',
                'type' => 'string',
                'description' => 'Nội dung email mặc định'
            ],
        ];

        SysOption::setMany($defaultOptions);

        // Email settings
        SysOption::updateOrCreate(['option_name' => 'sender_name'], [
            'option_value' => 'WebNews Team',
            'option_type' => 'string',
            'description' => 'Tên người gửi email',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'sender_email'], [
            'option_value' => 'noreply@webnews.com',
            'option_type' => 'string',
            'description' => 'Email người gửi',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'email_subject'], [
            'option_value' => 'Thông báo từ WebNews',
            'option_type' => 'string',
            'description' => 'Chủ đề email mặc định',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'email_content'], [
            'option_value' => '<p>Xin chào,</p><p>Cảm ơn bạn đã sử dụng dịch vụ của chúng tôi.</p><p>Trân trọng,<br>Đội ngũ WebNews</p>',
            'option_type' => 'text',
            'description' => 'Nội dung email mặc định',
            'autoload' => true
        ]);

        // SMTP Configuration
        SysOption::updateOrCreate(['option_name' => 'mail_driver'], [
            'option_value' => 'smtp',
            'option_type' => 'string',
            'description' => 'Mail driver',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'smtp_host'], [
            'option_value' => 'smtp.gmail.com',
            'option_type' => 'string',
            'description' => 'SMTP Host',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'smtp_port'], [
            'option_value' => '587',
            'option_type' => 'string',
            'description' => 'SMTP Port',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'smtp_username'], [
            'option_value' => '',
            'option_type' => 'string',
            'description' => 'SMTP Username',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'smtp_password'], [
            'option_value' => '',
            'option_type' => 'string',
            'description' => 'SMTP Password',
            'autoload' => true
        ]);

        SysOption::updateOrCreate(['option_name' => 'smtp_encryption'], [
            'option_value' => 'tls',
            'option_type' => 'string',
            'description' => 'SMTP Encryption',
            'autoload' => true
        ]);

        $this->command->info('Default system options created successfully!');
    }
}
