# Hướng dẫn tích hợp Google OAuth

## Bước 1: Cài đặt Laravel Socialite

Chạy lệnh sau để cài đặt Laravel Socialite:

```bash
composer require laravel/socialite
```

## Bước 2: Cấu hình Google OAuth

### 2.1. Tạo Google OAuth App

1. Vào [Google Cloud Console](https://console.cloud.google.com/)
2. Tạo project mới hoặc chọn project có sẵn
3. Vào "APIs & Services" > "Credentials"
4. Click "Create Credentials" > "OAuth 2.0 Client IDs"
5. Chọn "Web application"
6. Điền thông tin:
    - **Name**: Tên ứng dụng của bạn
    - **Authorized JavaScript origins**: `http://localhost` (cho development)
    - **Authorized redirect URIs**: `http://localhost/auth/google/callback`
7. Lưu lại Client ID và Client Secret

### 2.2. Cấu hình .env

Thêm các dòng sau vào file `.env`:

```env
GOOGLE_CLIENT_ID=your_google_client_id_here
GOOGLE_CLIENT_SECRET=your_google_client_secret_here
GOOGLE_REDIRECT=http://localhost/auth/google/callback
```

## Bước 3: Chạy Migration

Chạy lệnh sau để tạo các cột cần thiết cho Google OAuth:

```bash
php artisan migrate
```

## Bước 4: Cấu hình Service Provider

### 4.1. Thêm Socialite Service Provider

Trong file `config/app.php`, thêm vào phần `providers`:

```php
Laravel\Socialite\SocialiteServiceProvider::class,
```

### 4.2. Thêm Socialite Facade

Trong file `config/app.php`, thêm vào phần `aliases`:

```php
'Socialite' => Laravel\Socialite\Facades\Socialite::class,
```

## Bước 5: Kiểm tra Routes

Chạy lệnh sau để kiểm tra routes đã được đăng ký:

```bash
php artisan route:list | findstr google
```

Bạn sẽ thấy:

-   `GET /auth/google` - Route để redirect đến Google
-   `GET /auth/google/callback` - Route để xử lý callback từ Google

## Bước 6: Test chức năng

1. Vào trang đăng nhập: `http://localhost/dang-nhap`
2. Click vào nút Google (biểu tượng Google màu đỏ)
3. Đăng nhập bằng tài khoản Google
4. Kiểm tra xem có được redirect về trang chủ không

## Các file đã được cập nhật

### 1. `composer.json`

-   Thêm `"laravel/socialite": "^5.11"`

### 2. `Modules/User/Models/User.php`

-   Thêm `google_id` và `google_avatar` vào `$fillable`
-   Thêm methods `isGoogleUser()` và `getGoogleAvatar()`

### 3. `Modules/User/Controllers/AuthController.php`

-   Thêm import `use Laravel\Socialite\Facades\Socialite;`
-   Thêm methods:
    -   `redirectToGoogle()` - Redirect đến Google OAuth
    -   `handleGoogleCallback()` - Xử lý callback từ Google

### 4. `Modules/User/Routes/web.php`

-   Thêm routes:
    -   `GET /auth/google` → `google.login`
    -   `GET /auth/google/callback` → `google.callback`

### 5. `Modules/User/Views/auth/login.blade.php`

-   Cập nhật nút Google để sử dụng route thực tế

### 6. `database/migrations/2025_06_30_114608_add_google_oauth_to_user_table.php`

-   Migration để thêm cột `google_id` và `google_avatar`

## Lưu ý quan trọng

1. **Bảo mật**: Đảm bảo Client Secret được bảo mật và không commit vào git
2. **HTTPS**: Trong production, sử dụng HTTPS cho redirect URI
3. **Error Handling**: Code đã có xử lý lỗi cơ bản
4. **User Merge**: Nếu user đã tồn tại với email Google, sẽ link tài khoản Google vào tài khoản hiện có

## Troubleshooting

### Lỗi "Class not found"

-   Chạy `composer dump-autoload`
-   Kiểm tra Socialite đã được cài đặt: `composer show laravel/socialite`

### Lỗi "Invalid redirect URI"

-   Kiểm tra redirect URI trong Google Cloud Console
-   Đảm bảo URI trong .env khớp với URI trong Google Console

### Lỗi "Access denied"

-   Kiểm tra Client ID và Client Secret trong .env
-   Đảm bảo Google+ API đã được enable trong Google Cloud Console

## Tính năng bổ sung có thể thêm

1. **Avatar tự động**: Sử dụng Google avatar làm avatar mặc định
2. **Email verification**: Tự động verify email cho Google users
3. **Profile sync**: Đồng bộ thông tin profile từ Google
4. **Disconnect Google**: Cho phép user ngắt kết nối Google account
