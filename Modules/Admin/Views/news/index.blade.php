@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/news.css') }}">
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
        #articlesTableBody tr {
            transition: all 0.2s ease;
        }

        #articlesTableBody tr:hover {
            background-color: #f8fafc;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        /* Checkbox styling */
        .article-checkbox,
        #selectAll {
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .article-checkbox:checked,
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
        #articlesTableBody tr.selected {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
        }
    </style>
@endsection
@section('content')
    <!-- Main Content -->
    <div id="mainContent" class="min-h-screen">
        @include('Admin::components.header', [
            'pageTitle' => 'Quản lý Tin tức',
            'pageDescription' => 'Quản lý và chỉnh sửa các bài viết tin tức',
        ])

        <!-- Main Content Area -->
        <main class="p-4 lg:p-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 gap-6 mb-8 md:grid-cols-2 lg:grid-cols-5">
                <div class="p-6 bg-white border border-gray-200 shadow-sm stats-card rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Tổng bài viết</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalArticles">{{ $stats['total'] }}</p>
                        </div>
                        <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-xl">
                            <i class="text-xl text-blue-600 fas fa-newspaper"></i>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm stats-card rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Đã đăng</p>
                            <p class="text-3xl font-bold text-gray-900" id="publishedArticles">{{ $stats['published'] }}</p>
                        </div>
                        <div class="flex items-center justify-center w-12 h-12 bg-green-100 rounded-xl">
                            <i class="text-xl text-green-600 fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm stats-card rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Đã lên lịch</p>
                            <p class="text-3xl font-bold text-gray-900" id="scheduledArticles">{{ $stats['scheduled'] }}</p>
                        </div>
                        <div class="flex items-center justify-center w-12 h-12 bg-blue-100 rounded-xl">
                            <i class="text-xl text-blue-600 fas fa-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm stats-card rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Bản nháp</p>
                            <p class="text-3xl font-bold text-gray-900" id="draftArticles">{{ $stats['draft'] }}</p>
                        </div>
                        <div class="flex items-center justify-center w-12 h-12 bg-yellow-100 rounded-xl">
                            <i class="text-xl text-yellow-600 fas fa-edit"></i>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-white border border-gray-200 shadow-sm stats-card rounded-2xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Lượt xem</p>
                            <p class="text-3xl font-bold text-gray-900" id="totalViews">{{ number_format($stats['views']) }}</p>
                        </div>
                        <div class="flex items-center justify-center w-12 h-12 bg-purple-100 rounded-xl">
                            <i class="text-xl text-purple-600 fas fa-eye"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Search -->
            <div class="p-6 mb-8 bg-white border border-gray-200 shadow-sm rounded-2xl">
                <form method="GET" action="{{ route('admin.news.index') }}" id="filterForm">
                    <div class="flex flex-col gap-4">
                        <!-- Search -->
                        <div class="flex-1 max-w-md">
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm bài viết..."
                                    class="w-full py-3 pl-10 pr-4 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <i class="absolute text-gray-400 transform -translate-y-1/2 fas fa-search left-3 top-1/2"></i>
                            </div>
                        </div>

                        <!-- Filters -->
                        <div class="flex flex-wrap gap-3">
                            <!-- Category Filter -->
                            <select name="category" class="px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả thể loại</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->group_id }}" {{ request('category') == $category->group_id ? 'selected' : '' }}>
                                        {{ $category->group_nav }}
                                    </option>
                                @endforeach
                            </select>

                            <!-- Status Filter -->
                            <select name="status" class="px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả trạng thái</option>
                                <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Đã đăng</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Đã lên lịch</option>
                                <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Lưu trữ</option>
                            </select>

                            <!-- Date Filter -->
                            <select name="date" class="px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả thời gian</option>
                                <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>Hôm nay</option>
                                <option value="week" {{ request('date') == 'week' ? 'selected' : '' }}>Tuần này</option>
                                <option value="month" {{ request('date') == 'month' ? 'selected' : '' }}>Tháng này</option>
                                <option value="year" {{ request('date') == 'year' ? 'selected' : '' }}>Năm này</option>
                            </select>

                            <!-- Bộ lọc Tin nổi bật -->
                            <select name="is_focus" class="px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả</option>
                                <option value="1" {{ request('is_focus') === '1' ? 'selected' : '' }}>Nổi bật</option>
                                <option value="0" {{ request('is_focus') === '0' ? 'selected' : '' }}>Không nổi bật</option>
                            </select>
                            <!-- Filter Button -->
                            <button type="submit" class="h-10 flex items-center justify-center px-6 py-3 font-medium text-white transition-all duration-200 bg-primary rounded-xl hover:bg-primary/90">
                                <i class="mr-2 fas fa-filter"></i>Lọc
                            </button>

                            <!-- Reset Filters -->
                            <a href="{{ route('admin.news.index') }}" class="h-10 flex items-center justify-center px-4 py-3 text-center transition-colors border border-gray-300 rounded-xl hover:bg-gray-50">
                                <i class="text-gray-500 fas fa-undo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Articles List/Grid -->
            <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                <!-- Table Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-800">Danh sách bài viết</h3>
                        <div class="flex items-center space-x-2">
                            <!-- Add New Article Button -->
                            <a href="{{ route('admin.news.create') }}" class="flex items-center px-4 py-2 font-medium text-white transition-all duration-200 bg-primary rounded-lg hover:bg-blue-600 hover:shadow-lg transform hover:scale-105" title="Thêm bài viết mới">
                                <i class="fas fa-plus mr-2"></i>
                                Thêm tin tức
                            </a>
                            <!-- Bulk Delete Button (hidden by default) -->
                            <button id="bulkDeleteBtn" class="hidden px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-all duration-200 font-medium transform hover:scale-105" title="Xóa hàng loạt các bài viết đã chọn">
                                <i class="fas fa-trash mr-2"></i>
                                <span id="bulkDeleteCount">0</span> bài viết
                            </button>
                            <!-- Bulk Feature/Unfeature Buttons (hidden by default) -->
                            <button id="bulkFeatureBtn" class="hidden px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition-all duration-200 font-medium transform hover:scale-105" title="Đánh dấu nổi bật các bài viết đã chọn">
                                <i class="fas fa-star mr-2"></i>
                                Nổi bật
                            </button>
                            <button id="bulkUnfeatureBtn" class="hidden px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-all duration-200 font-medium transform hover:scale-105" title="Bỏ nổi bật các bài viết đã chọn">
                                <i class="fas fa-star-half-alt mr-2"></i>
                                Bỏ nổi bật
                            </button>
                            <button id="refreshBtn" class="p-2 text-gray-500 hover:text-primary hover:bg-white rounded-lg transition-all duration-200" title="Làm mới">
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Table View -->
                <div id="tableViewContent" class="overflow-x-auto">
                    <table id="newsTable" class="w-full">
                        <thead class="border-b border-gray-200 bg-gray-50">
                            <tr>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                    <input type="checkbox" id="selectAll" class="border-gray-300 rounded text-primary focus:ring-primary">
                                </th>
                                <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-[45rem]">Bài viết</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thể loại</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Trạng thái</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thống kê</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Ngày đăng</th>
                                <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="articlesTableBody" class="bg-white divide-y divide-gray-200">
                            @foreach ($news as $article)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <input type="checkbox" class="border-gray-300 rounded article-checkbox text-primary focus:ring-primary" value="{{ $article->id }}">
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 w-24 h-16">
                                                <img class="object-cover w-24 h-16 rounded-lg" src="{{ $article->picture ? route('uploads', $article->picture) : asset('images/placeholder.svg') }}" alt="{{ $article->title }}">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">{{ $article->title }}</div>
                                                <div class="text-sm text-gray-500">{{ Str::limit($article->short, 100) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 text-xs font-semibold leading-5 text-blue-800 bg-blue-100 rounded-full">
                                            {{ $article->category ? $article->category->group_nav : 'Không phân loại' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @php
                                            $statusClass = '';
                                            $statusText = '';
                                            if ($article->is_show) {
                                                $statusClass = 'bg-green-100 text-green-800';
                                                $statusText = 'Đã đăng';
                                            } elseif ($article->published_at && $article->published_at > now()) {
                                                $statusClass = 'bg-blue-100 text-blue-800';
                                                $statusText = 'Đã lên lịch';
                                            } else {
                                                $statusClass = 'bg-yellow-100 text-yellow-800';
                                                $statusText = 'Bản nháp';
                                            }
                                        @endphp
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                                            {{ $statusText }}
                                        </span>
                                        @if ($article->published_at && $article->published_at > now())
                                            <div class="mt-1 text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($article->published_at)->format('d/m/Y H:i') }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        <div class="flex items-center space-x-4">
                                            <span title="Lượt xem">
                                                <i class="text-gray-400 fas fa-eye"></i> {{ number_format($article->num_view ?? 0) }}
                                            </span>
                                            <span title="Bình luận">
                                                <i class="text-gray-400 fas fa-comments"></i> {{ number_format($article->comment_count ?? 0) }}
                                            </span>
                                            <span title="Lượt thích">
                                                <i class="text-gray-400 fas fa-heart"></i> {{ number_format($article->like_count ?? 0) }}
                                            </span>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($article->created_at)->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium text-right whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.news.edit', $article->id) }}" class="text-primary hover:text-primary-dark">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button class="text-red-600 hover:text-red-900 delete-article" data-id="{{ $article->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <script>
                        $(document).ready(function() {
                            // $('#newsTable').DataTable();
                        });
                    </script>

                </div>

                <!-- Pagination -->
                <div class="flex items-center justify-between px-4 py-3 bg-white border-t border-gray-200 sm:px-6">
                    <div class="flex justify-between flex-1 sm:hidden">
                        @if ($news->onFirstPage())
                            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md cursor-not-allowed hover:bg-gray-50">
                                Trang trước
                            </span>
                        @else
                            <a href="{{ $news->previousPageUrl() }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                Trang trước
                            </a>
                        @endif

                        @if ($news->hasMorePages())
                            <a href="{{ $news->nextPageUrl() }}" class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50">
                                Trang sau
                            </a>
                        @else
                            <span class="relative inline-flex items-center px-4 py-2 ml-3 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md cursor-not-allowed hover:bg-gray-50">
                                Trang sau
                            </span>
                        @endif
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Hiển thị
                                <span class="font-medium">{{ $news->firstItem() }}</span>
                                đến
                                <span class="font-medium">{{ $news->lastItem() }}</span>
                                của
                                <span class="font-medium">{{ $news->total() }}</span>
                                kết quả
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                @if ($news->onFirstPage())
                                    <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-l-md">
                                        <span class="sr-only">Trang trước</span>
                                        <i class="fas fa-chevron-left"></i>
                                    </span>
                                @else
                                    <a href="{{ $news->previousPageUrl() }}" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50">
                                        <span class="sr-only">Trang trước</span>
                                        <i class="fas fa-chevron-left"></i>
                                    </a>
                                @endif

                                @foreach ($news->getUrlRange(1, $news->lastPage()) as $page => $url)
                                    @if ($page == $news->currentPage())
                                        <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-white border border-primary bg-primary">
                                            {{ $page }}
                                        </span>
                                    @else
                                        <a href="{{ $url }}" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 hover:bg-gray-50">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach

                                @if ($news->hasMorePages())
                                    <a href="{{ $news->nextPageUrl() }}" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50">
                                        <span class="sr-only">Trang sau</span>
                                        <i class="fas fa-chevron-right"></i>
                                    </a>
                                @else
                                    <span class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 cursor-not-allowed rounded-r-md">
                                        <span class="sr-only">Trang sau</span>
                                        <i class="fas fa-chevron-right"></i>
                                    </span>
                                @endif
                            </nav>
                        </div>
                    </div>
                </div>

                <!-- Grid View -->
                <div id="gridViewContent" class="hidden p-6">
                    <div id="articlesGridBody" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        <!-- Grid cards will be populated by JavaScript -->
                    </div>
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
            // State management
            let currentEditId = null;
            let currentDeleteId = null;
            let originalData = {};
            let hasChanges = false;

            // jQuery-wrapped DOM elements
            const $sidebar = $('#sidebar');
            const $mainContent = $('#mainContent');
            const $mobileOverlay = $('#mobileOverlay');
            const $toggleSidebarMobile = $('#toggleSidebarMobile');
            const $toggleSidebarDesktop = $('#toggleSidebarDesktop');
            const $closeSidebar = $('#closeSidebar');
            const $desktopToggleIcon = $('#desktopToggleIcon');

            const $editModal = $('#editModal');
            const $deleteModal = $('#deleteModal');
            const $closeEditModal = $('#closeEditModal');
            const $cancelEdit = $('#cancelEdit');
            const $cancelDelete = $('#cancelDelete');
            const $confirmDelete = $('#confirmDelete');
            const $updateArticle = $('#updateArticle');
            const $deleteArticle = $('#deleteArticle');

            // Utility functions
            function formatDate(dateString) {
                if (!dateString) return '-';
                return new Date(dateString).toLocaleDateString('vi-VN');
            }

            function formatNumber(num) {
                if (num >= 1_000_000) return (num / 1_000_000).toFixed(1) + 'M';
                if (num >= 1_000) return (num / 1_000).toFixed(1) + 'K';
                return num.toString();
            }

            function generateSlug(text) {
                return text.toLowerCase()
                    .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                    .replace(/[đĐ]/g, 'd')
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim().replace(/\s+/g, '-').replace(/-+/g, '-');
            }

            function truncateText(text, maxLength) {
                return text.length <= maxLength ? text : text.substr(0, maxLength) + '...';
            }

            // Modal helpers
            function closeModal($modal) {
                $modal.addClass('hide');
                setTimeout(() => {
                    $modal.addClass('hidden').removeClass('hide');
                }, 300);
            }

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

            // Article actions
            window.editArticle = function(id) {
                showNotification('info', 'Thông tin', 'Chức năng chỉnh sửa sẽ được mở trong trang riêng');
                window.location.href = `/admin/tin-tuc/chinh-sua/${id}`;
            };

            window.deleteArticleConfirm = function(id) {
                currentDeleteId = id;
                const title = $(`[data-id="${id}"]`).closest('tr').find('.text-gray-900').text();
                $('#deleteItemName').text(title);
                $deleteModal.removeClass('hidden');
            };

            window.previewArticle = function(id) {
                showNotification('info', 'Xem trước', 'Đang mở bài viết trong tab mới');
                window.open(`/tin-tuc/${id}`, '_blank');
            };

            // Event bindings
            $closeEditModal.add($cancelEdit).on('click', () => closeModal($editModal));
            $cancelDelete.on('click', () => closeModal($deleteModal));

            // Handle delete article with SweetAlert and Ajax
            $(document).on('click', '.delete-article', function(e) {
                e.preventDefault();

                const articleId = $(this).data('id');
                const articleTitle = $(this).closest('tr').find('.text-gray-900').text().trim();
                const $row = $(this).closest('tr');

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Xác nhận xóa bài viết',
                    html: `Bạn có chắc chắn muốn xóa bài viết:<br><strong>"${articleTitle}"</strong>?<br><br><small class="text-gray-500">Hành động này không thể hoàn tác.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: '<i class="fas fa-trash mr-2"></i>Xóa bài viết',
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>Hủy bỏ',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        deleteArticle(articleId, articleTitle, $row);
                    }
                });
            });

            // Function to handle article deletion
            function deleteArticle(articleId, articleTitle, $row) {
                // Show loading state
                Swal.fire({
                    title: 'Đang xóa bài viết...',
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
                    url: `{{ route('admin.news.destroy', '') }}/${articleId}`,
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
                                text: response.message || 'Có lỗi xảy ra khi xóa bài viết',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        let errorMessage = 'Có lỗi xảy ra khi xóa bài viết';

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
                // Update total articles count
                const currentTotal = parseInt($('#totalArticles').text()) || 0;
                if (currentTotal > 0) {
                    $('#totalArticles').text(currentTotal - 1);
                }

                // Check if table is empty after deletion
                const remainingRows = $('#articlesTableBody tr').length;
                if (remainingRows === 0) {
                    // Show empty state
                    $('#articlesTableBody').html(`
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg font-medium">Không có bài viết nào</p>
                                    <p class="text-gray-400 text-sm">Hãy tạo bài viết đầu tiên của bạn</p>
                                    <a href="{{ route('admin.news.create') }}" class="mt-4 btn-primary">
                                        <i class="fas fa-plus mr-2"></i>Thêm bài viết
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
                    if ($focusedRow.length && $focusedRow.find('.delete-article').length) {
                        e.preventDefault();
                        $focusedRow.find('.delete-article').click();
                    }
                }
            });

            $('#selectAll').on('change', function() {
                $('tbody input[type="checkbox"]').prop('checked', this.checked);
                updateBulkDeleteButton();
            });

            // Handle individual checkbox changes
            $(document).on('change', '.article-checkbox', function() {
                updateBulkDeleteButton();
                updateSelectAllState();
                updateRowSelection();
            });

            // Function to update row selection highlighting
            function updateRowSelection() {
                $('.article-checkbox:checked').closest('tr').addClass('selected');
                $('.article-checkbox:not(:checked)').closest('tr').removeClass('selected');
            }

            // Function to update bulk delete button visibility and count
            function updateBulkDeleteButton() {
                const checkedBoxes = $('.article-checkbox:checked');
                const count = checkedBoxes.length;
                const $bulkDeleteBtn = $('#bulkDeleteBtn');
                const $bulkDeleteCount = $('#bulkDeleteCount');
                const $bulkFeatureBtn = $('#bulkFeatureBtn');
                const $bulkUnfeatureBtn = $('#bulkUnfeatureBtn');

                if (count > 0) {
                    $bulkDeleteBtn.removeClass('hidden');
                    $bulkFeatureBtn.removeClass('hidden');
                    $bulkUnfeatureBtn.removeClass('hidden');
                    $bulkDeleteCount.text(count);
                } else {
                    $bulkDeleteBtn.addClass('hidden');
                    $bulkFeatureBtn.addClass('hidden');
                    $bulkUnfeatureBtn.addClass('hidden');
                    $bulkDeleteCount.text('0');
                }
            }

            // Function to update select all checkbox state
            function updateSelectAllState() {
                const totalCheckboxes = $('.article-checkbox').length;
                const checkedCheckboxes = $('.article-checkbox:checked').length;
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
                const checkedBoxes = $('.article-checkbox:checked');
                const count = checkedBoxes.length;
                const articleIds = checkedBoxes.map(function() {
                    return $(this).val();
                }).get();

                if (count === 0) {
                    showNotification('warning', 'Cảnh báo', 'Vui lòng chọn ít nhất một bài viết để xóa');
                    return;
                }

                // Show SweetAlert confirmation
                Swal.fire({
                    title: 'Xác nhận xóa hàng loạt',
                    html: `Bạn có chắc chắn muốn xóa <strong>${count} bài viết</strong> đã chọn?<br><br><small class="text-gray-500">Hành động này không thể hoàn tác.</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: `<i class="fas fa-trash mr-2"></i>Xóa ${count} bài viết`,
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>Hủy bỏ',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        bulkDeleteArticles(articleIds, count);
                    }
                });
            });

            // Function to handle bulk delete
            function bulkDeleteArticles(articleIds, count) {
                // Show loading state
                Swal.fire({
                    title: 'Đang xóa hàng loạt...',
                    text: `Đang xóa ${count} bài viết, vui lòng chờ`,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Send Ajax request
                $.ajax({
                    url: '{{ route('admin.news.bulk-destroy') }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        ids: articleIds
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
                                const $checkedRows = $('.article-checkbox:checked').closest('tr');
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
                // Update total articles count
                const currentTotal = parseInt($('#totalArticles').text()) || 0;
                if (currentTotal > 0) {
                    $('#totalArticles').text(Math.max(0, currentTotal - deletedCount));
                }

                // Check if table is empty after deletion
                const remainingRows = $('#articlesTableBody tr').length;
                if (remainingRows === 0) {
                    // Show empty state
                    $('#articlesTableBody').html(`
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-newspaper text-4xl text-gray-300 mb-4"></i>
                                    <p class="text-gray-500 text-lg font-medium">Không có bài viết nào</p>
                                    <p class="text-gray-400 text-sm">Hãy tạo bài viết đầu tiên của bạn</p>
                                    <a href="{{ route('admin.news.create') }}" class="mt-4 btn-primary">
                                        <i class="fas fa-plus mr-2"></i>Thêm bài viết
                                    </a>
                                </div>
                            </td>
                        </tr>
                    `);
                }
            }

            // Handle bulk feature/unfeature button click
            $('#bulkFeatureBtn').on('click', function() {
                handleBulkFeatureChange(1);
            });
            $('#bulkUnfeatureBtn').on('click', function() {
                handleBulkFeatureChange(0);
            });

            function handleBulkFeatureChange(isFocus) {
                const checkedBoxes = $('.article-checkbox:checked');
                const count = checkedBoxes.length;
                const articleIds = checkedBoxes.map(function() {
                    return $(this).val();
                }).get();

                if (count === 0) {
                    showNotification('warning', 'Cảnh báo', 'Vui lòng chọn ít nhất một bài viết để thay đổi trạng thái nổi bật');
                    return;
                }

                // Xác nhận
                Swal.fire({
                    title: isFocus ? 'Đánh dấu nổi bật' : 'Bỏ nổi bật',
                    html: `Bạn có chắc chắn muốn ${isFocus ? 'đánh dấu nổi bật' : 'bỏ nổi bật'} <strong>${count} bài viết</strong> đã chọn?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isFocus ? '#f59e42' : '#6b7280',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: isFocus ? '<i class="fas fa-star mr-2"></i>Nổi bật' : '<i class="fas fa-star-half-alt mr-2"></i>Bỏ nổi bật',
                    cancelButtonText: '<i class="fas fa-times mr-2"></i>Hủy bỏ',
                    reverseButtons: true,
                    customClass: {
                        confirmButton: 'swal2-confirm',
                        cancelButton: 'swal2-cancel'
                    },
                    buttonsStyling: false
                }).then((result) => {
                    if (result.isConfirmed) {
                        bulkChangeFeature(articleIds, isFocus);
                    }
                });
            }

            function bulkChangeFeature(articleIds, isFocus) {
                Swal.fire({
                    title: isFocus ? 'Đang đánh dấu nổi bật...' : 'Đang bỏ nổi bật...',
                    text: 'Vui lòng chờ trong giây lát',
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: '{{ route('admin.news.bulk-feature') }}',
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        ids: articleIds,
                        is_focus: isFocus
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                title: 'Thành công!',
                                text: response.message,
                                icon: 'success',
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#10b981'
                            }).then(() => {
                                // Reload page to reflect changes
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                title: 'Lỗi!',
                                text: response.message || 'Có lỗi xảy ra khi thay đổi trạng thái nổi bật',
                                icon: 'error',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Có lỗi xảy ra khi thay đổi trạng thái nổi bật';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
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

            $('#refreshBtn').on('click', () => location.reload());
            $('#closeNotification').on('click', hideNotification);

            $(document).on('keydown', function(e) {
                if (e.key === 'Escape') {
                    if (!$editModal.hasClass('hidden')) closeModal($editModal);
                    if (!$deleteModal.hasClass('hidden')) closeModal($deleteModal);
                }
            });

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
