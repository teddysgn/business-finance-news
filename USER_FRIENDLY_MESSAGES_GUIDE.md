# Hướng Dẫn Sử Dụng Thông Báo Thân Thiện Với Người Dùng

## Tổng Quan

Dự án đã được cập nhật với các thông báo validation và hệ thống thân thiện hơn với người dùng. Các thông báo này giúp người dùng hiểu rõ hơn về lỗi và cách khắc phục.

## Các File Đã Cập Nhật

### 1. `resources/lang/vi/validation.php`

-   **Thông báo validation chung**: Đã được cập nhật để thân thiện hơn
-   **Thông báo tùy chỉnh**: Thêm các thông báo cụ thể cho từng trường
-   **Tên trường**: Cập nhật tên các trường để dễ hiểu hơn

### 2. `resources/lang/vi/auth.php`

-   **Thông báo đăng nhập**: Thân thiện hơn khi đăng nhập thất bại
-   **Thông báo đăng xuất**: Thông báo lịch sự khi đăng xuất
-   **Thông báo đăng ký**: Hướng dẫn rõ ràng sau khi đăng ký
-   **Thông báo xác thực email**: Hướng dẫn kiểm tra email

### 3. `resources/lang/vi/passwords.php`

-   **Đặt lại mật khẩu**: Thông báo rõ ràng về quá trình đặt lại
-   **Token hết hạn**: Giải thích về liên kết không hợp lệ
-   **Email không tồn tại**: Thông báo thân thiện khi không tìm thấy email

### 4. `resources/lang/vi/messages.php` (Mới)

-   **Thông báo thành công**: Các thông báo khi thao tác thành công
-   **Thông báo lỗi**: Các thông báo lỗi thân thiện
-   **Thông báo cảnh báo**: Các cảnh báo quan trọng
-   **Thông báo thông tin**: Các thông báo hướng dẫn
-   **Thông báo xác nhận**: Các câu hỏi xác nhận
-   **Văn bản nút**: Tên các nút thân thiện
-   **Tên đối tượng**: Tên các đối tượng trong hệ thống

## Cách Sử Dụng

### 1. Sử Dụng Thông Báo Validation

```php
// Trong controller
$request->validate([
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email',
    'password' => 'required|min:8|confirmed',
]);
```

Các thông báo sẽ tự động hiển thị thân thiện:

-   "Vui lòng nhập họ tên của bạn."
-   "Email này đã được đăng ký, vui lòng sử dụng email khác."
-   "Mật khẩu phải có ít nhất 8 ký tự."

### 2. Sử Dụng Thông Báo Chung

```php
// Trong controller
return redirect()->back()->with('success', __('messages.success.created', ['item' => __('messages.items.user')]));

// Hoặc
return redirect()->back()->with('error', __('messages.error.not_found', ['item' => __('messages.items.news')]));
```

### 3. Sử Dụng Trong Blade Templates

```blade
{{-- Hiển thị thông báo thành công --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

{{-- Hiển thị thông báo lỗi --}}
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

{{-- Hiển thị lỗi validation --}}
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

### 4. Sử Dụng Trong JavaScript

```javascript
// Xác nhận xóa
if (
    confirm(
        '{{ __("messages.confirm.delete", ["item" => __("messages.items.user")]) }}'
    )
) {
    // Thực hiện xóa
}

// Thông báo thành công
Swal.fire({
    title: "Thành công!",
    text: '{{ __("messages.success.updated", ["item" => __("messages.items.profile")]) }}',
    icon: "success",
});
```

## Các Thông Báo Chính

### Thông Báo Thành Công

-   `messages.success.created` - Tạo thành công
-   `messages.success.updated` - Cập nhật thành công
-   `messages.success.deleted` - Xóa thành công
-   `messages.success.saved` - Lưu thành công

### Thông Báo Lỗi

-   `messages.error.not_found` - Không tìm thấy
-   `messages.error.unauthorized` - Không có quyền
-   `messages.error.validation_failed` - Lỗi validation
-   `messages.error.server_error` - Lỗi hệ thống

### Thông Báo Cảnh Báo

-   `messages.warning.confirm_delete` - Xác nhận xóa
-   `messages.warning.unsaved_changes` - Thay đổi chưa lưu
-   `messages.warning.session_expired` - Phiên hết hạn

### Thông Báo Thông Tin

-   `messages.info.loading` - Đang tải
-   `messages.info.no_data` - Không có dữ liệu
-   `messages.info.required_fields` - Trường bắt buộc

## Tùy Chỉnh Thêm

### Thêm Thông Báo Mới

1. **Thêm vào file validation.php**:

```php
'custom' => [
    'field_name' => [
        'rule_name' => 'Thông báo tùy chỉnh cho trường này.',
    ],
],
```

2. **Thêm vào file messages.php**:

```php
'success' => [
    'custom_action' => ':item đã được xử lý thành công!',
],
```

### Thêm Tên Đối Tượng Mới

```php
'items' => [
    'new_item' => 'tên tiếng Việt của đối tượng',
],
```

## Lưu Ý

1. **Tính nhất quán**: Sử dụng cùng một phong cách thông báo trong toàn bộ ứng dụng
2. **Ngắn gọn**: Thông báo nên ngắn gọn nhưng đầy đủ thông tin
3. **Hướng dẫn**: Cung cấp hướng dẫn cụ thể khi có thể
4. **Thân thiện**: Sử dụng ngôn ngữ thân thiện, tránh thuật ngữ kỹ thuật
5. **Đa ngôn ngữ**: Có thể mở rộng cho các ngôn ngữ khác

## Ví Dụ Thực Tế

### Trước (Thông báo cũ):

```
" :attribute không được bỏ trống."
" :attribute đã có trong cơ sở dữ liệu."
```

### Sau (Thông báo mới):

```
"Vui lòng nhập họ tên của bạn."
"Email này đã được đăng ký, vui lòng sử dụng email khác."
```

Các thông báo mới giúp người dùng hiểu rõ hơn về lỗi và biết cách khắc phục, từ đó cải thiện trải nghiệm người dùng.
