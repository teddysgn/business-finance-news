@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/comment.css') }}">
    <style>
        /* Ensure delete button is clickable */
        .action-btn {
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            background: none;
            outline: none;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        .action-btn:active {
            transform: scale(0.95);
        }

        /* Ensure delete modal is visible */
        #deleteModal {
            z-index: 9999;
        }

        /* Improve button visibility */
        .action-btn.text-red-600 {
            color: #dc2626 !important;
        }

        .action-btn.text-red-600:hover {
            color: #b91c1c !important;
            background-color: #fef2f2 !important;
        }

        /* Ensure buttons are clickable */
        .action-btn[data-comment-id] {
            position: relative;
            z-index: 10;
        }

        /* Make sure the trash icon is visible */
        .action-btn .fa-trash {
            pointer-events: none;
        }

        /* Debug styles */
        .action-btn:hover {
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.2);
        }
    </style>
@endsection
@section('content')
    <main class="bg-gray-50">

        <!-- Main Content -->
        <div id="mainContent" class="min-h-screen">
            @include('Admin::components.header', [
                'pageTitle' => 'Quản lý Bình luận',
                'pageDescription' => 'Quản lý và kiểm duyệt bình luận của người dùng',
            ])

            <!-- Tab Navigation -->
            <div class="bg-white border-b border-gray-200 px-4 lg:px-6">
                <div class="flex space-x-8">
                    <button id="commentsTab" class="tab-btn active py-4 px-1 border-b-2 border-primary text-primary font-medium text-sm transition-colors duration-200">
                        <i class="fas fa-comments mr-2"></i>
                        Quản lý Bình luận
                    </button>
                </div>
            </div>

            <!-- Main Content Area -->
            <main class="p-4 lg:p-6">
                <!-- Comments Content -->
                <div class="comments-content">
                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-8">
                        <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Tổng bình luận</p>
                                    <p class="text-3xl font-bold text-gray-900" id="totalComments">{{ $stats['total'] ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-comments text-blue-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="text-green-600 font-medium">+12%</span>
                                <span class="text-gray-500 ml-1">so với tháng trước</span>
                            </div>
                        </div>

                        <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Chờ duyệt</p>
                                    <p class="text-3xl font-bold text-gray-900" id="pendingComments">{{ $stats['pending'] ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-yellow-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="text-yellow-600 font-medium">+{{ $stats['growth']['pending'] ?? 0 }}%</span>
                                <span class="text-gray-500 ml-1">so với tháng trước</span>
                            </div>
                        </div>

                        <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Đã duyệt</p>
                                    <p class="text-3xl font-bold text-gray-900" id="approvedComments">{{ $stats['approved'] ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="text-green-600 font-medium">+{{ $stats['growth']['approved'] ?? 0 }}%</span>
                                <span class="text-gray-500 ml-1">so với tuần trước</span>
                            </div>
                        </div>

                        <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Spam/Từ chối</p>
                                    <p class="text-3xl font-bold text-gray-900" id="rejectedComments">{{ ($stats['rejected'] ?? 0) + ($stats['spam'] ?? 0) }}</p>
                                </div>
                                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-ban text-red-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="text-red-600 font-medium">{{ $stats['growth']['rejected'] ?? 0 }}%</span>
                                <span class="text-gray-500 ml-1">so với tháng trước</span>
                            </div>
                        </div>

                        <div class="stats-card bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-gray-600">Từ nhạy cảm</p>
                                    <p class="text-3xl font-bold text-gray-900" id="sensitiveComments">{{ $stats['sensitive'] ?? 0 }}</p>
                                </div>
                                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-purple-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="mt-4 flex items-center text-sm">
                                <span class="text-purple-600 font-medium">+{{ $stats['growth']['sensitive'] ?? 0 }}%</span>
                                <span class="text-gray-500 ml-1">so với tháng trước</span>
                            </div>
                        </div>
                    </div>

                    <!-- Filters and Search -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8">
                        <form id="filterForm" method="GET" action="{{ route('admin.comments.index') }}" class="flex flex-col lg:flex-row lg:items-end gap-4 flex-wrap">
                            <!-- Search -->
                            <div class="flex-1 min-w-[220px]">
                                <label for="searchInput" class="block mb-1 text-sm font-medium text-gray-700"><i class="fas fa-search mr-1 text-primary"></i> Tìm kiếm</label>
                                <div class="relative">
                                    <input type="text" id="searchInput" name="search" value="{{ request('search') }}" placeholder="Tìm kiếm bình luận, từ nhạy cảm..."
                                        class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                </div>
                            </div>

                            <!-- Article Filter -->
                            {{-- <div class="min-w-[180px]">
                                <label for="articleFilter" class="block mb-1 text-sm font-medium text-gray-700">Bài viết</label>
                                <select id="articleFilter" name="article_filter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                    <option value="">Tất cả bài viết</option>
                                    @if (isset($filterOptions['articles']))
                                        @foreach ($filterOptions['articles'] as $article)
                                            <option value="{{ $article['id'] }}" {{ request('article_filter') == $article['id'] ? 'selected' : '' }}>{{ $article['title'] }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div> --}}

                            <!-- Status Filter -->
                            <div class="min-w-[150px]">
                                <label for="statusFilter" class="block mb-1 text-sm font-medium text-gray-700">Trạng thái</label>
                                <select id="statusFilter" name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Đã duyệt</option>
                                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Chờ duyệt</option>
                                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Từ chối</option>
                                    <option value="spam" {{ request('status') == 'spam' ? 'selected' : '' }}>Spam</option>
                                </select>
                            </div>

                            <!-- User Filter -->
                            <div class="min-w-[180px]">
                                <label for="userFilter" class="block mb-1 text-sm font-medium text-gray-700">Người dùng</label>
                                <select id="userFilter" name="user_filter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                    <option value="">Tất cả người dùng</option>
                                    @if (isset($filterOptions['users']))
                                        @foreach ($filterOptions['users'] as $user)
                                            <option value="{{ $user['id'] }}" {{ request('user_filter') == $user['id'] ? 'selected' : '' }}>{{ $user['name'] }} ({{ $user['email'] }})</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>

                            <!-- Date Filter -->
                            <div class="min-w-[140px]">
                                <label for="dateFilter" class="block mb-1 text-sm font-medium text-gray-700">Thời gian</label>
                                <select id="dateFilter" name="date_filter" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                                    <option value="">Tất cả thời gian</option>
                                    <option value="today" {{ request('date_filter') == 'today' ? 'selected' : '' }}>Hôm nay</option>
                                    <option value="week" {{ request('date_filter') == 'week' ? 'selected' : '' }}>Tuần này</option>
                                    <option value="month" {{ request('date_filter') == 'month' ? 'selected' : '' }}>Tháng này</option>
                                    <option value="year" {{ request('date_filter') == 'year' ? 'selected' : '' }}>Năm này</option>
                                </select>
                            </div>

                            <!-- Sensitive Words Filter -->
                            <div class="flex items-end gap-2">
                                <button id="sensitiveFilter" type="button" class="px-4 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors flex items-center mt-1" title="Lọc từ nhạy cảm">
                                    <i class="fas fa-exclamation-triangle text-yellow-600 mr-2"></i>
                                    <span class="hidden sm:inline">Từ nhạy cảm</span>
                                </button>
                                <button id="resetFilters" type="button" class="px-4 py-3 border border-gray-300 rounded-xl hover:bg-gray-50 transition-colors mt-1">
                                    <i class="fas fa-undo text-gray-500"></i>
                                </button>
                                <button id="applyFilters" type="submit" class="px-4 py-3 bg-primary text-white rounded-xl hover:bg-blue-700 transition-colors mt-1 flex items-center">
                                    <i class="fas fa-filter mr-2"></i> Lọc
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Toggle Auto Moderation -->
                    <div class="flex items-center gap-3 mb-4">
                        <label for="autoModeration" class="flex items-center cursor-pointer select-none">
                            <span class="text-sm text-gray-700 font-medium mr-3">Tự động kiểm duyệt bình luận</span>
                            <input type="checkbox" id="autoModeration" class="sr-only">
                            <div class="w-11 h-6 bg-gray-200 rounded-full shadow-inner relative transition-all duration-200" id="toggleTrack">
                                <div class="dot absolute left-1 top-1 bg-white w-4 h-4 rounded-full shadow transition transform duration-200" id="toggleDot"></div>
                            </div>
                        </label>
                        <span id="autoModerationStatus" class="ml-2 text-xs font-medium"></span>
                    </div>

                    <!-- Comments List -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <!-- Table Header -->
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-800">Danh sách bình luận</h3>
                                <div class="flex items-center space-x-2">
                                    <span class="text-sm text-gray-500" id="commentsCount">Hiển thị 1-10 của 2,847 bình luận</span>
                                    <button id="refreshBtn" class="p-2 text-gray-500 hover:text-primary hover:bg-white rounded-lg transition-all duration-200" title="Làm mới">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                    <button id="exportBtn" class="p-2 text-gray-500 hover:text-primary hover:bg-white rounded-lg transition-all duration-200" title="Xuất Excel">
                                        <i class="fas fa-download"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <div class="overflow-x-auto">
                            <table id="commentTable" class="w-full">
                                <thead class="bg-gray-50 border-b border-gray-200">
                                    <tr>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-primary focus:ring-primary">
                                        </th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">STT</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bài viết</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Người bình luận</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nội dung</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Trạng thái</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thời gian</th>
                                        <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="commentsTableBody" class="bg-white divide-y divide-gray-200">
                                    @forelse ($comments as $index => $comment)
                                        <tr class="table-row" data-comment-id="{{ $comment->id }}">
                                            <!-- Checkbox -->
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" class="comment-checkbox rounded border-gray-300 text-primary focus:ring-primary" value="{{ $comment->id }}">
                                            </td>
                                            <!-- STT -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $comments->firstItem() + $index }}</td>
                                            <!-- Bài viết -->
                                            <td class="px-6 py-4">
                                                <div class="max-w-xs">
                                                    <div class="text-sm font-medium text-gray-900 mb-1">
                                                        @if (!empty($comment->news) && $comment->news->category_slug && $comment->news->slug)
                                                            <a href="{{ route('news.detail', ['category_slug' => $comment->news->category_slug, 'news_slug' => $comment->news->slug]) }}" class="text-blue-600 hover:underline" target="_blank">
                                                                {{ \Illuminate\Support\Str::limit($comment->news_title ?? 'Không xác định', 50) }}
                                                            </a>
                                                        @else
                                                            <span class="text-gray-400">{{ \Illuminate\Support\Str::limit($comment->news_title ?? 'Không xác định', 50) }}</span>
                                                        @endif
                                                    </div>
                                                    <div class="text-xs text-gray-500">ID: {{ $comment->news_id ?? '' }}</div>
                                                </div>
                                            </td>
                                            <!-- Người bình luận -->
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-3">
                                                    <img class="user-avatar h-10 w-10 rounded-full object-cover ring-2 ring-gray-200" src="{{ $comment->user->avatar ? route('uploads', $comment->user->avatar) : route('uploads', 'images/default-avatar.svg') }}" alt="{{ $comment->user->full_name }}">
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">{{ $comment->user->full_name ?? 'Unkown' }}</div>
                                                        <div class="text-xs text-gray-500">{{ $comment->user->email ?? 'Unkown' }}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Nội dung -->
                                            <td class="px-6 py-4">
                                                <div class="max-w-md">
                                                    <div class="comment-content text-sm text-gray-900">{!! $comment->content !!}</div>
                                                    <div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">
                                                        {{-- <span><i class="fas fa-heart mr-1"></i>{{ $comment->likes }}</span> --}}
                                                        <span><i class="fas fa-reply mr-1"></i>{{ $comment->replies }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Trạng thái -->
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span
                                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white {{ $comment->status === 'approved' ? 'bg-green-600' : ($comment->status === 'pending' ? 'bg-yellow-500' : ($comment->status === 'rejected' ? 'bg-red-600' : 'bg-purple-600')) }}">
                                                    <i class="fas {{ $comment->status === 'approved' ? 'fa-check-circle' : ($comment->status === 'pending' ? 'fa-clock' : ($comment->status === 'rejected' ? 'fa-times-circle' : 'fa-ban')) }} text-xs mr-1"></i>
                                                    {{ $comment->status === 'approved' ? 'Đã duyệt' : ($comment->status === 'pending' ? 'Chờ duyệt' : ($comment->status === 'rejected' ? 'Từ chối' : 'Spam')) }}
                                                </span>
                                            </td>
                                            <!-- Thời gian -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $comment->created_at->format('d/m/Y H:i') }}</td>
                                            <!-- Thao tác -->
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('admin.comments.show', $comment->id) }}" class="action-btn text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" title="Xem chi tiết"><i class="fas fa-eye"></i></a>
                                                    @if ($comment->status === 'pending')
                                                        <form action="{{ route('admin.comments.approve', $comment->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="action-btn text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50" title="Duyệt"><i class="fas fa-check"></i></button>
                                                        </form>
                                                        <form action="{{ route('admin.comments.reject', $comment->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                            <button type="submit" class="action-btn text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Từ chối"><i class="fas fa-times"></i></button>
                                                        </form>
                                                    @endif
                                                    <form action="{{ route('admin.comments.delete', $comment->id) }}" method="POST" style="display:inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Xóa"><i class="fas fa-trash"></i></button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="8" class="px-6 py-8 text-center text-gray-500"><i class="fas fa-comments text-4xl mb-2"></i>
                                                <p>Không có bình luận nào được tìm thấy</p>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <!-- Pagination will be rendered by server-side pagination -->
                        </div>

                        <!-- Pagination -->
                        <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                <div class="text-sm text-gray-700" id="paginationInfo" data-page="{{ $comments->currentPage() }}" data-total="{{ $comments->total() }}" data-per-page="{{ $comments->perPage() }}">
                                    Hiển thị <span class="font-medium" id="pageStart">{{ $comments->firstItem() }}</span> đến <span class="font-medium" id="pageEnd">{{ $comments->lastItem() }}</span> của <span class="font-medium" id="pageTotal">{{ $comments->total() }}</span> kết quả
                                </div>
                                <div class="flex items-center space-x-2" id="paginationControls">
                                    @php
                                        $query = request()->query();
                                        $current = $comments->currentPage();
                                        $last = $comments->lastPage();
                                    @endphp
                                    <a href="?{{ http_build_query(array_merge($query, ['page' => max(1, $current - 1)])) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 {{ $current == 1 ? 'opacity-50 pointer-events-none' : '' }}">
                                        <i class="fas fa-chevron-left mr-1"></i>Trước
                                    </a>
                                    @for ($i = max(1, $current - 2); $i <= min($last, $current + 2); $i++)
                                        <a href="?{{ http_build_query(array_merge($query, ['page' => $i])) }}"
                                            class="px-3 py-2 text-sm font-medium {{ $i == $current ? 'text-white bg-primary border border-primary rounded-lg' : 'text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50' }}">
                                            {{ $i }}
                                        </a>
                                    @endfor
                                    @if ($current + 2 < $last)
                                        <span class="px-2 text-gray-500">...</span>
                                        <a href="?{{ http_build_query(array_merge($query, ['page' => $last])) }}" class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">{{ $last }}</a>
                                    @endif
                                    <a href="?{{ http_build_query(array_merge($query, ['page' => min($last, $current + 1)])) }}"
                                        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 {{ $current == $last ? 'opacity-50 pointer-events-none' : '' }}">
                                        Sau<i class="fas fa-chevron-right ml-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- Comment Detail Modal -->
        <div id="commentDetailModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
            <div class="modal bg-white rounded-2xl shadow-xl max-w-4xl w-full max-h-[95vh] overflow-y-auto">
                <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4 rounded-t-2xl">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">Chi tiết bình luận</h3>
                        <button id="closeCommentDetailModal" class="text-white/80 hover:text-white">
                            <i class="fas fa-times text-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="p-6">
                    <!-- Comment Info -->
                    <div class="bg-gray-50 rounded-xl p-6 mb-6">
                        <div class="flex items-start space-x-4">
                            <img id="commentUserAvatar" src="{{ route('uploads', 'images/default-avatar.svg') }}" alt="Avatar" class="user-avatar w-10 h-10 rounded-full object-cover ring-2 ring-gray-200">
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 id="commentUserName" class="text-lg font-semibold text-gray-900">Nguyễn Văn A</h4>
                                    <span id="commentStatus" class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white bg-green-500">
                                        <i class="fas fa-check text-xs mr-1"></i>Đã duyệt
                                    </span>
                                </div>
                                <p id="commentUserEmail" class="text-gray-600 mb-2">nguyenvana@email.com</p>
                                <p id="commentTime" class="text-sm text-gray-500">20/01/2024 10:30</p>
                            </div>
                        </div>
                    </div>

                    <!-- Article Info -->
                    <div class="bg-blue-50 rounded-xl p-6 mb-6">
                        <h5 class="text-sm font-medium text-blue-800 mb-2">Bài viết được bình luận:</h5>
                        <h4 id="commentArticleTitle" class="text-lg font-semibold text-gray-900 mb-2">
                            {{ $comment->news_title ?? 'Không xác định' }}
                        </h4>
                        {{-- @if (!empty($comment->news) && $comment->news->category_slug && $comment->news->slug)
                            <a id="commentArticleLink" href="{{ route('news.detail', ['category_slug' => $comment->news->category_slug, 'news_slug' => $comment->news->slug]) }}" class="article-link text-blue-600 text-sm font-medium" target="_blank">
                                Xem bài viết →
                            </a>
                        @else
                            <span class="article-link text-gray-400 text-sm font-medium">Không có link bài viết</span>
                        @endif --}}
                    </div>

                    <!-- Comment Content -->
                    <div class="mb-6">
                        <h5 class="text-sm font-medium text-gray-700 mb-3">Nội dung bình luận:</h5>
                        <div id="commentContent" class="bg-white border border-gray-200 rounded-xl p-4 text-gray-900 leading-relaxed">
                            <!-- Content will be populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Sensitive Words Detection -->
                    <div id="sensitiveWordsSection" class="mb-6 hidden">
                        <h5 class="text-sm font-medium text-red-700 mb-3 flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-600 mr-2"></i>
                            Từ ngữ nhạy cảm được phát hiện:
                        </h5>
                        <div id="sensitiveWordsList" class="flex flex-wrap gap-2">
                            <!-- Sensitive words will be populated by JavaScript -->
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <div class="flex items-center space-x-3">
                            <button id="approveComment" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors">
                                <i class="fas fa-check mr-2"></i>Duyệt
                            </button>
                            <button id="rejectComment" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                                <i class="fas fa-times mr-2"></i>Từ chối
                            </button>
                            <button id="markAsSpam" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors">
                                <i class="fas fa-ban mr-2"></i>Đánh dấu Spam
                            </button>
                        </div>
                        <button id="deleteComment" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>Xóa bình luận
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
            <div class="modal bg-white rounded-2xl shadow-xl max-w-md w-full">
                <div class="p-6">
                    <div class="flex items-center justify-center w-16 h-16 mx-auto mb-4 bg-red-100 rounded-full">
                        <i class="fas fa-trash text-2xl text-error"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-800 text-center mb-2">Xóa bình luận</h3>
                    <p class="text-gray-600 text-center mb-6">Bạn có chắc chắn muốn xóa bình luận này? Hành động này không thể hoàn tác.</p>

                    <div class="flex justify-center space-x-4">
                        <button id="cancelDelete" class="px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-all duration-200">
                            Huỷ
                        </button>
                        <button id="confirmDelete" class="px-6 py-3 bg-error text-white rounded-xl hover:bg-red-600 transition-all duration-200">
                            Xóa bình luận
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification Toast -->
        <div id="notification" class="fixed top-4 right-4 z-50 hidden">
            <div class="bg-white border border-gray-200 rounded-xl shadow-lg p-4 max-w-sm">
                <div class="flex items-center space-x-3">
                    <div id="notificationIcon" class="w-8 h-8 rounded-full flex items-center justify-center">
                        <i class="fas fa-check text-white"></i>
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
    </main>
@endsection

@push('js')
    <script type="module">
        // Get initial data from backend
        var comments = [];
        var pagination = {
            'current_page': 1,
            'last_page': 1,
            'per_page': 10,
            'total': 0,
            'from': 0,
            'to': 0
        };
        var stats = {
            'total': 0,
            'pending': 0,
            'approved': 0,
            'rejected': 0,
            'spam': 0,
            'sensitive': 0
        };

        // Try to get data from backend
        @if (isset($comments) && isset($stats) && isset($filterOptions))
            try {
                comments = {!! json_encode($comments->items()) !!};
                pagination = {!! json_encode([
                    'current_page' => $comments->currentPage(),
                    'last_page' => $comments->lastPage(),
                    'per_page' => $comments->perPage(),
                    'total' => $comments->total(),
                    'from' => $comments->firstItem(),
                    'to' => $comments->lastItem(),
                ]) !!};
                stats = {!! json_encode($stats) !!};

                // Store filter options for dynamic population
                window.filterOptions = {!! json_encode($filterOptions) !!};
            } catch (e) {
                console.error('Error loading initial data:', e);
            }
        @endif

        $(document).ready(function() {

            // Configuration
            const API_BASE = '/admin/binh-luan';

            // Sensitive words list
            const sensitiveWords = [
                "tệ",
                "vô nghĩa",
                "rác rưởi",
                "spam",
                "ghét",
                "vô dụng",
                "lãng phí",
                "ngu",
                "đần",
                "khốn",
                "chết",
                "giết",
            ];

            // State management
            let currentCommentId = null;
            let currentDeleteId = null;
            let currentPage = pagination.current_page;
            let selectedComments = new Set();
            let showSensitiveOnly = false;
            let isLoading = false;

            // jQuery DOM elements
            const $mainContent = $("#mainContent");
            const $commentsTableBody = $("#commentsTableBody");
            const $searchInput = $("#searchInput");
            const $statusFilter = $("#statusFilter");
            const $userFilter = $("#userFilter");
            const $dateFilter = $("#dateFilter");
            const $sensitiveFilter = $("#sensitiveFilter");
            const $resetFilters = $("#resetFilters");
            const $commentDetailModal = $("#commentDetailModal");
            const $deleteModal = $("#deleteModal");
            const $bulkActions = $("#bulkActions");
            const $selectedCount = $("#selectedCount");
            const $bulkApprove = $("#bulkApprove");
            const $bulkReject = $("#bulkReject");
            const $bulkDelete = $("#bulkDelete");

            // Utility functions
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString("vi-VN");
            }

            function formatDateTime(dateString) {
                const date = new Date(dateString);
                return date.toLocaleString("vi-VN");
            }

            function formatNumber(num) {
                if (num >= 1000000) {
                    return (num / 1000000).toFixed(1) + "M";
                } else if (num >= 1000) {
                    return (num / 1000).toFixed(1) + "K";
                }
                return num.toString();
            }

            function truncateText(text, maxLength) {
                if (text.length <= maxLength) return text;
                return text.substr(0, maxLength) + "...";
            }

            function getStatusBadge(status) {
                const statusMap = {
                    approved: {
                        class: "status-approved",
                        text: "Đã duyệt",
                        icon: "fa-check-circle",
                    },
                    pending: {
                        class: "status-pending",
                        text: "Chờ duyệt",
                        icon: "fa-clock"
                    },
                    rejected: {
                        class: "status-rejected",
                        text: "Từ chối",
                        icon: "fa-times-circle",
                    },
                    spam: {
                        class: "status-spam",
                        text: "Spam",
                        icon: "fa-ban"
                    },
                };
                return statusMap[status] || statusMap["pending"];
            }

            function getPriorityBadge(priority) {
                const priorityMap = {
                    high: {
                        class: "priority-high",
                        text: "Cao",
                        icon: "fa-exclamation"
                    },
                    medium: {
                        class: "priority-medium",
                        text: "Trung bình",
                        icon: "fa-minus"
                    },
                    low: {
                        class: "priority-low",
                        text: "Thấp",
                        icon: "fa-check"
                    },
                };
                return priorityMap[priority] || priorityMap["low"];
            }

            function highlightSensitiveWords(text) {
                let highlightedText = text;
                sensitiveWords.forEach((word) => {
                    const regex = new RegExp(`\\b${word}\\b`, "gi");
                    highlightedText = highlightedText.replace(
                        regex,
                        `<span class="sensitive-word">${word}</span>`
                    );
                });
                return highlightedText;
            }

            function detectSensitiveWords(text) {
                const detected = [];
                sensitiveWords.forEach((word) => {
                    const regex = new RegExp(`\\b${word}\\b`, "gi");
                    if (regex.test(text)) {
                        detected.push(word);
                    }
                });
                return detected;
            }

            // Render functions
            function renderComments() {
                $commentsTableBody.empty();

                if (comments.length === 0) {
                    var emptyRow = '<tr><td colspan="8" class="px-6 py-8 text-center text-gray-500">' +
                        '<i class="fas fa-comments text-4xl mb-2"></i>' +
                        '<p>Không có bình luận nào được tìm thấy</p>' +
                        '</td></tr>';
                    $commentsTableBody.html(emptyRow);
                    return;
                }

                $.each(comments, function(index, comment) {
                    const statusBadge = getStatusBadge(comment.status);
                    const priorityBadge = getPriorityBadge(comment.priority);
                    const stt = (pagination.from || 1) + index;

                    // Highlight sensitive words in content
                    const highlightedContent = highlightSensitiveWords(comment.content);
                    const hasSensitiveWords = comment.sensitive_words && comment.sensitive_words.length > 0;

                    // Create row element
                    const $row = $('<tr class="table-row">').attr('data-comment-id', comment.id);

                    // Column 1: Checkbox
                    const $col1 = $('<td class="px-6 py-4 whitespace-nowrap">');
                    const $checkbox = $('<input type="checkbox" class="comment-checkbox rounded border-gray-300 text-primary focus:ring-primary">').val(comment.id);
                    $col1.append($checkbox);
                    $row.append($col1);

                    // Column 2: STT
                    const $col2 = $('<td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">').text(stt);
                    $row.append($col2);

                    // Column 3: Article info
                    const $col3 = $('<td class="px-6 py-4">');
                    const $articleDiv = $('<div class="max-w-xs">');
                    const $articleTitle = $('<div class="text-sm font-medium text-gray-900 mb-1">').text(truncateText(comment.news_title || 'Không xác định', 50));
                    const $articleSlug = $('<div class="text-xs text-gray-500">').text('/' + (comment.news_slug || ''));
                    $articleDiv.append($articleTitle).append($articleSlug);

                    if (hasSensitiveWords) {
                        const $sensitiveTag = $('<div class="mt-1"><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800"><i class="fas fa-exclamation-triangle mr-1"></i>Từ nhạy cảm</span></div>');
                        $articleDiv.append($sensitiveTag);
                    }
                    $col3.append($articleDiv);
                    $row.append($col3);

                    // Column 4: User info
                    const $col4 = $('<td class="px-6 py-4">');
                    const $userDiv = $('<div class="flex items-center space-x-3">');
                    const $userAvatar = $('<img class="user-avatar h-10 w-10 rounded-full object-cover ring-2 ring-gray-200">').attr({
                        'src': comment.user.avatar ? ('/uploads/' + comment.user.avatar) : '/images/default-avatar.svg',
                        'alt': comment.user.full_name
                    });
                    const $userInfo = $('<div>');
                    const $userName = $('<div class="text-sm font-medium text-gray-900">').text(comment.user_name);
                    const $userEmail = $('<div class="text-xs text-gray-500">').text(comment.user_email);
                    $userInfo.append($userName).append($userEmail);
                    $userDiv.append($userAvatar).append($userInfo);
                    $col4.append($userDiv);
                    $row.append($col4);

                    // Column 5: Content
                    const $col5 = $('<td class="px-6 py-4">');
                    const $contentDiv = $('<div class="max-w-md">');
                    const $content = $('<div class="comment-content text-sm text-gray-900">').html(highlightedContent);
                    const $contentStats = $('<div class="mt-2 flex items-center space-x-4 text-xs text-gray-500">');
                    const $replies = $('<span><i class="fas fa-reply mr-1"></i>' + comment.replies + '</span>');
                    $contentStats.append($replies);
                    $contentDiv.append($content).append($contentStats);
                    $col5.append($contentDiv);
                    $row.append($col5);

                    // Column 6: Status
                    const $col6 = $('<td class="px-6 py-4 whitespace-nowrap">');
                    const $statusDiv = $('<div class="space-y-1">');
                    const $statusBadgeEl = $('<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white">').addClass(statusBadge.class);
                    const $statusIcon = $('<i class="fas text-xs mr-1">').addClass(statusBadge.icon);
                    $statusBadgeEl.append($statusIcon).append(statusBadge.text);
                    $statusDiv.append($statusBadgeEl);

                    if (hasSensitiveWords) {
                        const $priorityBadgeEl = $('<div><span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium text-white"></span></div>').addClass(priorityBadge.class);
                        const $priorityIcon = $('<i class="fas text-xs mr-1">').addClass(priorityBadge.icon);
                        $priorityBadgeEl.find('span').append($priorityIcon).append('Ưu tiên ' + priorityBadge.text);
                        $statusDiv.append($priorityBadgeEl);
                    }
                    $col6.append($statusDiv);
                    $row.append($col6);

                    // Column 7: Date
                    const $col7 = $('<td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">').text(formatDateTime(comment.created_at));
                    $row.append($col7);

                    // Column 8: Actions
                    const $col8 = $('<td class="px-6 py-4 whitespace-nowrap text-sm font-medium">');
                    const $actionsDiv = $('<div class="flex items-center space-x-2">');

                    // View button
                    const $viewBtn = $('<button class="action-btn text-blue-600 hover:text-blue-900 p-2 rounded-lg hover:bg-blue-50" title="Xem chi tiết">').html('<i class="fas fa-eye"></i>').on('click', function() {
                        viewCommentDetail(comment.id);
                    });
                    $actionsDiv.append($viewBtn);

                    // Approve/Reject buttons if pending
                    if (comment.status === "pending") {
                        const $approveBtn = $('<button class="action-btn text-green-600 hover:text-green-900 p-2 rounded-lg hover:bg-green-50" title="Duyệt">').html('<i class="fas fa-check"></i>').on('click', function() {
                            approveComment(comment.id);
                        });
                        const $rejectBtn = $('<button class="action-btn text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Từ chối">').html('<i class="fas fa-times"></i>').on('click', function() {
                            rejectComment(comment.id);
                        });
                        $actionsDiv.append($approveBtn).append($rejectBtn);
                    }

                    // Delete button
                    const $deleteBtn = $('<button class="action-btn text-red-600 hover:text-red-900 p-2 rounded-lg hover:bg-red-50" title="Xóa" data-comment-id="' + comment.id + '">').html('<i class="fas fa-trash"></i>').on('click', function(e) {
                        e.preventDefault();
                        e.stopPropagation();
                        const commentId = $(this).data('comment-id') || comment.id;
                        console.log('Delete button clicked for comment ID:', commentId);
                        deleteCommentConfirm(commentId);
                    });
                    $actionsDiv.append($deleteBtn);

                    $col8.append($actionsDiv);
                    $row.append($col8);

                    $commentsTableBody.append($row);
                });

                updatePagination();
                updateBulkActions();
            }

            function updatePagination() {
                $("#pageStart").text(pagination.from || 0);
                $("#pageEnd").text(pagination.to || 0);
                $("#pageTotal").text(pagination.total || 0);
                var countText = "Hiển thị " + (pagination.from || 0) + "-" + (pagination.to || 0) + " của " + (pagination.total || 0) + " bình luận";
                $("#commentsCount").text(countText);
            }

            function updateBulkActions() {
                const $checkboxes = $(".comment-checkbox:checked");
                selectedComments.clear();

                $checkboxes.each(function() {
                    selectedComments.add(parseInt($(this).val()));
                });

                if (selectedComments.size > 0) {
                    $bulkActions.removeClass("hidden").addClass("show");
                    $selectedCount.text(`${selectedComments.size} đã chọn`);
                } else {
                    $bulkActions.addClass("hidden").removeClass("show");
                }
            }

            function filterComments() {
                if (isLoading) return;

                isLoading = true;
                const searchTerm = $searchInput.val();
                const statusValue = $statusFilter.val();
                const userValue = $userFilter.val();
                const dateValue = $dateFilter.val();

                const params = {
                    search: searchTerm,
                    status: statusValue,
                    user_filter: userValue,
                    date_filter: dateValue,
                    sensitive_only: showSensitiveOnly ? '1' : '0',
                    page: 1
                };

                // Remove empty params
                Object.keys(params).forEach(key => {
                    if (!params[key] || (params[key] === '0' && key !== 'page')) {
                        delete params[key];
                    }
                });

                $.ajax({
                        url: API_BASE,
                        method: 'GET',
                        data: params,
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        if (data.success) {
                            comments = data.data;
                            pagination = data.pagination;
                            stats = data.stats;
                            updateStats();
                            renderComments();
                            updatePagination();
                        } else {
                            showNotification('error', 'Lỗi', 'Không thể tải danh sách bình luận');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Error:', error);
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi tải dữ liệu');
                    })
                    .always(function() {
                        isLoading = false;
                    });
            }

            // Update statistics
            function updateStats() {
                if (stats) {
                    $('#totalComments').text(formatNumber(stats.total));
                    $('#pendingComments').text(formatNumber(stats.pending));
                    $('#approvedComments').text(formatNumber(stats.approved));
                    $('#rejectedComments').text(formatNumber(stats.rejected + stats.spam));
                    $('#sensitiveComments').text(formatNumber(stats.sensitive));
                }
            }

            // Comment detail functions
            function viewCommentDetail(id) {
                currentCommentId = id;

                $.ajax({
                        url: `${API_BASE}/${id}`,
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        if (data.success) {
                            const comment = data.data;

                            // Populate comment info
                            $("#commentUserAvatar").attr('src', '/uploads/' + comment.user_avatar || '/placeholder.svg?height=60&width=60');
                            $("#commentUserName").text(comment.user_name);
                            $("#commentUserEmail").text(comment.user_email);
                            $("#commentTime").text(formatDateTime(comment.created_at));

                            const statusBadge = getStatusBadge(comment.status);
                            $("#commentStatus").html(`<i class="fas ${statusBadge.icon} text-xs mr-1"></i>${statusBadge.text}`);
                            $("#commentStatus").attr('class', `inline-flex items-center px-3 py-1 rounded-full text-sm font-medium text-white ${statusBadge.class}`);

                            // Article info
                            if (comment.category_slug && comment.news_slug) {
                                const newsDetailUrl = `/tin-tuc/${comment.category_slug}/${comment.news_slug}`;
                                $("#commentArticleTitle").text(comment.news_title || 'Không xác định');
                                $("#commentArticleLink").attr('href', newsDetailUrl).removeClass('hidden').show();
                                $("#commentArticleLink").text('Xem bài viết →');
                            } else {
                                $("#commentArticleTitle").text(comment.news_title || 'Không xác định');
                                $("#commentArticleLink").attr('href', '#').addClass('hidden').hide();
                            }

                            // Comment content with highlighted sensitive words
                            const highlightedContent = highlightSensitiveWords(comment.content);
                            $("#commentContent").html(highlightedContent);

                            // Sensitive words section
                            const $sensitiveSection = $("#sensitiveWordsSection");
                            const $sensitiveList = $("#sensitiveWordsList");

                            if (comment.sensitive_words && comment.sensitive_words.length > 0) {
                                $sensitiveSection.removeClass("hidden");
                                $sensitiveList.empty();

                                $.each(comment.sensitive_words, function(index, word) {
                                    const $span = $('<span class="sensitive-word"></span>').text(word);
                                    $sensitiveList.append($span);
                                });
                            } else {
                                $sensitiveSection.addClass("hidden");
                            }

                            // Show modal
                            $commentDetailModal.removeClass("hidden");
                        } else {
                            showNotification('error', 'Lỗi', 'Không thể tải chi tiết bình luận');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Error:', error);
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi tải chi tiết bình luận');
                    });
            }

            function approveComment(id) {
                $.ajax({
                        url: `${API_BASE}/${id}/phe-duyet`,
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        if (data.success) {
                            showNotification('success', 'Thành công', data.message);
                            filterComments(); // Reload data
                        } else {
                            showNotification('error', 'Lỗi', data.message || 'Không thể duyệt bình luận');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Error:', error);
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi duyệt bình luận');
                    });
            }

            function rejectComment(id) {
                $.ajax({
                        url: `${API_BASE}/${id}/tu-choi`,
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        if (data.success) {
                            showNotification('warning', 'Đã từ chối', data.message);
                            filterComments(); // Reload data
                        } else {
                            showNotification('error', 'Lỗi', data.message || 'Không thể từ chối bình luận');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Error:', error);
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi từ chối bình luận');
                    });
            }

            function markAsSpam(id) {
                $.ajax({
                        url: `${API_BASE}/${id}/spam`,
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        if (data.success) {
                            showNotification('warning', 'Đánh dấu Spam', data.message);
                            filterComments(); // Reload data
                        } else {
                            showNotification('error', 'Lỗi', data.message || 'Không thể đánh dấu spam');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Error:', error);
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi đánh dấu spam');
                    });
            }

            function deleteCommentConfirm(id) {
                console.log('deleteCommentConfirm called with ID:', id);
                if (!id) {
                    console.error('No comment ID provided');
                    showNotification('error', 'Lỗi', 'Không có ID bình luận');
                    return;
                }
                currentDeleteId = id;
                console.log('Setting currentDeleteId to:', currentDeleteId);
                $deleteModal.removeClass("hidden");
            }

            function deleteCommentAction(id) {
                console.log('deleteCommentAction called with ID:', id);
                if (!id) {
                    console.error('No comment ID provided for deletion');
                    showNotification('error', 'Lỗi', 'Không có ID bình luận để xóa');
                    return;
                }

                $.ajax({
                        url: `${API_BASE}/${id}`,
                        method: 'DELETE',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    })
                    .done(function(data) {
                        console.log('Delete response:', data);
                        if (data.success) {
                            showNotification('success', 'Đã xóa', data.message);
                            filterComments(); // Reload data
                        } else {
                            showNotification('error', 'Lỗi', data.message || 'Không thể xóa bình luận');
                        }
                    })
                    .fail(function(xhr, status, error) {
                        console.error('Delete AJAX error:', {
                            xhr,
                            status,
                            error
                        });
                        showNotification('error', 'Lỗi', 'Có lỗi xảy ra khi xóa bình luận');
                    });
            }

            function closeModal($modal) {
                $modal.addClass("hide");
                setTimeout(function() {
                    $modal.addClass("hidden").removeClass("hide");
                }, 300);
            }

            function showNotification(type, title, message) {
                const $notification = $("#notification");
                const $icon = $("#notificationIcon");
                const $titleEl = $("#notificationTitle");
                const $messageEl = $("#notificationMessage");

                $titleEl.text(title);
                $messageEl.text(message);

                if (type === "success") {
                    $icon.attr('class', "w-8 h-8 rounded-full flex items-center justify-center bg-success");
                    $icon.html('<i class="fas fa-check text-white"></i>');
                } else if (type === "error") {
                    $icon.attr('class', "w-8 h-8 rounded-full flex items-center justify-center bg-error");
                    $icon.html('<i class="fas fa-times text-white"></i>');
                } else if (type === "warning") {
                    $icon.attr('class', "w-8 h-8 rounded-full flex items-center justify-center bg-warning");
                    $icon.html('<i class="fas fa-exclamation text-white"></i>');
                } else if (type === "info") {
                    $icon.attr('class', "w-8 h-8 rounded-full flex items-center justify-center bg-primary");
                    $icon.html('<i class="fas fa-info text-white"></i>');
                }

                $notification.removeClass("hidden").addClass("notification");

                setTimeout(function() {
                    hideNotification();
                }, 5000);
            }

            function hideNotification() {
                const $notification = $("#notification");
                $notification.addClass("hide");
                setTimeout(function() {
                    $notification.addClass("hidden").removeClass("notification hide");
                }, 300);
            }

            // Event listeners
            $searchInput.on("input", filterComments);
            $statusFilter.on("change", filterComments);
            $userFilter.on("change", filterComments);
            $dateFilter.on("change", filterComments);

            $sensitiveFilter.on("click", function() {
                showSensitiveOnly = !showSensitiveOnly;
                $(this).toggleClass("bg-yellow-100 border-yellow-300");
                filterComments();
            });

            $resetFilters.on("click", function() {
                $searchInput.val("");
                $statusFilter.val("");
                $userFilter.val("");
                $dateFilter.val("");
                showSensitiveOnly = false;
                $sensitiveFilter.removeClass("bg-yellow-100 border-yellow-300");
                filterComments();
            });

            $("#closeCommentDetailModal").on("click", function() {
                closeModal($commentDetailModal);
            });

            $("#cancelDelete").on("click", function() {
                closeModal($deleteModal);
            });

            $("#confirmDelete").on("click", function() {
                console.log('Confirm delete clicked, currentDeleteId:', currentDeleteId);
                if (currentDeleteId) {
                    deleteCommentAction(currentDeleteId);
                    currentDeleteId = null;
                    closeModal($deleteModal);
                } else {
                    console.error('No currentDeleteId set');
                    showNotification('error', 'Lỗi', 'Không có bình luận nào được chọn để xóa');
                }
            });

            // Modal action buttons
            $("#approveComment").on("click", function() {
                if (currentCommentId) {
                    approveComment(currentCommentId);
                    closeModal($commentDetailModal);
                }
            });

            $("#rejectComment").on("click", function() {
                if (currentCommentId) {
                    rejectComment(currentCommentId);
                    closeModal($commentDetailModal);
                }
            });

            $("#markAsSpam").on("click", function() {
                if (currentCommentId) {
                    markAsSpam(currentCommentId);
                    closeModal($commentDetailModal);
                }
            });

            $("#deleteComment").on("click", function() {
                if (currentCommentId) {
                    deleteCommentConfirm(currentCommentId);
                    closeModal($commentDetailModal);
                }
            });

            // Select all functionality
            $("#selectAll").on("change", function() {
                const isChecked = $(this).is(':checked');
                $(".comment-checkbox").prop('checked', isChecked);
                updateBulkActions();
            });

            // Delegate event for dynamically added checkboxes
            $(document).on('change', '.comment-checkbox', function() {
                updateBulkActions();
            });

            // Bulk actions
            $bulkApprove.on("click", function() {
                selectedComments.forEach(function(id) {
                    approveComment(id);
                });
                selectedComments.clear();
                $("#selectAll").prop('checked', false);
                updateBulkActions();
            });

            $bulkReject.on("click", function() {
                selectedComments.forEach(function(id) {
                    rejectComment(id);
                });
                selectedComments.clear();
                $("#selectAll").prop('checked', false);
                updateBulkActions();
            });

            $bulkDelete.on("click", function() {
                if (confirm("Bạn có chắc chắn muốn xóa " + selectedComments.size + " bình luận đã chọn?")) {
                    selectedComments.forEach(function(id) {
                        deleteCommentAction(id);
                    });
                    selectedComments.clear();
                    $("#selectAll").prop('checked', false);
                    updateBulkActions();
                }
            });

            // Auto moderation toggle
            $('#autoModeration').on('change', function() {
                var enabled = $(this).is(':checked') ? 1 : 0;
                $.ajax({
                    url: "{{ route('admin.comments.auto-moderation') }}",
                    method: 'POST',
                    data: {
                        enabled: enabled,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(res) {
                        updateToggleUI();
                        if (res && res.message) {
                            showNotification('success', 'Cập nhật', res.message);
                        }
                    },
                    error: function() {
                        showNotification('error', 'Lỗi', 'Không thể cập nhật trạng thái tự động kiểm duyệt');
                    }
                });
            });

            // Cập nhật giao diện toggle
            function updateToggleUI() {
                var checked = $('#autoModeration').is(':checked');
                var $track = $('#toggleTrack');
                var $dot = $('#toggleDot');
                if (checked) {
                    $track.removeClass('bg-gray-200').addClass('bg-blue-600');
                    $dot.css('transform', 'translateX(20px)');
                    $('#autoModerationStatus').text('Đang bật').removeClass('text-red-500').addClass('text-green-600');
                } else {
                    $track.removeClass('bg-blue-600').addClass('bg-gray-200');
                    $dot.css('transform', 'translateX(0)');
                    $('#autoModerationStatus').text('Đang tắt').removeClass('text-green-600').addClass('text-red-500');
                }
            }

            // Refresh and export
            $("#refreshBtn").on("click", function() {
                filterComments();
                showNotification("success", "Thành công", "Đã làm mới danh sách bình luận");
            });

            $("#exportBtn").on("click", function() {
                showNotification("info", "Thông tin", "Đang xuất file Excel...");
            });

            $("#closeNotification").on("click", hideNotification);

            // Tab switching functionality
            $("#commentsTab").on("click", function() {
                switchTab('comments');
            });

            $("#sensitiveWordsTab").on("click", function() {
                switchTab('sensitive-words');
            });

            function switchTab(tabName) {
                // Update tab buttons
                $('.tab-btn').removeClass('active border-primary text-primary').addClass('border-transparent text-gray-500 hover:text-gray-700');

                if (tabName === 'comments') {
                    $("#commentsTab").removeClass('border-transparent text-gray-500 hover:text-gray-700').addClass('active border-primary text-primary');
                    // Show comments content
                    $('.comments-content').removeClass('hidden');
                    $('.sensitive-words-content').addClass('hidden');
                } else if (tabName === 'sensitive-words') {
                    $("#sensitiveWordsTab").removeClass('border-transparent text-gray-500 hover:text-gray-700').addClass('active border-primary text-primary');
                    // Load sensitive words page
                    loadSensitiveWordsPage();
                }
            }

            function loadSensitiveWordsPage() {
                // Hide comments content
                $('.comments-content').addClass('hidden');

                // Show loading for sensitive words
                if ($('.sensitive-words-content').length === 0) {
                    $('main').append('<div class="sensitive-words-content p-4 lg:p-6"><div class="text-center py-12"><i class="fas fa-spinner fa-spin text-4xl text-gray-300 mb-4"></i><p class="text-gray-500">Đang tải trang quản lý từ khóa nhạy cảm...</p></div></div>');
                }

                $('.sensitive-words-content').removeClass('hidden');

                // Load sensitive words content via AJAX
                $.get('/admin/tu-khoa-nhay-cam/trang', function(data) {
                    $('.sensitive-words-content').html(data);
                    // Initialize sensitive words manager
                    if (typeof SensitiveWordsManager !== 'undefined') {
                        const manager = new SensitiveWordsManager();
                        manager.delegateEvents();
                    }
                }).fail(function() {
                    $('.sensitive-words-content').html('<div class="text-center py-12"><i class="fas fa-exclamation-triangle text-4xl text-red-300 mb-4"></i><p class="text-red-500">Không thể tải trang quản lý từ khóa nhạy cảm</p></div>');
                });
            }

            // Initialize
            renderComments();

            // Debug event listener for delete buttons
            $(document).on('click', '.action-btn', function(e) {
                const $btn = $(this);
                const icon = $btn.find('i');
                if (icon.hasClass('fa-trash')) {
                    console.log('Delete button clicked via global listener');
                    const commentId = $btn.data('comment-id') ||
                        $btn.closest('tr').data('comment-id') ||
                        $btn.closest('tr').find('.comment-checkbox').val();
                    console.log('Comment ID from button:', commentId);

                    // Fallback: if the direct event didn't work, handle it here
                    if (commentId) {
                        e.preventDefault();
                        e.stopPropagation();
                        deleteCommentConfirm(commentId);
                    }
                }
            });

            // Set active nav item
            const $activeNavItem = $(".nav-item.active");
            if ($activeNavItem.length) {
                const $icon = $activeNavItem.find("i");
                if ($icon.length) {
                    $icon.removeClass("text-secondary").addClass("text-primary");
                }
            }

            // Lấy trạng thái auto moderation khi load trang
            $.get("{{ route('admin.comments.get-auto-moderation') }}", function(res) {
                console.log(1312);

                if (res.enabled) {
                    $('#autoModeration').prop('checked', true).trigger('change');
                } else {
                    $('#autoModeration').prop('checked', false).trigger('change');
                }
            });

        }); // End of document ready
    </script>

    <!-- Sensitive Words Management Script -->
    {{-- <script src="{{ asset('js/sensitive-words.js') }}"></script> --}}
@endpush
