# Hướng dẫn sử dụng Trang Quản lý Từ khóa Nhạy cảm (Trang riêng biệt)

## Tổng quan

Trang quản lý từ khóa nhạy cảm đã được tách thành một trang riêng biệt, cung cấp giao diện chuyên dụng để quản lý danh sách từ khóa nhạy cảm cho hệ thống kiểm duyệt bình luận tự động.

## Truy cập

### URL chính

```
/admin/tu-khoa-nhay-cam
```

### Từ trang quản lý bình luận

-   Vào trang quản lý bình luận: `/admin/binh-luan`
-   Nhấn nút "Từ khóa nhạy cảm" (màu tím) ở góc phải trên cùng

## Tính năng chính

### 1. Thống kê tổng quan

-   **Tổng từ khóa**: Số lượng từ khóa trong hệ thống
-   **Đang hoạt động**: Số từ khóa đang được sử dụng để kiểm duyệt
-   **Đã tắt**: Số từ khóa đã bị vô hiệu hóa

### 2. Tìm kiếm và lọc

-   **Tìm kiếm**: Nhập từ khóa để tìm kiếm nhanh
-   **Lọc theo trạng thái**: Chọn "Đang hoạt động" hoặc "Đã tắt"
-   **Sắp xếp**: Theo từ khóa, ngày tạo, hoặc ngày cập nhật

### 3. Quản lý từ khóa

#### Thêm từ khóa mới

1. Nhấn nút "Thêm từ khóa" (màu xanh)
2. Điền thông tin:
    - **Từ khóa** (bắt buộc): Nhập từ khóa cần kiểm duyệt
    - **Mô tả** (tùy chọn): Mô tả về từ khóa này
    - **Trạng thái**: Bật/tắt hoạt động
3. Nhấn "Lưu"

#### Chỉnh sửa từ khóa

1. Nhấn nút "Chỉnh sửa" (biểu tượng bút) trong hàng tương ứng
2. Cập nhật thông tin cần thiết
3. Nhấn "Cập nhật"

#### Bật/tắt từ khóa

-   Nhấn nút "Bật/tắt" (biểu tượng công tắc) để thay đổi trạng thái
-   Từ khóa bị tắt sẽ không được sử dụng để kiểm duyệt

#### Xóa từ khóa

1. Nhấn nút "Xóa" (biểu tượng thùng rác)
2. Xác nhận trong hộp thoại
3. Nhấn "Xóa" để hoàn tất

### 4. Import hàng loạt

1. Nhấn nút "Import" (màu xanh lá)
2. Nhập danh sách từ khóa, mỗi từ một dòng
3. Nhấn "Import" để thêm vào hệ thống
4. Hệ thống sẽ bỏ qua từ khóa trùng lặp

### 5. Xóa hàng loạt

1. Chọn các từ khóa cần xóa bằng checkbox
2. Nhấn "Xóa" trong phần "Bulk Actions"
3. Xác nhận trong hộp thoại

## Giao diện

### Header

-   **Tiêu đề**: "Quản lý Từ khóa Nhạy cảm"
-   **Mô tả**: "Quản lý danh sách từ khóa nhạy cảm để tự động kiểm duyệt bình luận"
-   **Nút quay lại**: Trở về trang quản lý bình luận

### Bảng dữ liệu

| Cột        | Mô tả                           |
| ---------- | ------------------------------- |
| STT        | Số thứ tự                       |
| Từ khóa    | Từ khóa nhạy cảm                |
| Mô tả      | Mô tả về từ khóa                |
| Trạng thái | Đang hoạt động/Đã tắt           |
| Người tạo  | Người tạo từ khóa               |
| Thời gian  | Ngày tạo                        |
| Thao tác   | Các nút chỉnh sửa, bật/tắt, xóa |

### Trạng thái trống

-   Hiển thị khi chưa có từ khóa nào
-   Nút "Thêm từ khóa" để bắt đầu

## API Endpoints

### Lấy danh sách từ khóa

```
GET /admin/tu-khoa-nhay-cam
```

### Lấy từ khóa theo ID

```
GET /admin/tu-khoa-nhay-cam/{id}
```

### Thêm từ khóa mới

```
POST /admin/tu-khoa-nhay-cam
```

### Cập nhật từ khóa

```
PUT /admin/tu-khoa-nhay-cam/{id}
```

### Xóa từ khóa

```
DELETE /admin/tu-khoa-nhay-cam/{id}
```

### Bật/tắt trạng thái

```
POST /admin/tu-khoa-nhay-cam/{id}/doi-trang-thai
```

### Import từ khóa

```
POST /admin/tu-khoa-nhay-cam/import
```

### Xóa hàng loạt

```
DELETE /admin/tu-khoa-nhay-cam/xoa-hang-loat
```

## Tích hợp với hệ thống

### Kiểm duyệt bình luận

-   Từ khóa nhạy cảm được sử dụng để tự động kiểm duyệt bình luận
-   Bình luận chứa từ khóa nhạy cảm sẽ được đánh dấu và xử lý theo quy tắc

### Cache

-   Danh sách từ khóa được cache để tăng hiệu suất
-   Cache được tự động xóa khi có thay đổi

## Bảo mật

### Phân quyền

-   Chỉ admin mới có thể truy cập trang này
-   Tất cả thao tác đều yêu cầu xác thực

### Validation

-   Từ khóa không được để trống
-   Từ khóa không được trùng lặp
-   Độ dài từ khóa tối đa 255 ký tự

## Troubleshooting

### Lỗi thường gặp

#### Không thể tải danh sách từ khóa

-   Kiểm tra kết nối mạng
-   Kiểm tra quyền truy cập
-   Xem log lỗi trong console

#### Không thể lưu từ khóa

-   Kiểm tra từ khóa có bị trùng không
-   Kiểm tra độ dài từ khóa
-   Xem thông báo lỗi chi tiết

#### Import không thành công

-   Kiểm tra định dạng danh sách từ khóa
-   Đảm bảo mỗi từ khóa trên một dòng
-   Kiểm tra từ khóa có hợp lệ không

### Log và Debug

-   Mở Developer Tools (F12)
-   Xem tab Console để kiểm tra lỗi JavaScript
-   Xem tab Network để kiểm tra API calls

## Tùy chỉnh

### CSS

File CSS riêng: `public/css/sensitive-words.css`

### JavaScript

File JS riêng: `public/js/sensitive-words.js`

### Template

File Blade: `Modules/Admin/Views/comment/sensitive-words-standalone.blade.php`

## Hỗ trợ

Nếu gặp vấn đề, vui lòng:

1. Kiểm tra log lỗi
2. Xem hướng dẫn troubleshooting
3. Liên hệ admin để được hỗ trợ
