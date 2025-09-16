# Hướng dẫn quản lý dữ liệu Demo cho hệ thống Tin tức

## 🎯 Tổng quan

Hệ thống News Demo cung cấp dữ liệu mẫu với:

-   **20 Tags** đa dạng theo chủ đề
-   **8 Nhóm tin tức** chính (Thời sự, Kinh tế, Công nghệ, Thể thao, Giải trí, Sức khỏe, Giáo dục, Du lịch)
-   **50 Bài viết tin tức** với nội dung tiếng Việt
-   **Tags ngẫu nhiên** được gắn cho mỗi bài viết
-   **Hình ảnh demo** thống nhất

## 🚀 Sử dụng Commands

### Tạo dữ liệu demo mới

```bash
php artisan news:demo
```

### Xóa dữ liệu cũ và tạo mới

```bash
php artisan news:demo --clean
```

### Chạy từng seeder riêng lẻ

```bash
# Chỉ tạo tags
php artisan db:seed --class=TagsDemoSeeder

# Chỉ tạo nhóm tin tức
php artisan db:seed --class=NewsGroupDemoSeeder

# Chỉ tạo tin tức (cần có nhóm tin và tags trước)
php artisan db:seed --class=NewsDemoSeeder
```

## 📊 Cấu trúc dữ liệu Demo

### Tags (20 tags)

-   **Nóng** (#ef4444) - Tin nóng, tin tức hot trong ngày
-   **Độc quyền** (#dc2626) - Tin tức độc quyền, độc đáo
-   **Mới nhất** (#16a34a) - Cập nhật tin tức mới nhất
-   **Thời sự** (#2563eb) - Tin tức thời sự chính trị
-   **Kinh tế** (#0891b2) - Tin tức về kinh tế, tài chính
-   **Xã hội** (#7c3aed) - Tin tức xã hội, đời sống
-   **Công nghệ** (#059669) - Tin tức về công nghệ, khoa học
-   **Thể thao** (#ea580c) - Tin tức thể thao, thành tích
-   **Giải trí** (#ec4899) - Tin tức giải trí, showbiz
-   **Sức khỏe** (#14b8a6) - Tin tức y tế, sức khỏe
-   **Giáo dục** (#8b5cf6) - Tin tức giáo dục, đào tạo
-   **Du lịch** (#10b981) - Tin tức du lịch, khám phá
-   **Quốc tế** (#6366f1) - Tin tức quốc tế, thế giới
-   **Văn hóa** (#f59e0b) - Tin tức văn hóa, nghệ thuật
-   **Môi trường** (#22c55e) - Tin tức về môi trường, khí hậu
-   **Pháp luật** (#374151) - Tin tức pháp luật, luật pháp
-   **Ô tô** (#6b7280) - Tin tức về ô tô, xe cộ
-   **Bất động sản** (#fbbf24) - Tin tức bất động sản, nhà đất
-   **Startup** (#f97316) - Tin tức startup, khởi nghiệp
-   **Blockchain** (#8b5cf6) - Tin tức blockchain, crypto

### Nhóm tin tức (8 groups)

1. **Thời sự** - Tin tức thời sự trong nước và quốc tế
2. **Kinh tế** - Tin tức kinh tế, tài chính, thị trường
3. **Công nghệ** - Tin tức công nghệ, khoa học kỹ thuật
4. **Thể thao** - Tin tức thể thao trong nước và quốc tế
5. **Giải trí** - Tin tức giải trí, showbiz, văn hóa
6. **Sức khỏe** - Tin tức y tế, sức khỏe cộng đồng
7. **Giáo dục** - Tin tức giáo dục, đào tạo
8. **Du lịch** - Tin tức du lịch, khám phá địa điểm

### Tin tức (50 articles)

-   Tiêu đề được tạo theo template phù hợp với từng chủ đề
-   Nội dung 3-5 đoạn văn với Faker tiếng Việt
-   20% bài viết được đánh dấu "Nổi bật"
-   Lượt xem ngẫu nhiên từ 100-10,000
-   Mỗi bài viết được gắn 1-3 tags ngẫu nhiên
-   Tất cả đều sử dụng ảnh demo.png

## 🔧 Cấu hình và tùy chỉnh

### Thay đổi số lượng tin tức

Sửa file `database/seeders/NewsDemoSeeder.php`, dòng:

```php
// Create 50 demo news articles
for ($i = 1; $i <= 50; $i++) {
```

### Thêm nhóm tin tức mới

Sửa file `database/seeders/NewsGroupDemoSeeder.php`, thêm vào mảng `$newsGroups`.

### Thêm tags mới

Sửa file `database/seeders/TagsDemoSeeder.php`, thêm vào mảng `$tags`.

### Thay đổi template tiêu đề

Sửa file `database/seeders/NewsDemoSeeder.php`, mảng `$contentTemplates`.

## 📁 Files liên quan

-   `app/Console/Commands/CreateNewsDemo.php` - Artisan command chính
-   `database/seeders/TagsDemoSeeder.php` - Seeder tạo tags
-   `database/seeders/NewsGroupDemoSeeder.php` - Seeder tạo nhóm tin
-   `database/seeders/NewsDemoSeeder.php` - Seeder tạo tin tức
-   `public/uploads/demo.png` - Ảnh demo cho tin tức

## 🔗 Admin Panel

Sau khi tạo dữ liệu demo, bạn có thể truy cập:

-   **Quản lý tin tức**: `/admin/news`
-   **Quản lý danh mục**: `/admin/category`
-   **Cấu hình tin tức**: `/admin/news/config`
-   **Quản lý tags**: `/admin/tags`

## ⚠️ Lưu ý

1. **Backup dữ liệu**: Luôn backup database trước khi chạy `--clean`
2. **Ảnh demo**: File `demo.png` sẽ được tạo tự động nếu chưa có
3. **Friendly URLs**: Hệ thống tự động tạo friendly_link cho SEO
4. **Tags relationship**: Tags được liên kết với tin tức qua pivot table
5. **Permissions**: Đảm bảo user có quyền truy cập admin panel

## 🐛 Troubleshooting

### Lỗi "Column not found"

-   Chạy migration: `php artisan migrate`
-   Kiểm tra cấu trúc database khớp với model

### Lỗi "Class not found"

-   Chạy: `php artisan dump-autoload`
-   Kiểm tra namespace trong seeders

### Ảnh demo không hiển thị

-   Kiểm tra thư mục `public/uploads/` có quyền ghi
-   Verify file `demo.png` tồn tại

## 📝 Changelog

-   **v1.0**: Tạo command và seeders cơ bản
-   **v1.1**: Thêm tags demo và relationship
-   **v1.2**: Cải thiện nội dung tiếng Việt
-   **v1.3**: Thêm ảnh demo tự động
