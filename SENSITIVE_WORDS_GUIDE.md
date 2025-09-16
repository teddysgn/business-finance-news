# Hướng dẫn quản lý Từ khóa Nhạy cảm

## Tổng quan

Tính năng quản lý từ khóa nhạy cảm cho phép admin quản lý danh sách các từ ngữ nhạy cảm để tự động kiểm duyệt bình luận. Hệ thống sẽ tự động phát hiện và xử lý các bình luận chứa từ khóa nhạy cảm.

## Tính năng chính

### 1. **Quản lý từ khóa**

-   ✅ Xem danh sách từ khóa nhạy cảm
-   ✅ Thêm từ khóa mới
-   ✅ Chỉnh sửa từ khóa
-   ✅ Xóa từ khóa
-   ✅ Bật/tắt từ khóa
-   ✅ Bulk delete (xóa hàng loạt)

### 2. **Import từ khóa**

-   ✅ Import danh sách từ khóa từ text
-   ✅ Tự động bỏ qua từ khóa trùng lặp
-   ✅ Validation từ khóa hợp lệ

### 3. **Tìm kiếm và lọc**

-   ✅ Tìm kiếm theo từ khóa hoặc mô tả
-   ✅ Lọc theo trạng thái (đang hoạt động/đã tắt)
-   ✅ Sắp xếp theo nhiều tiêu chí

### 4. **Thống kê**

-   ✅ Tổng số từ khóa
-   ✅ Số từ khóa đang hoạt động
-   ✅ Số từ khóa đã tắt

## Cấu trúc Database

### Bảng `sensitive_words`

```sql
CREATE TABLE `sensitive_words` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `word` varchar(255) NOT NULL UNIQUE,
  `description` text NULL,
  `is_active` boolean NOT NULL DEFAULT true,
  `created_by` bigint UNSIGNED NULL,
  `updated_by` bigint UNSIGNED NULL,
  `created_at` timestamp NULL,
  `updated_at` timestamp NULL,
  PRIMARY KEY (`id`),
  INDEX `idx_word` (`word`),
  INDEX `idx_is_active` (`is_active`),
  INDEX `idx_created_by` (`created_by`),
  INDEX `idx_updated_by` (`updated_by`),
  FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
);
```

## Cấu trúc Files

### 1. **Models**

-   `app/Models/SensitiveWord.php` - Model quản lý từ khóa nhạy cảm
-   `app/Models/Comment.php` - Cập nhật để sử dụng từ khóa từ database

### 2. **Controllers**

-   `Modules/Admin/Controllers/CommentController.php` - Thêm methods quản lý từ khóa

### 3. **Views**

-   `Modules/Admin/Views/comment/index.blade.php` - Thêm tab navigation
-   `Modules/Admin/Views/comment/sensitive-words.blade.php` - Giao diện quản lý từ khóa

### 4. **JavaScript**

-   `public/js/sensitive-words.js` - Xử lý AJAX và tương tác

### 5. **Routes**

-   `Modules/Admin/Routes/web.php` - Thêm routes cho quản lý từ khóa

### 6. **Database**

-   `database/migrations/2025_01_25_000000_create_sensitive_words_table.php`
-   `database/seeders/SensitiveWordSeeder.php`

## Cách sử dụng

### 1. **Truy cập trang quản lý**

1. Đăng nhập vào admin panel
2. Vào menu "Quản lý Bình luận"
3. Click tab "Từ khóa Nhạy cảm"

### 2. **Thêm từ khóa mới**

1. Click nút "Thêm từ khóa"
2. Điền thông tin:
    - **Từ khóa**: Từ ngữ nhạy cảm (bắt buộc)
    - **Mô tả**: Mô tả về từ khóa (tùy chọn)
    - **Trạng thái**: Bật/tắt từ khóa
3. Click "Lưu"

### 3. **Chỉnh sửa từ khóa**

1. Click icon "Chỉnh sửa" bên cạnh từ khóa
2. Thay đổi thông tin cần thiết
3. Click "Lưu"

### 4. **Bật/tắt từ khóa**

1. Click icon "Toggle" bên cạnh từ khóa
2. Từ khóa sẽ được bật/tắt ngay lập tức

### 5. **Xóa từ khóa**

1. Click icon "Xóa" bên cạnh từ khóa
2. Xác nhận xóa trong modal
3. Click "Xóa"

### 6. **Import từ khóa**

1. Click nút "Import"
2. Nhập danh sách từ khóa (mỗi từ một dòng)
3. Click "Import"
4. Hệ thống sẽ thông báo số từ khóa đã import thành công

### 7. **Bulk delete**

1. Chọn các từ khóa cần xóa
2. Click "Xóa" trong bulk actions
3. Xác nhận xóa

## API Endpoints

### 1. **Lấy danh sách từ khóa**

```
GET /admin/binh-luan/tu-khoa-nhay-cam
```

### 2. **Thêm từ khóa**

```
POST /admin/binh-luan/tu-khoa-nhay-cam
Body: {
    word: string (required),
    description: string (optional),
    is_active: boolean (optional)
}
```

### 3. **Cập nhật từ khóa**

```
PUT /admin/binh-luan/tu-khoa-nhay-cam/{id}
Body: {
    word: string (required),
    description: string (optional),
    is_active: boolean (optional)
}
```

### 4. **Xóa từ khóa**

```
DELETE /admin/binh-luan/tu-khoa-nhay-cam/{id}
```

### 5. **Bật/tắt từ khóa**

```
POST /admin/binh-luan/tu-khoa-nhay-cam/{id}/doi-trang-thai
```

### 6. **Bulk delete**

```
DELETE /admin/binh-luan/tu-khoa-nhay-cam/xoa-hang-loat
Body: {
    ids: array
}
```

### 7. **Import từ khóa**

```
POST /admin/binh-luan/tu-khoa-nhay-cam/import
Body: {
    words: string (required)
}
```

## Tích hợp với Comment System

### 1. **Auto Moderation**

-   Comment được kiểm tra tự động khi submit
-   Từ khóa nhạy cảm được detect từ database
-   Status comment được set dựa trên số lượng từ nhạy cảm:
    -   `approved`: Không có từ nhạy cảm
    -   `pending`: Có ít từ nhạy cảm (< 3)
    -   `spam`: Nhiều từ nhạy cảm (>= 3)

### 2. **Cache System**

-   Từ khóa nhạy cảm được cache trong 1 giờ
-   Cache được clear khi có thay đổi từ khóa
-   Tối ưu performance cho việc detect từ khóa

### 3. **Priority System**

-   Từ khóa nhạy cảm được set priority:
    -   `high`: Có từ nhạy cảm
    -   `low`: Không có từ nhạy cảm

## Validation Rules

### 1. **Từ khóa**

-   Required
-   Max 255 ký tự
-   Unique (case insensitive)
-   Không được trùng với từ khóa khác

### 2. **Mô tả**

-   Optional
-   Max 1000 ký tự

### 3. **Import**

-   Required
-   Mỗi từ khóa trên một dòng
-   Tự động bỏ qua từ khóa trùng lặp
-   Tự động bỏ qua từ khóa quá dài (>255 ký tự)

## Security Features

### 1. **CSRF Protection**

-   Tất cả requests đều có CSRF token
-   Laravel tự động validate CSRF

### 2. **Input Validation**

-   Server-side validation bắt buộc
-   Sanitize input trước khi lưu
-   Escape output khi hiển thị

### 3. **Access Control**

-   Chỉ admin mới có quyền truy cập
-   Middleware auth và role check

## Performance Optimization

### 1. **Database Indexes**

-   Index trên `word` để tìm kiếm nhanh
-   Index trên `is_active` để lọc nhanh
-   Index trên `created_by`, `updated_by`

### 2. **Cache Strategy**

-   Cache từ khóa nhạy cảm trong 1 giờ
-   Clear cache khi có thay đổi
-   Giảm database queries

### 3. **AJAX Loading**

-   Load dữ liệu qua AJAX
-   Không reload trang khi thao tác
-   Smooth user experience

## Troubleshooting

### 1. **Từ khóa không được detect**

-   Kiểm tra cache có được clear chưa
-   Kiểm tra từ khóa có đúng format không
-   Kiểm tra trạng thái từ khóa có active không

### 2. **Import không thành công**

-   Kiểm tra format text input
-   Kiểm tra từ khóa có quá dài không
-   Kiểm tra có từ khóa trùng lặp không

### 3. **Performance chậm**

-   Kiểm tra database indexes
-   Kiểm tra cache configuration
-   Kiểm tra số lượng từ khóa trong database

## Tùy chỉnh

### 1. **Thay đổi thời gian cache**

```php
// Trong SensitiveWord model
cache(['sensitive_words' => $words], 3600); // 1 giờ
```

### 2. **Thay đổi validation rules**

```php
// Trong CommentController
$request->validate([
    'word' => 'required|string|max:255',
    'description' => 'nullable|string|max:1000',
]);
```

### 3. **Thay đổi UI**

-   Chỉnh sửa file `sensitive-words.blade.php`
-   Chỉnh sửa file `sensitive-words.js`
-   Tùy chỉnh CSS classes

## Migration và Seeding

### 1. **Chạy migration**

```bash
php artisan migrate
```

### 2. **Chạy seeder**

```bash
php artisan db:seed --class=SensitiveWordSeeder
```

### 3. **Clear cache**

```bash
php artisan cache:clear
```

## Monitoring và Logging

### 1. **Log từ khóa được detect**

-   Log trong `storage/logs/laravel.log`
-   Thông tin: comment ID, từ khóa detect, thời gian

### 2. **Monitor performance**

-   Track thời gian detect từ khóa
-   Track số lượng từ khóa trong cache
-   Track database queries

### 3. **Alert khi có vấn đề**

-   Alert khi cache miss
-   Alert khi detect quá nhiều từ nhạy cảm
-   Alert khi import thất bại
