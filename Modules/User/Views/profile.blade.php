@extends('Master::Master')

@section('title', 'Thông tin cá nhân')

@section('content')
    <div class="min-h-screen bg-gray-50 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Profile Overview -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 flex flex-col md:flex-row items-center md:items-start space-y-4 md:space-y-0 md:space-x-6 mb-6">
                <div class="flex-shrink-0 relative">
                    <div id="avatarContainer" class="avatar-container w-24 h-24 md:w-32 md:h-32 rounded-full ring-4 ring-white shadow-lg cursor-pointer">
                        <img id="profileOverviewAvatar" src="{{ $user->avatar ? route('uploads', $user->avatar) : '/images/default-avatar.svg' }}" alt="User Avatar" class="w-full h-full rounded-full object-cover">
                        <div class="avatar-overlay">
                            <i class="fas fa-camera"></i>
                        </div>
                    </div>
                    <input type="file" id="avatarInput" accept="image/*" class="hidden">
                    <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-500 border-2 border-white rounded-full"></div>
                </div>

                <div class="flex-1 text-center md:text-left">
                    <h2 id="profileOverviewName" class="text-2xl font-bold text-gray-900">
                        {{ $user->full_name ?? $user->first_name . ' ' . $user->last_name }}
                    </h2>
                    <p id="profileOverviewEmail" class="text-gray-600 mb-2">{{ $user->email }}</p>
                    <div class="flex items-center justify-center md:justify-start space-x-4">
                        <span id="profileOverviewRole" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                            <i class="fas fa-user mr-1"></i>{{ $user->roles->first()->name ?? 'User' }}
                        </span>
                        <span id="profileOverviewStatus" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                            <i class="fas fa-circle text-xs mr-1"></i>Hoạt động
                        </span>
                    </div>
                    <div id="avatarActionButtons" class="mt-4 flex justify-center md:justify-start space-x-3 hidden">
                        <button id="saveAvatarBtn" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm">
                            <i class="fas fa-save mr-2"></i>Lưu Avatar
                        </button>
                        <button id="removeAvatarBtn" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors text-sm">
                            <i class="fas fa-trash-alt mr-2"></i>Xóa Avatar
                        </button>
                    </div>
                </div>

                <div class="flex-shrink-0 flex flex-col sm:flex-row gap-3">
                    <button id="changePasswordBtn" class="px-4 py-2 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors">
                        <i class="fas fa-key mr-2"></i>Đổi mật khẩu
                    </button>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-id-card text-blue-600 mr-2"></i>
                    Thông tin cá nhân
                </h3>
                <form id="personalInfoForm" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @csrf
                    <div>
                        <label for="fullName" class="block text-sm font-medium text-gray-700 mb-2">Họ và tên</label>
                        <input type="text" id="fullName" name="full_name" value="{{ $user->full_name ?? $user->first_name . ' ' . $user->last_name }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors"
                            placeholder="Nhập họ và tên">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input type="email" id="email" name="email" value="{{ $user->email }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 cursor-not-allowed" disabled>
                        <p class="mt-1 text-sm text-gray-500">Email không thể thay đổi.</p>
                    </div>
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Số điện thoại</label>
                        <input type="tel" id="phone" name="phone" value="{{ $user->phone }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" placeholder="Nhập số điện thoại">
                    </div>
                    <div>
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Địa chỉ</label>
                        <input type="text" id="address" name="address" value="{{ $user->address }}" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-colors" placeholder="Nhập địa chỉ">
                    </div>
                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-green-600 text-white rounded-xl hover:bg-green-700 transition-colors">
                            <i class="fas fa-save mr-2"></i>Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Reading History -->
            <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-history text-blue-600 mr-2"></i>
                    Lịch sử đọc bài viết
                </h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STT</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiêu đề bài viết</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ngày đọc</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lượt xem</th>
                            </tr>
                        </thead>
                        <tbody id="readingHistoryTableBody" class="bg-white divide-y divide-gray-200">
                            <!-- Reading history rows will be populated by JS -->
                        </tbody>
                    </table>
                </div>
                <div id="noReadingHistory" class="text-center py-12 text-gray-500 hidden">
                    <i class="fas fa-book-open text-4xl text-gray-300 mb-4"></i>
                    <p class="text-lg font-medium">Chưa có lịch sử đọc nào</p>
                    <p class="text-sm">Bạn chưa đọc bài viết nào gần đây.</p>
                </div>
                <div id="readingHistoryPagination" class="mt-6 flex justify-center space-x-2">
                    <!-- Pagination buttons will be populated by JS -->
                </div>
            </div>
        </div>
    </div>

    <!-- Change Password Modal -->
    <div id="changePasswordModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="modal bg-white rounded-2xl shadow-xl max-w-md w-full">
            <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Đổi mật khẩu</h3>
                    <button id="closePasswordModal" class="text-white/80 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>
            <div class="p-6">
                <form id="changePasswordForm" class="space-y-4">
                    @csrf
                    <div>
                        <label for="oldPassword" class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu cũ</label>
                        <input type="password" id="oldPassword" name="current_password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors" placeholder="Nhập mật khẩu cũ">
                    </div>
                    <div>
                        <label for="newPassword" class="block text-sm font-medium text-gray-700 mb-2">Mật khẩu mới</label>
                        <input type="password" id="newPassword" name="password" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors" placeholder="Nhập mật khẩu mới">
                    </div>
                    <div>
                        <label for="confirmNewPassword" class="block text-sm font-medium text-gray-700 mb-2">Xác nhận mật khẩu mới</label>
                        <input type="password" id="confirmNewPassword" name="password_confirmation" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-colors" placeholder="Xác nhận mật khẩu mới">
                    </div>
                    <div class="flex justify-end space-x-4">
                        <button type="button" id="cancelPasswordChange" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                            Huỷ
                        </button>
                        <button type="submit" class="px-6 py-3 bg-orange-500 text-white rounded-xl hover:bg-orange-600 transition-colors">
                            <i class="fas fa-key mr-2"></i>Đổi mật khẩu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Modal animations */
        .modal {
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .modal.hide {
            animation: modalFadeOut 0.3s ease-in forwards;
        }

        @keyframes modalFadeOut {
            from {
                opacity: 1;
                transform: scale(1);
            }

            to {
                opacity: 0;
                transform: scale(0.9);
            }
        }

        /* Avatar preview */
        .avatar-container {
            position: relative;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .avatar-container:hover .avatar-overlay {
            opacity: 1;
        }

        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background-color: rgba(0, 0, 0, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .avatar-overlay i {
            color: white;
            font-size: 1.5rem;
        }

        /* Reading history table */
        .reading-history-row {
            transition: all 0.2s ease;
        }

        .reading-history-row:hover {
            background-color: #f8fafc;
        }
    </style>

@endsection

@push('js')
    <script type="module" src="{{ asset('js/reading-history.js') }}"></script>
    <script type="module">
        $(document).ready(function() {
            let newAvatarFile = null;
            let currentReadingHistoryPage = 1;
            const articlesPerPage = 5;

            // Utility functions
            function closeModal(modalElement) {
                modalElement.addClass('hide');
                setTimeout(() => {
                    modalElement.addClass('hidden').removeClass('hide');
                }, 300);
            }

            function formatDate(dateString) {
                if (!dateString) return "-";
                const date = new Date(dateString);
                return date.toLocaleDateString("vi-VN");
            }

            // Load reading history from localStorage
            function loadReadingHistory() {
                const readingHistoryIds = window.readingHistory.getHistory();
                if (readingHistoryIds.length === 0) {
                    $('#noReadingHistory').removeClass('hidden');
                    $('#readingHistoryPagination').addClass('hidden');
                    return;
                }

                // Fetch news data from server
                $.ajax({
                    url: '{{ route('user.reading-history') }}',
                    method: 'GET',
                    data: {
                        ids: readingHistoryIds
                    },
                    success: function(response) {
                        if (response.success) {
                            renderReadingHistory(response.data);
                        } else {
                            $('#noReadingHistory').removeClass('hidden');
                            $('#readingHistoryPagination').addClass('hidden');
                        }
                    },
                    error: function() {
                        $('#noReadingHistory').removeClass('hidden');
                        $('#readingHistoryPagination').addClass('hidden');
                    }
                });
            }

            // Render reading history
            function renderReadingHistory(history) {
                const startIndex = (currentReadingHistoryPage - 1) * articlesPerPage;
                const endIndex = startIndex + articlesPerPage;
                const paginatedHistory = history.slice(startIndex, endIndex);

                $('#readingHistoryTableBody').empty();

                if (paginatedHistory.length === 0) {
                    $('#noReadingHistory').removeClass('hidden');
                    $('#readingHistoryPagination').addClass('hidden');
                } else {
                    $('#noReadingHistory').addClass('hidden');
                    $('#readingHistoryPagination').removeClass('hidden');

                    paginatedHistory.forEach((article, index) => {
                        const row = `
                    <tr class="reading-history-row">
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${startIndex + index + 1}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800">
                            <a href="/tin-tuc/${article.friendly_link}" class="hover:text-blue-600">${article.title}</a>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatDate(article.created_at)}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${article.num_view.toLocaleString()}</td>
                    </tr>
                `;
                        $('#readingHistoryTableBody').append(row);
                    });
                }
                renderReadingHistoryPagination(history.length);
            }

            // Render pagination
            function renderReadingHistoryPagination(totalItems) {
                const totalPages = Math.ceil(totalItems / articlesPerPage);
                $('#readingHistoryPagination').empty();

                if (totalPages <= 1) return;

                const createButton = (text, page, isActive = false, isDisabled = false) => {
                    const button = $('<button>').text(text);
                    button.addClass(`px-3 py-2 text-sm font-medium rounded-lg transition-colors ${
                isActive ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 border border-gray-300 hover:bg-gray-50'
            } ${isDisabled ? 'opacity-50 cursor-not-allowed' : ''}`);
                    button.prop('disabled', isDisabled);
                    button.on('click', () => {
                        if (!isDisabled) {
                            currentReadingHistoryPage = page;
                            loadReadingHistory();
                        }
                    });
                    return button;
                };

                $('#readingHistoryPagination').append(
                    createButton('Trước', currentReadingHistoryPage - 1, false, currentReadingHistoryPage === 1)
                );

                let startPage = Math.max(1, currentReadingHistoryPage - 2);
                let endPage = Math.min(totalPages, currentReadingHistoryPage + 2);

                if (endPage - startPage < 4) {
                    if (startPage === 1) endPage = Math.min(totalPages, startPage + 4);
                    if (endPage === totalPages) startPage = Math.max(1, totalPages - 4);
                }

                if (startPage > 1) {
                    $('#readingHistoryPagination').append(createButton('1', 1));
                    if (startPage > 2) {
                        $('#readingHistoryPagination').append($('<span>').text('...').addClass('px-2 text-gray-500'));
                    }
                }

                for (let i = startPage; i <= endPage; i++) {
                    $('#readingHistoryPagination').append(createButton(i.toString(), i, i === currentReadingHistoryPage));
                }

                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) {
                        $('#readingHistoryPagination').append($('<span>').text('...').addClass('px-2 text-gray-500'));
                    }
                    $('#readingHistoryPagination').append(createButton(totalPages.toString(), totalPages));
                }

                $('#readingHistoryPagination').append(
                    createButton('Sau', currentReadingHistoryPage + 1, false, currentReadingHistoryPage === totalPages)
                );
            }

            // Personal Info Form Submission
            $('#personalInfoForm').on('submit', function(e) {
                e.preventDefault();

                $.ajax({
                    url: '{{ route('user.update-profile') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: response.message || 'Có lỗi xảy ra'
                            });
                        }
                    },
                    error: function(xhr) {
                        let message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi',
                            text: message
                        });
                    }
                });
            });

            // Change Password Modal
            $('#changePasswordBtn').on('click', function() {
                $('#changePasswordModal').removeClass('hidden');
                $('#changePasswordForm')[0].reset();
            });

            $('#closePasswordModal, #cancelPasswordChange').on('click', function() {
                closeModal($('#changePasswordModal'));
            });

            $('#changePasswordModal').on('click', function(e) {
                if (e.target === this) {
                    closeModal($(this));
                }
            });

            // Change Password Form Submission
            $('#changePasswordForm').on('submit', function(e) {
                e.preventDefault();

                const newPass = $('#newPassword').val();
                const confirmNewPass = $('#confirmNewPassword').val();

                if (newPass !== confirmNewPass) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi',
                        text: 'Mật khẩu mới và xác nhận mật khẩu không khớp.'
                    });
                    return;
                }

                $.ajax({
                    url: '{{ route('user.update-password') }}',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Thành công',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            closeModal($('#changePasswordModal'));
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: response.message || 'Có lỗi xảy ra'
                            });
                        }
                    },
                    error: function(xhr) {
                        let message = 'Có lỗi xảy ra';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi',
                            text: message
                        });
                    }
                });
            });

            // Avatar Management
            $('#avatarContainer').on('click', function() {
                $('#avatarInput').click();
            });

            $('#avatarInput').on('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    if (file.size > 2 * 1024 * 1024) { // 2MB limit
                        Swal.fire({
                            icon: 'error',
                            title: 'Lỗi',
                            text: 'Kích thước ảnh tối đa 2MB.'
                        });
                        newAvatarFile = null;
                        $('#avatarActionButtons').addClass('hidden');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $('#profileOverviewAvatar').attr('src', event.target.result);
                        newAvatarFile = file;
                        $('#avatarActionButtons').removeClass('hidden');
                    };
                    reader.readAsDataURL(file);
                }
            });

            $('#saveAvatarBtn').on('click', function() {
                if (newAvatarFile) {
                    const formData = new FormData();
                    formData.append('avatar', newAvatarFile);
                    formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                    $.ajax({
                        url: '{{ route('user.update-avatar') }}',
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Thành công',
                                    text: response.message,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                newAvatarFile = null;
                                $('#avatarActionButtons').addClass('hidden');
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi',
                                    text: response.message || 'Có lỗi xảy ra'
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                icon: 'error',
                                title: 'Lỗi',
                                text: 'Có lỗi xảy ra khi tải ảnh lên'
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Thông báo',
                        text: 'Chưa có ảnh mới để lưu.'
                    });
                }
            });

            $('#removeAvatarBtn').on('click', function() {
                Swal.fire({
                    title: 'Xác nhận',
                    text: 'Bạn có chắc muốn xóa avatar?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Xóa',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('user.remove-avatar') }}',
                            method: 'POST',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#profileOverviewAvatar').attr('src', '/images/default-avatar.svg');
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Thành công',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                    newAvatarFile = null;
                                    $('#avatarActionButtons').addClass('hidden');
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Lỗi',
                                        text: response.message || 'Có lỗi xảy ra'
                                    });
                                }
                            },
                            error: function() {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Lỗi',
                                    text: 'Có lỗi xảy ra khi xóa avatar'
                                });
                            }
                        });
                    }
                });
            });

            // Keyboard shortcuts
            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (!$('#changePasswordModal').hasClass('hidden')) {
                        closeModal($('#changePasswordModal'));
                    }
                }
            });

            // Initialize
            loadReadingHistory();
        });
    </script>
@endpush
