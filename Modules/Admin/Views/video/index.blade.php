@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/video.css') }}">
@endsection
@section('content')
    <!-- Sidebar -->
    @include('Admin::components.sidebar')
    <div id="sidebar-overlay" class="fixed inset-0 z-40 hidden bg-black bg-opacity-50 lg:hidden"></div>

    <!-- Main Content -->
    <main><!-- Main Content -->
        <div id="mainContent" class="min-h-screen">
            @include('Admin::components.header', [
                'pageTitle' => 'Quản lý Video',
                'pageDescription' => 'Quản lý video nội bộ và YouTube',
            ])

            <!-- Main Content Area -->
            <main class="p-4 space-y-6 lg:p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
                    <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-600">Tổng Video</p>
                                <p class="mb-2 text-3xl font-bold text-gray-900">{{ $stats['total'] ?? '' }}</p>
                                <div class="flex items-center text-sm">
                                    <i class="mr-1 text-xs fas fa-video text-primary"></i>
                                    <span class="text-gray-500">video trong hệ thống</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-primary to-blue-600 rounded-2xl">
                                <i class="text-xl text-white fas fa-video"></i>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-600">Video Nổi bật</p>
                                <p class="mb-2 text-3xl font-bold text-gray-900">{{ $stats['featured'] }}</p>
                                <div class="flex items-center text-sm">
                                    <i class="mr-1 text-xs fas fa-star text-warning"></i>
                                    <span class="font-medium text-warning">{{ $stats['total'] > 0 ? round(($stats['featured'] / $stats['total']) * 100) : 0 }}%</span>
                                    <span class="ml-1 text-gray-500">tổng video</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-warning to-orange-600 rounded-2xl">
                                <i class="text-xl text-white fas fa-star"></i>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-600">Video YouTube</p>
                                <p class="mb-2 text-3xl font-bold text-gray-900">{{ $stats['youtube'] }}</p>
                                <div class="flex items-center text-sm">
                                    <i class="mr-1 text-xs text-red-500 fab fa-youtube"></i>
                                    <span class="font-medium text-red-500">{{ $stats['total'] > 0 ? round(($stats['youtube'] / $stats['total']) * 100) : 0 }}%</span>
                                    <span class="ml-1 text-gray-500">tổng video</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-red-500 to-red-600 rounded-2xl">
                                <i class="text-xl text-white fab fa-youtube"></i>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="mb-1 text-sm font-medium text-gray-600">File Manager</p>
                                <p class="mb-2 text-3xl font-bold text-gray-900">{{ $stats['file_manager'] }}</p>
                                <div class="flex items-center text-sm">
                                    <i class="mr-1 text-xs text-green-500 fas fa-folder"></i>
                                    <span class="font-medium text-green-500">{{ $stats['total'] > 0 ? round(($stats['file_manager'] / $stats['total']) * 100) : 0 }}%</span>
                                    <span class="ml-1 text-gray-500">tổng video</span>
                                </div>
                            </div>
                            <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl">
                                <i class="text-xl text-white fas fa-folder"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Video Management Section -->
                <div class="bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <!-- Header -->
                    <div class="flex flex-col p-6 border-b border-gray-200 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <h3 class="mb-2 text-lg font-semibold text-gray-800">Danh sách Video</h3>
                            <p class="text-sm text-gray-600">Quản lý tất cả video trong hệ thống</p>
                        </div>
                        <a href="{{ route('admin.videos.create') }}" class="inline-flex items-center px-4 py-2 mt-4 font-medium text-white transition-colors sm:mt-0 bg-primary rounded-xl hover:bg-blue-700">
                            <i class="mr-2 fas fa-plus"></i>Thêm video
                        </a>
                    </div>

                    <!-- Filters -->
                    <div class="p-6 border-b border-gray-200">
                        <div class="flex flex-col gap-4 sm:flex-row">
                            <div class="flex-1">
                                <input type="text" id="videos-search" placeholder="Tìm kiếm video..." class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            </div>
                            <select id="videos-source-filter" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả nguồn</option>
                                <option value="file_manager">File Manager</option>
                                <option value="youtube_url">Video YouTube</option>
                            </select>
                            <select id="videos-featured-filter" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Tất cả video</option>
                                <option value="featured">Video nổi bật</option>
                                <option value="normal">Video thường</option>
                            </select>
                        </div>
                    </div>

                    <!-- Videos Grid -->
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table id="videoTable" class="w-full">
                                <thead class="border-b border-gray-200 bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">
                                            <input type="checkbox" id="selectAll" class="border-gray-300 rounded text-primary focus:ring-primary">
                                        </th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Video</th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nguồn</th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Nổi bật</th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Trạng thái</th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Ngày tạo</th>
                                        <th class="px-6 py-4 text-xs font-medium tracking-wider text-left text-gray-500 uppercase">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @forelse ($videos as $video)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" class="border-gray-300 rounded text-primary focus:ring-primary" value="{{ $video->id }}">
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center space-x-4">
                                                    <div class="relative flex-shrink-0 w-24 h-16 overflow-hidden bg-gray-100 rounded-lg">
                                                        @if ($video->video_type === 'youtube_url')
                                                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="object-cover w-full h-full" onerror="this.src='{{ asset('images/video-placeholder.jpg') }}'">
                                                            <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30">
                                                                <i class="text-2xl text-red-500 fab fa-youtube"></i>
                                                            </div>
                                                        @else
                                                            <img src="{{ $video->thumbnail_url }}" alt="{{ $video->title }}" class="object-cover w-full h-full" onerror="this.src='{{ asset('images/video-placeholder.jpg') }}'">
                                                            <div class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-30">
                                                                <i class="text-xl text-white fas fa-play opacity-90"></i>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="max-w-xs text-sm font-medium text-gray-900 truncate" title="{{ $video->title }}">
                                                            {{ $video->title }}
                                                        </div>
                                                        <div class="max-w-xs mt-1 text-sm text-gray-500 truncate" title="{{ $video->short }}">
                                                            {{ $video->short ?: 'Không có mô tả' }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    {{ $video->video_type === 'youtube_url' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                                    <i class="{{ $video->video_type === 'youtube_url' ? 'fab fa-youtube' : 'fas fa-folder' }} mr-1"></i>
                                                    {{ $video->type_text }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center text-warning">
                                                    @if ($video->is_focus)
                                                        <i class="fas fa-star"></i>
                                                    @endif
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    {{ $video->is_show ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                                    {{ $video->status_text }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500 whitespace-nowrap">
                                                {{ $video->formatted_date }}
                                            </td>
                                            <td class="px-6 py-4 text-sm font-medium whitespace-nowrap">
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('admin.videos.edit', $video->id) }}" class="p-2 text-green-600 rounded-lg hover:text-green-900 hover:bg-green-50" title="Chỉnh sửa">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button onclick="toggleStatus({{ $video->id }})" class="p-2 text-blue-600 rounded-lg hover:text-blue-900 hover:bg-blue-50" title="Thay đổi trạng thái">
                                                        <i class="fas fa-eye{{ $video->is_show ? '' : '-slash' }}"></i>
                                                    </button>
                                                    <button onclick="toggleFeatured({{ $video->id }})" class="p-2 text-yellow-600 rounded-lg hover:text-yellow-900 hover:bg-yellow-50" title="Video nổi bật">
                                                        <i class="fas fa-star{{ $video->is_focus ? '' : '-o' }}"></i>
                                                    </button>
                                                    <button onclick="deleteVideo({{ $video->id }})" class="p-2 text-red-600 rounded-lg hover:text-red-900 hover:bg-red-50" title="Xóa">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="px-6 py-12 text-center">
                                                <div class="flex flex-col items-center">
                                                    <i class="mb-4 text-4xl text-gray-300 fas fa-video"></i>
                                                    <p class="text-lg font-medium text-gray-500">Chưa có video nào</p>
                                                    <p class="text-sm text-gray-400">Nhấn "Thêm video" để tạo video đầu tiên</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>

        <!-- Video Modal -->
        <div id="video-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true"></div>
                <div class="inline-block w-full max-w-4xl p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-xl font-semibold text-gray-900" id="video-modal-title">Thêm video</h3>
                        <button id="close-video-modal" class="text-gray-400 hover:text-gray-600">
                            <i class="text-xl fas fa-times"></i>
                        </button>
                    </div>

                    <form id="video-form">
                        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                            <!-- Left Column -->
                            <div class="space-y-4">
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-700">Tiêu đề *</label>
                                    <input type="text" id="video-title" required class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                </div>

                                <div>
                                    <label class="block mb-2 text-sm font-medium text-gray-700">Mô tả ngắn</label>
                                    <textarea id="video-description" rows="4" class="w-full px-3 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
                                </div>

                                <div>
                                    <label class="block mb-3 text-sm font-medium text-gray-700">Nguồn video *</label>
                                    <div class="space-y-3">
                                        <div class="p-4 border-2 border-gray-200 cursor-pointer source-option rounded-xl" data-source="upload">
                                            <div class="flex items-center">
                                                <input type="radio" name="video-source" value="upload" id="source-upload" class="mr-3">
                                                <div>
                                                    <label for="source-upload" class="font-medium text-gray-900 cursor-pointer">Tải lên từ máy tính</label>
                                                    <p class="text-sm text-gray-600">Chọn file video từ thư viện nội bộ</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-4 border-2 border-gray-200 cursor-pointer source-option rounded-xl" data-source="youtube">
                                            <div class="flex items-center">
                                                <input type="radio" name="video-source" value="youtube" id="source-youtube" class="mr-3">
                                                <div>
                                                    <label for="source-youtube" class="font-medium text-gray-900 cursor-pointer">Nhúng từ YouTube</label>
                                                    <p class="text-sm text-gray-600">Nhập link YouTube để nhúng video</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center">
                                    <input type="checkbox" id="video-featured" class="w-4 h-4 mr-3 border-gray-300 rounded text-primary focus:ring-primary">
                                    <label for="video-featured" class="text-sm font-medium text-gray-700">
                                        <i class="mr-1 fas fa-star text-warning"></i>
                                        Đánh dấu là video nổi bật
                                    </label>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="space-y-4">
                                <!-- Upload Section -->
                                <div id="upload-section" class="hidden">
                                    <label class="block mb-2 text-sm font-medium text-gray-700">Chọn file video</label>
                                    <div id="video-upload-area" class="p-6 text-center transition-colors border-2 border-gray-300 border-dashed cursor-pointer upload-area rounded-xl hover:border-primary">
                                        <div id="upload-content">
                                            <i class="mb-4 text-4xl text-gray-400 fas fa-cloud-upload-alt"></i>
                                            <p class="mb-2 text-gray-600">Kéo thả video vào đây hoặc click để chọn</p>
                                            <p class="text-sm text-gray-400">MP4, AVI, MOV tối đa 100MB</p>
                                        </div>
                                        <div id="video-preview" class="hidden">
                                            <video id="preview-video" class="mx-auto video-preview rounded-xl" controls>
                                                <source id="video-source" type="video/mp4">
                                            </video>
                                            <button type="button" id="remove-video" class="mt-2 text-red-500 hover:text-red-700">
                                                <i class="mr-1 fas fa-trash"></i>Xóa video
                                            </button>
                                        </div>
                                    </div>
                                    <input type="file" id="video-file" accept="video/*" class="hidden">
                                </div>

                                <!-- YouTube Section -->
                                <div id="youtube-section" class="hidden">
                                    <label class="block mb-2 text-sm font-medium text-gray-700">Link YouTube</label>
                                    <input type="url" id="youtube-url" placeholder="https://www.youtube.com/watch?v=..." class="w-full px-3 py-2 mb-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <button type="button" id="preview-youtube" class="px-4 py-2 mb-4 text-white transition-colors bg-red-500 rounded-xl hover:bg-red-600">
                                        <i class="mr-2 fab fa-youtube"></i>Xem trước
                                    </button>
                                    <div id="youtube-preview" class="hidden">
                                        <div class="overflow-hidden bg-gray-100 aspect-video rounded-xl">
                                            <iframe id="youtube-iframe" width="100%" height="100%" frameborder="0" allowfullscreen></iframe>
                                        </div>
                                    </div>
                                </div>

                                <!-- Video Info -->
                                <div id="video-info" class="hidden p-4 bg-gray-50 rounded-xl">
                                    <h4 class="mb-2 font-medium text-gray-900">Thông tin video</h4>
                                    <div class="space-y-2 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Nguồn:</span>
                                            <span id="info-source" class="font-medium"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Thời lượng:</span>
                                            <span id="info-duration" class="font-medium">--:--</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Kích thước:</span>
                                            <span id="info-size" class="font-medium">--</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-6 mt-8 space-x-3 border-t border-gray-200">
                            <button type="button" id="cancel-video" class="px-6 py-2 text-gray-700 transition-colors bg-gray-200 rounded-xl hover:bg-gray-300">
                                Hủy
                            </button>
                            <button type="submit" class="px-6 py-2 text-white transition-colors bg-primary rounded-xl hover:bg-blue-700">
                                <i class="mr-2 fas fa-save"></i>Lưu video
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="delete-modal" class="fixed inset-0 z-50 hidden overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-500 bg-opacity-75" aria-hidden="true"></div>
                <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-white shadow-xl rounded-2xl">
                    <div class="flex items-center justify-center w-12 h-12 mx-auto mb-4 bg-red-100 rounded-full">
                        <i class="text-xl text-red-600 fas fa-exclamation-triangle"></i>
                    </div>

                    <h3 class="mb-2 text-lg font-semibold text-center text-gray-900">Xác nhận xóa</h3>
                    <p class="mb-6 text-sm text-center text-gray-600" id="delete-message">
                        Bạn có chắc chắn muốn xóa video này? Hành động này không thể hoàn tác.
                    </p>

                    <div class="flex justify-center space-x-3">
                        <button id="cancel-delete" class="px-4 py-2 text-gray-700 transition-colors bg-gray-200 rounded-xl hover:bg-gray-300">
                            Hủy
                        </button>
                        <button id="confirm-delete" class="px-4 py-2 text-white transition-colors bg-red-600 rounded-xl hover:bg-red-700">
                            Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification -->
        <div id="notification" class="fixed z-50 hidden top-4 right-4">
            <div class="max-w-sm p-4 bg-white border border-gray-200 shadow-lg rounded-xl">
                <div class="flex items-center">
                    <div id="notification-icon" class="flex items-center justify-center flex-shrink-0 w-8 h-8 mr-3 rounded-full">
                        <i class="text-white fas fa-check"></i>
                    </div>
                    <div>
                        <p id="notification-title" class="text-sm font-medium text-gray-900"></p>
                        <p id="notification-message" class="text-xs text-gray-600"></p>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        let currentEditingVideo = null;
        let deleteCallback = null;

        // DOM Elements
        const sidebar = document.getElementById("sidebar");
        const sidebarToggle = document.getElementById("sidebar-toggle");
        const sidebarOverlay = document.getElementById("sidebar-overlay");

        // Initialize
        document.addEventListener("DOMContentLoaded", function() {
            initializeSidebar();
            initializeModals();
            initializeFilters();
            initializeVideoUpload();
            // renderVideos();
            // updateStats();
        });

        // Sidebar functionality
        function initializeSidebar() {
            sidebarToggle.addEventListener("click", toggleSidebar);
            sidebarOverlay.addEventListener("click", closeSidebar);

            document.addEventListener("keydown", function(e) {
                if (e.key === "Escape") {
                    closeSidebar();
                }
            });
        }

        function toggleSidebar() {
            sidebar.classList.toggle("-translate-x-full");
            sidebarOverlay.classList.toggle("hidden");
        }

        function closeSidebar() {
            sidebar.classList.add("-translate-x-full");
            sidebarOverlay.classList.add("hidden");
        }

        // Modal functionality
        function initializeModals() {
            document
                .getElementById("add-video-btn")
                .addEventListener("click", () => openVideoModal());
            document
                .getElementById("close-video-modal")
                .addEventListener("click", closeVideoModal);
            document
                .getElementById("cancel-video")
                .addEventListener("click", closeVideoModal);
            document
                .getElementById("video-form")
                .addEventListener("submit", handleVideoSubmit);

            // Delete modal
            document
                .getElementById("cancel-delete")
                .addEventListener("click", closeDeleteModal);
            document
                .getElementById("confirm-delete")
                .addEventListener("click", handleDelete);

            // Source selection
            document.querySelectorAll(".source-option").forEach((option) => {
                option.addEventListener("click", function() {
                    const source = this.dataset.source;
                    selectVideoSource(source);
                });
            });

            // YouTube preview
            document
                .getElementById("preview-youtube")
                .addEventListener("click", previewYouTube);
        }

        function selectVideoSource(source) {
            // Update radio buttons
            document.querySelectorAll('input[name="video-source"]').forEach((radio) => {
                radio.checked = radio.value === source;
            });

            // Update visual selection
            document.querySelectorAll(".source-option").forEach((option) => {
                option.classList.remove("active");
            });
            document.querySelector(`[data-source="${source}"]`).classList.add("active");

            // Show/hide sections
            document
                .getElementById("upload-section")
                .classList.toggle("hidden", source !== "upload");
            document
                .getElementById("youtube-section")
                .classList.toggle("hidden", source !== "youtube");

            // Update video info
            updateVideoInfo(source);
        }

        function updateVideoInfo(source) {
            const infoSection = document.getElementById("video-info");
            const infoSource = document.getElementById("info-source");

            infoSource.textContent = source === "upload" ? "Video tải lên" : "YouTube";
            infoSection.classList.remove("hidden");
        }

        function previewYouTube() {
            const url = document.getElementById("youtube-url").value;
            if (!url) {
                showNotification("Lỗi", "Vui lòng nhập link YouTube", "error");
                return;
            }

            const videoId = extractYouTubeId(url);
            if (!videoId) {
                showNotification("Lỗi", "Link YouTube không hợp lệ", "error");
                return;
            }

            const iframe = document.getElementById("youtube-iframe");
            iframe.src = `https://www.youtube.com/embed/${videoId}`;
            document.getElementById("youtube-preview").classList.remove("hidden");

            // Update video info
            document.getElementById("info-duration").textContent = "Đang tải...";
            document.getElementById("info-size").textContent = "N/A";
        }

        function extractYouTubeId(url) {
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
            const match = url.match(regExp);
            return match && match[2].length === 11 ? match[2] : null;
        }

        // Video upload functionality
        function initializeVideoUpload() {
            const uploadArea = document.getElementById("video-upload-area");
            const fileInput = document.getElementById("video-file");
            const videoPreview = document.getElementById("video-preview");
            const uploadContent = document.getElementById("upload-content");
            const previewVideo = document.getElementById("preview-video");
            const removeVideoBtn = document.getElementById("remove-video");

            uploadArea.addEventListener("click", () => fileInput.click());
            uploadArea.addEventListener("dragover", handleDragOver);
            uploadArea.addEventListener("dragleave", handleDragLeave);
            uploadArea.addEventListener("drop", handleDrop);
            fileInput.addEventListener("change", handleFileSelect);
            removeVideoBtn.addEventListener("click", removeVideo);

            function handleDragOver(e) {
                e.preventDefault();
                uploadArea.classList.add("dragover");
            }

            function handleDragLeave(e) {
                e.preventDefault();
                uploadArea.classList.remove("dragover");
            }

            function handleDrop(e) {
                e.preventDefault();
                uploadArea.classList.remove("dragover");
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    handleFile(files[0]);
                }
            }

            function handleFileSelect(e) {
                const file = e.target.files[0];
                if (file) {
                    handleFile(file);
                }
            }

            function handleFile(file) {
                if (!file.type.startsWith("video/")) {
                    showNotification("Lỗi", "Vui lòng chọn file video", "error");
                    return;
                }

                if (file.size > 100 * 1024 * 1024) {
                    showNotification("Lỗi", "File không được vượt quá 100MB", "error");
                    return;
                }

                const url = URL.createObjectURL(file);
                document.getElementById("video-source").src = url;
                previewVideo.load();

                uploadContent.classList.add("hidden");
                videoPreview.classList.remove("hidden");

                // Update video info
                previewVideo.addEventListener("loadedmetadata", function() {
                    const duration = formatDuration(this.duration);
                    const size = formatFileSize(file.size);

                    document.getElementById("info-duration").textContent = duration;
                    document.getElementById("info-size").textContent = size;
                });
            }

            function removeVideo() {
                fileInput.value = "";
                uploadContent.classList.remove("hidden");
                videoPreview.classList.add("hidden");
                document.getElementById("video-source").src = "";

                // Reset video info
                document.getElementById("info-duration").textContent = "--:--";
                document.getElementById("info-size").textContent = "--";
            }
        }

        // Filter functionality
        function initializeFilters() {
            document
                .getElementById("videos-search")
                .addEventListener("input", filterVideos);
            document
                .getElementById("videos-source-filter")
                .addEventListener("change", filterVideos);
            document
                .getElementById("videos-featured-filter")
                .addEventListener("change", filterVideos);
        }

        // function filterVideos() {
        //     const search = document.getElementById("videos-search").value.toLowerCase();
        //     const source = document.getElementById("videos-source-filter").value;
        //     const featured = document.getElementById("videos-featured-filter").value;

        //     const filteredVideos = videos.filter((video) => {
        //         const matchesSearch =
        //             video.title.toLowerCase().includes(search) ||
        //             video.description.toLowerCase().includes(search);
        //         const matchesSource = !source || video.source === source;
        //         const matchesFeatured = !featured ||
        //             (featured === "featured" && video.featured) ||
        //             (featured === "normal" && !video.featured);

        //         return matchesSearch && matchesSource && matchesFeatured;
        //     });

        //     renderVideos(filteredVideos);
        // }

        // Video functions
        function openVideoModal(video = null) {
            currentEditingVideo = video;
            const modal = document.getElementById("video-modal");
            const title = document.getElementById("video-modal-title");

            if (video) {
                title.textContent = "Chỉnh sửa video";
                document.getElementById("video-title").value = video.title;
                document.getElementById("video-description").value = video.description;
                document.getElementById("video-featured").checked = video.featured;

                selectVideoSource(video.source);

                if (video.source === "youtube") {
                    document.getElementById("youtube-url").value = video.url;
                    previewYouTube();
                }
            } else {
                title.textContent = "Thêm video";
                document.getElementById("video-form").reset();
                document.getElementById("upload-content").classList.remove("hidden");
                document.getElementById("video-preview").classList.add("hidden");
                document.getElementById("youtube-preview").classList.add("hidden");
                document.getElementById("video-info").classList.add("hidden");

                // Reset source options
                document.querySelectorAll(".source-option").forEach((option) => {
                    option.classList.remove("active");
                });
                document.getElementById("upload-section").classList.add("hidden");
                document.getElementById("youtube-section").classList.add("hidden");
            }

            modal.classList.remove("hidden");
        }

        function closeVideoModal() {
            document.getElementById("video-modal").classList.add("hidden");
            currentEditingVideo = null;
        }

        function handleVideoSubmit(e) {
            e.preventDefault();

            const source = document.querySelector(
                'input[name="video-source"]:checked'
            )?.value;
            if (!source) {
                showNotification("Lỗi", "Vui lòng chọn nguồn video", "error");
                return;
            }

            let videoUrl = "";
            let thumbnail = "/placeholder.svg?height=200&width=350";

            if (source === "upload") {
                const fileInput = document.getElementById("video-file");
                if (!currentEditingVideo && !fileInput.files[0]) {
                    showNotification("Lỗi", "Vui lòng chọn file video", "error");
                    return;
                }
                videoUrl = fileInput.files[0] ?
                    URL.createObjectURL(fileInput.files[0]) :
                    currentEditingVideo?.url;
            } else {
                const youtubeUrl = document.getElementById("youtube-url").value;
                if (!youtubeUrl) {
                    showNotification("Lỗi", "Vui lòng nhập link YouTube", "error");
                    return;
                }
                const videoId = extractYouTubeId(youtubeUrl);
                if (!videoId) {
                    showNotification("Lỗi", "Link YouTube không hợp lệ", "error");
                    return;
                }
                videoUrl = `https://www.youtube.com/embed/${videoId}`;
                thumbnail = `https://img.youtube.com/vi/${videoId}/maxresdefault.jpg`;
            }

            const formData = {
                title: document.getElementById("video-title").value,
                description: document.getElementById("video-description").value,
                source: source,
                url: videoUrl,
                thumbnail: thumbnail,
                featured: document.getElementById("video-featured").checked,
                duration: document.getElementById("info-duration").textContent || "00:00",
                views: 0,
            };

            if (currentEditingVideo) {
                // const index = videos.findIndex((v) => v.id === currentEditingVideo.id);
                // videos[index] = {
                //     ...videos[index],
                //     ...formData
                // };
                showNotification("Thành công", "Video đã được cập nhật", "success");
            } else {
                // const newVideo = {
                //     id: Date.now(),
                //     ...formData,
                //     createdAt: new Date().toISOString().split("T")[0],
                // };
                // videos.push(newVideo);
                showNotification("Thành công", "Video đã được thêm", "success");
            }

            closeVideoModal();
            // renderVideos();
            // updateStats();
        }

        // function renderVideos(videosToRender = videos) {
        //     const grid = document.getElementById("videos-grid");
        //     grid.innerHTML = "";

        //     if (videosToRender.length === 0) {
        //         grid.innerHTML = `
    //             <div class="py-12 text-center col-span-full">
    //                 <i class="mb-4 text-4xl text-gray-300 fas fa-video"></i>
    //                 <p class="text-gray-500">Không có video nào được tìm thấy</p>
    //             </div>
    //         `;
        //         return;
        //     }

        //     videosToRender.forEach((video) => {
        //         const card = document.createElement("div");
        //         card.className =
        //             "video-card bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden";
        //         card.innerHTML = `...`;
        //         grid.appendChild(card);
        //     });
        // }

        // Utility functions
        // function updateStats() {
        //     document.getElementById("total-videos").textContent = videos.length;
        //     document.getElementById("featured-videos").textContent = videos.filter(
        //         (v) => v.featured
        //     ).length;
        //     document.getElementById("youtube-videos").textContent = videos.filter(
        //         (v) => v.source === "youtube"
        //     ).length;
        // }

        function formatDuration(seconds) {
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = Math.floor(seconds % 60);
            return `${minutes.toString().padStart(2, "0")}:${remainingSeconds
    .toString()
    .padStart(2, "0")}`;
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return "0 Bytes";
            const k = 1024;
            const sizes = ["Bytes", "KB", "MB", "GB"];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i];
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString("vi-VN");
        }

        function closeDeleteModal() {
            document.getElementById("delete-modal").classList.add("hidden");
            deleteCallback = null;
        }

        function handleDelete() {
            if (deleteCallback) {
                deleteCallback();
                closeDeleteModal();
            }
        }

        function showNotification(title, message, type = "success") {
            const notification = document.getElementById("notification");
            const icon = document.getElementById("notification-icon");
            const titleEl = document.getElementById("notification-title");
            const messageEl = document.getElementById("notification-message");

            titleEl.textContent = title;
            messageEl.textContent = message;

            if (type === "success") {
                icon.className =
                    "flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-green-500";
                icon.innerHTML = '<i class="text-white fas fa-check"></i>';
            } else if (type === "error") {
                icon.className =
                    "flex-shrink-0 w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-red-500";
                icon.innerHTML = '<i class="text-white fas fa-times"></i>';
            }

            notification.classList.remove("hidden");
            notification.classList.add("fade-in");

            setTimeout(() => {
                notification.classList.add("hidden");
                notification.classList.remove("fade-in");
            }, 3000);
        }

        // Toggle video status
        function toggleStatus(videoId) {
            fetch(`{{ url('admin/videos') }}/${videoId}/toggle-status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Thành công', data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification('Lỗi', data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('Lỗi', 'Có lỗi xảy ra khi cập nhật trạng thái', 'error');
                });
        }

        // Toggle featured status
        function toggleFeatured(videoId) {
            fetch(`{{ url('admin/videos') }}/${videoId}/toggle-featured`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Thành công', data.message, 'success');
                        setTimeout(() => location.reload(), 1000);
                    } else {
                        showNotification('Lỗi', data.message, 'error');
                    }
                })
                .catch(error => {
                    showNotification('Lỗi', 'Có lỗi xảy ra khi cập nhật video nổi bật', 'error');
                });
        }

        // Delete video
        function deleteVideo(videoId) {
            if (confirm('Bạn có chắc chắn muốn xóa video này? Hành động này không thể hoàn tác.')) {
                fetch(`{{ url('admin/videos') }}/${videoId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                        },
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showNotification('Thành công', data.message, 'success');
                            setTimeout(() => location.reload(), 1000);
                        } else {
                            showNotification('Lỗi', data.message, 'error');
                        }
                    })
                    .catch(error => {
                        showNotification('Lỗi', 'Có lỗi xảy ra khi xóa video', 'error');
                    });
            }
        }
    </script>
@endsection
