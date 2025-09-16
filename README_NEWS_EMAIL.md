# 📧 Hệ Thống Gửi Email Tin Tức

## Tổng Quan

Hệ thống gửi email tin tức cho phép admin chọn nhiều tin tức và gửi email đến danh sách người đăng ký thông qua cronjob.

## Tính Năng Chính

### 🎯 Cho Admin

-   **Chọn tin tức**: Sử dụng Select2 để tìm kiếm và chọn nhiều tin tức
-   **Template email**: Chọn template email có sẵn hoặc tùy chỉnh tiêu đề
-   **Cronjob**: Email được gửi dần dần qua hệ thống queue
-   **Lịch sử**: Theo dõi các email đã gửi và trạng thái
-   **Thời gian trễ**: Thiết lập thời gian trễ trước khi bắt đầu gửi

### 📊 Danh Sách Email

-   **Quản lý**: Danh sách email lưu trong bảng `emaillist`
-   **Trạng thái**: Chỉ gửi đến email có `is_show = 1`
-   **Thứ tự**: Sắp xếp theo `show_order`

## Cấu Trúc Hệ Thống

### Models

```
Modules/Admin/Models/
├── EmailList.php           # Quản lý danh sách email
├── EmailListSend.php       # Lịch sử gửi email
└── EmailTemplate.php       # Template email
```

### Controllers

```
Modules/Admin/Controllers/
└── NewsEmailController.php # Controller chính
```

### Jobs & Commands

```
Modules/Admin/Jobs/
└── SendNewsEmailJob.php    # Job xử lý gửi email

app/Console/Commands/
├── ProcessNewsEmailQueue.php # Command xử lý queue
└── SendNewsEmailCommand.php  # Command gửi trực tiếp
```

### Views

```
Modules/Admin/Views/news-email/
├── index.blade.php         # Form gửi email
├── history.blade.php       # Lịch sử gửi
└── unsubscribe.blade.php   # Trang hủy đăng ký
```

## Cài Đặt

### 1. Chạy Migration & Seeder

```bash
# Tạo template email mẫu
php artisan db:seed --class=NewsEmailTemplateSeeder
```

### 2. Cấu Hình Queue

Trong file `.env`:

```
QUEUE_CONNECTION=database
```

Chạy migration cho queue:

```bash
php artisan queue:table
php artisan migrate
```

### 3. Cấu Hình Email

Trong file `.env`:

```
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="WebNews"
```

### 4. Cấu Hình Cronjob

Thêm vào crontab:

```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## Sử Dụng

### 1. Qua Web Interface

1. **Truy cập trang gửi email**:

    ```
    /admin/gui-email-tin-tuc
    ```

2. **Chọn tin tức**: Sử dụng Select2 để tìm và chọn tin tức

3. **Chọn template**: Chọn template email có sẵn

4. **Tùy chỉnh** (tùy chọn):

    - Tiêu đề email tùy chỉnh
    - Thời gian trễ (1-60 phút)

5. **Gửi email**: Nhấn "Tạo công việc gửi email"

### 2. Qua Command Line

**Gửi email với tham số**:

```bash
php artisan news-email:send \
  --news=1,2,3 \
  --template=1 \
  --subject="Tin tức hot tuần này" \
  --delay=5 \
  --admin="Admin Name"
```

**Xử lý queue thủ công**:

```bash
php artisan news-email:process --timeout=300 --sleep=3
```

## Routes

### Admin Routes (Cần xác thực)

```php
/admin/gui-email-tin-tuc                    # Form gửi email
/admin/gui-email-tin-tuc/gui-email          # Xử lý gửi
/admin/gui-email-tin-tuc/api/tin-tuc-select2 # API Select2
/admin/gui-email-tin-tuc/lich-su            # Lịch sử gửi
```

### Public Routes

```php
/admin/huy-dang-ky-email                    # Hủy đăng ký
```

## Template Variables

Template email hỗ trợ các biến sau:

### Thông Tin Người Dùng

-   `@{{ user_name }}` - Tên người dùng
-   `@{{ user_email }}` - Email người dùng

### Thông Tin Công Ty

-   `@{{ company_name }}` - Tên công ty
-   `@{{ site_url }}` - URL website

### Thông Tin Thời Gian

-   `@{{ current_date }}` - Ngày hiện tại (d/m/Y)
-   `@{{ current_year }}` - Năm hiện tại

### Nội Dung Email

-   `@{{ news_content }}` - Nội dung tin tức (tự động tạo)
-   `@{{ news_count }}` - Số lượng tin tức

### Liên Kết

-   `@{{ unsubscribe_url }}` - Link hủy đăng ký

## Cấu Trúc Bảng Database

### Bảng `emaillist`

```sql
CREATE TABLE `emaillist` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `show_order` int(11) NOT NULL DEFAULT 1,
  `is_show` tinyint(1) NOT NULL DEFAULT 1,
  `admin_id` int(11) NOT NULL,
  `admin_full_name` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
);
```

### Bảng `emaillist_send`

```sql
CREATE TABLE `emaillist_send` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `template_id` varchar(50) NOT NULL,
  `mail_sent` mediumtext NOT NULL,
  `mail_to` mediumtext NOT NULL,
  `title` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `content` mediumtext NOT NULL,
  `show_order` float NOT NULL,
  `is_show` tinyint(4) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` int(11) NOT NULL,
  PRIMARY KEY (`id`)
);
```

## Monitoring & Logging

### 1. Log Files

-   `storage/logs/laravel.log` - Log chung
-   `storage/logs/news-email-cron.log` - Log cronjob

### 2. Xem Queue Status

```bash
# Xem số job trong queue
php artisan queue:status

# Xem failed jobs
php artisan queue:failed
```

### 3. Database Monitoring

```sql
-- Kiểm tra lịch sử gửi email
SELECT * FROM emaillist_send ORDER BY created_at DESC LIMIT 10;

-- Kiểm tra danh sách email active
SELECT COUNT(*) FROM emaillist WHERE is_show = 1;
```

## Troubleshooting

### 1. Email Không Được Gửi

-   Kiểm tra cấu hình SMTP trong `.env`
-   Kiểm tra queue có chạy không: `php artisan queue:work`
-   Xem log lỗi: `tail -f storage/logs/laravel.log`

### 2. Cronjob Không Chạy

-   Kiểm tra crontab: `crontab -l`
-   Chạy thủ công: `php artisan schedule:run`
-   Kiểm tra log: `cat storage/logs/news-email-cron.log`

### 3. Template Không Hiển Thị Đúng

-   Kiểm tra biến template có đúng format: `@{{ variable_name }}`
-   Kiểm tra template có active không
-   Xem preview template trong admin

## Performance Tips

### 1. Tối Ưu Queue

-   Sử dụng Redis thay vì database cho queue trong production
-   Thiết lập multiple queue workers
-   Giới hạn số email gửi cùng lúc

### 2. Email Delivery

-   Sử dụng email service như SendGrid, Mailgun
-   Thiết lập delay giữa các email để tránh spam
-   Monitor bounce rate và unsubscribe rate

### 3. Database

-   Index các cột `email`, `is_show`, `created_at`
-   Cleanup log cũ định kỳ
-   Phân trang khi hiển thị lịch sử

## Security

### 1. CSRF Protection

-   Tất cả form đều có CSRF token
-   API routes được bảo vệ

### 2. Input Validation

-   Validate email addresses
-   Sanitize HTML content
-   Rate limiting cho API

### 3. Permission

-   Chỉ admin mới có quyền gửi email
-   Log tất cả hoạt động gửi email
-   Kiểm tra quyền trước khi thực hiện

## Mở Rộng

### 1. Thêm Tính Năng

-   Personalization nâng cao
-   A/B testing cho subject
-   Segment email list
-   Email analytics

### 2. Integration

-   Webhook cho email events
-   API cho external systems
-   Social media integration
-   Newsletter subscription form

### 3. UI/UX

-   Drag & drop email builder
-   Preview email trên mobile
-   Real-time email status
-   Better email statistics
