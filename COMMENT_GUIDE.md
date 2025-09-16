# Hướng dẫn sử dụng tính năng Comment

## Tổng quan

Tính năng comment cho phép người dùng bình luận trên các bài viết tin tức với các tính năng:

-   Gửi comment qua AJAX
-   Lưu thông tin người dùng vào localStorage
-   Tự động điền thông tin cho lần comment tiếp theo
-   Hiển thị thông báo với SweetAlert
-   Tự động kiểm duyệt comment

## Cấu trúc Database

### Bảng `comments`

```sql
CREATE TABLE `comments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `post_id` bigint UNSIGNED DEFAULT NULL,
  `news_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `user_avatar` varchar(255) DEFAULT NULL,
  `content` text NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `priority` varchar(20) NOT NULL DEFAULT 'low',
  `sensitive_words` json DEFAULT NULL,
  `likes` int UNSIGNED NOT NULL DEFAULT 0,
  `replies` int UNSIGNED NOT NULL DEFAULT 0,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(500) DEFAULT NULL,
  `parent_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
);
```

## Các file đã tạo/cập nhật

### 1. Controller

-   `Modules/News/Controllers/NewsController.php` - Thêm method `submitComment()`

### 2. Routes

-   `Modules/News/Routes/web.php` - Thêm route `POST /news/comment`

### 3. Views

-   `Modules/News/Views/Detail.blade.php` - Cập nhật form comment và hiển thị comments
-   `Modules/Master/Views/Master.blade.php` - Thêm SweetAlert2

### 4. JavaScript

-   `public/js/comment.js` - Class CommentManager xử lý AJAX và localStorage

## Cách sử dụng

### 1. Form Comment

Form comment được hiển thị trong trang chi tiết tin tức với các trường:

-   **Nội dung**: Textarea cho nội dung comment (tối thiểu 10 ký tự)
-   **Họ tên**: Input text cho tên người comment
-   **Email**: Input email cho email người comment
-   **Lưu thông tin**: Checkbox để lưu thông tin vào localStorage

### 2. Tính năng localStorage

-   Khi user check vào "Lưu thông tin", thông tin họ tên và email sẽ được lưu vào localStorage
-   Lần sau khi user vào trang, thông tin sẽ được tự động điền
-   Nếu user bỏ check, thông tin sẽ bị xóa khỏi localStorage

### 3. AJAX Submission

-   Comment được gửi qua AJAX không reload trang
-   Hiển thị loading state khi đang gửi
-   Hiển thị thông báo thành công/lỗi với SweetAlert
-   Tự động refresh trang sau khi gửi thành công

### 4. Validation

-   **Server-side**: Validation trong Controller với các rule:

    -   `news_id`: required, exists in news table
    -   `user_name`: required, max 255 characters
    -   `user_email`: required, valid email, max 255 characters
    -   `content`: required, min 10 characters, max 2000 characters

-   **Client-side**: HTML5 validation với required attributes

### 5. Auto Moderation

Comment được tự động kiểm duyệt dựa trên:

-   **Từ nhạy cảm**: Tự động detect các từ nhạy cảm
-   **Status**:
    -   `approved`: Comment sạch
    -   `pending`: Có ít từ nhạy cảm
    -   `spam`: Nhiều từ nhạy cảm
    -   `rejected`: Bị từ chối

## API Endpoints

### POST /news/comment

Gửi comment mới

**Request:**

```json
{
    "news_id": 1,
    "user_name": "Nguyễn Văn A",
    "user_email": "nguyenvana@email.com",
    "content": "Nội dung bình luận",
    "save_info": true
}
```

**Response Success:**

```json
{
    "success": true,
    "message": "Bình luận đã được gửi thành công! Bình luận sẽ được hiển thị sau khi được duyệt.",
    "comment": {
        "id": 1,
        "user_name": "Nguyễn Văn A",
        "user_email": "nguyenvana@email.com",
        "content": "Nội dung bình luận",
        "status": "approved",
        "created_at": "20/01/2024 10:30"
    }
}
```

**Response Error:**

```json
{
    "success": false,
    "message": "Có lỗi xảy ra khi gửi bình luận",
    "errors": {
        "content": ["Nội dung bình luận phải có ít nhất 10 ký tự"]
    }
}
```

## Hiển thị Comments

### Trong Detail.blade.php

Comments được hiển thị với:

-   Avatar người comment
-   Tên và thời gian
-   Nội dung comment
-   Số lượt thích và nút trả lời
-   Comments con (replies) nếu có

### Chỉ hiển thị comments đã được approved

```php
$data['comments'] = \App\Models\Comment::where('news_id', $data['detail']->id)
    ->where('status', \App\Models\Comment::STATUS_APPROVED)
    ->whereNull('parent_id')
    ->with('replies')
    ->orderBy('created_at', 'desc')
    ->get();
```

## Quản lý Comments

### Admin Panel

Comments có thể được quản lý trong admin panel:

-   Xem danh sách comments
-   Duyệt/từ chối comments
-   Đánh dấu spam
-   Xóa comments
-   Bulk actions

### Auto Moderation

-   Tự động detect từ nhạy cảm
-   Tự động set priority và status
-   Có thể bật/tắt auto moderation

## Tùy chỉnh

### Thêm từ nhạy cảm

Chỉnh sửa trong `App\Models\Comment`:

```php
public static $sensitiveWords = [
    'tệ',
    'vô nghĩa',
    'rác rưởi',
    // Thêm từ mới vào đây
];
```

### Thay đổi validation rules

Chỉnh sửa trong method `submitComment()` của `NewsController`:

```php
$request->validate([
    'content' => 'required|string|min:5|max:1000', // Thay đổi min/max
    // Thêm rules khác
]);
```

### Tùy chỉnh SweetAlert

Chỉnh sửa trong `public/js/comment.js`:

```javascript
this.showAlert("success", "Thành công!", data.message, {
    timer: 5000, // Thay đổi thời gian hiển thị
    showConfirmButton: true, // Hiển thị nút confirm
});
```

## Troubleshooting

### Lỗi CSRF Token

Đảm bảo có meta tag CSRF trong layout:

```html
<meta name="csrf-token" content="{{ csrf_token() }}" />
```

### Lỗi Route không tìm thấy

Kiểm tra route đã được đăng ký:

```bash
php artisan route:list | grep comment
```

### Lỗi JavaScript

Kiểm tra console browser để xem lỗi JavaScript
Đảm bảo file `public/js/comment.js` tồn tại và được load

### Lỗi Database

Kiểm tra migration đã chạy:

```bash
php artisan migrate
```

## Bảo mật

### CSRF Protection

-   Sử dụng CSRF token cho tất cả requests
-   Laravel tự động validate CSRF token

### Input Validation

-   Server-side validation bắt buộc
-   Sanitize input trước khi lưu database
-   Escape output khi hiển thị

### Rate Limiting

Có thể thêm rate limiting để tránh spam:

```php
// Trong route
Route::post('/news/comment', [NewsController::class, 'submitComment'])
    ->middleware('throttle:5,1'); // Tối đa 5 requests/phút
```

### Spam Protection

-   Auto moderation với từ nhạy cảm
-   IP tracking
-   User agent tracking
-   Có thể tích hợp reCAPTCHA
