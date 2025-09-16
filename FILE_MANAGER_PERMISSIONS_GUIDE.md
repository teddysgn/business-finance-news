# File Manager Permissions Guide

## Tổng quan

File Manager đã được tích hợp hệ thống phân quyền để đảm bảo an toàn và kiểm soát truy cập. Hệ thống sử dụng Spatie Laravel Permission package.

## Các Permission được định nghĩa

### 1. file_manager.view

-   **Mô tả**: Quyền xem danh sách files và folders
-   **Áp dụng cho**: Tất cả các role (super_admin, admin, editor)
-   **Routes**: GET `/admin/quan-ly-tep`

### 2. file_manager.upload

-   **Mô tả**: Quyền upload files
-   **Áp dụng cho**: super_admin, admin, editor
-   **Routes**: POST `/admin/quan-ly-tep/tai-len`

### 3. file_manager.create_folder

-   **Mô tả**: Quyền tạo folder mới
-   **Áp dụng cho**: super_admin, admin, editor
-   **Routes**: POST `/admin/quan-ly-tep/tao-thu-muc`

### 4. file_manager.delete

-   **Mô tả**: Quyền xóa files và folders
-   **Áp dụng cho**: super_admin, admin
-   **Routes**: DELETE `/admin/quan-ly-tep/xoa`

### 5. file_manager.rename

-   **Mô tả**: Quyền đổi tên files và folders
-   **Áp dụng cho**: super_admin, admin
-   **Routes**: PUT `/admin/quan-ly-tep/doi-ten`

## Phân quyền theo Role

### Super Admin

-   Có tất cả quyền: view, upload, create_folder, delete, rename
-   Có thể quản lý toàn bộ file system

### Admin

-   Có tất cả quyền: view, upload, create_folder, delete, rename
-   Có thể quản lý toàn bộ file system

### Editor

-   Chỉ có quyền: view, upload, create_folder
-   Không thể xóa hoặc đổi tên files/folders
-   Phù hợp cho việc upload và tổ chức files

## Cài đặt và Chạy Permissions

### 1. Chạy Seeder

```bash
php artisan db:seed --class=FileManagerPermissionSeeder
```

### 2. Hoặc chạy lại toàn bộ PermissionSeeder

```bash
php artisan db:seed --class=PermissionSeeder
```

### 3. Clear cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
```

## Kiểm tra Permissions

### 1. Kiểm tra trong Controller

```php
// Kiểm tra quyền trong controller
if (auth()->user()->can('file_manager.upload')) {
    // User có quyền upload
}

// Hoặc sử dụng middleware
$this->middleware('permission:file_manager.upload')->only(['upload']);
```

### 2. Kiểm tra trong Blade Views

```php
@can('file_manager.upload')
    <button>Upload Files</button>
@endcan

@can('file_manager.delete')
    <button>Delete File</button>
@endcan
```

### 3. Kiểm tra trong JavaScript

```javascript
// Gửi request và kiểm tra response
fetch("/admin/quan-ly-tep/tai-len", {
    method: "POST",
    // ... data
}).then((response) => {
    if (response.status === 403) {
        // Không có quyền
        Swal.fire(
            "Lỗi",
            "Bạn không có quyền thực hiện hành động này!",
            "error"
        );
    }
});
```

## Cấu trúc Routes với Permissions

```php
Route::prefix('quan-ly-tep')->middleware('permission:file_manager.view')->group(function () {
    Route::get('/', [FileManagerController::class, 'index'])->name('admin.file-manager.index');
    Route::get('/thong-tin-tep', [FileManagerController::class, 'getFileInfo'])->name('admin.file-manager.file-info');

    // Upload files - requires upload permission
    Route::post('/tai-len', [FileManagerController::class, 'upload'])
        ->name('admin.file-manager.upload')
        ->middleware('permission:file_manager.upload');

    // Create folder - requires create_folder permission
    Route::post('/tao-thu-muc', [FileManagerController::class, 'createFolder'])
        ->name('admin.file-manager.create-folder')
        ->middleware('permission:file_manager.create_folder');

    // Delete file/folder - requires delete permission
    Route::delete('/xoa', [FileManagerController::class, 'delete'])
        ->name('admin.file-manager.delete')
        ->middleware('permission:file_manager.delete');

    // Rename file/folder - requires rename permission
    Route::put('/doi-ten', [FileManagerController::class, 'rename'])
        ->name('admin.file-manager.rename')
        ->middleware('permission:file_manager.rename');
});
```

## Middleware trong Controller

```php
public function __construct()
{
    $this->middleware('auth');

    // Apply permission middleware to specific methods
    $this->middleware('permission:file_manager.view')->only(['index', 'getFiles', 'getFileInfo']);
    $this->middleware('permission:file_manager.upload')->only(['upload']);
    $this->middleware('permission:file_manager.create_folder')->only(['createFolder']);
    $this->middleware('permission:file_manager.delete')->only(['delete']);
    $this->middleware('permission:file_manager.rename')->only(['rename']);
}
```

## UI/UX với Permissions

### 1. Ẩn/Hiện Elements

-   Upload button chỉ hiển thị khi có quyền `file_manager.upload`
-   Create folder button chỉ hiển thị khi có quyền `file_manager.create_folder`
-   Delete và Rename buttons chỉ hiển thị khi có quyền tương ứng

### 2. Error Handling

-   Khi không có quyền, hiển thị thông báo lỗi rõ ràng
-   Sử dụng SweetAlert2 để hiển thị thông báo
-   Redirect về trang trước nếu cần thiết

### 3. Sidebar Navigation

-   File Manager menu chỉ hiển thị khi có quyền `file_manager.view`

## Testing

### 1. Test với các Role khác nhau

```bash
# Test với Super Admin
php artisan tinker
$user = User::find(1); // Super Admin
auth()->login($user);

# Test với Editor
$user = User::find(3); // Editor
auth()->login($user);
```

### 2. Test API Endpoints

```bash
# Test view permission
curl -X GET /admin/quan-ly-tep

# Test upload permission
curl -X POST /admin/quan-ly-tep/tai-len

# Test delete permission
curl -X DELETE /admin/quan-ly-tep/xoa
```

### 3. Test UI Elements

-   Mở file `test-file-manager-permissions.html` để test giao diện
-   Kiểm tra các buttons hiển thị/ẩn theo permission

## Troubleshooting

### 1. Permission không hoạt động

-   Kiểm tra đã chạy seeder chưa
-   Clear cache: `php artisan cache:clear`
-   Kiểm tra user có role đúng không

### 2. Middleware không hoạt động

-   Kiểm tra middleware đã đăng ký trong `app/Http/Kernel.php`
-   Kiểm tra route có middleware đúng không

### 3. UI không ẩn/hiện đúng

-   Kiểm tra Blade directives `@can` có đúng syntax không
-   Kiểm tra permission name có đúng không

## Security Considerations

1. **Server-side Validation**: Luôn kiểm tra permission ở server-side
2. **Client-side UI**: Chỉ ẩn/hiện UI, không dựa vào client-side để bảo mật
3. **Logging**: Log các hoạt động quan trọng
4. **File Access**: Kiểm tra quyền truy cập file trước khi thực hiện operations

## Future Enhancements

1. **Folder-level Permissions**: Phân quyền theo từng folder
2. **File Type Restrictions**: Giới hạn loại file theo permission
3. **Size Limits**: Giới hạn kích thước file theo role
4. **Audit Trail**: Ghi log chi tiết các hoạt động
