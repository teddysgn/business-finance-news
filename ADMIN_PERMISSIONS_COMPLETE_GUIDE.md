# Hướng Dẫn Hệ Thống Phân Quyền Admin - Hoàn Chỉnh

## Tổng Quan

Hệ thống phân quyền đã được cập nhật hoàn chỉnh với 91 quyền cho tất cả các module.

## Danh Sách Quyền Hiện Có (91 quyền)

### 1. Dashboard (1 quyền)

-   `dashboard.view` - Xem dashboard

### 2. News (8 quyền)

-   `news.view` - Xem tin tức
-   `news.create` - Tạo tin tức mới
-   `news.edit` - Chỉnh sửa tin tức
-   `news.delete` - Xóa tin tức
-   `news.config` - Cấu hình tin tức
-   `news.bulk_delete` - Xóa hàng loạt
-   `news.toggle_featured` - Đánh dấu nổi bật
-   `news.export` - Xuất file

### 3. Banner (6 quyền)

-   `banner.view` - Xem banner
-   `banner.create` - Tạo banner mới
-   `banner.edit` - Chỉnh sửa banner
-   `banner.delete` - Xóa banner
-   `banner.group` - Quản lý nhóm banner
-   `banner.toggle_status` - Thay đổi trạng thái

### 4. Category (5 quyền)

-   `category.view` - Xem danh mục
-   `category.create` - Tạo danh mục mới
-   `category.edit` - Chỉnh sửa danh mục
-   `category.delete` - Xóa danh mục
-   `category.toggle_status` - Thay đổi trạng thái

### 5. Video (6 quyền)

-   `video.view` - Xem video
-   `video.create` - Tạo video mới
-   `video.edit` - Chỉnh sửa video
-   `video.delete` - Xóa video
-   `video.toggle_status` - Thay đổi trạng thái
-   `video.toggle_featured` - Đánh dấu nổi bật

### 6. User (7 quyền)

-   `user.view` - Xem người dùng
-   `user.create` - Tạo người dùng mới
-   `user.edit` - Chỉnh sửa người dùng
-   `user.delete` - Xóa người dùng
-   `user.export` - Xuất file
-   `user.update_status` - Cập nhật trạng thái
-   `user.bulk_delete` - Xóa hàng loạt

### 7. User Admin (5 quyền)

-   `user_admin.view` - Xem admin
-   `user_admin.create` - Tạo admin mới
-   `user_admin.edit` - Chỉnh sửa admin
-   `user_admin.delete` - Xóa admin
-   `user_admin.toggle_status` - Thay đổi trạng thái

### 8. Comment (12 quyền)

-   `comment.view` - Xem bình luận
-   `comment.create` - Tạo bình luận
-   `comment.edit` - Chỉnh sửa bình luận
-   `comment.delete` - Xóa bình luận
-   `comment.approve` - Phê duyệt bình luận
-   `comment.reject` - Từ chối bình luận
-   `comment.spam` - Đánh dấu spam
-   `comment.bulk_approve` - Phê duyệt hàng loạt
-   `comment.bulk_reject` - Từ chối hàng loạt
-   `comment.bulk_delete` - Xóa hàng loạt
-   `comment.export` - Xuất file
-   `comment.auto_moderation` - Tự động kiểm duyệt

### 9. Sensitive Words (7 quyền)

-   `sensitive_words.view` - Xem từ khóa nhạy cảm
-   `sensitive_words.create` - Tạo từ khóa mới
-   `sensitive_words.edit` - Chỉnh sửa từ khóa
-   `sensitive_words.delete` - Xóa từ khóa
-   `sensitive_words.toggle_status` - Thay đổi trạng thái
-   `sensitive_words.bulk_delete` - Xóa hàng loạt
-   `sensitive_words.import` - Import từ khóa

### 10. Chart (1 quyền)

-   `chart.view` - Xem thống kê

### 11. Config (4 quyền)

-   `config.view` - Xem cấu hình
-   `config.edit` - Chỉnh sửa cấu hình
-   `config.test_smtp` - Test SMTP
-   `config.test_email` - Test Email

### 12. Permissions (5 quyền)

-   `permissions.view` - Xem phân quyền
-   `permissions.create` - Tạo quyền mới
-   `permissions.edit` - Chỉnh sửa quyền
-   `permissions.delete` - Xóa quyền
-   `permissions.assign` - Phân quyền

### 13. File Manager (5 quyền)

-   `file_manager.view` - Xem file manager
-   `file_manager.upload` - Tải lên file
-   `file_manager.create_folder` - Tạo thư mục
-   `file_manager.delete` - Xóa file/thư mục
-   `file_manager.rename` - Đổi tên file/thư mục

### 14. Email Template (8 quyền)

-   `email_template.view` - Xem template email
-   `email_template.create` - Tạo template mới
-   `email_template.edit` - Chỉnh sửa template
-   `email_template.delete` - Xóa template
-   `email_template.preview` - Xem trước template
-   `email_template.toggle_status` - Thay đổi trạng thái
-   `email_template.test_smtp` - Test SMTP
-   `email_template.test_email` - Test Email

### 15. News Email (4 quyền)

-   `news_email.view` - Xem email tin tức
-   `news_email.send` - Gửi email tin tức
-   `news_email.history` - Lịch sử gửi email
-   `news_email.unsubscribe` - Hủy đăng ký email

### 16. Tags (7 quyền)

-   `tags.view` - Xem thẻ tag
-   `tags.create` - Tạo thẻ mới
-   `tags.edit` - Chỉnh sửa thẻ
-   `tags.delete` - Xóa thẻ
-   `tags.toggle_status` - Thay đổi trạng thái
-   `tags.search` - Tìm kiếm thẻ
-   `tags.popular` - Thẻ phổ biến

## Các Lệnh Artisan Hữu Ích

### 1. Cấp tất cả quyền cho user

```bash
php artisan admin:assign-all-permissions admin@gmail.com
```

### 2. Kiểm tra quyền của user

```bash
php artisan admin:check-user-permissions admin@gmail.com
```

### 3. Đảm bảo super_admin có tất cả quyền

```bash
php artisan admin:ensure-super-admin-permissions
```

### 4. Cập nhật quyền hệ thống

```bash
php artisan admin:update-permissions
```

### 5. Chạy seeder quyền

```bash
php artisan db:seed --class=PermissionSeeder
```

## Vai Trò Mặc Định

### 1. Super Admin

-   Có tất cả 91 quyền (mặc định)
-   Có thể quản lý tất cả module
-   Có thể phân quyền cho admin khác
-   Luôn tự động có tất cả quyền mới được thêm vào hệ thống

### 2. Admin

-   Có hầu hết quyền (trừ quản lý admin và permissions)
-   Không thể tạo/sửa/xóa admin khác
-   Không thể quản lý permissions

### 3. Editor

-   Chỉ có quyền quản lý nội dung
-   Không thể xóa, không thể quản lý user
-   Không thể truy cập cấu hình hệ thống

## Cách Sử Dụng Trong Code

### 1. Kiểm tra quyền trong Controller

```php
if (auth()->user()->can('news.create')) {
    // Có quyền tạo tin tức
}

if (auth()->user()->hasRole('admin')) {
    // Có vai trò admin
}
```

### 2. Middleware trong Route

```php
Route::middleware(['auth', 'permission:news.view'])->group(function () {
    Route::get('/news', [NewsController::class, 'index']);
});
```

### 3. Kiểm tra trong Blade View

```php
@can('news.create')
    <button>Tạo tin tức mới</button>
@endcan

@role('admin')
    <div>Nội dung chỉ dành cho admin</div>
@endrole
```

## Trạng Thái Hiện Tại

✅ **User admin@gmail.com đã được cấp đầy đủ 91 quyền**

-   Vai trò: super_admin
-   Tổng quyền: 91 quyền
-   Có thể truy cập tất cả module và chức năng

✅ **Super Admin role luôn có tất cả quyền**

-   Tự động cấp tất cả quyền mới cho super_admin
-   Ma trận phân quyền hiển thị "Có" cho tất cả quyền của super_admin
-   Không còn quyền nào hiển thị "Không" cho super_admin

## Kiểm Tra

1. Đăng nhập với tài khoản admin@gmail.com
2. Vào trang Admin > Permissions
3. Kiểm tra cột "Super Admin" trong ma trận phân quyền - tất cả phải hiển thị "Có"
4. Kiểm tra modal "Phân quyền cho Admin" hiển thị đầy đủ 91 quyền
5. Test các chức năng admin để đảm bảo hoạt động bình thường

## Lưu Ý

-   User admin@gmail.com hiện có quyền cao nhất trong hệ thống
-   Super Admin role luôn tự động có tất cả quyền (kể cả quyền mới)
-   Có thể sử dụng lệnh `admin:assign-all-permissions` để cấp quyền cho user khác
-   Có thể sử dụng lệnh `admin:ensure-super-admin-permissions` để đảm bảo super_admin có tất cả quyền
-   Hệ thống phân quyền đã được tích hợp đầy đủ với middleware và view
