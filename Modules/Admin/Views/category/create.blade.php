@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/add-category.css') }}">
@endsection
@section('content')
    <!-- Sidebar -->

    <!-- Main Content -->
    <!-- Header -->
    {{-- @include('Admin::components.header') --}}

    <!-- Header -->
    <header class="sticky top-0 z-30 border-b border-gray-200 shadow-sm bg-white/80 backdrop-blur-md">
        <div class="flex items-center justify-between px-4 py-3">
            <!-- Left Section -->
            <div class="flex items-center space-x-4">
                <!-- Mobile Toggle Button -->
                <button id="toggleSidebarMobile" class="p-2 text-gray-600 transition-all duration-200 lg:hidden hover:text-primary hover:bg-gray-100 rounded-xl">
                    <i class="text-xl fas fa-bars"></i>
                </button>

                <!-- Desktop Toggle Button -->
                <button id="toggleSidebarDesktop" class="items-center justify-center hidden w-10 h-10 text-gray-600 transition-all duration-200 lg:flex hover:text-primary hover:bg-gray-100 rounded-xl toggle-btn" title="Toggle Sidebar (Ctrl+B)">
                    <i class="text-lg fas fa-bars" id="desktopToggleIcon"></i>
                </button>

                <div class="hidden h-8 border-l border-gray-200 lg:block"></div>

                <div>
                    <h2 id="pageTitle" class="text-xl font-bold text-gray-800 lg:text-2xl">Quản lý Nhóm Tin Tức</h2>
                    <p class="hidden text-sm text-gray-500 sm:block">Thêm mới / Chỉnh sửa nhóm tin tức</p>
                </div>
            </div>

            <!-- Right Section -->
            <div class="flex items-center space-x-2 lg:space-x-4">
                <!-- Search -->
                {{-- <div class="relative hidden md:block">
                    <input type="text" placeholder="Tìm kiếm..." class="w-64 py-2 pl-10 pr-4 transition-all duration-200 bg-gray-100 border-0 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white">
                    <i class="absolute text-gray-400 transform -translate-y-1/2 fas fa-search left-3 top-1/2"></i>
                </div>

                <!-- Mobile Search -->
                <button class="p-2 text-gray-600 transition-all duration-200 md:hidden hover:text-primary hover:bg-gray-100 rounded-xl">
                    <i class="text-lg fas fa-search"></i>
                </button> --}}

                <!-- Notifications -->
                <div class="relative">
                    <button id="notificationBtn" class="relative p-2 text-gray-600 transition-all duration-200 hover:text-primary hover:bg-gray-100 rounded-xl">
                        <i class="text-lg fas fa-bell"></i>
                        <span class="absolute flex items-center justify-center w-5 h-5 text-xs text-white rounded-full -top-1 -right-1 bg-error animate-pulse">3</span>
                    </button>
                </div>

                <!-- User Menu -->
                <div class="relative">
                    <button id="userMenuBtn" class="flex items-center p-2 space-x-2 transition-all duration-200 hover:bg-gray-100 rounded-xl">
                        <img src="/placeholder.svg?height=32&width=32" alt="Avatar" class="object-cover w-8 h-8 rounded-full ring-2 ring-gray-200">
                        <span class="hidden text-sm font-medium text-gray-700 md:block">Admin User</span>
                        <i class="text-xs text-gray-500 fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="p-4 lg:p-6">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="#" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary">
                        <i class="mr-2 fas fa-home"></i>
                        Dashboard
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="mx-2 text-gray-400 fas fa-chevron-right"></i>
                        <a href="{{ route('admin.category.index') }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-primary md:ml-2">Thể loại tin tức</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="mx-2 text-gray-400 fas fa-chevron-right"></i>
                        <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">{{ isset($category) ? 'Chỉnh sửa' : 'Thêm mới' }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Form Container -->
        <div class="">
            <form id="categoryForm" class="space-y-8" action="{{ isset($category) ? route('admin.category.update', $category->group_id) : route('admin.category.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if (isset($category))
                    @method('PUT')
                @endif

                @if ($errors->any())
                    <div class="px-4 py-3 mb-6 border bg-error/10 border-error text-error rounded-xl">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Thông tin chính -->
                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="px-6 py-4 bg-gradient-to-r from-primary to-blue-600">
                        <h3 class="flex items-center text-lg font-semibold text-white">
                            <i class="mr-2 fas fa-info-circle"></i>
                            Thông tin chính
                        </h3>
                    </div>
                    <div class="p-6 space-y-6">
                        <!-- Tên nhóm -->
                        <div class="form-group">
                            <label for="categoryName" class="block mb-2 text-sm font-medium text-gray-700">
                                Tên nhóm <span class="text-error">*</span>
                            </label>
                            <input type="text" id="categoryName" name="categoryName" value="{{ old('categoryName', $category->group_nav ?? '') }}" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('categoryName') border-error @enderror" placeholder="Nhập tên nhóm tin tức">
                            @error('categoryName')
                                <p class="mt-1 text-sm text-error">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">Tên hiển thị của nhóm tin tức</p>
                            @enderror
                        </div>

                        <!-- Slug nhóm -->
                        <div class="form-group">
                            <label for="categorySlug" class="block mb-2 text-sm font-medium text-gray-700">
                                Slug nhóm <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <input type="text" id="categorySlug" name="categorySlug" value="{{ old('categorySlug', $category->friendly_link ?? '') }}" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('categorySlug') border-error @enderror" placeholder="ten-nhom-tin-tuc">
                                <button type="button" id="generateSlug" class="absolute transition-colors transform -translate-y-1/2 right-3 top-1/2 text-primary hover:text-blue-600">
                                    <i class="fas fa-sync-alt"></i>
                                </button>
                            </div>
                            @error('categorySlug')
                                <p class="mt-1 text-sm text-error">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">URL thân thiện, tự động tạo từ tên nhóm</p>
                            @enderror
                        </div>

                        <!-- Nhóm cha -->
                        <div class="form-group">
                            <label for="parentCategory" class="block mb-2 text-sm font-medium text-gray-700">
                                Nhóm cha
                            </label>
                            <select id="parentCategory" name="parentCategory" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('parentCategory') border-error @enderror">
                                <option value="">-- Chọn nhóm cha --</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->group_id }}" {{ old('parentCategory', $category->parent_id ?? '') == $cat->group_id ? 'selected' : '' }}>
                                        {{ $cat->group_nav }}
                                    </option>
                                @endforeach
                            </select>
                            @error('parentCategory')
                                <p class="mt-1 text-sm text-error">{{ $message }}</p>
                            @else
                                <p class="mt-1 text-sm text-gray-500">Chọn nhóm cấp trên nếu đây là nhóm con</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Hiển thị -->
                <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                    <div class="px-6 py-4 bg-gradient-to-r from-success to-green-600">
                        <h3 class="flex items-center text-lg font-semibold text-white">
                            <i class="mr-2 fas fa-image"></i>
                            Hiển thị
                        </h3>
                    </div>
                    <div class="p-6">
                        <!-- Banner hiển thị -->
                        <div class="form-group">
                            <label class="block mb-2 text-sm font-medium text-gray-700">
                                Banner hiển thị đầu trang
                                <span class="text-xs text-gray-500">(Khuyến nghị: 1200x400px)</span>
                            </label>

                            <!-- Banner Preview/Upload Area -->
                            <div class="p-6 text-center border-2 border-gray-300 border-dashed upload-area rounded-xl" id="bannerUpload">
                                <div id="bannerPlaceholder" class="space-y-4 {{ isset($category->picture) && $category->picture ? 'hidden' : '' }}">
                                    <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gray-100 rounded-full">
                                        <i class="text-2xl text-gray-400 fas fa-images"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-gray-700">
                                            Chưa chọn banner
                                        </p>
                                        <p class="text-sm text-gray-500">
                                            Nhấn button bên dưới để chọn ảnh từ File Manager
                                        </p>
                                    </div>
                                </div>
                                <div id="bannerPreview" class="relative inline-block {{ isset($category->picture) && $category->picture ? '' : 'hidden' }}">
                                    <img src="{{ asset(old('picture', $category->picture ?? '')) }}" alt="Preview" class="object-cover h-48 max-w-full rounded-lg" />
                                    <button type="button" id="removeBanner" class="absolute flex items-center justify-center w-6 h-6 text-white transition-colors rounded-full -top-2 -right-2 bg-error hover:bg-red-600">
                                        <i class="text-xs fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="hidden" name="picture" id="picture" value="{{ old('picture', $category->picture ?? '') }}" />

                            <!-- File Manager Button -->
                            <div class="mt-4">
                                <button type="button" id="fileManagerBtn" class="flex items-center justify-center w-full px-4 py-3 text-white transition-colors bg-blue-500 rounded-lg hover:bg-blue-600">
                                    <i class="mr-2 fas fa-folder-open"></i>
                                    Chọn ảnh từ File Manager
                                </button>
                            </div>

                            @error('picture')
                                <p class="mt-1 text-sm text-error">{{ $message }}</p>
                                @endif
                            </div>
                        </div>

                        <!-- SEO -->
                        <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                            <div class="px-6 py-4 bg-gradient-to-r from-warning to-orange-600">
                                <h3 class="flex items-center text-lg font-semibold text-white">
                                    <i class="mr-2 fas fa-search"></i>
                                    Tối ưu SEO
                                </h3>
                            </div>
                            <div class="p-6 space-y-6">
                                <!-- SEO Title -->
                                <div class="form-group">
                                    <label for="seoTitle" class="block mb-2 text-sm font-medium text-gray-700">
                                        SEO Title
                                    </label>
                                    <input type="text" id="seoTitle" name="seoTitle" value="{{ old('seoTitle', $category->meta_title ?? '') }}" maxlength="60"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('seoTitle') border-error @enderror" placeholder="Tiêu đề tối ưu cho công cụ tìm kiếm">
                                    <div class="flex justify-between mt-1">
                                        <p class="text-sm text-gray-500">Tiêu đề hiển thị trên kết quả tìm kiếm</p>
                                        <span id="titleCount" class="text-sm text-gray-400">{{ strlen(old('seoTitle', $category->meta_title ?? '')) }}/60</span>
                                    </div>
                                    @error('seoTitle')
                                        <p class="mt-1 text-sm text-error">{{ $message }}</p>
                                        @endif
                                    </div>

                                    <!-- SEO Description -->
                                    <div class="form-group">
                                        <label for="seoDescription" class="block mb-2 text-sm font-medium text-gray-700">
                                            SEO Description
                                        </label>
                                        <textarea id="seoDescription" name="seoDescription" rows="3" maxlength="160"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 resize-none @error('seoDescription') border-error @enderror" placeholder="Mô tả ngắn gọn về nhóm tin tức này...">{{ old('seoDescription', $category->meta_desc ?? '') }}</textarea>
                                        <div class="flex justify-between mt-1">
                                            <p class="text-sm text-gray-500">Mô tả hiển thị trên kết quả tìm kiếm</p>
                                            <span id="descCount" class="text-sm text-gray-400">{{ strlen(old('seoDescription', $category->meta_desc ?? '')) }}/160</span>
                                        </div>
                                        @error('seoDescription')
                                            <p class="mt-1 text-sm text-error">{{ $message }}</p>
                                            @endif
                                        </div>

                                        <!-- SEO Content -->
                                        <div class="form-group">
                                            <label for="seoContent" class="block mb-2 text-sm font-medium text-gray-700">
                                                SEO Content
                                            </label>
                                            <textarea id="seoContent" name="seoContent" rows="8" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent transition-all duration-200 @error('seoContent') border-error @enderror"
                                                placeholder="Nội dung chi tiết về nhóm tin tức, từ khóa liên quan...">{{ old('seoContent', $category->content ?? '') }}</textarea>
                                            <p class="mt-1 text-sm text-gray-500">Nội dung chi tiết giúp tối ưu SEO</p>
                                            @error('seoContent')
                                                <p class="mt-1 text-sm text-error">{{ $message }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-col justify-end gap-4 sm:flex-row">
                                    <a href="{{ route('admin.category.index') }}" class="px-6 py-3 font-medium text-center text-gray-700 transition-all duration-200 border border-gray-300 rounded-xl hover:bg-gray-50">
                                        <i class="mr-2 fas fa-times"></i>Huỷ
                                    </a>
                                    <button type="submit" id="saveBtn" class="px-6 py-3 font-medium text-white transition-all duration-200 shadow-lg bg-primary rounded-xl hover:bg-blue-600 hover:shadow-xl">
                                        <i class="mr-2 fas fa-save"></i>{{ isset($category) ? 'Cập nhật' : 'Lưu' }} nhóm tin tức
                                    </button>
                                </div>
                            </form>
                        </div>
                    </main>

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

                @section('js')
                    <script>
                        $(document).ready(function() {
                            // Form elements
                            const $categoryForm = $('#categoryForm');
                            const $categoryName = $('#categoryName');
                            const $categorySlug = $('#categorySlug');
                            const $generateSlugBtn = $('#generateSlug');
                            const $seoTitle = $('#seoTitle');
                            const $seoDescription = $('#seoDescription');
                            const $titleCount = $('#titleCount');
                            const $descCount = $('#descCount');

                            // Banner elements
                            const $bannerUpload = $('#bannerUpload');
                            const $bannerPlaceholder = $('#bannerPlaceholder');
                            const $bannerPreview = $('#bannerPreview');
                            const $picture = $('#picture');
                            const $fileManagerBtn = $('#fileManagerBtn');
                            const $removeBanner = $('#removeBanner');

                            // Action buttons
                            const $saveBtn = $('#saveBtn');
                            const $cancelBtn = $('#cancelBtn');

                            // Utility functions
                            function generateSlug(text) {
                                return text
                                    .toLowerCase()
                                    .normalize("NFD")
                                    .replace(/[\u0300-\u036f]/g, "")
                                    .replace(/[đĐ]/g, "d")
                                    .replace(/[^a-z0-9\s-]/g, "")
                                    .trim()
                                    .replace(/\s+/g, "-")
                                    .replace(/-+/g, "-");
                            }

                            // Auto-generate slug from category name
                            $categoryName.on('input', function() {
                                const slug = generateSlug($(this).val());
                                $categorySlug.val(slug);
                            });

                            // Manual slug generation
                            $generateSlugBtn.on('click', function() {
                                const slug = generateSlug($categoryName.val());
                                $categorySlug.val(slug);
                            });

                            // Character counters
                            $seoTitle.on('input', function() {
                                const length = $(this).val().length;
                                $titleCount.text(`${length}/60`);
                                $titleCount.toggleClass('text-warning', length > 50);
                            });

                            $seoDescription.on('input', function() {
                                const length = $(this).val().length;
                                $descCount.text(`${length}/160`);
                                $descCount.toggleClass('text-warning', length > 140);
                            });

                            // File Manager functionality
                            $fileManagerBtn.on('click', function(e) {
                                e.preventDefault();
                                showFileManagerModal(function(file) {
                                    // Set the selected file URL to preview (ensure it starts with / for proper asset handling)
                                    let imageUrl = file.url;
                                    if (!imageUrl.startsWith('/') && !imageUrl.startsWith('http')) {
                                        imageUrl = '/' + imageUrl;
                                    }

                                    $bannerPlaceholder.hide();
                                    $bannerPreview.removeClass('hidden').find('img').attr('src', imageUrl);

                                    // Set file manager value (store the relative path)
                                    $picture.val(imageUrl);

                                    console.log('Selected banner from file manager:', imageUrl);
                                    showNotification('success', 'Thành công', 'Đã chọn banner thành công');
                                });
                            });

                            // Remove banner
                            $removeBanner.on('click', function(e) {
                                e.stopPropagation();
                                $picture.val('');
                                $bannerPreview.addClass('hidden');
                                $bannerPlaceholder.show();
                                showNotification('info', 'Thông báo', 'Đã xóa banner');
                            });

                            // Initialize banner display on page load
                            const existingBanner = $picture.val();
                            if (existingBanner && existingBanner.trim() !== '') {
                                // Ensure proper asset URL
                                let imageUrl = existingBanner;
                                if (!imageUrl.startsWith('/') && !imageUrl.startsWith('http')) {
                                    imageUrl = '/' + imageUrl;
                                }

                                $bannerPlaceholder.hide();
                                $bannerPreview.removeClass('hidden').find('img').attr('src', imageUrl);
                            } else {
                                $bannerPreview.addClass('hidden');
                                $bannerPlaceholder.show();
                            }

                            // Form submission
                            $saveBtn.on('click', function(e) {
                                e.preventDefault();

                                // Validate required fields
                                if (!$categoryName.val().trim()) {
                                    showNotification('error', 'Lỗi', 'Vui lòng nhập tên nhóm');
                                    $categoryName.focus();
                                    return;
                                }

                                if (!$categorySlug.val().trim()) {
                                    showNotification('error', 'Lỗi', 'Vui lòng nhập slug nhóm');
                                    $categorySlug.focus();
                                    return;
                                }

                                // Submit form
                                const $this = $(this);
                                $this.prop('disabled', true)
                                    .html('<i class="mr-2 fas fa-spinner fa-spin"></i>Đang lưu...');

                                $categoryForm.submit();
                            });

                            // Notification system
                            function showNotification(type, title, message) {
                                const $notification = $('#notification');
                                const $icon = $('#notificationIcon');
                                const $title = $('#notificationTitle');
                                const $message = $('#notificationMessage');

                                $title.text(title);
                                $message.text(message);

                                if (type === 'success') {
                                    $icon.attr('class', 'w-8 h-8 rounded-full flex items-center justify-center bg-success')
                                        .html('<i class="text-white fas fa-check"></i>');
                                } else if (type === 'error') {
                                    $icon.attr('class', 'w-8 h-8 rounded-full flex items-center justify-center bg-error')
                                        .html('<i class="text-white fas fa-times"></i>');
                                } else if (type === 'warning') {
                                    $icon.attr('class', 'w-8 h-8 rounded-full flex items-center justify-center bg-warning')
                                        .html('<i class="text-white fas fa-exclamation"></i>');
                                } else if (type === 'info') {
                                    $icon.attr('class', 'w-8 h-8 rounded-full flex items-center justify-center bg-blue-500')
                                        .html('<i class="text-white fas fa-info"></i>');
                                }

                                $notification.removeClass('hidden').addClass('notification');

                                setTimeout(hideNotification, 5000);
                            }

                            function hideNotification() {
                                const $notification = $('#notification');
                                $notification.addClass('hide');
                                setTimeout(() => {
                                    $notification.addClass('hidden').removeClass('notification hide');
                                }, 300);
                            }

                            $('#closeNotification').on('click', hideNotification);

                            // Keyboard shortcuts
                            $(document).on('keydown', function(e) {
                                // Comment out Ctrl+S shortcut
                                /*
                                if (e.ctrlKey && e.key === 's') {
                                    e.preventDefault();
                                    $saveBtn.trigger('click');
                                }
                                */
                            });
                        });
                    </script>

                    <!-- Include File Manager Modal -->
                    @include('Admin::file-manager.modal')
                @endsection
