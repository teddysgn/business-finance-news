@extends('Admin::master')

@section('title', 'Quản lý phân quyền')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @include('Admin::components.header', [
            'pageTitle' => 'Quản lý phân quyền Admin',
            'pageDescription' => 'Quản lý quyền truy cập cho từng module của hệ thống',
        ])

        <!-- Permissions Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Roles Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Tổng số vai trò</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $roles->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Permissions Summary -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Tổng số quyền</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $permissions->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>

            <!-- Admin Users -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-purple-500 rounded-md flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Admin Users</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $adminUsers->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Permissions Matrix -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-semibold text-gray-900">Ma trận phân quyền</h4>
                <p class="text-sm text-gray-600 mt-1">Quản lý quyền truy cập cho từng module của hệ thống</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-10">
                                Module / Quyền
                            </th>
                            @foreach ($roles as $role)
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    <div class="flex flex-col items-center">
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded text-xs font-medium
                                            {{ $role->name === 'super_admin' ? 'bg-red-100 text-red-800' : ($role->name === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                        <span class="text-xs text-gray-400 mt-1">
                                            {{ $role->users->count() }} users
                                        </span>
                                    </div>
                                </th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                            $groupedPermissions = $permissions->groupBy(function ($permission) {
                                return explode('.', $permission->name)[0];
                            });
                        @endphp

                        @foreach ($groupedPermissions as $module => $modulePermissions)
                            @php
                                $moduleDisplayName =
                                    [
                                        'dashboard' => 'Dashboard',
                                        'news' => 'Tin tức',
                                        'banner' => 'Banner',
                                        'category' => 'Danh mục',
                                        'video' => 'Video',
                                        'user' => 'Người dùng',
                                        'user_admin' => 'Quản lý Admin',
                                        'comment' => 'Bình luận',
                                        'sensitive_words' => 'Từ khóa nhạy cảm',
                                        'chart' => 'Thống kê',
                                        'config' => 'Cấu hình',
                                        'permissions' => 'Phân quyền',
                                        'file_manager' => 'Quản lý tệp tin',
                                        'email_template' => 'Template Email',
                                        'news_email' => 'Gửi Email Tin tức',
                                        'tags' => 'Thẻ Tag',
                                    ][$module] ?? ucfirst($module);
                            @endphp

                            <tr class="bg-gray-50">
                                <td colspan="{{ $roles->count() + 1 }}" class="px-6 py-3 text-sm font-semibold text-gray-900 bg-gray-100">
                                    {{ $moduleDisplayName }}
                                </td>
                            </tr>

                            @foreach ($modulePermissions as $permission)
                                @php
                                    $action = explode('.', $permission->name)[1];
                                    $actionDisplayName =
                                        [
                                            'view' => 'Xem',
                                            'create' => 'Tạo mới',
                                            'edit' => 'Chỉnh sửa',
                                            'delete' => 'Xóa',
                                            'config' => 'Cấu hình',
                                            'group' => 'Nhóm',
                                            'toggle_status' => 'Thay đổi trạng thái',
                                            'assign' => 'Phân quyền',
                                            'bulk_delete' => 'Xóa hàng loạt',
                                            'toggle_featured' => 'Đánh dấu nổi bật',
                                            'export' => 'Xuất file',
                                            'update_status' => 'Cập nhật trạng thái',
                                            'approve' => 'Phê duyệt',
                                            'reject' => 'Từ chối',
                                            'spam' => 'Đánh dấu spam',
                                            'bulk_approve' => 'Phê duyệt hàng loạt',
                                            'bulk_reject' => 'Từ chối hàng loạt',
                                            'auto_moderation' => 'Tự động kiểm duyệt',
                                            'toggle_status' => 'Thay đổi trạng thái',
                                            'bulk_delete' => 'Xóa hàng loạt',
                                            'import' => 'Import',
                                            'test_smtp' => 'Test SMTP',
                                            'test_email' => 'Test Email',
                                            'upload' => 'Tải lên',
                                            'create_folder' => 'Tạo thư mục',
                                            'rename' => 'Đổi tên',
                                            'preview' => 'Xem trước',
                                            'send' => 'Gửi',
                                            'history' => 'Lịch sử',
                                            'unsubscribe' => 'Hủy đăng ký',
                                            'search' => 'Tìm kiếm',
                                            'popular' => 'Phổ biến',
                                        ][$action] ?? ucfirst($action);
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 sticky left-0 bg-white">
                                        <div class="flex items-center">
                                            <span class="ml-4">{{ $actionDisplayName }}</span>
                                            <span class="ml-2 text-xs text-gray-400">({{ $permission->name }})</span>
                                        </div>
                                    </td>
                                    @foreach ($roles as $role)
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if ($role->name === 'super_admin' || $role->hasPermissionTo($permission->name))
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                                                    </svg>
                                                    Có
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd">
                                                        </path>
                                                    </svg>
                                                    Không
                                                </span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Admin Users List -->
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mt-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <h4 class="text-lg font-semibold text-gray-900">Danh sách Admin Users</h4>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vai trò</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quyền</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($adminUsers as $user)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-blue-600 flex items-center justify-center text-white font-semibold">
                                            {{ strtoupper(substr($user->full_name ?? 'A', 0, 2)) }}
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $user->full_name ?? 'N/A' }}</div>
                                            <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @foreach ($user->roles as $role)
                                        <span
                                            class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium mr-1
                                            {{ $role->name === 'super_admin' ? 'bg-red-100 text-red-800' : ($role->name === 'admin' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $role->name)) }}
                                        </span>
                                    @endforeach
                                    @if ($user->roles->isEmpty())
                                        <span class="text-sm text-gray-400">Chưa có vai trò</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">
                                        {{ $user->getAllPermissions()->count() }} quyền
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        @if ($user->getAllPermissions()->count() > 0)
                                            {{ $user->getAllPermissions()->take(3)->pluck('name')->implode(', ') }}
                                            @if ($user->getAllPermissions()->count() > 3)
                                                và {{ $user->getAllPermissions()->count() - 3 }} quyền khác
                                            @endif
                                        @else
                                            Không có quyền nào
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    @if ($user->id !== 1)
                                        <button type="button" class="text-blue-600 hover:text-blue-900 mr-3" onclick="editUserPermissions({{ $user->id }}, '{{ $user->full_name }}')">
                                            Chỉnh sửa quyền
                                        </button>
                                    @else
                                        <span class="text-gray-400">Super Admin</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Assign Permission Modal -->
    <div id="assignModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-medium text-gray-900">Phân quyền cho Admin</h3>
                    <button type="button" class="text-gray-400 hover:text-gray-600" onclick="closeAssignModal()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <form id="assignPermissionForm" method="POST" action="{{ route('admin.permissions.assign') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">Chọn Admin User</label>
                        <select name="user_id" id="user_id" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                            <option value="">-- Chọn Admin User --</option>
                            @foreach ($adminUsers as $user)
                                @if ($user->id !== 1)
                                    <option value="{{ $user->id }}">{{ $user->full_name }} ({{ $user->email }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Chọn vai trò</label>
                        <div class="space-y-2">
                            @foreach ($roles as $role)
                                @if ($role->name !== 'super_admin')
                                    <label class="flex items-center">
                                        <input type="radio" name="role" value="{{ $role->name }}" class="mr-2">
                                        <span class="text-sm">{{ ucfirst(str_replace('_', ' ', $role->name)) }}</span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hoặc chọn quyền cụ thể</label>
                        <div class="max-h-64 overflow-y-auto border border-gray-200 rounded-md p-4">
                            @foreach ($groupedPermissions as $module => $modulePermissions)
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-900 mb-2">
                                        {{ $moduleDisplayNames[$module] ?? ucfirst($module) }}
                                    </h4>
                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ($modulePermissions as $permission)
                                            @php
                                                $action = explode('.', $permission->name)[1];
                                            @endphp
                                            <label class="flex items-center text-sm">
                                                <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" class="mr-2">
                                                <span>{{ $actionDisplayNames[$action] ?? ucfirst($action) }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4">
                        <button type="button" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400" onclick="closeAssignModal()">
                            Hủy
                        </button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Lưu phân quyền
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        function openAssignModal() {
            document.getElementById('assignModal').classList.remove('hidden');
        }

        function closeAssignModal() {
            document.getElementById('assignModal').classList.add('hidden');
            document.getElementById('assignPermissionForm').reset();
        }

        function editUserPermissions(userId, userName) {
            document.getElementById('user_id').value = userId;
            openAssignModal();
        }

        // Handle role selection - auto check permissions
        document.querySelectorAll('input[name="role"]').forEach(function(radio) {
            radio.addEventListener('change', function() {
                // Uncheck all permission checkboxes first
                document.querySelectorAll('input[name="permissions[]"]').forEach(function(checkbox) {
                    checkbox.checked = false;
                });

                // Auto-select permissions based on role
                if (this.value === 'admin') {
                    // Auto-select admin permissions
                    const adminPermissions = [
                        'dashboard.view',
                        'news.view', 'news.create', 'news.edit', 'news.delete', 'news.config', 'news.bulk_delete', 'news.toggle_featured', 'news.export',
                        'banner.view', 'banner.create', 'banner.edit', 'banner.delete', 'banner.group', 'banner.toggle_status',
                        'category.view', 'category.create', 'category.edit', 'category.delete', 'category.toggle_status',
                        'video.view', 'video.create', 'video.edit', 'video.delete', 'video.toggle_status', 'video.toggle_featured',
                        'user.view', 'user.create', 'user.edit', 'user.delete', 'user.export', 'user.update_status', 'user.bulk_delete',
                        'user_admin.view', 'user_admin.create', 'user_admin.edit', 'user_admin.delete', 'user_admin.toggle_status',
                        'comment.view', 'comment.edit', 'comment.delete', 'comment.approve', 'comment.reject', 'comment.spam', 'comment.bulk_approve', 'comment.bulk_reject', 'comment.bulk_delete', 'comment.export', 'comment.auto_moderation',
                        'sensitive_words.view', 'sensitive_words.create', 'sensitive_words.edit', 'sensitive_words.delete', 'sensitive_words.toggle_status', 'sensitive_words.bulk_delete', 'sensitive_words.import',
                        'chart.view',
                        'config.view', 'config.edit',
                        'permissions.view', 'permissions.assign',
                        'file_manager.view', 'file_manager.upload', 'file_manager.create_folder', 'file_manager.delete', 'file_manager.rename',
                        'email_template.view', 'email_template.create', 'email_template.edit', 'email_template.delete', 'email_template.preview', 'email_template.toggle_status', 'email_template.test_smtp', 'email_template.test_email',
                        'news_email.view', 'news_email.send', 'news_email.history', 'news_email.unsubscribe',
                        'tags.view', 'tags.create', 'tags.edit', 'tags.delete', 'tags.toggle_status', 'tags.search', 'tags.popular'
                    ];

                    adminPermissions.forEach(function(permission) {
                        const checkbox = document.querySelector(`input[value="${permission}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                } else if (this.value === 'editor') {
                    // Auto-select editor permissions
                    const editorPermissions = [
                        'dashboard.view',
                        'news.view', 'news.create', 'news.edit', 'news.toggle_featured',
                        'banner.view', 'banner.create', 'banner.edit',
                        'category.view', 'category.create', 'category.edit',
                        'video.view', 'video.create', 'video.edit', 'video.toggle_featured',
                        'comment.view', 'comment.edit', 'comment.approve', 'comment.reject', 'comment.spam',
                        'sensitive_words.view', 'sensitive_words.create', 'sensitive_words.edit',
                        'chart.view',
                        'file_manager.view', 'file_manager.upload', 'file_manager.create_folder',
                        'email_template.view',
                        'news_email.view',
                        'tags.view', 'tags.create', 'tags.edit'
                    ];

                    editorPermissions.forEach(function(permission) {
                        const checkbox = document.querySelector(`input[value="${permission}"]`);
                        if (checkbox) checkbox.checked = true;
                    });
                }
            });
        });
    </script>
@endpush
