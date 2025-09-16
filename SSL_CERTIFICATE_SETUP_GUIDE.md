# Hướng dẫn cấu hình SSL Certificate cho Google OAuth

## Vấn đề

Khi sử dụng Google OAuth trong môi trường development với Laragon, có thể gặp lỗi SSL certificate do Laravel Socialite không thể verify SSL certificate của Google.

## Giải pháp

Đã cấu hình Guzzle riêng cho Socialite để sử dụng SSL certificate từ Laragon.

## Các file đã được tạo/cập nhật

### 1. `app/Providers/SocialiteServiceProvider.php`

-   Service provider tùy chỉnh cho Socialite
-   Cấu hình Guzzle client với SSL certificate

### 2. `app/Helpers/GuzzleHelper.php`

-   Helper class để tạo Guzzle client với SSL certificate
-   Các method để kiểm tra và test SSL connection

### 3. `config/socialite.php`

-   File cấu hình riêng cho Socialite
-   Cấu hình đường dẫn SSL certificate và timeout

### 4. `app/Console/Commands/TestSslCertificate.php`

-   Command để test SSL certificate configuration
-   Kiểm tra kết nối đến Google OAuth endpoints

### 5. `config/app.php`

-   Thêm `SocialiteServiceProvider` vào providers array

## Cấu hình

### 1. Thêm vào file `.env`

```env
# SSL Certificate Configuration
SSL_CERTIFICATE_PATH=C:\laragon\etc\ssl\cacert.pem

# Socialite Configuration
SOCIALITE_TIMEOUT=30
SOCIALITE_CONNECT_TIMEOUT=10
SOCIALITE_DEBUG=false
```

### 2. Kiểm tra SSL Certificate

Chạy command sau để test SSL certificate:

```bash
php artisan test:ssl-certificate
```

Kết quả mong đợi:

```
Testing SSL Certificate Configuration...
✅ SSL Certificate file exists: C:\laragon\etc\ssl\cacert.pem
✅ Successfully connected to Google OAuth endpoint
Response status: 200
✅ Successfully connected to Google+ API endpoint (401 is expected without token)
🎉 SSL Certificate configuration test completed successfully!
```

## Cách hoạt động

### 1. Custom Guzzle Client

-   Tạo Guzzle client với SSL certificate từ Laragon
-   Cấu hình timeout và connection timeout
-   Thêm User-Agent header

### 2. Socialite Extension

-   Extend Socialite driver 'google' với custom Guzzle client
-   Sử dụng GoogleProvider với custom client
-   Tự động áp dụng cho tất cả Google OAuth requests

### 3. Configuration Management

-   Sử dụng config file để quản lý cấu hình
-   Có thể thay đổi đường dẫn certificate qua .env
-   Debug mode để log các vấn đề SSL

## Troubleshooting

### Lỗi "SSL certificate not found"

```bash
# Kiểm tra file certificate có tồn tại không
php artisan test:ssl-certificate
```

### Lỗi "Connection timeout"

-   Tăng `SOCIALITE_TIMEOUT` và `SOCIALITE_CONNECT_TIMEOUT` trong .env
-   Kiểm tra kết nối internet

### Lỗi "Invalid certificate"

-   Đảm bảo đường dẫn certificate đúng
-   Kiểm tra file certificate có hợp lệ không
-   Có thể download certificate mới từ Laragon

### Lỗi "Class not found"

```bash
# Clear cache và reload autoload
php artisan config:clear
php artisan cache:clear
composer dump-autoload
```

## Production Environment

Trong production, có thể cần cấu hình khác:

### 1. Sử dụng system certificate

```env
SSL_CERTIFICATE_PATH=/etc/ssl/certs/ca-certificates.crt
```

### 2. Disable SSL verification (không khuyến khích)

```env
SSL_CERTIFICATE_PATH=false
```

### 3. Sử dụng custom certificate

```env
SSL_CERTIFICATE_PATH=/path/to/your/certificate.pem
```

## Testing

### 1. Test SSL Certificate

```bash
php artisan test:ssl-certificate
```

### 2. Test Google OAuth Flow

1. Vào trang đăng nhập: `/dang-nhap`
2. Click nút Google
3. Đăng nhập bằng Google account
4. Kiểm tra redirect về trang chủ

### 3. Debug Mode

Bật debug mode để log chi tiết:

```env
SOCIALITE_DEBUG=true
```

## Lưu ý quan trọng

1. **Bảo mật**: Không commit SSL certificate vào git
2. **Path**: Đảm bảo đường dẫn certificate đúng cho từng môi trường
3. **Permissions**: Đảm bảo PHP có quyền đọc file certificate
4. **Updates**: Cập nhật certificate định kỳ

## Tính năng bổ sung

### 1. Auto-detect certificate path

```php
// Trong GuzzleHelper
public static function autoDetectCertificatePath()
{
    $possiblePaths = [
        'C:\laragon\etc\ssl\cacert.pem',
        'C:\xampp\php\extras\ssl\cacert.pem',
        '/etc/ssl/certs/ca-certificates.crt',
    ];

    foreach ($possiblePaths as $path) {
        if (file_exists($path)) {
            return $path;
        }
    }

    return false;
}
```

### 2. Certificate validation

```php
// Kiểm tra certificate có hợp lệ không
public static function validateCertificate($path)
{
    $content = file_get_contents($path);
    return strpos($content, '-----BEGIN CERTIFICATE-----') !== false;
}
```

### 3. Fallback configuration

```php
// Sử dụng system certificate nếu custom certificate không có
$certPath = GuzzleHelper::getCertificatePath();
if (!file_exists($certPath)) {
    $certPath = false; // Use system certificate
}
```
