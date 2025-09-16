# Hướng dẫn Component Header Admin

## Tổng quan

Đã tách header thành component riêng để thống nhất giao diện header trong toàn bộ admin panel.

## Component được tạo

-   **File**: `Modules/Admin/Views/components/header.blade.php`
-   **Chức năng**: Header thống nhất cho tất cả trang admin

## Các tính năng của component

### 1. Toggle Sidebar Buttons

-   Mobile toggle button (hiển thị trên mobile)
-   Desktop toggle button (hiển thị trên desktop)
-   Hỗ trợ phím tắt Ctrl+B

### 2. Page Title & Description

-   Hiển thị tiêu đề trang động
-   Hiển thị mô tả trang
-   Có thể tùy chỉnh cho từng trang

### 3. User Menu

-   Hiển thị avatar user
-   Dropdown menu với thông tin user
-   Nút đăng xuất

### 4. Responsive Design

-   Tự động ẩn/hiện các phần tử theo kích thước màn hình
-   Backdrop blur effect
-   Sticky positioning

## Cách sử dụng

### Include component trong view:

```php
@include('Admin::components.header', [
    'pageTitle' => 'Tiêu đề trang',
    'pageDescription' => 'Mô tả trang'
])
```

### Các tham số:

-   `pageTitle`: Tiêu đề trang (mặc định: 'Dashboard')
-   `pageDescription`: Mô tả trang (mặc định: 'Quản lý hệ thống')

## Các trang đã được cập nhật

### 1. Dashboard

-   **File**: `Modules/Admin/Views/dashboard/index.blade.php`
-   **Title**: "Dashboard"
-   **Description**: "Tổng quan hệ thống và thống kê"

### 2. Quản lý Tin tức

-   **File**: `Modules/Admin/Views/news/index.blade.php`
-   **Title**: "Quản lý Tin tức"
-   **Description**: "Tạo, chỉnh sửa và quản lý tin tức"

### 3. Tạo Tin tức

-   **File**: `Modules/Admin/Views/news/create.blade.php`
-   **Title**: "Tạo Tin tức Mới"
-   **Description**: "Thêm tin tức mới vào hệ thống"

### 4. Chỉnh sửa Tin tức

-   **File**: `Modules/Admin/Views/news/edit.blade.php`
-   **Title**: "Chỉnh sửa Tin tức"
-   **Description**: "Cập nhật thông tin tin tức"

### 5. Cấu hình Tin tức

-   **File**: `Modules/Admin/Views/news/config.blade.php`
-   **Title**: "Cấu hình Tin tức"
-   **Description**: "Thiết lập các tùy chọn cho tin tức"

### 6. Quản lý Danh mục

-   **File**: `Modules/Admin/Views/category/index.blade.php`
-   **Title**: "Quản lý Danh mục"
-   **Description**: "Tạo và quản lý các danh mục tin tức"

### 7. Tạo Danh mục

-   **File**: `Modules/Admin/Views/category/create.blade.php`
-   **Title**: "Tạo Danh mục Mới"
-   **Description**: "Thêm danh mục mới vào hệ thống"

### 8. Quản lý Người dùng

-   **File**: `Modules/Admin/Views/user/index.blade.php`
-   **Title**: "Quản lý Người dùng"
-   **Description**: "Quản lý tài khoản người dùng hệ thống"

### 9. Quản lý Bình luận

-   **File**: `Modules/Admin/Views/comment/index.blade.php`
-   **Title**: "Quản lý Bình luận"
-   **Description**: "Kiểm duyệt và quản lý bình luận người dùng"

### 10. Cấu hình Hệ thống

-   **File**: `Modules/Admin/Views/config/index.blade.php`
-   **Title**: "Cấu hình Hệ thống"
-   **Description**: "Thiết lập các tùy chọn hệ thống"

### 11. Quản lý Tags

-   **File**: `Modules/Admin/Views/tags/index.blade.php`
-   **Title**: "Quản lý Tags"
-   **Description**: "Tạo và quản lý tags cho tin tức"

### 12. Quản lý Video

-   **File**: `Modules/Admin/Views/video/index.blade.php`
-   **Title**: "Quản lý Video"
-   **Description**: "Tạo và quản lý video"

### 13. Tạo Video

-   **File**: `Modules/Admin/Views/video/create.blade.php`
-   **Title**: "Tạo Video Mới"
-   **Description**: "Thêm video mới vào hệ thống"

### 14. Chỉnh sửa Video

-   **File**: `Modules/Admin/Views/video/edit.blade.php`
-   **Title**: "Chỉnh sửa Video"
-   **Description**: "Cập nhật thông tin video"

### 15. Quản lý Banner

-   **File**: `Modules/Admin/Views/banner/index.blade.php`
-   **Title**: "Quản lý Banner"
-   **Description**: "Tạo và quản lý banner quảng cáo"

### 16. Quản lý Nhóm Banner

-   **File**: `Modules/Admin/Views/banner/group.blade.php`
-   **Title**: "Quản lý Nhóm Banner"
-   **Description**: "Tạo và quản lý nhóm banner"

### 17. Quản lý Phân quyền

-   **File**: `Modules/Admin/Views/permissions/index.blade.php`
-   **Title**: "Quản lý Phân quyền"
-   **Description**: "Thiết lập quyền truy cập cho người dùng"

### 18. Thống kê

-   **File**: `Modules/Admin/Views/chart/index.blade.php`
-   **Title**: "Thống kê"
-   **Description**: "Xem báo cáo và thống kê hệ thống"

### 19. Quản lý File

-   **File**: `Modules/Admin/Views/file-manager/index.blade.php`
-   **Title**: "Quản lý File"
-   **Description**: "Quản lý file và thư mục hệ thống"

### 20. Quản lý Email

-   **File**: `Modules/Admin/Views/news-email/index.blade.php`
-   **Title**: "Quản lý Email"
-   **Description**: "Gửi email cho người dùng đăng ký"

### 21. Lịch sử Email

-   **File**: `Modules/Admin/Views/news-email/history.blade.php`
-   **Title**: "Lịch sử Email"
-   **Description**: "Xem lịch sử gửi email"

### 22. Quản lý Template Email

-   **File**: `Modules/Admin/Views/email-template/index.blade.php`
-   **Title**: "Quản lý Template Email"
-   **Description**: "Tạo và quản lý các mẫu email để gửi cho người dùng"

### 23. Tạo Template Email

-   **File**: `Modules/Admin/Views/email-template/create.blade.php`
-   **Title**: "Tạo Template Email Mới"
-   **Description**: "Tạo template email mới để gửi cho người dùng"

### 24. Chỉnh sửa Template Email

-   **File**: `Modules/Admin/Views/email-template/edit.blade.php`
-   **Title**: "Chỉnh sửa Template Email"
-   **Description**: "Cập nhật thông tin template email"

### 25. Xem trước Template Email

-   **File**: `Modules/Admin/Views/email-template/preview.blade.php`
-   **Title**: "Xem trước Template Email"
-   **Description**: "Xem trước template email với dữ liệu mẫu"

## Lợi ích

### 1. Thống nhất giao diện

-   Tất cả trang admin có header giống nhau
-   Dễ dàng bảo trì và cập nhật

### 2. Tái sử dụng code

-   Không cần viết lại header cho từng trang
-   Giảm thiểu code trùng lặp

### 3. Dễ dàng tùy chỉnh

-   Có thể thay đổi tiêu đề và mô tả cho từng trang
-   Dễ dàng thêm tính năng mới

### 4. Responsive

-   Tự động thích ứng với các kích thước màn hình
-   Trải nghiệm người dùng tốt hơn

## Cấu trúc CSS

Component sử dụng các class Tailwind CSS:

-   `sticky top-0 z-30`: Sticky positioning
-   `border-b border-gray-200 shadow-sm`: Border và shadow
-   `bg-white/80 backdrop-blur-md`: Background với blur effect
-   `flex items-center justify-between`: Layout flexbox

## JavaScript Events

Component hỗ trợ các event:

-   `toggleSidebarMobile`: Toggle sidebar trên mobile
-   `toggleSidebarDesktop`: Toggle sidebar trên desktop
-   `userMenuBtn`: Toggle user dropdown menu

## Tương lai

Có thể mở rộng component với:

-   Notification system
-   Search functionality
-   Breadcrumb navigation
-   Quick actions menu
