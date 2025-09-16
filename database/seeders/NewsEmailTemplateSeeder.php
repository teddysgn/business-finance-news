<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewsEmailTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kiểm tra xem đã có template tin tức chưa
        $existingTemplate = DB::table('template_email')
            ->where('slug', 'newsletter-template')
            ->first();

        if (!$existingTemplate) {
            DB::table('template_email')->insert([
                'title' => 'Template Bản Tin Email',
                'slug' => 'newsletter-template',
                'subject' => 'Bản tin tin tức mới nhất từ WebNews',
                'content' => $this->getEmailTemplateContent(),
                'is_active' => true,
                'created_by' => 1,
                'updated_by' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            echo "✅ Đã tạo template email tin tức mẫu!\n";
        } else {
            echo "ℹ️  Template email tin tức đã tồn tại.\n";
        }
    }

    /**
     * Nội dung template email
     */
    private function getEmailTemplateContent(): string
    {
        return '
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bản tin tin tức</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 16px;
            opacity: 0.9;
        }
        .content {
            padding: 30px 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
            color: #555;
        }
        .news-section {
            margin: 30px 0;
        }
        .news-count {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            margin-bottom: 25px;
            border-radius: 4px;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e9ecef;
        }
        .footer p {
            margin: 5px 0;
            font-size: 14px;
            color: #6c757d;
        }
        .unsubscribe {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #dee2e6;
        }
        .unsubscribe a {
            color: #6c757d;
            text-decoration: none;
            font-size: 12px;
        }
        .social-links {
            margin: 15px 0;
        }
        .social-links a {
            display: inline-block;
            margin: 0 5px;
            color: #667eea;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>📰 @{{ company_name }}</h1>
            <p>Bản tin tin tức mới nhất</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">
                <p>Xin chào <strong>@{{ user_name }}</strong>,</p>
                <p>Chúng tôi gửi đến bạn những tin tức mới nhất và thú vị nhất từ @{{ company_name }}.</p>
            </div>

            <div class="news-count">
                <p><strong>📊 Trong bản tin này:</strong> @{{ news_count }} tin tức được chọn lọc</p>
                <p><strong>📅 Ngày:</strong> @{{ current_date }}</p>
            </div>

            <!-- Nội dung tin tức sẽ được chèn vào đây -->
            <div class="news-section">
                @{{ news_content }}
            </div>

            <div style="text-align: center; margin: 30px 0; padding: 20px; background: #f8f9fa; border-radius: 8px;">
                <p style="margin: 0; color: #6c757d; font-size: 14px;">
                    💡 <strong>Mẹo:</strong> Nhấp vào tiêu đề tin tức để đọc bài viết đầy đủ trên website của chúng tôi.
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>@{{ company_name }}</strong></p>
            <p>Website: <a href="@{{ site_url }}" style="color: #667eea;">@{{ site_url }}</a></p>

            <div class="social-links">
                <p>Theo dõi chúng tôi:</p>
                <a href="#" title="Facebook">📘 Facebook</a>
                <a href="#" title="Twitter">🐦 Twitter</a>
                <a href="#" title="LinkedIn">💼 LinkedIn</a>
            </div>

            <p style="font-size: 12px; color: #adb5bd;">
                © @{{ current_year }} @{{ company_name }}. Tất cả quyền được bảo lưu.
            </p>

            <div class="unsubscribe">
                <p style="font-size: 12px;">
                    Bạn nhận được email này vì đã đăng ký nhận bản tin từ chúng tôi.<br>
                    <a href="@{{ unsubscribe_url }}">Hủy đăng ký</a> nếu không muốn nhận email này nữa.
                </p>
            </div>
        </div>
    </div>
</body>
</html>';
    }
}
