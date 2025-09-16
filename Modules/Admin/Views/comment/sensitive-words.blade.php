@extends('Admin::master')

@section('css')
    <link rel="stylesheet" href="{{ mix('css/comment.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endsection

@section('content')
    <main class="bg-gray-50">
        <!-- Main Content -->
        <div id="mainContent" class="min-h-screen">
            <!-- Header -->
            <header class="sticky top-0 z-30 sticky-header shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-4 py-3">
                    <!-- Left Section -->
                    <div class="flex items-center space-x-4">
                        <!-- Mobile Toggle Button -->
                        <button id="toggleSidebarMobile" class="lg:hidden p-2 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-xl transition-all duration-200">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Desktop Toggle Button -->
                        <button id="toggleSidebarDesktop" class="hidden lg:flex items-center justify-center w-10 h-10 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-xl transition-all duration-200 toggle-btn" title="Toggle Sidebar (Ctrl+B)">
                            <i class="fas fa-bars text-lg" id="desktopToggleIcon"></i>
                        </button>

                        <div class="border-l border-gray-200 h-8 hidden lg:block"></div>

                        <div>
                            <h2 id="pageTitle" class="text-xl lg:text-2xl font-bold text-gray-800">Quản lý Từ khóa Nhạy cảm</h2>
                            <p class="text-sm text-gray-500 hidden sm:block">Quản lý danh sách từ khóa nhạy cảm để tự động kiểm duyệt bình luận</p>
                        </div>
                    </div>

                    <!-- Right Section -->
                    <div class="flex items-center space-x-2 lg:space-x-4">
                        <!-- Bulk Actions -->
                        <div id="bulkActions" class="bulk-actions hidden bg-white border border-gray-200 rounded-lg px-4 py-2 shadow-sm">
                            <div class="flex items-center space-x-3">
                                <span class="text-sm text-gray-600" id="selectedCount">0 đã chọn</span>
                                <div class="border-l border-gray-200 h-4"></div>
                                <button id="bulkDelete" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                    <i class="fas fa-trash mr-1"></i>Xóa
                                </button>
                            </div>
                        </div>

                        <!-- Add Word Button -->
                        <button id="addWordBtn" class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors duration-200 flex items-center space-x-2">
                            <i class="fas fa-plus"></i>
                            <span>Thêm từ khóa</span>
                        </button>

                        <!-- Import Button -->
                        <button id="importBtn" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors duration-200 flex items-center space-x-2">
                            <i class="fas fa-upload"></i>
                            <span>Import</span>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Main Content Area -->
            <main class="p-4 lg:p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Tổng từ khóa</p>
                                <p class="text-3xl font-bold text-gray-900" id="totalWords">0</p>
                            </div>
                            <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-shield-alt text-blue-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Đang hoạt động</p>
                                <p class="text-3xl font-bold text-gray-900" id="activeWords">0</p>
                            </div>
                            <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-check-circle text-green-600 text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Đã tắt</p>
                                <p class="text-3xl font-bold text-gray-900" id="inactiveWords">0</p>
                            </div>
                            <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-times-circle text-red-600 text-xl"></i>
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
                                <input type="text" id="searchInput" placeholder="Tìm kiếm từ khóa..." class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="flex flex-wrap items-center gap-3">
                            <!-- Status Filter -->
                            <select id="statusFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                <option value="">Tất cả trạng thái</option>
                                <option value="1">Đang hoạt động</option>
                                <option value="0">Đã tắt</option>
                            </select>

                            <!-- Sort Filter -->
                            <select id="sortFilter" class="px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                <option value="word">Sắp xếp theo từ khóa</option>
                                <option value="created_at">Sắp xếp theo ngày tạo</option>
                                <option value="updated_at">Sắp xếp theo ngày cập nhật</option>
                            </select>

                            <!-- Apply Filter Button -->
                            <button id="applyFilterBtn" class="bg-blue-600 text-white px-4 py-3 rounded-xl hover:bg-blue-700 transition-colors duration-200 flex items-center space-x-2">
                                <i class="fas fa-filter"></i>
                            </button>

                            <!-- Clear Filter Button -->
                            <button id="clearFilterBtn" class="bg-gray-500 text-white px-4 py-3 rounded-xl hover:bg-gray-600 transition-colors duration-200 flex items-center">
                                <i class="fas fa-times"></i>
                                <span></span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Words Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table id="wordsTable" class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:ring-primary">
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STT</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Từ khóa</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mô tả</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Người tạo</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="wordsTableBody" class="bg-white divide-y divide-gray-200">
                                <!-- Table rows will be populated by JavaScript -->
                            </tbody>
                        </table>
                    </div>

                    <!-- Empty State -->
                    <div id="emptyState" class="text-center py-12 hidden">
                        <i class="fas fa-shield-alt text-4xl text-gray-300 mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Chưa có từ khóa nhạy cảm</h3>
                        <p class="text-gray-500 mb-4">Bắt đầu bằng cách thêm từ khóa đầu tiên</p>
                        <button id="addFirstWordBtn" class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700 transition-colors duration-200">
                            <i class="fas fa-plus mr-2"></i>Thêm từ khóa
                        </button>
                    </div>

                    <!-- Loading State -->
                    <div id="loadingState" class="text-center py-12">
                        <i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Đang tải dữ liệu...</p>
                    </div>
                </div>
            </main>
        </div>
    </main>

    <!-- Add/Edit Word Modal -->
    <div id="wordModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="modal bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[95vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white" id="modalTitle">Thêm từ khóa nhạy cảm</h3>
                    <button id="closeWordModal" class="text-white/80 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <form id="wordForm" class="p-6">
                <input type="hidden" id="wordId" name="id">

                <div class="space-y-6">
                    <!-- Word Input -->
                    <div>
                        <label for="wordInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Từ khóa <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="wordInput" name="word" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Nhập từ khóa nhạy cảm">
                        <div id="wordError" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Description Input -->
                    <div>
                        <label for="descriptionInput" class="block text-sm font-medium text-gray-700 mb-2">
                            Mô tả
                        </label>
                        <textarea id="descriptionInput" name="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Mô tả về từ khóa này (tùy chọn)"></textarea>
                        <div id="descriptionError" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>

                    <!-- Status Toggle -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" id="isActiveInput" name="is_active" class="rounded border-gray-300 text-primary focus:ring-primary" checked>
                            <span class="ml-2 text-sm font-medium text-gray-700">Đang hoạt động</span>
                        </label>
                        <p class="text-xs text-gray-500 mt-1">Từ khóa này sẽ được sử dụng để kiểm duyệt bình luận</p>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                    <button type="button" id="cancelWordBtn" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        Hủy
                    </button>
                    <button type="submit" id="saveWordBtn" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        <span id="saveWordText">Lưu</span>
                        <span id="saveWordLoading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Đang lưu...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Import Modal -->
    <div id="importModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="modal bg-white rounded-2xl shadow-xl max-w-2xl w-full max-h-[95vh] overflow-y-auto">
            <div class="bg-gradient-to-r from-green-600 to-green-700 px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Import từ khóa nhạy cảm</h3>
                    <button id="closeImportModal" class="text-white/80 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <form id="importForm" class="p-6">
                <div class="space-y-6">
                    <div>
                        <label for="importTextarea" class="block text-sm font-medium text-gray-700 mb-2">
                            Danh sách từ khóa <span class="text-red-500">*</span>
                        </label>
                        <textarea id="importTextarea" name="words" rows="10" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                            placeholder="Nhập danh sách từ khóa, mỗi từ một dòng&#10;Ví dụ:&#10;tệ&#10;vô nghĩa&#10;rác rưởi"></textarea>
                        <div id="importError" class="text-red-500 text-sm mt-1 hidden"></div>
                        <p class="text-xs text-gray-500 mt-2">
                            • Mỗi từ khóa trên một dòng riêng<br>
                            • Từ khóa trùng lặp sẽ được bỏ qua<br>
                            • Từ khóa quá dài (>255 ký tự) sẽ được bỏ qua
                        </p>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex items-center justify-end space-x-3 mt-8 pt-6 border-t border-gray-200">
                    <button type="button" id="cancelImportBtn" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        Hủy
                    </button>
                    <button type="submit" id="importSubmitBtn" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200">
                        <span id="importSubmitText">Import</span>
                        <span id="importSubmitLoading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Đang import...
                        </span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
        <div class="modal bg-white rounded-2xl shadow-xl max-w-md w-full">
            <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4 rounded-t-2xl">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-white">Xác nhận xóa</h3>
                    <button id="closeDeleteModal" class="text-white/80 hover:text-white">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
            </div>

            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center mr-4">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h4 class="text-lg font-semibold text-gray-900">Xóa từ khóa</h4>
                        <p class="text-gray-600">Bạn có chắc chắn muốn xóa từ khóa này?</p>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-6">
                    <p class="text-sm text-gray-700">
                        <strong>Từ khóa:</strong> <span id="deleteWordText" class="font-mono bg-gray-200 px-2 py-1 rounded"></span>
                    </p>
                </div>

                <div class="flex items-center justify-end space-x-3">
                    <button id="cancelDeleteBtn" class="px-4 py-2 text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        Hủy
                    </button>
                    <button id="confirmDeleteBtn" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
                        <span id="confirmDeleteText">Xóa</span>
                        <span id="confirmDeleteLoading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Đang xóa...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    {{-- <script src="{{ asset('js/sensitive-words.js') }}"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // --- Helper ---
        function showSuccess(msg) {
            Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: msg,
                timer: 2000,
                showConfirmButton: false
            });
        }

        function showError(msg) {
            Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: msg
            });
        }

        function showConfirm(msg, cb) {
            Swal.fire({
                title: 'Xác nhận',
                text: msg,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Xóa',
                cancelButtonText: 'Hủy',
            }).then((result) => {
                if (result.isConfirmed) cb();
            });
        }

        // --- State ---
        let currentEditId = null;
        let currentDeleteId = null;
        let currentDeleteWord = '';
        let selectedIds = [];

        // --- Load words ---
        function loadWords() {
            $('#loadingState').removeClass('hidden');
            $('#emptyState').addClass('hidden');
            $.ajax({
                url: '/admin/tu-khoa-nhay-cam/danh-sach',
                method: 'GET',
                data: {
                    search: $('#searchInput').val(),
                    status: $('#statusFilter').val(),
                    sort: $('#sortFilter').val(),
                },
                success: function(res) {
                    if (res.success) {
                        renderWordsTable(res.data);
                        // Update statistics
                        if (res.stats) {
                            $('#totalWords').text(res.stats.total || 0);
                            $('#activeWords').text(res.stats.active || 0);
                            $('#inactiveWords').text(res.stats.inactive || 0);
                        }
                    } else {
                        showError('Không thể tải danh sách từ khóa');
                    }
                },
                error: function() {
                    showError('Không thể tải danh sách từ khóa');
                },
                complete: function() {
                    $('#loadingState').addClass('hidden');
                }
            });
        }

        function renderWordsTable(words) {
            let tbody = '';
            if (!words.length) {
                $('#emptyState').removeClass('hidden');
                $('#wordsTableBody').html('');
                return;
            }
            $('#emptyState').addClass('hidden');
            words.forEach((word, idx) => {
                tbody += `<tr data-id="${word.id}">
                    <td class="px-6 py-4"><input type="checkbox" class="word-checkbox" value="${word.id}"></td>
                    <td class="px-6 py-4">${idx+1}</td>
                    <td class="px-6 py-4 font-semibold">${word.word}</td>
                    <td class="px-6 py-4">${word.description || 'Không có mô tả'}</td>
                    <td class="px-6 py-4">
                        <span class="inline-block px-2 py-1 rounded text-xs ${word.is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'}">
                            ${word.is_active ? 'Đang hoạt động' : 'Đã tắt'}
                        </span>
                        <button class="ml-2 toggle-status-btn text-yellow-600 hover:text-yellow-800" title="Đổi trạng thái"><i class="fas fa-exchange-alt"></i></button>
                    </td>
                    <td class="px-6 py-4">${word.creator?.full_name || word.creator?.name || 'Hệ thống'}</td>
                    <td class="px-6 py-4">${word.created_at ? (new Date(word.created_at)).toLocaleString('vi-VN') : ''}</td>
                    <td class="px-6 py-4">
                        <button class="edit-word-btn text-blue-600 hover:text-blue-800 mr-2"><i class="fas fa-edit"></i></button>
                        <button class="delete-word-btn text-red-600 hover:text-red-800"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;
            });
            $('#wordsTableBody').html(tbody);
        }

        // --- Modal handlers ---
        $(document).on('click', '#addWordBtn, #addFirstWordBtn', function() {
            $('#modalTitle').text('Thêm từ khóa nhạy cảm');
            $('#wordForm')[0].reset();
            $('#wordId').val('');
            $('#wordModal').removeClass('hidden');
            currentEditId = null;
        });
        $(document).on('click', '.edit-word-btn', function() {
            const tr = $(this).closest('tr');
            const id = tr.data('id');
            $.get(`/admin/tu-khoa-nhay-cam/${id}`, function(res) {
                if (res.success) {
                    $('#modalTitle').text('Chỉnh sửa từ khóa nhạy cảm');
                    $('#wordId').val(res.data.id);
                    $('#wordInput').val(res.data.word);
                    $('#descriptionInput').val(res.data.description || '');
                    $('#isActiveInput').prop('checked', !!res.data.is_active);
                    $('#wordModal').removeClass('hidden');
                    currentEditId = id;
                } else showError('Không tìm thấy từ khóa');
            });
        });
        $(document).on('click', '#closeWordModal, #cancelWordBtn', function() {
            $('#wordModal').addClass('hidden');
        });
        $(document).on('submit', '#wordForm', function(e) {
            e.preventDefault();
            const id = $('#wordId').val();
            const data = {
                word: $('#wordInput').val(),
                description: $('#descriptionInput').val(),
                is_active: $('#isActiveInput').is(':checked') ? 1 : 0,
                _token: $('meta[name="csrf-token"]').attr('content')
            };
            let url = '/admin/tu-khoa-nhay-cam',
                method = 'POST';
            if (id) {
                url += '/' + id;
                method = 'PUT';
            }
            $.ajax({
                url,
                method,
                data,
                success: function(res) {
                    if (res.success) {
                        showSuccess(res.message);
                        $('#wordModal').addClass('hidden');
                        loadWords();
                    } else showError(res.message || 'Có lỗi xảy ra');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON.errors) {
                        let msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('\n');
                        showError(msg);
                    } else showError('Có lỗi xảy ra');
                }
            });
        });

        // --- Delete ---
        $(document).on('click', '.delete-word-btn', function() {
            const tr = $(this).closest('tr');
            const id = tr.data('id');
            const word = tr.find('td').eq(2).text();
            showConfirm(`Bạn có chắc chắn muốn xóa từ khóa "${word}"?`, function() {
                $.ajax({
                    url: `/admin/tu-khoa-nhay-cam/${id}`,
                    method: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (res.success) {
                            showSuccess(res.message);
                            loadWords();
                        } else showError(res.message || 'Có lỗi xảy ra');
                    },
                    error: function() {
                        showError('Có lỗi xảy ra');
                    }
                });
            });
        });

        // --- Toggle status ---
        $(document).on('click', '.toggle-status-btn', function() {
            const tr = $(this).closest('tr');
            const id = tr.data('id');
            $.post(`/admin/tu-khoa-nhay-cam/${id}/doi-trang-thai`, {
                _token: $('meta[name="csrf-token"]').attr('content')
            }, function(res) {
                if (res.success) {
                    showSuccess(res.message);
                    loadWords();
                } else showError(res.message || 'Có lỗi xảy ra');
            }).fail(function() {
                showError('Có lỗi xảy ra');
            });
        });

        // --- Bulk delete ---
        $(document).on('click', '#bulkDelete', function() {
            selectedIds = $('.word-checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            if (!selectedIds.length) return showError('Vui lòng chọn từ khóa cần xóa');
            showConfirm(`Bạn có chắc chắn muốn xóa ${selectedIds.length} từ khóa đã chọn?`, function() {
                $.ajax({
                    url: '/admin/tu-khoa-nhay-cam/xoa-hang-loat',
                    method: 'DELETE',
                    data: {
                        ids: selectedIds,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        if (res.success) {
                            showSuccess(res.message);
                            loadWords();
                        } else showError(res.message || 'Có lỗi xảy ra');
                    },
                    error: function() {
                        showError('Có lỗi xảy ra');
                    }
                });
            });
        });
        $(document).on('change', '#selectAll', function() {
            $('.word-checkbox').prop('checked', this.checked);
        });
        $(document).on('change', '.word-checkbox', function() {
            $('#selectAll').prop('checked', $('.word-checkbox:checked').length === $('.word-checkbox').length);
        });

        // --- Import ---
        $(document).on('click', '#importBtn', function() {
            $('#importModal').removeClass('hidden');
        });
        $(document).on('click', '#closeImportModal, #cancelImportBtn', function() {
            $('#importModal').addClass('hidden');
        });
        $(document).on('submit', '#importForm', function(e) {
            e.preventDefault();
            const words = $('#importTextarea').val();
            if (!words.trim()) return showError('Vui lòng nhập danh sách từ khóa');
            $.ajax({
                url: '/admin/tu-khoa-nhay-cam/import',
                method: 'POST',
                data: {
                    words,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    if (res.success) {
                        showSuccess(res.message);
                        $('#importModal').addClass('hidden');
                        loadWords();
                    } else showError(res.message || 'Có lỗi xảy ra');
                },
                error: function(xhr) {
                    if (xhr.status === 422 && xhr.responseJSON.errors) {
                        let msg = Object.values(xhr.responseJSON.errors).map(e => e[0]).join('\n');
                        showError(msg);
                    } else showError('Có lỗi xảy ra');
                }
            });
        });

        // --- Search/filter/sort ---
        // Apply filter button
        $(document).on('click', '#applyFilterBtn', function() {
            loadWords();
        });

        // Clear filter button
        $(document).on('click', '#clearFilterBtn', function() {
            clearFilter();
        });

        // Search input - chỉ load khi nhấn Enter
        $('#searchInput').on('keypress', function(e) {
            if (e.which === 13) { // Enter key
                loadWords();
            }
        });

        // Clear filter function
        function clearFilter() {
            $('#searchInput').val('');
            $('#statusFilter').val('');
            $('#sortFilter').val('word');
            loadWords();
        }

        // --- Init ---
        $(function() {
            loadWords();
        });
    </script>
@endsection
