@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/category.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    <style>
        /* Custom SweetAlert2 Styles */
        .swal2-popup {
            border-radius: 16px !important;
            font-family: inherit !important;
        }

        .swal2-title {
            color: #1f2937 !important;
            font-weight: 600 !important;
        }

        .swal2-html-container {
            color: #374151 !important;
        }

        .swal2-confirm {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%) !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 12px 24px !important;
            font-weight: 500 !important;
            transition: all 0.2s ease !important;
        }

        .swal2-confirm:hover {
            transform: translateY(-1px) !important;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3) !important;
        }

        .swal2-cancel {
            background: #6b7280 !important;
            border: none !important;
            border-radius: 8px !important;
            padding: 12px 24px !important;
            font-weight: 500 !important;
            transition: all 0.2s ease !important;
        }

        .swal2-cancel:hover {
            background: #4b5563 !important;
            transform: translateY(-1px) !important;
        }

        .swal2-icon {
            border-width: 3px !important;
        }

        /* Table row hover effects */
        tbody tr {
            transition: all 0.2s ease;
        }

        tbody tr:hover {
            background-color: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Checkbox styling */
        .category-checkbox,
        #selectAll {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .category-checkbox:checked,
        #selectAll:checked {
            background-color: #3b82f6;
            border-color: #3b82f6;
        }

        /* Bulk delete button animation */
        #bulkDeleteBtn {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Row selection highlight */
        tbody tr.selected {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
        }
    </style>
@endsection
@section('content')
    <!-- Sidebar -->

    <!-- Main Content -->
    <div id="mainContent" class="min-h-screen">
        @include('Admin::components.header', [
            'pageTitle' => 'Danh sách Nhóm Tin Tức',
            'pageDescription' => 'Quản lý các nhóm tin tức',
        ])

        <!-- Main Content Area -->
        <main class="p-4 lg:p-6">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="#" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary">
                            <i class="mr-2 fas fa-home"></i>
                            Dashboard
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="mx-2 text-gray-400 fas fa-chevron-right"></i>
                            <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Thể loại tin tức</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Action Bar -->
            <div class="flex flex-col gap-4 mb-6 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold text-gray-800">Nhóm Tin Tức</h1>
                    <span class="px-3 py-1 text-sm font-medium rounded-full bg-primary/10 text-primary" id="totalCount">{{ count($categories) }} nhóm</span>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <!-- Add New Button -->
                    <a href="{{ route('admin.category.create') }}" class="flex items-center px-6 py-2 font-medium text-white transition-all duration-200 shadow-lg bg-primary rounded-xl hover:bg-blue-600 hover:shadow-xl">
                        <i class="mr-2 fas fa-plus"></i>
                        Thêm nhóm mới
                    </a>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="mb-6 p-6 bg-white border border-gray-200 shadow-sm rounded-2xl">
                <form method="GET" action="{{ route('admin.category.index') }}" class="flex flex-col gap-4 lg:flex-row lg:items-end">
                    <!-- Search Input -->
                    <div class="flex-1">
                        <label for="search" class="block mb-2 text-sm font-medium text-gray-700">
                            <i class="mr-2 fas fa-search text-primary"></i>
                            Tìm kiếm
                        </label>
                        <input type="text" id="search" name="search" value="{{ request('search') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập tên nhóm hoặc slug...">
                    </div>

                    <!-- Status Filter -->
                    <div class="lg:w-64">
                        <label for="status" class="block mb-2 text-sm font-medium text-gray-700">
                            <i class="mr-2 fas fa-filter text-primary"></i>
                            Trạng thái
                        </label>
                        <select id="status" name="status" class="w-full">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Hoạt động</option>
                            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Không hoạt động</option>
                        </select>
                    </div>

                    <!-- Filter Button -->
                    <div class="flex gap-2">
                        <button type="submit" class="flex items-center px-6 py-3 font-medium text-white transition-all duration-200 bg-primary rounded-xl hover:bg-blue-600 hover:shadow-lg">
                            <i class="mr-2 fas fa-filter"></i>
                            Lọc
                        </button>
                        <a href="{{ route('admin.category.index') }}" class="flex items-center px-6 py-3 font-medium text-gray-700 transition-all duration-200 border border-gray-300 rounded-xl hover:bg-gray-50">
                            <i class="mr-2 fas fa-times"></i>
                            Xóa lọc
                        </a>
                    </div>
                </form>
            </div>

            <!-- Table Container -->
            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Danh sách nhóm tin tức</h3>
                        <div class="flex items-center space-x-2">
                            <!-- Bulk Delete Button (hidden by default) -->
                            <button id="bulkDeleteBtn" class="hidden px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-200 font-medium transform hover:scale-105" title="Xóa hàng loạt các nhóm tin tức đã chọn">
                                <i class="fas fa-trash mr-2"></i>
                                <span id="bulkDeleteCount">0</span> nhóm
                            </button>
                            <button id="refreshBtn" class="p-2 text-gray-500 transition-all duration-200 rounded-lg hover:text-primary hover:bg-white" title="Làm mới">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button id="exportBtn" class="p-2 text-gray-500 transition-all duration-200 rounded-lg hover:text-primary hover:bg-white" title="Xuất Excel">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="border-b border-gray-200 bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    <input type="checkbox" id="selectAll" class="border-gray-300 rounded text-primary focus:ring-primary">
                                </th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Tên nhóm</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Slug</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nhóm cha</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Trạng thái</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Ngày tạo</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thao tác</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Chỉnh sửa lần cuối</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($categories as $category)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" class="border-gray-300 rounded category-checkbox text-primary focus:ring-primary" value="{{ $category['id'] }}">
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-10 h-10">
                                                <img class="object-cover w-10 h-10 rounded-lg" src="{{ $category['banner'] ? asset($category['banner']) : asset('/placeholder.svg?height=100&width=200') }}" alt="{{ $category['name'] }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $category['name'] }}</div>
                                                <div class="text-sm text-gray-500">ID: {{ $category['id'] }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="px-2 py-1 font-mono text-sm text-gray-900 bg-gray-100 rounded">{{ $category['slug'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $category['parentName'] ?: '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white {{ $category['status'] === 'active' ? 'bg-success' : 'bg-error' }}">
                                            <i class="mr-1 text-xs fas fa-circle"></i>
                                            {{ $category['status'] === 'active' ? 'Hoạt động' : 'Không hoạt động' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $category['createdAt']->format('d/m/Y') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <a href="{{ route('admin.category.edit', $category['id']) }}" class="transition-colors text-primary hover:text-blue-600">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="transition-colors text-error hover:text-red-600 delete-category" data-id="{{ $category['id'] }}" data-name="{{ $category['name'] }}">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ $category['createdAt']->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center">
                                            <i class="text-4xl text-gray-300 fas fa-folder-open mb-4"></i>
                                            <h3 class="text-lg font-medium text-gray-900 mb-2">Không có nhóm tin tức nào</h3>
                                            <p class="text-gray-500 mb-4">
                                                @if (request('search') || request('status'))
                                                    Không tìm thấy nhóm tin tức phù hợp với bộ lọc hiện tại.
                                                @else
                                                    Bắt đầu tạo nhóm tin tức đầu tiên.
                                                @endif
                                            </p>
                                            <a href="{{ route('admin.category.create') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-primary rounded-lg hover:bg-blue-600">
                                                <i class="mr-2 fas fa-plus"></i>
                                                Tạo nhóm mới
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Notification Toast -->
    <div id="notification" class="fixed z-50 hidden top-4 right-4">
        <div class="max-w-sm p-4 bg-white border border-gray-200 shadow-lg rounded-xl">
            <div class="flex items-center space-x-3">
                <div id="notificationIcon" class="flex items-center justify-center w-8 h-8 rounded-full">
                    <i class="text-white fas fa-check"></i>
                </div>
                <div class="flex-1">
                    <p id="notificationTitle" class="font-medium text-gray-800"></p>
                    <p id="notificationMessage" class="text-sm text-gray-600"></p>
                </div>
                <button id="closeNotification" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script type="module">
        $(function() {
            // jQuery-wrapped DOM elements
            const $sidebar = $('#sidebar');
            const $mainContent = $('#mainContent');
            const $mobileOverlay = $('#mobileOverlay');
            const $toggleSidebarMobile = $('#toggleSidebarMobile');
            const $toggleSidebarDesktop = $('#toggleSidebarDesktop');
            const $closeSidebar = $('#closeSidebar');
            const $desktopToggleIcon = $('#desktopToggleIcon');

            // Utility functions
            function showNotification(type, title, message) {
                const $notif = $('#notification');
                const $icon = $('#notificationIcon');
                const $title = $('#notificationTitle').text(title);
                const $message = $('#notificationMessage').text(message);

                let cls, html;
                switch (type) {
                    case 'success':
                        cls = 'bg-success';
                        html = '<i class="fas fa-check text-white"></i>';
                        break;
                    case 'error':
                        cls = 'bg-error';
                        html = '<i class="fas fa-times text-white"></i>';
                        break;
                    case 'warning':
                        cls = 'bg-warning';
                        html = '<i class="fas fa-exclamation text-white"></i>';
                        break;
                    default: // info
                        cls = 'bg-primary';
                        html = '<i class="fas fa-info text-white"></i>';
                }

                $icon.attr('class', `w-8 h-8 rounded-full flex items-center justify-center ${cls}`)
                    .html(html);

                $notif.removeClass('hidden').addClass('notification');

                setTimeout(hideNotification, 5000);
            }

            function hideNotification() {
                const $notif = $('#notification');
                $notif.addClass('hide');
                setTimeout(() => {
                    $notif.addClass('hidden').removeClass('notification hide');
                }, 300);
            }

            // Handle individual category deletion
            $(document).on('click', '.delete-category', function(e) {
                e.preventDefault();

                const categoryId = $(this).data('id');
                const categoryName = $(this).data('name');
                const $row = $(this).closest('tr');

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Xác nhận xóa nhóm tin tức',
                    html: `Bạn có chắc chắn muốn xóa nhóm tin tức:<br><strong>"${categoryName}"</strong>?<br><br><small class="text-gray-500">Hành động này không thể hoàn tác.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: '<i class="fas fa-trash mr-2"></i>Xóa nhóm tin tức',
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>Hủy bỏ',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteCategory(categoryId, categoryName, $row);
                    }
                });
            });

            // Function to handle category deletion
            function deleteCategory(categoryId, categoryName, $row) {
                // Show loading state
                Swal.fire({
                    title: 'Đang xóa nhóm tin tức...',
                    text: 'Vui lòng chờ trong giây lát',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send Ajax request
                $.ajax({
                    url: `{{ route('admin.category.destroy', '') }}/${categoryId}`,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            Swal.fire({
                                title: 'Thành công!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                // Remove the row from table with animation
                                $row.fadeOut(300, function() {
                                    $(this).remove();

                                    // Update stats if they exist
                                    updateStats();

                                    // Show notification
                                    showNotification('success', 'Xóa thành công', response.message);
                                });
                            });
                        } else {
                            Swal.fire({
                                title: 'Lỗi!',
                                text: response.message || 'Có lỗi xảy ra khi xóa nhóm tin tức',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        let errorMessage = 'Có lỗi xảy ra khi xóa nhóm tin tức';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                errorMessage = response.message || errorMessage;
                            } catch (e) {
                                // If response is not JSON, use default message
                            }
                        }

                        Swal.fire({
                            title: 'Lỗi!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            // Function to update stats after deletion
            function updateStats() {
                // Update total categories count
                const currentTotal = parseInt($('#totalCount').text()) || 0;
                if (currentTotal > 0) {
                    $('#totalCount').text(Math.max(0, currentTotal - 1) + ' nhóm');
                }

                // Check if table is empty after deletion
                const remainingRows = $('tbody tr').length;
                if (remainingRows === 0) {
                    // Show empty state
                    $('tbody').html(`
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-folder-open text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg font-medium">Không có nhóm tin tức nào</p>
                                    <p class="text-gray-400 text-sm">Hãy tạo nhóm tin tức đầu tiên của bạn</p>
                                    <a href="{{ route('admin.category.create') }}" class="mt-4 btn-primary">
                                        <i class="fas fa-plus mr-2"></i>Thêm nhóm tin tức
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `);
                }
            }

            // Bulk delete functionality
            $('#selectAll').on('change', function() {
                $('tbody input[type="checkbox"]').prop('checked', this.checked);
                updateBulkDeleteButton();
                updateRowSelection();
            });

            // Handle individual checkbox changes
            $(document).on('change', '.category-checkbox', function() {
                updateBulkDeleteButton();
                updateSelectAllState();
                updateRowSelection();
            });

            // Function to update row selection highlighting
            function updateRowSelection() {
                $('.category-checkbox:checked').closest('tr').addClass('selected');
                $('.category-checkbox:not(:checked)').closest('tr').removeClass('selected');
            }

            // Function to update bulk delete button visibility and count
            function updateBulkDeleteButton() {
                const checkedBoxes = $('.category-checkbox:checked');
                const count = checkedBoxes.length;
                const $bulkDeleteBtn = $('#bulkDeleteBtn');
                const $bulkDeleteCount = $('#bulkDeleteCount');

                if (count > 0) {
                    $bulkDeleteBtn.removeClass('hidden');
                    $bulkDeleteCount.text(count);
                } else {
                    $bulkDeleteBtn.addClass('hidden');
                    $bulkDeleteCount.text('0');
                }
            }

            // Function to update select all checkbox state
            function updateSelectAllState() {
                const totalCheckboxes = $('.category-checkbox').length;
                const checkedCheckboxes = $('.category-checkbox:checked').length;
                const $selectAll = $('#selectAll');

                if (checkedCheckboxes === 0) {
                    $selectAll.prop('indeterminate', false).prop('checked', false);
                } else if (checkedCheckboxes === totalCheckboxes) {
                    $selectAll.prop('indeterminate', false).prop('checked', true);
                } else {
                    $selectAll.prop('indeterminate', true).prop('checked', false);
                }
            }

            // Handle bulk delete button click
            $('#bulkDeleteBtn').on('click', function() {
                const checkedBoxes = $('.category-checkbox:checked');
                const count = checkedBoxes.length;
                const categoryIds = checkedBoxes.map(function() {
                    return $(this).val();
                }).get();

                if (count === 0) {
                    showNotification('warning', 'Cảnh báo', 'Vui lòng chọn ít nhất một nhóm tin tức để xóa');
                    return;
                }

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Xác nhận xóa hàng loạt',
                    html: `Bạn có chắc chắn muốn xóa <strong>${count} nhóm tin tức</strong> đã chọn?<br><br><small class="text-gray-500">Hành động này không thể hoàn tác.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: `<i class="fas fa-trash mr-2"></i>Xóa ${count} nhóm tin tức`,
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>Hủy bỏ',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        bulkDeleteCategories(categoryIds, count);
                    }
                });
            });

            // Function to handle bulk delete
            function bulkDeleteCategories(categoryIds, count) {
                // Show loading state
                Swal.fire({
                    title: 'Đang xóa hàng loạt...',
                    text: `Đang xóa ${count} nhóm tin tức, vui lòng chờ`,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send Ajax request
                $.ajax({
                    url: '{{ route('admin.category.bulk-destroy') }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        ids: categoryIds
                    },
                    success: function(response) {
                        if (response.success) {
                            // Show success message
                            Swal.fire({
                                title: 'Thành công!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                // Remove checked rows with animation
                                const $checkedRows = $('.category-checkbox:checked').closest('tr');
                                $checkedRows.fadeOut(300, function() {
                                    $(this).remove();

                                    // Update stats
                                    updateStatsAfterBulkDelete(count);

                                    // Reset select all
                                    $('#selectAll').prop('checked', false).prop('indeterminate', false);

                                    // Hide bulk delete button
                                    updateBulkDeleteButton();

                                    // Show notification
                                    showNotification('success', 'Xóa hàng loạt thành công', response.message);
                                });
                            });
                        } else {
                            Swal.fire({
                                title: 'Lỗi!',
                                text: response.message || 'Có lỗi xảy ra khi xóa hàng loạt',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        let errorMessage = 'Có lỗi xảy ra khi xóa hàng loạt';

                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseText) {
                            try {
                                const response = JSON.parse(xhr.responseText);
                                errorMessage = response.message || errorMessage;
                            } catch (e) {
                                // If response is not JSON, use default message
                            }
                        }

                        Swal.fire({
                            title: 'Lỗi!',
                            text: errorMessage,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }

            // Function to update stats after bulk delete
            function updateStatsAfterBulkDelete(deletedCount) {
                // Update total categories count
                const currentTotal = parseInt($('#totalCount').text()) || 0;
                if (currentTotal > 0) {
                    $('#totalCount').text(Math.max(0, currentTotal - deletedCount) + ' nhóm');
                }

                // Check if table is empty after deletion
                const remainingRows = $('tbody tr').length;
                if (remainingRows === 0) {
                    // Show empty state
                    $('tbody').html(`
                        <tr>
                            <td colspan="8" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-folder-open text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg font-medium">Không có nhóm tin tức nào</p>
                                    <p class="text-gray-400 text-sm">Hãy tạo nhóm tin tức đầu tiên của bạn</p>
                                    <a href="{{ route('admin.category.create') }}" class="mt-4 btn-primary">
                                        <i class="fas fa-plus mr-2"></i>Thêm nhóm tin tức
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `);
                }
            }

            // Add keyboard shortcut for delete (Ctrl+Delete)
            $(document).on('keydown', function(e) {
                if (e.ctrlKey && e.key === 'Delete') {
                    const $focusedRow = $('tr:focus, tr:hover');
                    if ($focusedRow.length && $focusedRow.find('.delete-category').length) {
                        e.preventDefault();
                        $focusedRow.find('.delete-category').click();
                    }
                }
            });

            $('#refreshBtn').on('click', () => location.reload());
            $('#closeNotification').on('click', hideNotification);

            // Initial setup on window load
            $(window).on('load', function() {
                const $active = $('.nav-item.active i');
                if ($active.length) {
                    $active.removeClass('text-secondary').addClass('text-primary');
                }
            });
        });
    </script>
@endpush
