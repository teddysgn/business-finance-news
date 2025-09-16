@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/add-news.css') }}">
@endsection
@section('content')
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ isset($video) ? 'Chỉnh sửa video' : 'Thêm video mới' }}
            </h1>
            <p class="mt-2 text-gray-600">
                {{ isset($video) ? 'Cập nhật thông tin video của bạn' : 'Tạo một video mới cho website' }}
            </p>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-center">
                <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-check text-green-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Thành công!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
                <button type="button" class="text-green-600 hover:text-green-800 ml-3" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl flex items-center">
                <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Có lỗi xảy ra!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
                <button type="button" class="text-red-600 hover:text-red-800 ml-3" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="w-6 h-6 bg-red-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                    </div>
                    <p class="font-medium">Vui lòng kiểm tra lại thông tin:</p>
                </div>
                <ul class="list-disc list-inside space-y-1 text-sm ml-9">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($video) ? route('admin.videos.update', $video->id) : route('admin.videos.store') }}" method="POST" id="videoForm">
            @csrf
            @if (isset($video))
                @method('PUT')
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-8">
                    <!-- Basic Information -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-primary to-blue-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-video mr-2"></i>
                                Thông tin cơ bản
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Title -->
                            <div class="form-group">
                                <label for="videoTitle" class="block text-sm font-medium text-gray-700 mb-2">
                                    Tiêu đề video <span class="text-error">*</span>
                                </label>
                                <input type="text" name="title" id="videoTitle" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Nhập tiêu đề video..."
                                    value="{{ old('title', $video->title ?? '') }}" />
                            </div>

                            <!-- Short Description -->
                            <div class="form-group">
                                <label for="shortDescription" class="block text-sm font-medium text-gray-700 mb-2">
                                    Mô tả ngắn
                                </label>
                                <textarea name="short" id="shortDescription" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 resize-none" placeholder="Mô tả ngắn gọn về video...">{{ old('short', $video->short ?? '') }}</textarea>
                                <p class="mt-1 text-sm text-gray-500">
                                    <span id="shortDescCount">{{ strlen(old('short', $video->short ?? '')) }}</span>/500 ký tự
                                </p>
                            </div>

                            <!-- Content -->
                            <div class="form-group">
                                <label for="videoContent" class="block text-sm font-medium text-gray-700 mb-2">
                                    Nội dung chi tiết
                                </label>
                                <textarea name="content" id="videoContent" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Nội dung chi tiết của video...">{{ old('content', $video->content ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Video Source -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-play mr-2"></i>
                                Nguồn video
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Video Type Selection -->
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-3">Chọn nguồn video <span class="text-error">*</span></label>
                                <div class="space-y-3">
                                    <div class="source-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer" data-source="file_manager">
                                        <div class="flex items-center">
                                            <input type="radio" name="video_type" value="file_manager" id="source-file-manager" class="mr-3" {{ old('video_type', $video->video_type ?? '') == 'file_manager' ? 'checked' : '' }}>
                                            <div>
                                                <label for="source-file-manager" class="font-medium text-gray-900 cursor-pointer">File Manager</label>
                                                <p class="text-sm text-gray-600">Chọn video từ thư viện file manager</p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="source-option border-2 border-gray-200 rounded-xl p-4 cursor-pointer" data-source="youtube_url">
                                        <div class="flex items-center">
                                            <input type="radio" name="video_type" value="youtube_url" id="source-youtube" class="mr-3" {{ old('video_type', $video->video_type ?? 'youtube_url') == 'youtube_url' ? 'checked' : '' }}>
                                            <div>
                                                <label for="source-youtube" class="font-medium text-gray-900 cursor-pointer">YouTube</label>
                                                <p class="text-sm text-gray-600">Nhập link YouTube để nhúng video</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- File Manager Section -->
                            <div id="file-manager-section" class="hidden">
                                <div class="form-group">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Video file</label>
                                    <div class="upload-area border-2 border-dashed border-gray-300 rounded-xl p-6 text-center" id="videoFileUpload">
                                        <div id="videoFilePlaceholder" class="space-y-4">
                                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto">
                                                <i class="fas fa-video text-2xl text-gray-400"></i>
                                            </div>
                                            <div>
                                                <p class="text-lg font-medium text-gray-700">Chưa chọn video</p>
                                                <p class="text-sm text-gray-500">Nhấn button bên dưới để chọn video từ File Manager</p>
                                            </div>
                                        </div>
                                        <div id="videoFilePreview" class="hidden">
                                            <video id="previewVideo" class="max-w-full h-48 object-cover rounded-lg mx-auto" controls>
                                                <source id="videoSource" type="video/mp4">
                                            </video>
                                            <p id="videoFileName" class="mt-2 text-sm text-gray-600"></p>
                                            <button type="button" id="removeVideoFile" class="mt-2 text-red-500 hover:text-red-700">
                                                <i class="fas fa-times mr-1"></i>Xóa video
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" name="video_file_manager" id="videoFileFromManager" value="{{ old('video_file_manager', isset($video) && $video->video_type == 'file_manager' ? $video->video_file : '') }}" />

                                    <div class="mt-4">
                                        <button type="button" id="videoFileManagerBtn" class="w-full px-4 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors flex items-center justify-center">
                                            <i class="fas fa-folder-open mr-2"></i>
                                            Chọn video từ File Manager
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- YouTube Section -->
                            <div id="youtube-section" class="hidden">
                                <div class="form-group">
                                    <label for="youtubeUrl" class="block text-sm font-medium text-gray-700 mb-2">Link YouTube <span class="text-error">*</span></label>
                                    <input type="url" name="youtube_url" id="youtubeUrl" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                                        placeholder="https://www.youtube.com/watch?v=8M0zCHBP_2Q" value="{{ old('youtube_url', isset($video) && $video->video_type == 'youtube_url' ? $video->video : '') }}" />
                                    <p class="mt-2 text-sm text-gray-500">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Hỗ trợ các định dạng: youtube.com/watch?v=, youtu.be/, youtube.com/embed/
                                    </p>
                                </div>
                                <div class="flex gap-2 mb-4">
                                    <button type="button" id="previewYouTube" class="bg-red-500 text-white px-4 py-2 rounded-xl hover:bg-red-600 transition-colors">
                                        <i class="fab fa-youtube mr-2"></i>Xem trước
                                    </button>
                                    <button type="button" id="sampleUrlBtn" class="bg-gray-500 text-white px-4 py-2 rounded-xl hover:bg-gray-600 transition-colors">
                                        <i class="fas fa-link mr-2"></i>URL mẫu
                                    </button>
                                    <button type="button" id="testUrlBtn" class="bg-purple-500 text-white px-4 py-2 rounded-xl hover:bg-purple-600 transition-colors">
                                        <i class="fas fa-bug mr-2"></i>Test URL
                                    </button>
                                </div>
                                <div id="youtubePreview" class="hidden">
                                    <div class="aspect-video bg-gray-100 rounded-xl overflow-hidden">
                                        <iframe id="youtubeIframe" width="100%" height="100%" frameborder="0" allowfullscreen></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Thumbnail -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-image mr-2"></i>
                                Ảnh thumbnail
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="upload-area border-2 border-dashed border-gray-300 rounded-xl p-6 text-center" id="thumbnailUpload">
                                <div id="thumbnailPlaceholder" class="space-y-4">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto">
                                        <i class="fas fa-image text-2xl text-gray-400"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-gray-700">Chưa chọn ảnh</p>
                                        <p class="text-sm text-gray-500">Nhấn button bên dưới để chọn ảnh thumbnail</p>
                                    </div>
                                </div>
                                <div id="thumbnailPreview" class="hidden">
                                    <img id="previewThumbnail" class="max-w-full h-48 object-cover rounded-lg mx-auto" alt="Thumbnail preview" />
                                    <button type="button" id="removeThumbnail" class="mt-2 text-red-500 hover:text-red-700">
                                        <i class="fas fa-times mr-1"></i>Xóa ảnh
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="thumbnail_file_manager" id="thumbnailFromManager" value="{{ old('thumbnail_file_manager', $video->picture ?? '') }}" />

                            <div class="mt-4">
                                <button type="button" id="thumbnailFileManagerBtn" class="w-full px-4 py-3 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors flex items-center justify-center">
                                    <i class="fas fa-folder-open mr-2"></i>
                                    Chọn ảnh từ File Manager
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Settings -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-cog mr-2"></i>
                                Cài đặt
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Featured -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_focus" value="1" id="isFeatured" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" {{ old('is_focus', $video->is_focus ?? false) ? 'checked' : '' }} />
                                <label for="isFeatured" class="ml-2 text-sm font-medium text-gray-700">
                                    <i class="fas fa-star text-warning mr-1"></i>
                                    Video nổi bật
                                </label>
                            </div>

                            <!-- Status -->
                            <div class="flex items-center">
                                <input type="checkbox" name="is_show" value="1" id="isShow" class="h-4 w-4 text-primary focus:ring-primary border-gray-300 rounded" {{ old('is_show', $video->is_show ?? true) ? 'checked' : '' }} />
                                <label for="isShow" class="ml-2 text-sm font-medium text-gray-700">
                                    <i class="fas fa-eye text-green-500 mr-1"></i>
                                    Hiển thị video
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- SEO -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                        <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 px-6 py-4">
                            <h3 class="text-lg font-semibold text-white flex items-center">
                                <i class="fas fa-search mr-2"></i>
                                SEO
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Meta Title -->
                            <div>
                                <label for="metaTitle" class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                                <input type="text" name="meta_title" id="metaTitle" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Meta title cho SEO..."
                                    value="{{ old('meta_title', $video->meta_title ?? '') }}" />
                            </div>

                            <!-- Meta Description -->
                            <div>
                                <label for="metaDesc" class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                                <textarea name="meta_desc" id="metaDesc" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Meta description cho SEO...">{{ old('meta_desc', $video->meta_desc ?? '') }}</textarea>
                            </div>

                            <!-- Meta Keywords -->
                            <div>
                                <label for="metaKey" class="block text-sm font-medium text-gray-700 mb-2">Meta Keywords</label>
                                <input type="text" name="meta_key" id="metaKey" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent transition-colors" placeholder="Từ khóa SEO, cách nhau bởi dấu phẩy..."
                                    value="{{ old('meta_key', $video->meta_key ?? '') }}" />
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-4">
                        <button type="submit" class="w-full px-6 py-3 bg-primary text-white rounded-xl hover:bg-blue-600 transition-all duration-200">
                            <i class="fas fa-save mr-2"></i>
                            <span>{{ isset($video) ? 'Cập nhật video' : 'Lưu video' }}</span>
                        </button>

                        <a href="{{ route('admin.videos.index') }}" class="w-full px-6 py-3 bg-gray-500 text-white rounded-xl hover:bg-gray-600 transition-all duration-200 text-center">
                            <i class="fas fa-arrow-left mr-2"></i>
                            <span>Quay lại</span>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            // Auto hide success/error messages after 5 seconds
            setTimeout(function() {
                $('.bg-green-50, .bg-red-50').fadeOut(500);
            }, 5000);

            // Short description character count
            $('#shortDescription').on('input', function() {
                const count = $(this).val().length;
                $('#shortDescCount').text(count);
            });

            // Video source selection
            $('input[name="video_type"]').on('change', function() {
                const source = $(this).val();
                selectVideoSource(source);
            });

            $('.source-option').on('click', function() {
                const source = $(this).data('source');
                $(`input[value="${source}"]`).prop('checked', true).trigger('change');
            });

            function selectVideoSource(source) {
                // Update visual selection
                $('.source-option').removeClass('active border-primary bg-blue-50');
                $(`.source-option[data-source="${source}"]`).addClass('active border-primary bg-blue-50');

                // Show/hide sections
                $('#file-manager-section').toggleClass('hidden', source !== 'file_manager');
                $('#youtube-section').toggleClass('hidden', source !== 'youtube_url');
            }

            // Initialize with existing selection
            const currentSource = $('input[name="video_type"]:checked').val();
            if (currentSource) {
                selectVideoSource(currentSource);
            }

            // File Manager for Video
            $('#videoFileManagerBtn').click(function(e) {
                e.preventDefault();
                showFileManagerModal(function(file) {
                    // Only accept video files
                    const videoExtensions = ['mp4', 'avi', 'mov', 'wmv', 'flv', 'webm', 'ogg'];
                    const extension = file.name.split('.').pop().toLowerCase();

                    if (!videoExtensions.includes(extension)) {
                        alert('Vui lòng chọn file video (mp4, avi, mov, wmv, flv, webm, ogg)');
                        return;
                    }

                    $('#videoFilePlaceholder').hide();
                    $('#videoFilePreview').removeClass('hidden');
                    $('#videoSource').attr('src', file.url);
                    $('#previewVideo')[0].load();
                    $('#videoFileName').text(file.name);
                    $('#videoFileFromManager').val(file.url);

                    console.log('Selected video from file manager:', file.url);
                });
            });

            // Remove video file
            $('#removeVideoFile').click(function(e) {
                e.stopPropagation();
                $('#videoFileFromManager').val('');
                $('#videoFilePreview').addClass('hidden');
                $('#videoFilePlaceholder').show();
            });

            // File Manager for Thumbnail
            $('#thumbnailFileManagerBtn').click(function(e) {
                e.preventDefault();
                showFileManagerModal(function(file) {
                    // Only accept image files
                    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                    const extension = file.name.split('.').pop().toLowerCase();

                    if (!imageExtensions.includes(extension)) {
                        alert('Vui lòng chọn file ảnh (jpg, jpeg, png, gif, webp, svg)');
                        return;
                    }

                    $('#thumbnailPlaceholder').hide();
                    $('#thumbnailPreview').removeClass('hidden');
                    $('#previewThumbnail').attr('src', file.url);
                    $('#thumbnailFromManager').val(file.url);

                    console.log('Selected thumbnail from file manager:', file.url);
                });
            });

            // Remove thumbnail
            $('#removeThumbnail').click(function(e) {
                e.stopPropagation();
                $('#thumbnailFromManager').val('');
                $('#thumbnailPreview').addClass('hidden');
                $('#thumbnailPlaceholder').show();
            });

            // YouTube preview
            $('#previewYouTube').click(function() {
                const url = $('#youtubeUrl').val().trim();
                if (!url) {
                    showAlert('Vui lòng nhập link YouTube', 'warning');
                    return;
                }

                const videoId = extractYouTubeId(url);
                if (!videoId) {
                    showAlert('Link YouTube không hợp lệ. Vui lòng kiểm tra lại URL', 'error');
                    return;
                }

                // Show loading state
                $(this).html('<i class="fas fa-spinner fa-spin mr-2"></i>Đang tải...')
                    .prop('disabled', true);

                // Load iframe
                $('#youtubeIframe').attr('src', `https://www.youtube.com/embed/${videoId}?autoplay=0&rel=0`);
                $('#youtubePreview').removeClass('hidden');

                // Reset button after load
                setTimeout(() => {
                    $(this).html('<i class="fab fa-youtube mr-2"></i>Xem trước')
                        .prop('disabled', false);
                    showAlert('Video đã được tải thành công!', 'success');
                }, 2000);
            });

            // Sample URL button
            $('#sampleUrlBtn').click(function() {
                const sampleUrl = 'https://www.youtube.com/watch?v=8M0zCHBP_2Q';
                $('#youtubeUrl').val(sampleUrl).trigger('input');
                showAlert('Đã điền URL mẫu. Nhấn "Xem trước" để kiểm tra!', 'info');
            });

            // Test URL button - debug current input
            $('#testUrlBtn').click(function() {
                const currentUrl = $('#youtubeUrl').val().trim();
                if (!currentUrl) {
                    showAlert('Vui lòng nhập URL để test!', 'warning');
                    return;
                }

                console.log('=== DEBUGGING CURRENT URL ===');
                console.log('Input URL:', currentUrl);
                console.log('URL length:', currentUrl.length);
                console.log('URL after trim:', currentUrl.trim());

                const videoId = extractYouTubeId(currentUrl);
                console.log('Extracted Video ID:', videoId);
                console.log('============================');

                if (videoId) {
                    showAlert(`✅ URL hợp lệ! Video ID: ${videoId}`, 'success');
                    $('#youtubeUrl').addClass('border-green-500').removeClass('border-red-500');
                } else {
                    showAlert(`❌ URL không hợp lệ! Vui lòng kiểm tra console để debug.`, 'error');
                    $('#youtubeUrl').addClass('border-red-500').removeClass('border-green-500');
                }
            });

            // Auto preview when URL is pasted or changed
            $('#youtubeUrl').on('blur', function() {
                const url = $(this).val().trim();
                if (url && extractYouTubeId(url)) {
                    $('#previewYouTube').click();
                }
            });

            // Enhanced YouTube ID extraction function
            function extractYouTubeId(url) {
                if (!url) return null;

                // Clean up URL - remove extra spaces and normalize
                url = url.trim().replace(/\s+/g, '');

                console.log('Extracting YouTube ID from:', url); // Debug log

                // Support multiple YouTube URL formats
                const patterns = [
                    // Standard youtube.com/watch?v= format (fixed regex)
                    /(?:https?:\/\/)?(?:www\.)?youtube\.com\/watch\?(?:.*&)?v=([a-zA-Z0-9_-]{11})(?:&.*)?/i,
                    // youtu.be short format
                    /(?:https?:\/\/)?(?:www\.)?youtu\.be\/([a-zA-Z0-9_-]{11})(?:\?.*)?/i,
                    // youtube.com/embed format
                    /(?:https?:\/\/)?(?:www\.)?youtube\.com\/embed\/([a-zA-Z0-9_-]{11})(?:\?.*)?/i,
                    // youtube.com/v format
                    /(?:https?:\/\/)?(?:www\.)?youtube\.com\/v\/([a-zA-Z0-9_-]{11})(?:\?.*)?/i,
                    // Alternative youtube.com/watch format
                    /(?:https?:\/\/)?(?:www\.)?youtube\.com\/.*[?&]v=([a-zA-Z0-9_-]{11})/i,
                    // Direct video ID (11 characters)
                    /^([a-zA-Z0-9_-]{11})$/
                ];

                for (let i = 0; i < patterns.length; i++) {
                    const match = url.match(patterns[i]);
                    if (match && match[1]) {
                        console.log(`Pattern ${i} matched, Video ID:`, match[1]); // Debug log
                        return match[1];
                    }
                }

                console.log('No YouTube ID found'); // Debug log
                return null;
            }

            // Test function for debugging (remove in production)
            function testYouTubeExtraction() {
                const testUrls = [
                    'https://www.youtube.com/watch?v=8M0zCHBP_2Q',
                    'https://youtu.be/8M0zCHBP_2Q',
                    'https://youtube.com/watch?v=8M0zCHBP_2Q',
                    'www.youtube.com/watch?v=8M0zCHBP_2Q',
                    'youtube.com/watch?v=8M0zCHBP_2Q',
                    'https://www.youtube.com/watch?v=8M0zCHBP_2Q&t=30s',
                    'https://www.youtube.com/watch?feature=youtu.be&v=8M0zCHBP_2Q',
                    '8M0zCHBP_2Q'
                ];

                console.log('=== Testing YouTube URL extraction ===');
                testUrls.forEach((url, index) => {
                    const id = extractYouTubeId(url);
                    const status = id ? '✅' : '❌';
                    console.log(`${index + 1}. ${status} ${url} -> ${id || 'FAILED'}`);
                });
                console.log('=======================================');
            }

            // Run test on page load (remove in production)
            testYouTubeExtraction();

            // Helper function to show alerts
            function showAlert(message, type = 'info') {
                const alertClass = {
                    'success': 'bg-green-50 border-green-200 text-green-700',
                    'error': 'bg-red-50 border-red-200 text-red-700',
                    'warning': 'bg-yellow-50 border-yellow-200 text-yellow-700',
                    'info': 'bg-blue-50 border-blue-200 text-blue-700'
                };

                const iconClass = {
                    'success': 'fas fa-check-circle text-green-600',
                    'error': 'fas fa-exclamation-circle text-red-600',
                    'warning': 'fas fa-exclamation-triangle text-yellow-600',
                    'info': 'fas fa-info-circle text-blue-600'
                };

                const alertHtml = `
                    <div class="mb-4 ${alertClass[type]} px-4 py-3 rounded-lg flex items-center youtube-alert">
                        <i class="${iconClass[type]} mr-2"></i>
                        <span>${message}</span>
                        <button type="button" class="ml-auto text-gray-500 hover:text-gray-700" onclick="$(this).parent().fadeOut()">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                `;

                // Remove existing alerts
                $('.youtube-alert').remove();

                // Add new alert
                $('#youtube-section').prepend(alertHtml);

                // Auto hide after 5 seconds
                setTimeout(() => {
                    $('.youtube-alert').fadeOut();
                }, 5000);
            }

            // Initialize existing video/thumbnail if editing
            @if (isset($video))
                @if ($video->video_type == 'file_manager' && $video->video_file)
                    $('#videoFilePlaceholder').hide();
                    $('#videoFilePreview').removeClass('hidden');
                    $('#videoSource').attr('src', '{{ asset($video->video_file) }}');
                    $('#previewVideo')[0].load();
                    $('#videoFileName').text('{{ basename($video->video_file) }}');
                @endif

                @if ($video->video_type == 'youtube_url' && $video->video)
                    const videoId = extractYouTubeId('{{ $video->video }}');
                    if (videoId) {
                        $('#youtubeIframe').attr('src', `https://www.youtube.com/embed/${videoId}`);
                        $('#youtubePreview').removeClass('hidden');
                    }
                @endif

                @if ($video->picture)
                    $('#thumbnailPlaceholder').hide();
                    $('#thumbnailPreview').removeClass('hidden');
                    $('#previewThumbnail').attr('src', '{{ asset($video->picture) }}');
                @endif
            @endif

            // Real-time YouTube URL validation
            $('#youtubeUrl').on('input', function() {
                const url = $(this).val().trim();
                const $input = $(this);

                // Remove previous validation classes
                $input.removeClass('border-green-500 border-red-500');

                if (url) {
                    const videoId = extractYouTubeId(url);
                    if (videoId) {
                        $input.addClass('border-green-500');
                        // Auto-populate meta title if empty
                        if (!$('#metaTitle').val()) {
                            $('#metaTitle').val($('#videoTitle').val() || 'Video YouTube');
                        }
                    } else {
                        $input.addClass('border-red-500');
                    }
                }
            });

            // Form submission with enhanced validation
            $('#videoForm').on('submit', function(e) {
                const videoType = $('input[name="video_type"]:checked').val();
                let hasError = false;

                if (!videoType) {
                    e.preventDefault();
                    showAlert('Vui lòng chọn nguồn video', 'error');
                    hasError = true;
                }

                if (videoType === 'file_manager') {
                    if (!$('#videoFileFromManager').val()) {
                        e.preventDefault();
                        showAlert('Vui lòng chọn file video từ File Manager', 'error');
                        hasError = true;
                    }
                } else if (videoType === 'youtube_url') {
                    const youtubeUrl = $('#youtubeUrl').val().trim();
                    if (!youtubeUrl) {
                        e.preventDefault();
                        showAlert('Vui lòng nhập link YouTube', 'error');
                        hasError = true;
                    } else if (!extractYouTubeId(youtubeUrl)) {
                        e.preventDefault();
                        showAlert('Link YouTube không hợp lệ. Các định dạng được hỗ trợ:<br>• https://www.youtube.com/watch?v=VIDEO_ID<br>• https://youtu.be/VIDEO_ID<br>• https://www.youtube.com/embed/VIDEO_ID', 'error');
                        hasError = true;
                    }
                }

                if (!hasError) {
                    // Show loading state
                    const $submitBtn = $('button[type="submit"]');
                    const originalText = $submitBtn.html();
                    $submitBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Đang lưu...').prop('disabled', true);

                    // Re-enable button after 10 seconds in case of issues
                    setTimeout(() => {
                        $submitBtn.html(originalText).prop('disabled', false);
                    }, 10000);
                }
            });
        });
    </script>

    <!-- Include File Manager Modal -->
    @include('Admin::file-manager.modal')
@endpush
