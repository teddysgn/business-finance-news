<?php

/*
|--------------------------------------------------------------------------
| General Messages Language Lines
|--------------------------------------------------------------------------
|
| The following language lines contain the default messages used by
| the application for various user-friendly notifications.
|
*/

return [
    // Success messages
    'success' => [
        'created' => ':item đã được tạo thành công!',
        'updated' => ':item đã được cập nhật thành công!',
        'deleted' => ':item đã được xóa thành công!',
        'saved' => ':item đã được lưu thành công!',
        'uploaded' => 'File đã được tải lên thành công!',
        'sent' => 'Thông tin đã được gửi thành công!',
        'processed' => 'Yêu cầu đã được xử lý thành công!',
        'activated' => ':item đã được kích hoạt thành công!',
        'deactivated' => ':item đã được vô hiệu hóa thành công!',
        'restored' => ':item đã được khôi phục thành công!',
        'approved' => ':item đã được phê duyệt thành công!',
        'rejected' => ':item đã được từ chối thành công!',
    ],

    // Error messages
    'error' => [
        'not_found' => ':item không tồn tại hoặc đã bị xóa.',
        'unauthorized' => 'Bạn không có quyền thực hiện hành động này.',
        'forbidden' => 'Truy cập bị từ chối. Vui lòng liên hệ quản trị viên.',
        'validation_failed' => 'Vui lòng kiểm tra lại thông tin và thử lại.',
        'server_error' => 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại sau.',
        'network_error' => 'Lỗi kết nối mạng. Vui lòng kiểm tra kết nối internet.',
        'timeout' => 'Yêu cầu đã hết thời gian chờ. Vui lòng thử lại.',
        'file_too_large' => 'File quá lớn. Vui lòng chọn file nhỏ hơn.',
        'invalid_file_type' => 'Loại file không được hỗ trợ. Vui lòng chọn file khác.',
        'upload_failed' => 'Tải lên file thất bại. Vui lòng thử lại.',
        'delete_failed' => 'Xóa :item thất bại. Vui lòng thử lại.',
        'update_failed' => 'Cập nhật :item thất bại. Vui lòng thử lại.',
        'create_failed' => 'Tạo :item thất bại. Vui lòng thử lại.',
    ],

    // Warning messages
    'warning' => [
        'confirm_delete' => 'Bạn có chắc chắn muốn xóa :item này không? Hành động này không thể hoàn tác.',
        'unsaved_changes' => 'Bạn có thay đổi chưa lưu. Bạn có chắc chắn muốn rời khỏi trang này?',
        'session_expired' => 'Phiên làm việc đã hết hạn. Vui lòng đăng nhập lại.',
        'data_outdated' => 'Dữ liệu có thể đã thay đổi. Vui lòng làm mới trang.',
        'limited_access' => 'Bạn chỉ có quyền truy cập hạn chế vào tính năng này.',
    ],

    // Info messages
    'info' => [
        'loading' => 'Đang tải dữ liệu, vui lòng đợi...',
        'processing' => 'Đang xử lý yêu cầu, vui lòng đợi...',
        'saving' => 'Đang lưu dữ liệu, vui lòng đợi...',
        'uploading' => 'Đang tải lên file, vui lòng đợi...',
        'searching' => 'Đang tìm kiếm, vui lòng đợi...',
        'no_data' => 'Không có dữ liệu để hiển thị.',
        'no_results' => 'Không tìm thấy kết quả phù hợp.',
        'select_item' => 'Vui lòng chọn :item để tiếp tục.',
        'required_fields' => 'Các trường có dấu * là bắt buộc.',
        'optional_fields' => 'Các trường không có dấu * là tùy chọn.',
    ],

    // Confirmation messages
    'confirm' => [
        'delete' => 'Bạn có chắc chắn muốn xóa :item này không?',
        'cancel' => 'Bạn có chắc chắn muốn hủy bỏ thao tác này không?',
        'logout' => 'Bạn có chắc chắn muốn đăng xuất không?',
        'leave_page' => 'Bạn có chắc chắn muốn rời khỏi trang này không? Các thay đổi chưa lưu sẽ bị mất.',
        'overwrite' => 'File đã tồn tại. Bạn có muốn ghi đè không?',
        'discard_changes' => 'Bạn có muốn hủy bỏ các thay đổi chưa lưu không?',
    ],

    // Button texts
    'buttons' => [
        'save' => 'Lưu',
        'cancel' => 'Hủy',
        'delete' => 'Xóa',
        'edit' => 'Sửa',
        'create' => 'Tạo mới',
        'update' => 'Cập nhật',
        'submit' => 'Gửi',
        'reset' => 'Đặt lại',
        'back' => 'Quay lại',
        'next' => 'Tiếp theo',
        'previous' => 'Trước đó',
        'close' => 'Đóng',
        'confirm' => 'Xác nhận',
        'yes' => 'Có',
        'no' => 'Không',
        'ok' => 'Đồng ý',
        'search' => 'Tìm kiếm',
        'filter' => 'Lọc',
        'export' => 'Xuất',
        'import' => 'Nhập',
        'download' => 'Tải xuống',
        'upload' => 'Tải lên',
        'preview' => 'Xem trước',
        'print' => 'In',
        'share' => 'Chia sẻ',
        'refresh' => 'Làm mới',
        'loading' => 'Đang tải...',
        'processing' => 'Đang xử lý...',
    ],

    // Common items
    'items' => [
        'user' => 'người dùng',
        'news' => 'tin tức',
        'category' => 'danh mục',
        'comment' => 'bình luận',
        'file' => 'file',
        'image' => 'hình ảnh',
        'document' => 'tài liệu',
        'post' => 'bài viết',
        'article' => 'bài viết',
        'page' => 'trang',
        'setting' => 'cài đặt',
        'profile' => 'hồ sơ',
        'account' => 'tài khoản',
        'password' => 'mật khẩu',
        'email' => 'email',
        'message' => 'tin nhắn',
        'notification' => 'thông báo',
        'report' => 'báo cáo',
        'data' => 'dữ liệu',
        'record' => 'bản ghi',
        'item' => 'mục',
        'content' => 'nội dung',
        'title' => 'tiêu đề',
        'description' => 'mô tả',
        'name' => 'tên',
        'address' => 'địa chỉ',
        'phone' => 'số điện thoại',
    ],
];
