@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/user.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endsection
@section('content')
    <!-- Sidebar -->
    {{-- @include('Admin::components.sidebar') --}}
    <div id="sidebar-overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden hidden"></div>

    <!-- Main Content -->
    <div id="mainContent" class="min-h-screen">
        @include('Admin::components.header', [
            'pageTitle' => 'Quản lý User',
            'pageDescription' => 'Quản lý thông tin và hoạt động của người dùng',
        ])

        <!-- Main Content Area -->
        <main class="p-4 lg:p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Tổng user</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalUsers">{{ $stats['total'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-users text-blue-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Đang hoạt động</p>
                            <p class="text-3xl font-bold text-gray-900" id="activeUsers">{{ $stats['active'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-check text-green-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Mới hôm nay</p>
                            <p class="text-3xl font-bold text-gray-900" id="newUsers">{{ $stats['new_today'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-plus text-purple-600 text-xl"></i>
                        </div>
                    </div>
                </div>

                <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Bị cấm</p>
                            <p class="text-3xl font-bold text-gray-900" id="bannedUsers">{{ $stats['banned'] ?? 0 }}</p>
                        </div>
                        <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-slash text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input type="text" id="searchInput" placeholder="Tìm kiếm user..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="flex flex-wrap gap-3">
                        <!-- Status Filter - chỉ 2 trạng thái -->
                        <select id="statusFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                            <option value="">Tất cả trạng thái</option>
                            <option value="active">Hoạt động</option>
                            <option value="banned">Bị cấm</option>
                        </select>

                        <!-- Date Filter -->
                        <select id="dateFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                            <option value="">Tất cả thời gian</option>
                            <option value="today">Hôm nay</option>
                            <option value="week">Tuần này</option>
                            <option value="month">Tháng này</option>
                            <option value="year">Năm này</option>
                        </select>

                        <!-- Reset Filters -->
                        <button id="resetFilters" class="px-4 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors">
                            <i class="fas fa-undo text-gray-500"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Users List -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Danh sách user</h3>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm text-gray-500" id="usersCount">Đang tải...</span>
                            <button id="refreshBtn" class="p-2 text-gray-500 hover:text-primary hover:bg-white rounded-lg transition-all duration-200" title="Làm mới">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                            <button id="exportBtn" class="p-2 text-gray-500 hover:text-primary hover:bg-white rounded-lg transition-all duration-200" title="Xuất Excel">
                                <i class="fas fa-download"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div id="tableViewContent" class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:ring-primary">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sortable cursor-pointer hover:bg-gray-100" data-sort="full_name">
                                    User <i class="fas fa-sort ml-1"></i>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sortable cursor-pointer hover:bg-gray-100" data-sort="verified">
                                    Trạng thái <i class="fas fa-sort ml-1"></i>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Liên hệ
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sortable cursor-pointer hover:bg-gray-100" data-sort="created_at">
                                    Ngày tham gia <i class="fas fa-sort ml-1"></i>
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>
                        <tbody id="usersTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Table rows will be populated by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Loading State -->
                <div id="loadingState" class="flex items-center justify-center py-12">
                    <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary"></div>
                    <span class="ml-2 text-gray-600">Đang tải dữ liệu...</span>
                </div>

                <!-- Empty State -->
                <div id="emptyState" class="hidden text-center py-12">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-users text-gray-400 text-2xl"></i>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Không có dữ liệu</h3>
                    <p class="text-gray-500">Không tìm thấy user nào phù hợp với bộ lọc hiện tại.</p>
                </div>

                <!-- Pagination -->
                <div id="paginationContainer" class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <label class="text-sm text-gray-600">Hiển thị:</label>
                            <select id="perPageSelect" class="px-3 py-1 border border-gray-300 rounded text-sm">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                            </select>
                            <span class="text-sm text-gray-600">mục mỗi trang</span>
                        </div>
                        <div id="paginationButtons" class="flex items-center space-x-1">
                            <!-- Pagination buttons will be populated by JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Include Modals -->
    @include('Admin::user.modals')
@endsection

@section('js')
    <script src="/js/user-manager.js"></script>
    <script>
        $(document).ready(function() {
            // Global functions for modals
            window.showUserDetail = function(userId) {
                $.ajax({
                    url: `/admin/nguoi-dung/${userId}`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            const user = response.data;

                            $('#userDetailName').text(user.full_name || 'Chưa có tên');
                            $('#userDetailEmail').text(user.email || 'Chưa có email');
                            $('#userDetailAvatar').attr('src', user.avatar_url || '/images/default-avatar.svg');

                            $('#userInfoId').text(user.id);
                            $('#userInfoName').text(user.full_name || 'Chưa có tên');
                            $('#userInfoEmail').text(user.email || 'Chưa có email');
                            $('#userInfoPhone').text(user.phone || 'Chưa có số điện thoại');
                            $('#userInfoAddress').text(user.address || 'Chưa có địa chỉ');
                            $('#userInfoUsername').text(user.username || 'Chưa có username');
                            $('#userInfoStatus').text(getStatusText(user.verified, user.is_show));
                            $('#userInfoJoinDate').text(formatDate(user.created_at));

                            const statusBadge = getStatusBadge(user.verified, user.is_show);
                            $('#userDetailStatus').replaceWith(statusBadge);

                            $('#userDetailModal').removeClass('hidden');
                        } else {
                            alert('Có lỗi xảy ra khi tải thông tin user');
                        }
                    },
                    error: function() {
                        alert('Có lỗi xảy ra khi tải thông tin user');
                    }
                });
            };

            window.showCreateUserModal = function() {
                $('#userFormModalTitle').text('Thêm user mới');
                $('#submitButtonText').text('Tạo user');
                $('#passwordRequired').show();
                $('#password').prop('required', true);

                $('#userForm')[0].reset();
                $('#userId').val('');
                $('#isActive').prop('checked', true);

                $('.error-text').remove();
                $('.border-red-500').removeClass('border-red-500');

                $('#userFormModal').removeClass('hidden');
            };

            window.showEditUserModal = function(userId) {
                $('#userFormModalTitle').text('Chỉnh sửa user');
                $('#submitButtonText').text('Cập nhật');
                $('#passwordRequired').hide();
                $('#password').prop('required', false);

                $.ajax({
                    url: `/admin/nguoi-dung/${userId}`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            const user = response.data;

                            $('#userId').val(user.id);
                            $('#fullName').val(user.full_name);
                            $('#email').val(user.email);
                            $('#phone').val(user.phone);
                            $('#username').val(user.username);
                            $('#address').val(user.address);
                            $('#country').val(user.country);
                            $('#province').val(user.province);
                            $('#district').val(user.district);
                            $('#ward').val(user.ward);
                            $('#isActive').prop('checked', user.verified == 1 && user.is_show == 1);

                            $('.error-text').remove();
                            $('.border-red-500').removeClass('border-red-500');

                            $('#userFormModal').removeClass('hidden');
                        } else {
                            alert('Có lỗi xảy ra khi tải thông tin user');
                        }
                    },
                    error: function() {
                        alert('Có lỗi xảy ra khi tải thông tin user');
                    }
                });
            };

            // Helper functions
            window.getStatusText = function(verified, isShow) {
                if (verified == 1 && isShow == 1) {
                    return 'Hoạt động';
                } else {
                    return 'Bị cấm';
                }
            };

            window.getStatusBadge = function(verified, isShow) {
                let badgeClass = '';
                let text = '';

                if (verified == 1 && isShow == 1) {
                    badgeClass = 'bg-green-100 text-green-800';
                    text = 'Hoạt động';
                } else {
                    badgeClass = 'bg-red-100 text-red-800';
                    text = 'Bị cấm';
                }

                return `<span id="userDetailStatus" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${badgeClass}">
            <i class="fas fa-circle text-xs mr-1"></i>${text}
        </span>`;
            };

            window.formatDate = function(dateString) {
                if (!dateString) return '';
                const date = new Date(dateString);
                return date.toLocaleDateString('vi-VN') + ' ' + date.toLocaleTimeString('vi-VN', {
                    hour: '2-digit',
                    minute: '2-digit'
                });
            };

            // Initialize UserManager
            const userManager = new UserManager();
            userManager.init();

            // Make userManager global for modal callbacks
            window.userManager = userManager;
        });
    </script>
@endsection
