# Hướng dẫn sử dụng hệ thống phân quyền Admin

## Tổng quan

Hệ thống phân quyền được xây dựng dựa trên thư viện **Spatie Permission** cho Laravel, cho phép quản lý chi tiết quyền truy cập của từng admin user.

## Cấu trúc phân quyền

### 1. Roles (Vai trò)

-   **Super Admin**: Toàn quyền hệ thống, không thể bị thay đổi quyền
-   **Admin**: Quản lý nội dung và người dùng (trừ phân quyền)
-   **Editor**: Chỉ quản lý nội dung

### 2. Permissions (Quyền)

Mỗi module có các quyền cơ bản:

#### Dashboard

-   `dashboard.view` - Xem dashboard

#### Tin tức (News)

-   `news.view` - Xem danh sách tin tức
-   `news.create` - Tạo tin tức mới
-   `news.edit` - Chỉnh sửa tin tức
-   `news.delete` - Xóa tin tức
-   `news.config` - Cấu hình module tin tức

#### Banner

-   `banner.view` - Xem danh sách banner
-   `banner.create` - Tạo banner mới
-   `banner.edit` - Chỉnh sửa banner
-   `banner.delete` - Xóa banner
-   `banner.group` - Quản lý nhóm banner

#### Danh mục (Category)

-   `category.view` - Xem danh mục
-   `category.create` - Tạo danh mục
-   `category.edit` - Chỉnh sửa danh mục
-   `category.delete` - Xóa danh mục

#### Video

-   `video.view` - Xem video
-   `video.create` - Tạo video
-   `video.edit` - Chỉnh sửa video
-   `video.delete` - Xóa video

#### Người dùng (User)

-   `user.view` - Xem người dùng thường
-   `user.create` - Tạo người dùng
-   `user.edit` - Chỉnh sửa người dùng
-   `user.delete` - Xóa người dùng

#### Quản lý Admin (User Admin)

-   `user_admin.view` - Xem admin users
-   `user_admin.create` - Tạo admin user
-   `user_admin.edit` - Chỉnh sửa admin user
-   `user_admin.delete` - Xóa admin user
-   `user_admin.toggle_status` - Thay đổi trạng thái admin

#### Bình luận (Comment)

-   `comment.view` - Xem bình luận
-   `comment.create` - Tạo bình luận
-   `comment.edit` - Chỉnh sửa bình luận
-   `comment.delete` - Xóa bình luận

#### Thống kê (Chart)

-   `chart.view` - Xem biểu đồ thống kê

#### Cấu hình (Config)

-   `config.view` - Xem cấu hình
-   `config.edit` - Chỉnh sửa cấu hình

#### Phân quyền (Permissions)

-   `permissions.view` - Xem trang phân quyền
-   `permissions.create` - Tạo quyền mới
-   `permissions.edit` - Chỉnh sửa quyền
-   `permissions.delete` - Xóa quyền
-   `permissions.assign` - Phân quyền cho user

## Cách sử dụng

### 1. Truy cập trang phân quyền

-   Đăng nhập với tài khoản Super Admin
-   Vào menu **Quản lý người dùng** > **Phân quyền**
-   URL: `/admin/permissions`

### 2. Phân quyền cho Admin User

1. Click nút **"Phân quyền cho Admin"**
2. Chọn Admin User cần phân quyền
3. Có 2 cách phân quyền:
    - **Chọn vai trò**: Tự động cấp quyền theo vai trò
    - **Chọn quyền cụ thể**: Tùy chỉnh từng quyền riêng lẻ

### 3. Kiểm tra quyền

-   Truy cập `/admin/test-permissions` để kiểm tra quyền của user hiện tại
-   Xem ma trận phân quyền trong trang quản lý

## Sử dụng trong Code

### 1. Middleware

```php
// Áp dụng cho route
Route::get('/admin/news', [NewsController::class, 'index'])
    ->middleware('permission:news.view');

// Áp dụng cho controller
public function __construct()
{
    $this->middleware('permission:news.view')->only(['index']);
    $this->middleware('permission:news.create')->only(['create', 'store']);
}
```

### 2. Blade Templates

```blade
{{-- Kiểm tra quyền trong view --}}
@can('news.create')
    <a href="{{ route('admin.news.create') }}">Tạo tin tức</a>
@endcan

@cannot('news.delete')
    <p>Bạn không có quyền xóa tin tức</p>
@endcannot

{{-- Kiểm tra vai trò --}}
@role('super_admin')
    <p>Chỉ Super Admin mới thấy</p>
@endrole
```

### 3. Controller

```php
// Kiểm tra quyền trong controller
if (auth()->user()->can('news.edit')) {
    // Cho phép chỉnh sửa
}

// Kiểm tra vai trò
if (auth()->user()->hasRole('admin')) {
    // Logic cho admin
}

// Lấy tất cả quyền của user
$permissions = auth()->user()->getAllPermissions();
```

## Cấu hình mặc định

### Super Admin (ID: 1)

-   Có tất cả quyền
-   Không thể bị thay đổi quyền
-   Được tạo tự động khi chạy seeder

### Admin Role

-   Có hầu hết quyền trừ:
    -   `user_admin.create`, `user_admin.delete`
    -   `permissions.*`
    -   `config.edit`

### Editor Role

-   Chỉ có quyền quản lý nội dung:
    -   `dashboard.view`
    -   `news.*` (trừ delete)
    -   `banner.*` (trừ delete)
    -   `category.*` (trừ delete)
    -   `video.*` (trừ delete)
    -   `comment.view`, `comment.edit`

## Lệnh hữu ích

```bash
# Chạy seeder tạo permissions và roles
php artisan db:seed --class=PermissionSeeder

# Xem danh sách routes
php artisan route:list --name=admin.permissions

# Clear cache permissions
php artisan permission:cache-reset
```

## Lưu ý quan trọng

1. **Super Admin (ID: 1)** không bao giờ bị hạn chế quyền
2. Chỉ Super Admin mới có thể truy cập trang phân quyền
3. Khi tạo admin user mới, cần phân quyền thủ công
4. Permissions được cache, có thể cần clear cache sau khi thay đổi
5. Middleware `permission` sẽ redirect về trang trước với thông báo lỗi nếu không có quyền

## Troubleshooting

### Lỗi "Undefined method 'can'"

-   Đảm bảo User model đã use trait `HasRoles`
-   Kiểm tra middleware đã được đăng ký trong Kernel

### Không thể truy cập trang phân quyền

-   Đảm bảo user có quyền `permissions.view`
-   Kiểm tra routes đã được đăng ký đúng

### Permissions không hoạt động

-   Chạy `php artisan permission:cache-reset`
-   Kiểm tra database có đầy đủ bảng permissions, roles, model_has_permissions, model_has_roles

## Mở rộng

Để thêm permissions mới:

1. Thêm vào `PermissionSeeder.php`
2. Chạy lại seeder hoặc tạo migration
3. Cập nhật middleware trong controller
4. Thêm kiểm tra quyền trong view

Ví dụ thêm module mới:

```php
// Trong PermissionSeeder
'gallery' => ['view', 'create', 'edit', 'delete'],

// Trong controller
$this->middleware('permission:gallery.view')->only(['index']);

// Trong view
@can('gallery.create')
    <a href="{{ route('admin.gallery.create') }}">Tạo gallery</a>
@endcan
```
