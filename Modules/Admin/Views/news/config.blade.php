@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/news.css') }}">
@endsection
@section('content')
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
                        <h2 id="pageTitle" class="text-xl lg:text-2xl font-bold text-gray-800">Cấu hình Tin tức</h2>
                        <p class="text-sm text-gray-500 hidden sm:block">Cấu hình các thiết lập cho tin tức</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="p-4 lg:p-6">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-xl">
                    <h4 class="font-semibold mb-2">Vui lòng kiểm tra lại thông tin:</h4>
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                <form id="newsConfigForm" action="{{ route('admin.news.config.save') }}" method="POST" class="space-y-6">
                    @csrf
                    <!-- Số tin tức trên trang -->
                    <div class="space-y-2">
                        <label for="newsPerPage" class="block text-sm font-medium text-gray-700">Số tin tức trên trang</label>
                        <select id="newsPerPage" name="newsPerPage" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                            <option value="5" {{ ($settings['news_per_page'] ?? '') == '5' ? 'selected' : '' }}>5 tin tức</option>
                            <option value="10" {{ ($settings['news_per_page'] ?? '') == '10' ? 'selected' : '' }}>10 tin tức</option>
                            <option value="15" {{ ($settings['news_per_page'] ?? '') == '15' ? 'selected' : '' }}>15 tin tức</option>
                            <option value="20" {{ ($settings['news_per_page'] ?? '') == '20' ? 'selected' : '' }}>20 tin tức</option>
                            <option value="25" {{ ($settings['news_per_page'] ?? '') == '25' ? 'selected' : '' }}>25 tin tức</option>
                            <option value="30" {{ ($settings['news_per_page'] ?? '') == '30' ? 'selected' : '' }}>30 tin tức</option>
                        </select>
                    </div>

                    <!-- Số tin tức liên quan -->
                    <div class="space-y-2">
                        <label for="relatedNewsCount" class="block text-sm font-medium text-gray-700">Số tin tức liên quan</label>
                        <select id="relatedNewsCount" name="relatedNewsCount" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200">
                            <option value="3" {{ ($settings['related_news_count'] ?? '') == '3' ? 'selected' : '' }}>3 tin tức</option>
                            <option value="4" {{ ($settings['related_news_count'] ?? '') == '4' ? 'selected' : '' }}>4 tin tức</option>
                            <option value="5" {{ ($settings['related_news_count'] ?? '') == '5' ? 'selected' : '' }}>5 tin tức</option>
                            <option value="6" {{ ($settings['related_news_count'] ?? '') == '6' ? 'selected' : '' }}>6 tin tức</option>
                        </select>
                    </div>

                    <!-- Slug tin tức -->
                    <div class="space-y-2">
                        <label for="newsSlug" class="block text-sm font-medium text-gray-700">Slug tin tức</label>
                        <input type="text" id="newsSlug" name="newsSlug" value="{{ $settings['news_slug'] ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                            placeholder="tin-tuc">
                    </div>

                    <!-- SEO Title -->
                    <div class="space-y-2">
                        <label for="seoTitle" class="block text-sm font-medium text-gray-700">SEO Title</label>
                        <input type="text" id="seoTitle" name="seoTitle" value="{{ $settings['seo_title'] ?? '' }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200"
                            placeholder="Tiêu đề SEO">
                    </div>

                    <!-- SEO Description -->
                    <div class="space-y-2">
                        <label for="seoDescription" class="block text-sm font-medium text-gray-700">SEO Description</label>
                        <textarea id="seoDescription" name="seoDescription" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Mô tả SEO">{{ $settings['seo_description'] ?? '' }}</textarea>
                    </div>

                    <!-- SEO Content -->
                    <div class="space-y-2">
                        <label for="seoContent" class="block text-sm font-medium text-gray-700">SEO Content</label>
                        <textarea id="seoContent" name="seoContent" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200" placeholder="Nội dung SEO">{{ $settings['seo_content'] ?? '' }}</textarea>
                    </div>

                    <!-- Banner Tin tức -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Banner Tin tức</label>
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-6">
                            <!-- Banner Preview -->
                            <div id="bannerPreview" class="{{ $settings['news_banner'] ?? '' ? '' : 'hidden' }}">
                                <div class="relative">
                                    <img id="previewBannerImage" src="{{ asset($settings['news_banner'] ?? '') }}" alt="News Banner" class="w-full h-48 object-cover rounded-lg">
                                    <button type="button" id="removeBanner" class="absolute top-2 right-2 bg-red-500 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-red-600 transition-colors">
                                        <i class="fas fa-times text-sm"></i>
                                    </button>
                                </div>
                                <p class="mt-2 text-sm text-gray-600 text-center">Banner hiện tại</p>
                            </div>

                            <!-- Banner Placeholder -->
                            <div id="bannerPlaceholder" class="{{ $settings['news_banner'] ?? '' ? 'hidden' : '' }}">
                                <div class="text-center">
                                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                        <i class="fas fa-image text-2xl text-gray-400"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-700 mb-2">Chưa chọn banner</h3>
                                    <p class="text-sm text-gray-500 mb-4">Nhấn button bên dưới để chọn ảnh banner từ File Manager</p>
                                </div>
                            </div>

                            <!-- Hidden input to store banner path -->
                            <input type="hidden" name="newsBanner" id="newsBannerPath" value="{{ $settings['news_banner'] ?? '' }}" />

                            <!-- Select Banner Button -->
                            <div class="mt-4">
                                <button type="button" id="selectBannerBtn" class="w-full px-4 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors flex items-center justify-center">
                                    <i class="fas fa-folder-open mr-2"></i>
                                    Chọn banner từ File Manager
                                </button>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500">Khuyến nghị: Sử dụng ảnh kích thước 1200x400px để đạt hiệu quả tốt nhất</p>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex justify-end">
                        <button type="submit" class="px-6 py-3 bg-primary text-white font-medium rounded-xl hover:bg-blue-700 transition-colors">
                            Lưu cấu hình
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
@endsection

@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Form submission handler
            const form = document.getElementById('newsConfigForm');
            form.addEventListener('submit', function(e) {
                // Form will be submitted normally since we're using standard form submission
                // You can add additional validation here if needed
            });

            // Banner selection functionality
            const selectBannerBtn = document.getElementById('selectBannerBtn');
            const removeBannerBtn = document.getElementById('removeBanner');
            const bannerPreview = document.getElementById('bannerPreview');
            const bannerPlaceholder = document.getElementById('bannerPlaceholder');
            const previewBannerImage = document.getElementById('previewBannerImage');
            const newsBannerPath = document.getElementById('newsBannerPath');

            // Select banner from file manager
            selectBannerBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Call file manager modal
                if (typeof showFileManagerModal === 'function') {
                    showFileManagerModal(function(file) {
                        // Only accept image files
                        const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                        const extension = file.name.split('.').pop().toLowerCase();

                        if (!imageExtensions.includes(extension)) {
                            alert('Vui lòng chọn file ảnh (jpg, jpeg, png, gif, webp, svg)');
                            return;
                        }

                        // Update preview
                        previewBannerImage.src = file.url;
                        newsBannerPath.value = file.url;

                        // Show preview, hide placeholder
                        bannerPreview.classList.remove('hidden');
                        bannerPlaceholder.classList.add('hidden');

                        // Show success message
                        showNotification('Banner đã được chọn thành công!', 'success');
                    });
                } else {
                    alert('File Manager không khả dụng. Vui lòng tải lại trang.');
                }
            });

            // Remove banner
            removeBannerBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // Confirm removal
                if (confirm('Bạn có chắc chắn muốn xóa banner này?')) {
                    // Clear values
                    previewBannerImage.src = '';
                    newsBannerPath.value = '';

                    // Hide preview, show placeholder
                    bannerPreview.classList.add('hidden');
                    bannerPlaceholder.classList.remove('hidden');

                    showNotification('Banner đã được xóa', 'info');
                }
            });

            // Show notification function
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 z-50 px-4 py-3 rounded-lg shadow-lg transition-all duration-300 transform translate-x-full`;

                const bgColor = {
                    'success': 'bg-green-500',
                    'error': 'bg-red-500',
                    'warning': 'bg-yellow-500',
                    'info': 'bg-blue-500'
                };

                notification.classList.add(bgColor[type] || bgColor.info);
                notification.innerHTML = `
                    <div class="flex items-center text-white">
                        <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation-triangle' : 'info-circle'} mr-2"></i>
                        <span>${message}</span>
                    </div>
                `;

                document.body.appendChild(notification);

                // Animate in
                setTimeout(() => {
                    notification.classList.remove('translate-x-full');
                }, 100);

                // Auto hide after 3 seconds
                setTimeout(() => {
                    notification.classList.add('translate-x-full');
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }
        });
    </script>

    <!-- Include File Manager Modal -->
    @include('Admin::file-manager.modal')
@endsection
