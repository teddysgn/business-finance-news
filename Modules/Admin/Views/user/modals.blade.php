<!-- User Detail Modal -->
<div id="userDetailModal" class="fixed inset-0 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all max-w-2xl w-full">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-900">Chi tiết user</h3>
                    <button type="button" onclick="closeModal('userDetailModal')" class="text-gray-400 hover:text-gray-600 p-1">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6">
                <!-- Header Info -->
                <div class="flex items-center space-x-4 mb-6">
                    <img id="userDetailAvatar" src="/images/default-avatar.svg" alt="Avatar" class="w-16 h-16 rounded-full object-cover">
                    <div class="flex-1">
                        <h4 id="userDetailName" class="text-xl font-semibold text-gray-900">Đang tải...</h4>
                        <p id="userDetailEmail" class="text-gray-600">Đang tải...</p>
                        <div class="mt-2" id="userDetailStatus">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <i class="fas fa-circle text-xs mr-1"></i>Hoạt động
                            </span>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ID</label>
                        <p id="userInfoId" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Họ tên</label>
                        <p id="userInfoName" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p id="userInfoEmail" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Số điện thoại</label>
                        <p id="userInfoPhone" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <p id="userInfoUsername" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Trạng thái</label>
                        <p id="userInfoStatus" class="text-gray-900">-</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ngày tham gia</label>
                        <p id="userInfoJoinDate" class="text-gray-900">-</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- User Form Modal (Create/Edit) -->
<div id="userFormModal" class="fixed inset-0 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>

        <div class="relative bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all max-w-2xl w-full">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 id="userFormModalTitle" class="text-lg font-semibold text-gray-900">Thêm user mới</h3>
                    <button type="button" onclick="closeModal('userFormModal')" class="text-gray-400 hover:text-gray-600 p-1">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <form id="userForm" class="p-6">
                <input type="hidden" id="userId" name="user_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                    <!-- Họ tên -->
                    <div class="md:col-span-2">
                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-1">
                            Họ tên <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="fullName" autocomplete="off" name="full_name" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" autocomplete="off" name="email" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Số điện thoại -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">
                            Số điện thoại <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" id="phone" autocomplete="off" name="phone" required class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">
                            Username
                        </label>
                        <input type="text" autocomplete="off" id="username" name="username" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                    </div>

                    <!-- Mật khẩu -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                            Mật khẩu
                            <span id="passwordRequired" class="text-red-500">*</span>
                        </label>
                        <input type="password" id="password" autocomplete="off" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                        <p class="text-xs text-gray-500 mt-1">Để trống nếu không muốn đổi mật khẩu (khi chỉnh sửa)</p>
                    </div>

                    <!-- Trạng thái hoạt động - Toggle switch -->
                    <div class="md:col-span-2">
                        <label class="flex items-center space-x-3">
                            <span class="text-sm font-medium text-gray-700">Trạng thái hoạt động</span>
                            <div class="relative">
                                <input type="checkbox" id="isActive" name="is_active" value="1" class="sr-only">
                                <div class="block bg-gray-200 w-14 h-8 rounded-full"></div>
                                <div class="dot absolute left-1 top-1 bg-white w-6 h-6 rounded-full transition"></div>
                            </div>
                            <span class="text-sm text-gray-500" id="statusLabel">Hoạt động</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-1">Bật để cho phép user hoạt động, tắt để cấm user</p>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="closeModal('userFormModal')" class="px-6 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 transition-colors">
                        Hủy
                    </button>
                    <button type="submit" class="px-6 py-2 bg-primary text-white rounded-lg hover:bg-blue-700 transition-colors">
                        <span id="submitButtonText">Tạo user</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Close modal function
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(event) {
        const modals = ['userDetailModal', 'userFormModal'];
        modals.forEach(modalId => {
            const modal = document.getElementById(modalId);
            const modalContent = modal.querySelector('.relative');
            if (event.target === modal) {
                modal.classList.add('hidden');
            }
        });
    });

    // Toggle switch functionality
    $(document).ready(function() {
        // Custom toggle switch
        $('#isActive').on('change', function() {
            const isChecked = $(this).is(':checked');
            const dot = $(this).siblings('.block').siblings('.dot');
            const label = $('#statusLabel');

            if (isChecked) {
                $(this).siblings('.block').removeClass('bg-gray-200').addClass('bg-green-500');
                dot.removeClass('left-1').addClass('left-8');
                label.text('Hoạt động').removeClass('text-gray-500').addClass('text-green-600');
            } else {
                $(this).siblings('.block').removeClass('bg-green-500').addClass('bg-gray-200');
                dot.removeClass('left-8').addClass('left-1');
                label.text('Bị cấm').removeClass('text-green-600').addClass('text-red-600');
            }
        });

        // Initialize switch state
        $('#isActive').trigger('change');

        // Form submission
        $('#userForm').on('submit', function(e) {
            e.preventDefault();

            const userId = $('#userId').val();
            const isEdit = userId !== '';
            const url = isEdit ? `/admin/nguoi-dung/${userId}` : '/admin/nguoi-dung';
            const method = isEdit ? 'PUT' : 'POST';

            const formData = {
                full_name: $('#fullName').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                username: $('#username').val(),
                is_active: $('#isActive').is(':checked')
            };

            if ($('#password').val()) {
                formData.password = $('#password').val();
            }

            // Clear previous errors
            $('.error-text').remove();
            $('.border-red-500').removeClass('border-red-500');

            // Disable submit button
            const submitBtn = $('button[type="submit"]');
            const originalText = submitBtn.find('#submitButtonText').text();
            submitBtn.prop('disabled', true).find('#submitButtonText').text('Đang xử lý...');

            $.ajax({
                url: url,
                method: method,
                data: formData,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        closeModal('userFormModal');
                        window.userManager.loadUsers();
                        window.userManager.showToast(response.message);
                    } else {
                        window.userManager.showToast(response.message || 'Có lỗi xảy ra', 'error');
                    }
                },
                error: function(xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(field => {
                            const input = $(`[name="${field}"]`);
                            input.addClass('border-red-500');
                            input.after(`<div class="error-text text-red-500 text-xs mt-1">${errors[field][0]}</div>`);
                        });
                    } else {
                        const message = xhr.responseJSON?.message || 'Có lỗi xảy ra';
                        window.userManager.showToast(message, 'error');
                    }
                },
                complete: function() {
                    submitBtn.prop('disabled', false).find('#submitButtonText').text(originalText);
                }
            });
        });
    });
</script>

<style>
    /* Custom toggle switch styles */
    input:checked~.block {
        background-color: #3B82F6;
    }

    input:checked~.dot {
        transform: translateX(23px);
    }

    .dot {
        transition: transform 0.3s ease;
    }
</style>
