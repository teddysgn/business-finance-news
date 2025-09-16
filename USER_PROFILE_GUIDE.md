# Hướng dẫn sử dụng chức năng quản lý thông tin cá nhân

## Tổng quan

Hệ thống đã được tích hợp chức năng quản lý thông tin cá nhân cho người dùng với các tính năng:

-   Cập nhật thông tin cá nhân
-   Đổi mật khẩu
-   Quản lý avatar
-   Xem lịch sử đọc tin tức

## Cấu trúc file

### 1. Views

-   `Modules/User/Views/profile.blade.php` - Trang quản lý thông tin cá nhân

### 2. Controllers

-   `Modules/User/Controllers/UserController.php` - Controller xử lý các chức năng

### 3. Routes

-   `Modules/User/Routes/web.php` - Định nghĩa routes

### 4. JavaScript

-   `public/js/reading-history.js` - Quản lý lịch sử đọc trong localStorage

## Các chức năng chính

### 1. Quản lý thông tin cá nhân

#### Routes

```php
// Hiển thị trang profile
Route::get('/profile', [UserController::class, 'showProfile'])->name('user.profile');

// Cập nhật thông tin (AJAX)
Route::post('/user/update-profile', [UserController::class, 'updateProfileAjax'])->name('user.update-profile');
```

#### Controller Methods

```php
public function showProfile()
{
    $user = Auth::user();
    return view('User::profile', compact('user'));
}

public function updateProfileAjax(Request $request)
{
    $request->validate([
        'full_name' => 'required|string|max:255',
        'phone'     => 'nullable|string|max:20',
        'address'   => 'nullable|string|max:255',
    ]);

    try {
        $user = Auth::user();
        $user->full_name = $request->full_name;
        $user->phone     = $request->phone;
        $user->address   = $request->address;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật thông tin thành công'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi cập nhật thông tin'
        ], 500);
    }
}
```

### 2. Đổi mật khẩu

#### Routes

```php
// Đổi mật khẩu (AJAX)
Route::post('/user/update-password', [UserController::class, 'updatePasswordAjax'])->name('user.update-password');
```

#### Controller Method

```php
public function updatePasswordAjax(Request $request)
{
    $request->validate([
        'current_password' => 'required',
        'password'         => 'required|string|min:8|confirmed',
    ]);

    try {
        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không chính xác'
            ], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật mật khẩu thành công'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi cập nhật mật khẩu'
        ], 500);
    }
}
```

### 3. Quản lý Avatar

#### Routes

```php
// Cập nhật avatar
Route::post('/user/update-avatar', [UserController::class, 'updateAvatar'])->name('user.update-avatar');

// Xóa avatar
Route::post('/user/remove-avatar', [UserController::class, 'removeAvatar'])->name('user.remove-avatar');
```

#### Controller Methods

```php
public function updateAvatar(Request $request)
{
    $request->validate([
        'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    try {
        $user = Auth::user();

        // Delete old avatar if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        // Store new avatar
        $avatarPath = $request->file('avatar')->store('avatars', 'public');

        $user->avatar = $avatarPath;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật avatar thành công',
            'avatar_url' => Storage::url($avatarPath)
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi cập nhật avatar'
        ], 500);
    }
}

public function removeAvatar(Request $request)
{
    try {
        $user = Auth::user();

        // Delete avatar file if exists
        if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
            Storage::disk('public')->delete($user->avatar);
        }

        $user->avatar = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Xóa avatar thành công'
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi xóa avatar'
        ], 500);
    }
}
```

### 4. Lịch sử đọc tin tức

#### Routes

```php
// Lấy lịch sử đọc
Route::get('/user/reading-history', [UserController::class, 'getReadingHistory'])->name('user.reading-history');
```

#### Controller Method

```php
public function getReadingHistory(Request $request)
{
    try {
        $ids = $request->get('ids', []);

        if (empty($ids)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        // Convert string to array if needed
        if (is_string($ids)) {
            $ids = explode(',', $ids);
        }

        // Filter valid IDs
        $ids = array_filter($ids, function($id) {
            return is_numeric($id) && $id > 0;
        });

        if (empty($ids)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $news = News::whereIn('id', $ids)
                   ->where('is_show', 1)
                   ->orderBy('created_at', 'desc')
                   ->get(['id', 'title', 'friendly_link', 'num_view', 'created_at']);

        return response()->json([
            'success' => true,
            'data' => $news
        ]);
    } catch (Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Có lỗi xảy ra khi tải lịch sử đọc'
        ], 500);
    }
}
```

## JavaScript Reading History

### Class ReadingHistory

File `public/js/reading-history.js` cung cấp class để quản lý lịch sử đọc:

```javascript
class ReadingHistory {
    constructor() {
        this.storageKey = 'readingHistory';
        this.maxHistory = 50; // Giới hạn số lượng tin tức
    }

    // Thêm tin tức vào lịch sử
    addToHistory(newsId) { ... }

    // Lấy danh sách ID tin tức
    getHistory() { ... }

    // Xóa tin tức khỏi lịch sử
    removeFromHistory(newsId) { ... }

    // Xóa toàn bộ lịch sử
    clearHistory() { ... }

    // Kiểm tra ID hợp lệ
    isValidId(id) { ... }

    // Lấy số lượng tin tức
    getCount() { ... }

    // Kiểm tra tin tức đã đọc
    isRead(newsId) { ... }
}
```

### Cách sử dụng

```javascript
// Khởi tạo
window.readingHistory = new ReadingHistory();

// Thêm tin tức vào lịch sử
window.readingHistory.addToHistory(123);

// Lấy lịch sử đọc
const history = window.readingHistory.getHistory();

// Kiểm tra tin tức đã đọc
const isRead = window.readingHistory.isRead(123);
```

## Tích hợp vào trang tin tức

### 1. Thêm meta tag vào trang chi tiết tin tức

Trong `Modules/News/Views/Detail.blade.php`:

```php
@push('meta')
    <meta name="news-id" content="{{ $news['detail']->id }}">
@endpush
```

### 2. Include script reading-history.js

```php
@section('js')
    <script src="{{ asset('js/detail.js') }}"></script>
    <script src="{{ asset('js/reading-history.js') }}"></script>
@endsection
```

### 3. Auto-save reading history

Script sẽ tự động thêm tin tức vào lịch sử sau 3 giây khi user xem trang chi tiết:

```javascript
$(document).ready(function () {
    const newsId = $('meta[name="news-id"]').attr("content");
    if (newsId && window.readingHistory.isValidId(newsId)) {
        setTimeout(() => {
            window.readingHistory.addToHistory(newsId);
        }, 3000);
    }
});
```

## Giao diện người dùng

### Trang Profile (`/profile`)

-   **Profile Overview**: Hiển thị avatar, tên, email, role, status
-   **Personal Information**: Form cập nhật thông tin cá nhân
-   **Reading History**: Bảng hiển thị lịch sử đọc với phân trang
-   **Change Password Modal**: Modal đổi mật khẩu

### Tính năng UI

-   **Responsive Design**: Tương thích mobile và desktop
-   **Real-time Validation**: Kiểm tra form trước khi submit
-   **SweetAlert Notifications**: Thông báo đẹp mắt
-   **Avatar Preview**: Xem trước ảnh trước khi upload
-   **Pagination**: Phân trang cho lịch sử đọc

## Bảo mật

### 1. Authentication

-   Tất cả routes đều được bảo vệ bởi middleware `auth`
-   Chỉ user đã đăng nhập mới có thể truy cập

### 2. Validation

-   Server-side validation cho tất cả input
-   Client-side validation cho UX tốt hơn
-   File upload validation (kích thước, định dạng)

### 3. CSRF Protection

-   Tất cả form đều có CSRF token
-   AJAX requests sử dụng meta tag CSRF

## Testing

### File test: `test-user-profile.html`

File test này cung cấp giao diện để test các chức năng:

1. **Test Reading History**: Thêm/xóa/xem lịch sử đọc
2. **Test Profile Functions**: Cập nhật thông tin, đổi mật khẩu
3. **Test Avatar Upload**: Upload/xóa avatar
4. **Mock API Responses**: Xem response mẫu

### Cách sử dụng test file

1. Mở file `test-user-profile.html` trong browser
2. Test các chức năng bằng cách click các button
3. Xem console để kiểm tra localStorage
4. Kiểm tra SweetAlert notifications

## Troubleshooting

### Lỗi thường gặp

1. **Avatar không hiển thị**

    - Kiểm tra đường dẫn Storage::url()
    - Đảm bảo file tồn tại trong storage/app/public/avatars

2. **Reading history không lưu**

    - Kiểm tra localStorage có được enable không
    - Xem console có lỗi JavaScript không

3. **API không response**
    - Kiểm tra routes có đúng không
    - Kiểm tra middleware auth
    - Xem Laravel logs

### Debug

```javascript
// Debug reading history
console.log("Reading History:", window.readingHistory.getHistory());
console.log("History Count:", window.readingHistory.getCount());

// Debug localStorage
console.log("localStorage:", localStorage.getItem("readingHistory"));
```

## Cập nhật và bảo trì

### Thêm tính năng mới

1. Thêm method vào `ReadingHistory` class
2. Thêm route và controller method
3. Cập nhật UI trong profile view
4. Test và debug

### Backup và restore

```javascript
// Backup reading history
const backup = localStorage.getItem("readingHistory");

// Restore reading history
localStorage.setItem("readingHistory", backup);
```

## Kết luận

Hệ thống quản lý thông tin cá nhân đã được tích hợp đầy đủ với:

-   Giao diện đẹp mắt và responsive
-   Chức năng đầy đủ và bảo mật
-   Lịch sử đọc tin tức thông minh
-   Dễ dàng mở rộng và bảo trì

Để sử dụng, user chỉ cần truy cập `/profile` sau khi đăng nhập.
