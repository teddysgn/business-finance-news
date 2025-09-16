@extends('Admin::master')

@section('title', 'Quản lý Template Email')

@section('content')
    <div class="p-6 min-h-screen bg-gray-50">
        @include('Admin::components.header', [
            'pageTitle' => 'Quản lý Template Email',
            'pageDescription' => 'Tạo và quản lý các mẫu email để gửi cho người dùng',
        ])

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-6 py-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle text-lg mr-3"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 px-6 py-4 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle text-lg mr-3"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-900 flex items-center">
                        <i class="fas fa-list text-indigo-600 mr-3"></i>
                        Danh sách Template Email
                    </h2>
                    <a href="{{ route('admin.email-template.create') }}"
                        class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-6 py-2.5 rounded-lg font-medium transition-all duration-200 flex items-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                        <i class="fas fa-plus mr-2"></i>
                        Tạo Template Mới
                    </a>
                </div>
            </div>

            <div class="overflow-hidden">
                @if ($templates->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tiêu đề Template</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Slug</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Tiêu đề Email</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Trạng thái</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">Ngày tạo</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($templates as $template)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 font-semibold text-gray-900">{{ $template->title }}</td>
                                        <td class="px-6 py-4">
                                            <code class="bg-gray-100 text-purple-600 px-2 py-1 rounded text-sm font-mono">
                                                {{ $template->slug }}
                                            </code>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">{{ Str::limit($template->email_subject, 50) }}</td>
                                        <td class="px-6 py-4">
                                            <label class="relative inline-block w-12 h-6 cursor-pointer">
                                                <input type="checkbox" class="sr-only peer" {{ $template->is_active ? 'checked' : '' }} onchange="toggleStatus({{ $template->id }})">
                                                <div
                                                    class="w-12 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-6 peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600">
                                                </div>
                                            </label>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-sm">{{ $template->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex justify-center space-x-2">
                                                <a href="{{ route('admin.email-template.preview', $template->id) }}" class="w-8 h-8 bg-purple-100 hover:bg-purple-200 text-purple-600 rounded-lg flex items-center justify-center transition-colors duration-200" title="Xem trước" target="_blank">
                                                    <i class="fas fa-eye text-sm"></i>
                                                </a>
                                                <a href="{{ route('admin.email-template.edit', $template->id) }}" class="w-8 h-8 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-lg flex items-center justify-center transition-colors duration-200" title="Chỉnh sửa">
                                                    <i class="fas fa-edit text-sm"></i>
                                                </a>
                                                <button type="button" class="w-8 h-8 bg-red-100 hover:bg-red-200 text-red-600 rounded-lg flex items-center justify-center transition-colors duration-200" title="Xóa" onclick="deleteTemplate({{ $template->id }}, '{{ addslashes($template->title) }}')">
                                                    <i class="fas fa-trash text-sm"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        {{ $templates->links() }}
                    </div>
                @else
                    <div class="text-center py-16 px-6">
                        <div class="max-w-md mx-auto">
                            <i class="fas fa-inbox text-6xl text-gray-300 mb-6"></i>
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Chưa có template email nào</h3>
                            <p class="text-gray-600 mb-6">Tạo template email đầu tiên để bắt đầu gửi email cho người dùng</p>
                            <a href="{{ route('admin.email-template.create') }}"
                                class="bg-gradient-to-r from-indigo-600 to-indigo-700 hover:from-indigo-700 hover:to-indigo-800 text-white px-6 py-3 rounded-lg font-medium transition-all duration-200 inline-flex items-center shadow-sm hover:shadow-md transform hover:-translate-y-0.5">
                                <i class="fas fa-plus mr-2"></i>
                                Tạo Template Đầu Tiên
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900">Xác nhận xóa</h3>
                </div>
                <p id="deleteMessage" class="text-gray-600 mb-6"></p>
                <div class="flex space-x-3 justify-end">
                    <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-medium transition-colors duration-200">
                        Hủy
                    </button>
                    <button type="button" id="confirmDelete" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition-colors duration-200">
                        Xóa
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Toggle template status
        function toggleStatus(templateId) {
            fetch('/admin/template-email/doi-trang-thai/' + templateId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification(data.message, 'success');
                    } else {
                        showNotification(data.message, 'error');
                        // Revert the toggle
                        const checkbox = event.target;
                        checkbox.checked = !checkbox.checked;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Có lỗi xảy ra khi cập nhật trạng thái', 'error');
                    // Revert the toggle
                    const checkbox = event.target;
                    checkbox.checked = !checkbox.checked;
                });
        }

        // Delete template
        let deleteTemplateId = null;

        function deleteTemplate(templateId, templateTitle) {
            deleteTemplateId = templateId;
            document.getElementById('deleteMessage').textContent = `Bạn có chắc chắn muốn xóa template "${templateTitle}"? Thao tác này không thể hoàn tác.`;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteTemplateId = null;
        }

        document.getElementById('confirmDelete').addEventListener('click', function() {
            if (deleteTemplateId) {
                // Create form and submit
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/admin/template-email/xoa/' + deleteTemplateId;

                // Add CSRF token
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                form.appendChild(csrfInput);

                // Add method override
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                document.body.appendChild(form);
                form.submit();
            }
        });

        // Notification function
        function showNotification(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-lg shadow-lg border ${
        type === 'success'
            ? 'bg-green-50 border-green-200 text-green-800'
            : 'bg-red-50 border-red-200 text-red-800'
    } max-w-sm`;

            notification.innerHTML = `
        <div class="flex items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} mr-3"></i>
            <span>${message}</span>
        </div>
    `;

            document.body.appendChild(notification);

            // Auto remove after 5 seconds
            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Close modal when clicking outside
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });
    </script>
@endsection
