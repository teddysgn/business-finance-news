<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\News\Models\News_Setting;

class NewsSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'setting_key' => 'news_title',
                'setting_value' => 'Tin tức',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_description',
                'setting_value' => 'Cập nhật những tin tức mới nhất và nổi bật nhất',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_link',
                'setting_value' => 'tin-tuc',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_meta_title',
                'setting_value' => 'Tin tức - Cập nhật thông tin mới nhất',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_meta_desc',
                'setting_value' => 'Đọc tin tức mới nhất, nóng hổi và đáng tin cậy từ nhiều lĩnh vực khác nhau',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_meta_key',
                'setting_value' => 'tin tức, news, thời sự, kinh tế, công nghệ, thể thao',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'num_order_detail',
                'setting_value' => '12',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'news_per_page',
                'setting_value' => '10',
                'admin_id' => 1
            ],

            // Site Information
            [
                'setting_key' => 'site_name',
                'setting_value' => 'Báo Điện Tử',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'site_description',
                'setting_value' => 'Cung cấp thông tin chính xác, khách quan và nhanh chóng về các sự kiện trong nước và quốc tế.',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'site_keywords',
                'setting_value' => 'tin tức, báo điện tử, thông tin, thời sự, kinh tế, công nghệ, thể thao',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'site_logo',
                'setting_value' => '',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'site_favicon',
                'setting_value' => '',
                'admin_id' => 1
            ],

            // Contact Information
            [
                'setting_key' => 'contact_email',
                'setting_value' => 'toasoan@baodientu.vn',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'contact_phone',
                'setting_value' => '(024) 3826 xxxx',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'contact_fax',
                'setting_value' => '(024) 3826 xxxx',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'contact_hotline',
                'setting_value' => '0912 xxx xxx',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'contact_address',
                'setting_value' => 'Tòa nhà Báo Điện Tử, 123 Đường Thông Tin, Quận Truyền Thông, TP. Hà Nội',
                'admin_id' => 1
            ],

            // Social Media
            [
                'setting_key' => 'social_facebook',
                'setting_value' => 'https://facebook.com/baodientu',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'social_twitter',
                'setting_value' => 'https://twitter.com/baodientu',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'social_youtube',
                'setting_value' => 'https://youtube.com/baodientu',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'social_instagram',
                'setting_value' => 'https://instagram.com/baodientu',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'social_tiktok',
                'setting_value' => 'https://tiktok.com/@baodientu',
                'admin_id' => 1
            ],

            // Management Information
            [
                'setting_key' => 'editor_in_chief',
                'setting_value' => 'Nguyễn Văn A',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'deputy_editor_1',
                'setting_value' => 'Trần Thị B',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'deputy_editor_2',
                'setting_value' => 'Lê Văn C',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'license_number',
                'setting_value' => '123/GP-BTTTT',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'license_date',
                'setting_value' => '01/01/2023',
                'admin_id' => 1
            ],

            // Legal & Policy URLs
            [
                'setting_key' => 'about_url',
                'setting_value' => '/gioi-thieu',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'terms_url',
                'setting_value' => '/dieu-khoan-su-dung',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'privacy_url',
                'setting_value' => '/chinh-sach-bao-mat',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'advertising_url',
                'setting_value' => '/quang-cao',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'careers_url',
                'setting_value' => '/tuyen-dung',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'contact_url',
                'setting_value' => '/lien-he',
                'admin_id' => 1
            ],

            // Copyright & Footer
            [
                'setting_key' => 'copyright_text',
                'setting_value' => 'Ghi rõ nguồn "Báo Điện Tử" khi phát hành lại thông tin từ website này.',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'copyright_disclaimer',
                'setting_value' => 'Chỉ được phát hành lại thông tin từ website này sau khi có thỏa thuận bằng văn bản của báo.',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'government_verification_url',
                'setting_value' => 'http://www.btttt.gov.vn',
                'admin_id' => 1
            ],

            // Mobile Apps (optional)
            [
                'setting_key' => 'mobile_app_ios',
                'setting_value' => '',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'mobile_app_android',
                'setting_value' => '',
                'admin_id' => 1
            ],

            // Analytics (optional)
            [
                'setting_key' => 'google_analytics_id',
                'setting_value' => '',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'facebook_pixel_id',
                'setting_value' => '',
                'admin_id' => 1
            ],

            // Homepage meta
            [
                'setting_key' => 'home_meta_title',
                'setting_value' => 'Báo Điện Tử - Thông tin nhanh - Chính xác',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'home_meta_desc',
                'setting_value' => 'Báo Điện Tử cung cấp thông tin chính xác, khách quan và nhanh chóng về các sự kiện trong nước và quốc tế.',
                'admin_id' => 1
            ],
            [
                'setting_key' => 'home_meta_key',
                'setting_value' => 'báo điện tử, tin tức, thông tin, thời sự, kinh tế, công nghệ, thể thao, giải trí',
                'admin_id' => 1
            ]
        ];

        foreach ($settings as $setting) {
            News_Setting::updateOrCreate(
                ['setting_key' => $setting['setting_key']],
                $setting
            );
        }

        $this->command->info('News settings created successfully!');
    }
}
