@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/add-news.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            padding-left: 30px !important;
        }

        .select2-container {
            width: 100% !important;
        }

        .select2-container--default .select2-selection--multiple {
            border-color: #d1d5db;
            border-radius: 0.75rem;
            min-height: 42px;
            padding: 6px 12px;
        }

        .select2-container--default .select2-selection--multiple:focus-within {
            border-color: #3b82f6;
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #dbeafe;
            border: 1px solid #93c5fd;
            color: #1e40af;
            border-radius: 9999px;
            padding: 2px 8px;
            margin: 2px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #1e40af;
            margin-right: 4px;
        }

        .select2-dropdown {
            border-radius: 0.5rem;
            border-color: #d1d5db;
        }

        .select2-results__option {
            padding: 8px 12px;
        }
    </style>
@endsection
@section('content')
    <div class="mx-auto max-w-7xl">
        <!-- Page Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ isset($newsData) ? 'Chỉnh sửa bài viết' : 'Thêm bài viết mới' }}
            </h1>
            <p class="mt-2 text-gray-600">
                {{ isset($newsData) ? 'Cập nhật thông tin bài viết của bạn' : 'Tạo một bài viết mới cho website' }}
            </p>
        </div>

        <!-- Success/Error Messages -->
        @if (session('success'))
            <div class="flex items-center px-6 py-4 mb-6 text-green-700 border border-green-200 bg-green-50 rounded-xl">
                <div class="flex items-center justify-center w-6 h-6 mr-3 bg-green-100 rounded-full">
                    <i class="text-sm text-green-600 fas fa-check"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Thành công!</p>
                    <p class="text-sm">{{ session('success') }}</p>
                </div>
                <button type="button" class="ml-3 text-green-600 hover:text-green-800" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="flex items-center px-6 py-4 mb-6 text-red-700 border border-red-200 bg-red-50 rounded-xl">
                <div class="flex items-center justify-center w-6 h-6 mr-3 bg-red-100 rounded-full">
                    <i class="text-sm text-red-600 fas fa-exclamation-triangle"></i>
                </div>
                <div class="flex-1">
                    <p class="font-medium">Có lỗi xảy ra!</p>
                    <p class="text-sm">{{ session('error') }}</p>
                </div>
                <button type="button" class="ml-3 text-red-600 hover:text-red-800" onclick="this.parentElement.style.display='none'">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="px-6 py-4 mb-6 text-red-700 border border-red-200 bg-red-50 rounded-xl">
                <div class="flex items-center mb-3">
                    <div class="flex items-center justify-center w-6 h-6 mr-3 bg-red-100 rounded-full">
                        <i class="text-sm text-red-600 fas fa-exclamation-triangle"></i>
                    </div>
                    <p class="font-medium">Vui lòng kiểm tra lại thông tin:</p>
                </div>
                <ul class="space-y-1 text-sm list-disc list-inside ml-9">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ isset($newsData) ? route('admin.news.update', $newsData['id']) : route('admin.news.store') }}" method="POST" enctype="multipart/form-data" id="newsForm">
            @csrf
            @if (isset($newsData))
                @method('PUT')
            @endif
            <div class="grid grid-cols-1 gap-4 p-4 lg:grid-cols-3">
                <!-- Main Content -->
                <div class="space-y-8 lg:col-span-2">
                    <!-- Basic Information -->
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 bg-gradient-to-r from-primary to-blue-600">
                            <h3 class="flex items-center text-lg font-semibold text-white">
                                <i class="mr-2 fas fa-file-alt"></i>
                                Thông tin cơ bản
                            </h3>
                        </div>
                        <div class="p-6 space-y-6">
                            <!-- Title -->
                            <div class="form-group">
                                <label for="articleTitle" class="block mb-2 text-sm font-medium text-gray-700">
                                    Tiêu đề bài viết <span class="text-error">*</span>
                                </label>
                                <input type="text" name="title" id="articleTitle" required class="w-full px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập tiêu đề bài viết..."
                                    value="{{ old('title', $newsData['title'] ?? '') }}" />
                            </div>

                            <!-- Slug -->
                            <div class="form-group">
                                <label for="articleSlug" class="block mb-2 text-sm font-medium text-gray-700">
                                    Slug URL
                                    <button type="button" id="generateSlugBtn" class="ml-2 text-primary hover:text-blue-700" title="Tạo lại slug từ tiêu đề">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </label>
                                <input type="text" name="slug" id="articleSlug" class="w-full px-4 py-3 font-mono text-sm transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="url-bai-viet"
                                    value="{{ old('slug', $newsData['slug'] ?? '') }}" />
                                <p class="mt-1 text-sm text-gray-500">
                                    URL: /tin-tuc/<span id="slugPreview">{{ old('slug', $newsData['slug'] ?? 'url-bai-viet') }}</span>
                                </p>
                            </div>

                            <!-- Short Description -->
                            <div class="form-group">
                                <label for="shortDescription" class="block mb-2 text-sm font-medium text-gray-700">
                                    Mô tả ngắn
                                </label>
                                <textarea name="shortDescription" id="shortDescription" rows="3" class="w-full px-4 py-3 transition-all duration-200 border border-gray-300 resize-none rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Mô tả ngắn gọn về bài viết...">{{ old('shortDescription', $newsData['shortDescription'] ?? '') }}</textarea>
                                <p class="mt-1 text-sm text-gray-500">
                                    <span id="shortDescCount">{{ strlen(old('shortDescription', $newsData['shortDescription'] ?? '')) }}</span>/200 ký tự
                                </p>
                            </div>

                            <!-- Main Image -->
                            <div class="form-group">
                                <label class="block mb-2 text-sm font-medium text-gray-700">
                                    Hình ảnh chính
                                </label>
                                <div class="p-6 text-center border-2 border-gray-300 border-dashed upload-area rounded-xl" id="mainImageUpload">
                                    <div id="mainImagePlaceholder" class="space-y-4 {{ isset($newsData['image']) ? 'hidden' : '' }}">
                                        <div class="flex items-center justify-center w-16 h-16 mx-auto bg-gray-100 rounded-full">
                                            <i class="text-2xl text-gray-400 fas fa-images"></i>
                                        </div>
                                        <div>
                                            <p class="text-lg font-medium text-gray-700">
                                                Chưa chọn ảnh
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                Nhấn button bên dưới để chọn ảnh từ File Manager
                                            </p>
                                        </div>
                                    </div>
                                    <div id="mainImagePreview" class="relative inline-block {{ isset($newsData['image']) ? '' : 'hidden' }}">
                                        <img src="{{ old('mainImageFromManager', $newsData['image'] ?? '') }}" alt="Preview" class="object-cover h-48 max-w-full rounded-lg" />
                                        <button type="button" id="removeMainImage" class="absolute flex items-center justify-center w-6 h-6 text-white transition-colors rounded-full -top-2 -right-2 bg-error hover:bg-red-600">
                                            <i class="text-xs fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <input type="hidden" name="mainImageFromManager" id="mainImageFromManager" value="{{ old('mainImageFromManager', $newsData['imageFromManager'] ?? '') }}" />

                                <!-- File Manager Button -->
                                <div class="mt-4">
                                    <button type="button" id="fileManagerBtn" class="flex items-center justify-center w-full px-4 py-3 text-white transition-colors bg-blue-500 rounded-lg hover:bg-blue-600">
                                        <i class="mr-2 fas fa-folder-open"></i>
                                        Chọn ảnh từ File Manager
                                    </button>
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="form-group">
                                <label for="articleContent" class="block mb-2 text-sm font-medium text-gray-700">
                                    Nội dung chính
                                </label>
                                <textarea name="content" id="articleContent" class="w-full px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nội dung chi tiết của bài viết...">{{ old('content', $newsData['content'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Content Sections -->
                    {{-- <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 bg-gradient-to-r from-success to-green-600">
                            <div class="flex items-center justify-between">
                                <h3 class="flex items-center text-lg font-semibold text-white">
                                    <i class="mr-2 fas fa-layer-group"></i>
                                    Nội dung bổ sung
                                </h3>
                                <button type="button" id="addSectionBtn" class="px-4 py-2 text-white transition-colors rounded-lg bg-white/20 hover:bg-white/30">
                                    <i class="mr-2 fas fa-plus"></i>
                                    Thêm nội dung
                                </button>
                            </div>
                        </div>
                        <div class="p-6">
                            <div id="sectionsContainer" class="space-y-6">
                                @if (old('sections', $newsData['sections'] ?? []))
                                    @foreach (old('sections', $newsData['sections'] ?? []) as $index => $section)
                                        <div class="p-6 border border-gray-200 content-section rounded-xl bg-gray-50" data-section="{{ $index }}">
                                            <div class="flex items-center justify-between mb-4">
                                                <div class="flex items-center space-x-2">
                                                    <div class="text-gray-400 cursor-move drag-handle hover:text-gray-600">
                                                        <i class="fas fa-grip-vertical"></i>
                                                    </div>
                                                    <h4 class="text-lg font-medium text-gray-800">Phần {{ $index + 1 }}</h4>
                                                </div>
                                                <button type="button" class="text-red-500 transition-colors hover:text-red-700 remove-section">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                                <div class="md:col-span-2">
                                                    <label class="block mb-2 text-sm font-medium text-gray-700">Tiêu đề phần</label>
                                                    <input type="text" name="sections[{{ $index }}][title]" value="{{ $section['title'] }}" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                                        placeholder="Tiêu đề cho phần này (có thể để trống)">
                                                </div>

                                                <div>
                                                    <label class="block mb-2 text-sm font-medium text-gray-700">Hình ảnh</label>
                                                    <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg cursor-pointer section-image-upload">
                                                        <div class="section-image-placeholder {{ isset($section['image']) ? 'hidden' : '' }}">
                                                            <i class="mb-2 text-2xl text-gray-400 fas fa-image"></i>
                                                            <p class="text-sm text-gray-500">Chọn ảnh</p>
                                                        </div>
                                                        <div class="section-image-preview {{ isset($section['image']) ? '' : 'hidden' }} relative inline-block">
                                                            <img src="{{ $section['image'] }}" class="object-cover w-full h-24 rounded" alt="Preview">
                                                            <button type="button" class="absolute flex items-center justify-center w-5 h-5 text-xs text-white bg-red-500 rounded-full remove-section-image -top-1 -right-1 hover:bg-red-600">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="file" name="sections[{{ $index }}][image]" class="hidden section-image-input" accept="image/*">
                                                </div>

                                                <div>
                                                    <label class="block mb-2 text-sm font-medium text-gray-700">Tên hình ảnh</label>
                                                    <input type="text" name="sections[{{ $index }}][imageName]" value="{{ $section['imageName'] }}" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                                        placeholder="Mô tả hình ảnh">
                                                </div>

                                                <div class="md:col-span-2">
                                                    <label class="block mb-2 text-sm font-medium text-gray-700">Nội dung</label>
                                                    <textarea name="sections[{{ $index }}][content]" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg section-content focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nội dung chi tiết cho phần này...">{{ $section['content'] }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                            <div id="noSectionsMessage" class="text-center py-8 text-gray-500 {{ old('sections', $newsData['sections'] ?? []) ? 'hidden' : '' }}">
                                <i class="mb-4 text-4xl text-gray-300 fas fa-layer-group"></i>
                                <p class="text-lg font-medium">Chưa có nội dung bổ sung</p>
                                <p class="text-sm">Nhấn "Thêm nội dung" để bắt đầu</p>
                            </div>
                        </div>
                    </div> --}}
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Publishing Options -->
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 bg-gradient-to-r from-purple-500 to-purple-600">
                            <h3 class="flex items-center text-lg font-semibold text-white">
                                <i class="mr-2 fas fa-cog"></i>
                                Tùy chọn đăng bài
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <!-- Featured -->
                            <div class="flex items-center">
                                <input type="checkbox" name="isFeatured" value="on" id="isFeatured" class="w-4 h-4 border-gray-300 rounded text-primary focus:ring-primary" {{ old('isFeatured', $newsData['isFeatured'] ?? false) ? 'checked' : '' }} />
                                <label for="isFeatured" class="ml-2 text-sm font-medium text-gray-700">
                                    Tin nổi bật
                                </label>
                            </div>

                            <!-- Category -->
                            <div>
                                <label for="categorySelect" class="block mb-2 text-sm font-medium text-gray-700">
                                    Nhóm tin
                                </label>
                                <select name="category" id="categorySelect" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Chọn nhóm tin</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->group_id }}" {{ old('category', $newsData['category'] ?? '') == $category->group_id ? 'selected' : '' }}>
                                            {{ $category->group_nav }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block mb-2 text-sm font-medium text-gray-700">
                                    Trạng thái
                                </label>
                                <select name="status" id="status" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="draft" {{ old('status', $newsData['status'] ?? '') == 'draft' ? 'selected' : '' }}>Bản nháp</option>
                                    <option value="published" {{ old('status', $newsData['status'] ?? '') == 'published' ? 'selected' : '' }}>Đăng ngay</option>
                                    <option value="scheduled" {{ old('status', $newsData['status'] ?? '') == 'scheduled' ? 'selected' : '' }}>Hẹn giờ</option>
                                </select>
                            </div>

                            <!-- Scheduled Time -->
                            <div id="scheduledTimeContainer" class="{{ old('status', $newsData['status'] ?? '') == 'scheduled' ? '' : 'hidden' }}">
                                <label for="scheduledTime" class="block mb-2 text-sm font-medium text-gray-700">
                                    Thời gian đăng <span class="text-red-500">*</span>
                                </label>
                                @php
                                    $currentTime = now()->format('Y-m-d\TH:i');
                                    $scheduledTime = old('scheduledTime', $newsData['scheduledTime'] ?? '');

                                    // Đảm bảo scheduledTime không nhỏ hơn thời gian hiện tại
                                    if ($scheduledTime && strtotime($scheduledTime) <= time()) {
                                        $scheduledTime = $currentTime;
                                    }
                                @endphp
                                <input type="datetime-local" name="scheduledTime" id="scheduledTime" value="{{ $scheduledTime }}" min="{{ $currentTime }}" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <p class="mt-1 text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Chọn thời gian muốn đăng bài viết. Thời gian tối thiểu là hiện tại.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tags -->
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 bg-gradient-to-r from-orange-500 to-orange-600">
                            <h3 class="flex items-center text-lg font-semibold text-white">
                                <i class="mr-2 fas fa-tags"></i>
                                Tags
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="form-group">
                                <label for="tagsSelect" class="block mb-2 text-sm font-medium text-gray-700">
                                    Chọn tags
                                </label>
                                <select name="tags[]" id="tagsSelect" multiple class="w-full">
                                    @foreach ($tags as $tag)
                                        @php
                                            $isSelected = false;
                                            if (old('tags', $newsData['tags'] ?? [])) {
                                                $selectedTags = old('tags', $newsData['tags'] ?? []);
                                                $isSelected =
                                                    in_array($tag->id, $selectedTags) ||
                                                    in_array($tag->title, $selectedTags) ||
                                                    (is_array($selectedTags) &&
                                                        collect($selectedTags)->contains(function ($selectedTag) use ($tag) {
                                                            return (is_array($selectedTag) && ($selectedTag['id'] ?? null) == $tag->id) || (is_object($selectedTag) && ($selectedTag->id ?? null) == $tag->id);
                                                        }));
                                            }
                                        @endphp
                                        <option value="{{ $tag->id }}" data-color="{{ $tag->color }}" {{ $isSelected ? 'selected' : '' }}>
                                            {{ $tag->title }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-sm text-gray-500">
                                    Gõ để tìm kiếm hoặc chọn từ danh sách có sẵn
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Stock Chart Settings -->
                    <div class="overflow-hidden bg-white border border-gray-200 shadow-sm rounded-2xl">
                        <div class="px-6 py-4 bg-gradient-to-r from-green-500 to-green-600">
                            <h3 class="flex items-center text-lg font-semibold text-white">
                                <i class="mr-2 fas fa-chart-line"></i>
                                Biểu đồ chứng khoán
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div class="form-group">
                                <label for="stockSymbol" class="block mb-2 text-sm font-medium text-gray-700">
                                    Mã chứng khoán
                                </label>
                                <input type="text" name="stock_symbol" id="stockSymbol" class="w-full px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent"
                                    placeholder="VD: AAPL, BTCUSDT, VNM, XAUUSD..." value="{{ old('stock_symbol', $newsData['stock_symbol'] ?? '') }}" />
                                <p class="mt-1 text-sm text-gray-500">
                                    Nhập mã chứng khoán để hiển thị biểu đồ TradingView
                                </p>
                            </div>

                            <div class="form-group">
                                <label for="stockType" class="block mb-2 text-sm font-medium text-gray-700">
                                    Loại mã chứng khoán
                                </label>
                                <select name="stock_type" id="stockType" class="w-full px-4 py-3 transition-all duration-200 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Chọn loại mã</option>
                                    <option value="vietnam-stocks" {{ old('stock_type', $newsData['stock_type'] ?? '') == 'vietnam-stocks' ? 'selected' : '' }}>
                                        Chứng khoán Việt Nam
                                    </option>
                                    <option value="global-stocks" {{ old('stock_type', $newsData['stock_type'] ?? '') == 'global-stocks' ? 'selected' : '' }}>
                                        Chứng khoán Thế Giới
                                    </option>
                                    <option value="crypto" {{ old('stock_type', $newsData['stock_type'] ?? '') == 'crypto' ? 'selected' : '' }}>
                                        Cryptocurrency
                                    </option>
                                    <option value="gold" {{ old('stock_type', $newsData['stock_type'] ?? '') == 'gold' ? 'selected' : '' }}>
                                        Vàng & Hàng hóa
                                    </option>
                                </select>
                                <p class="mt-1 text-sm text-gray-500">
                                    Chọn loại mã để hiển thị biểu đồ phù hợp
                                </p>
                            </div>

                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                <div class="flex items-start">
                                    <i class="fas fa-info-circle text-blue-500 mt-1 mr-3"></i>
                                    <div class="text-sm text-blue-700">
                                        <p class="font-medium mb-1">Hướng dẫn sử dụng:</p>
                                        <ul class="space-y-1 text-xs">
                                            <li>• <strong>Chứng khoán VN:</strong> VNM, VIC, VHM, FPT...</li>
                                            <li>• <strong>Chứng khoán QT:</strong> AAPL, GOOGL, MSFT, TSLA...</li>
                                            <li>• <strong>Crypto:</strong> BTCUSDT, ETHUSDT, BNBUSDT...</li>
                                            <li>• <strong>Hàng hóa:</strong> XAUUSD, XAGUSD, USOIL...</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col gap-4">
                        <button type="submit" name="action" value="draft" class="w-full px-6 py-3 text-white transition-all duration-200 bg-gray-500 rounded-xl hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
                            <i class="fas fa-save"></i>
                            <span class="ml-2">{{ isset($newsData) ? 'Cập nhật nháp' : 'Lưu nháp' }}</span>
                        </button>

                        <button type="submit" name="action" value="publish" class="w-full px-6 py-3 text-white transition-all duration-200 bg-primary rounded-xl hover:bg-blue-600">
                            <i class="fas fa-paper-plane"></i>
                            <span class="ml-2">{{ isset($newsData) ? 'Cập nhật bài viết' : 'Đăng bài' }}</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Auto hide success/error messages after 5 seconds
            setTimeout(function() {
                $('.bg-green-50, .bg-red-50').fadeOut(500);
            }, 5000);

            // Initialize Select2 for tags
            $('#tagsSelect').select2({
                placeholder: 'Chọn hoặc tìm kiếm tags...',
                allowClear: true,
                width: '100%',
                templateResult: function(tag) {
                    if (!tag.id) {
                        return tag.text;
                    }

                    const $tag = $(tag.element);
                    const color = $tag.data('color');
                    const colorClass = color ? `bg-${color}-100 text-${color}-800 border-${color}-200` : 'bg-gray-100 text-gray-800 border-gray-200';

                    return $(`
                        <div class="flex items-center">
                            <span class="inline-block w-3 h-3 rounded-full mr-2 ${colorClass} border"></span>
                            <span>${tag.text}</span>
                        </div>
                    `);
                },
                templateSelection: function(tag) {
                    if (!tag.id) {
                        return tag.text;
                    }

                    const $tag = $(tag.element);
                    const color = $tag.data('color');
                    const colorClass = color ? `bg-${color}-100 text-${color}-800` : 'bg-blue-100 text-blue-800';

                    return $(`
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs ${colorClass}">
                            <span class="inline-block w-2 h-2 rounded-full mr-1 ${color ? `bg-${color}-500` : 'bg-blue-500'}"></span>
                            ${tag.text}
                        </span>
                    `);
                }
            });

            // Generate slug from title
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

            // Title to slug conversion
            $('#articleTitle').on('input', function() {
                const slug = generateSlug($(this).val());
                $('#articleSlug').val(slug);
                $('#slugPreview').text(slug || 'url-bai-viet');
            });

            $('#generateSlugBtn').click(function() {
                const title = $('#articleTitle').val();
                const slug = generateSlug(title);
                $('#articleSlug').val(slug);
                $('#slugPreview').text(slug || 'url-bai-viet');
            });

            // Short description character count
            $('#shortDescription').on('input', function() {
                const count = $(this).val().length;
                $('#shortDescCount').text(count);
            });

            // File Manager Button
            $('#fileManagerBtn').click(function(e) {
                e.preventDefault();
                showFileManagerModal(function(file) {
                    // Set the selected file URL to preview
                    $('#mainImagePlaceholder').hide();
                    $('#mainImagePreview').removeClass('hidden').find('img').attr('src', file.url);

                    // Set file manager value
                    $('#mainImageFromManager').val(file.url);

                    console.log('Selected image from file manager:', file.url);
                });
            });

            // Remove main image
            $('#removeMainImage').click(function(e) {
                e.stopPropagation();
                $('#mainImageFromManager').val('');
                $('#mainImagePreview').addClass('hidden');
                $('#mainImagePlaceholder').show();
            });

            // Status change handler
            $('#status').change(function() {
                if ($(this).val() === 'scheduled') {
                    $('#scheduledTimeContainer').removeClass('hidden');

                    // Cập nhật min time cho input
                    const now = new Date();
                    const currentTime = now.toISOString().slice(0, 16);
                    $('#scheduledTime').attr('min', currentTime);

                    // Set default time to next hour if no value is set hoặc giá trị cũ không hợp lệ
                    const currentValue = $('#scheduledTime').val();
                    if (!currentValue || new Date(currentValue) <= now) {
                        now.setHours(now.getHours() + 1);
                        now.setMinutes(0);
                        now.setSeconds(0);
                        $('#scheduledTime').val(now.toISOString().slice(0, 16));
                    }
                } else {
                    $('#scheduledTimeContainer').addClass('hidden');
                    // Clear the value when not scheduled to avoid validation issues
                    $('#scheduledTime').val('');
                }
            });

            // Sections functionality
            let sectionCount = {{ count(old('sections', [])) }};

            $('#addSectionBtn').click(function() {
                const sectionHtml = `
            <div class="p-6 border border-gray-200 content-section rounded-xl bg-gray-50" data-section="${sectionCount}">
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center space-x-2">
                        <div class="text-gray-400 cursor-move drag-handle hover:text-gray-600">
                            <i class="fas fa-grip-vertical"></i>
                        </div>
                        <h4 class="text-lg font-medium text-gray-800">Phần ${sectionCount + 1}</h4>
                    </div>
                    <button type="button" class="text-red-500 transition-colors hover:text-red-700 remove-section">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Tiêu đề phần</label>
                        <input type="text" name="sections[${sectionCount}][title]" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Tiêu đề cho phần này (có thể để trống)">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Hình ảnh</label>
                        <div class="p-4 text-center border-2 border-gray-300 border-dashed rounded-lg cursor-pointer section-image-upload">
                            <div class="section-image-placeholder">
                                <i class="mb-2 text-2xl text-gray-400 fas fa-image"></i>
                                <p class="text-sm text-gray-500">Chọn ảnh</p>
                            </div>
                            <div class="relative hidden inline-block section-image-preview">
                                <img src="" class="object-cover w-full h-24 rounded" alt="Preview">
                                <button type="button" class="absolute flex items-center justify-center w-5 h-5 text-xs text-white bg-red-500 rounded-full remove-section-image -top-1 -right-1 hover:bg-red-600">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <input type="file" name="sections[${sectionCount}][image]" class="hidden section-image-input" accept="image/*">
                    </div>

                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-700">Tên hình ảnh</label>
                        <input type="text" name="sections[${sectionCount}][imageName]" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Mô tả hình ảnh">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block mb-2 text-sm font-medium text-gray-700">Nội dung</label>
                        <textarea name="sections[${sectionCount}][content]" class="w-full px-3 py-2 transition-colors border border-gray-300 rounded-lg section-content focus:ring-2 focus:ring-primary focus:border-transparent"
                            placeholder="Nội dung chi tiết cho phần này..."></textarea>
                    </div>
                </div>
            </div>
        `;

                $('#sectionsContainer').append(sectionHtml);
                $('#noSectionsMessage').hide();

                // Initialize TinyMCE for the new section
                tinymce.init({
                    selector: `textarea[name="sections[${sectionCount}][content]"]`,
                    plugins: [
                        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                        'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table', 'help', 'wordcount'
                    ],
                    toolbar: 'undo redo | formatselect | ' +
                        'bold italic backcolor | alignleft aligncenter ' +
                        'alignright alignjustify | bullist numlist | removeformat | link image filemanager',
                    content_style: 'body { font-family: Inter, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333; }',
                    height: 300,
                    menubar: false,
                    branding: false,
                    promotion: false,
                    license_key: 'gpl',
                    file_picker_callback: function(callback, value, meta) {
                        if (meta.filetype === 'image' || meta.filetype === 'media') {
                            showFileManagerModal(function(file) {
                                callback(file.url, {
                                    alt: file.name,
                                    title: file.name
                                });
                            });
                        }
                    },
                    setup: function(editor) {
                        editor.ui.registry.addButton('filemanager', {
                            text: 'File Manager',
                            icon: 'browse',
                            tooltip: 'Chọn file từ File Manager',
                            onAction: function() {
                                showFileManagerModal(function(file) {
                                    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                                    const extension = file.name.split('.').pop().toLowerCase();

                                    if (imageExtensions.includes(extension)) {
                                        editor.insertContent(`<img src="${file.url}" alt="${file.name}" title="${file.name}" style="max-width: 100%; height: auto;" />`);
                                    } else {
                                        editor.insertContent(`<a href="${file.url}" target="_blank">${file.name}</a>`);
                                    }
                                });
                            }
                        });
                    }
                });

                sectionCount++;
            });

            // Remove section
            $(document).on('click', '.remove-section', function() {
                $(this).closest('.content-section').remove();
                if ($('#sectionsContainer').children().length === 0) {
                    $('#noSectionsMessage').show();
                }
            });

            // Section image upload
            $(document).on('click', '.section-image-upload', function() {
                $(this).find('.section-image-input').click();
            });

            $(document).on('change', '.section-image-input', function(e) {
                const file = e.target.files[0];
                if (file && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const section = $(this).closest('.content-section');
                        section.find('.section-image-placeholder').hide();
                        section.find('.section-image-preview').removeClass('hidden').find('img').attr('src', e.target.result);
                    }.bind(this);
                    reader.readAsDataURL(file);
                }
            });

            $(document).on('click', '.remove-section-image', function(e) {
                e.stopPropagation();
                const section = $(this).closest('.content-section');
                section.find('.section-image-input').val('');
                section.find('.section-image-preview').addClass('hidden');
                section.find('.section-image-placeholder').show();
            });

            // Initialize TinyMCE for main content
            tinymce.init({
                selector: '#articleContent',
                plugins: [
                    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
                    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                    'insertdatetime', 'media', 'table', 'help', 'wordcount', 'emoticons'
                ],
                toolbar: 'undo redo | formatselect | ' +
                    'bold italic backcolor | alignleft aligncenter ' +
                    'alignright alignjustify | bullist numlist outdent indent | ' +
                    'removeformat | link image media filemanager | code preview fullscreen | help',
                content_style: 'body { font-family: Inter, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333; }',
                height: 500,
                menubar: false,
                branding: false,
                promotion: false,
                license_key: 'gpl',
                file_picker_callback: function(callback, value, meta) {
                    // Open file manager when image or media button is clicked
                    if (meta.filetype === 'image' || meta.filetype === 'media') {
                        showFileManagerModal(function(file) {
                            callback(file.url, {
                                alt: file.name,
                                title: file.name
                            });
                        });
                    }
                },
                setup: function(editor) {
                    // Add custom file manager button
                    editor.ui.registry.addButton('filemanager', {
                        text: 'File Manager',
                        icon: 'browse',
                        tooltip: 'Chọn file từ File Manager',
                        onAction: function() {
                            showFileManagerModal(function(file) {
                                const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                                const extension = file.name.split('.').pop().toLowerCase();

                                if (imageExtensions.includes(extension)) {
                                    // Insert as image
                                    editor.insertContent(`<img src="${file.url}" alt="${file.name}" title="${file.name}" style="max-width: 100%; height: auto;" />`);
                                } else {
                                    // Insert as link
                                    editor.insertContent(`<a href="${file.url}" target="_blank">${file.name}</a>`);
                                }
                            });
                        }
                    });

                    editor.on('init', function() {
                        const content = `{!! old('content', $newsData['content'] ?? '') !!}`;
                        if (content) {
                            editor.setContent(content);
                        }
                    });
                }
            });

            // Initialize TinyMCE for existing sections
            $('.section-content').each(function() {
                const sectionIndex = $(this).closest('.content-section').data('section');
                tinymce.init({
                    selector: `textarea[name="sections[${sectionIndex}][content]"]`,
                    plugins: [
                        'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                        'searchreplace', 'visualblocks', 'code', 'fullscreen',
                        'insertdatetime', 'media', 'table', 'help', 'wordcount'
                    ],
                    toolbar: 'undo redo | formatselect | ' +
                        'bold italic backcolor | alignleft aligncenter ' +
                        'alignright alignjustify | bullist numlist | removeformat | link image filemanager',
                    content_style: 'body { font-family: Inter, Helvetica, Arial, sans-serif; font-size: 14px; line-height: 1.6; color: #333; }',
                    height: 300,
                    menubar: false,
                    branding: false,
                    promotion: false,
                    license_key: 'gpl',
                    file_picker_callback: function(callback, value, meta) {
                        if (meta.filetype === 'image' || meta.filetype === 'media') {
                            showFileManagerModal(function(file) {
                                callback(file.url, {
                                    alt: file.name,
                                    title: file.name
                                });
                            });
                        }
                    },
                    setup: function(editor) {
                        editor.ui.registry.addButton('filemanager', {
                            text: 'File Manager',
                            icon: 'browse',
                            tooltip: 'Chọn file từ File Manager',
                            onAction: function() {
                                showFileManagerModal(function(file) {
                                    const imageExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'];
                                    const extension = file.name.split('.').pop().toLowerCase();

                                    if (imageExtensions.includes(extension)) {
                                        editor.insertContent(`<img src="${file.url}" alt="${file.name}" title="${file.name}" style="max-width: 100%; height: auto;" />`);
                                    } else {
                                        editor.insertContent(`<a href="${file.url}" target="_blank">${file.name}</a>`);
                                    }
                                });
                            }
                        });

                        editor.on('init', function() {
                            const content = $(`textarea[name="sections[${sectionIndex}][content]"]`).val();
                            if (content) {
                                editor.setContent(content);
                            }
                        });
                    }
                });
            });

            // Form submission
            $('#newsForm').on('submit', function(e) {
                // Prevent default submission temporarily
                e.preventDefault();

                // Validate scheduled time if status is scheduled
                const status = $('#status').val();
                if (status === 'scheduled') {
                    const scheduledTime = $('#scheduledTime').val();
                    if (!scheduledTime) {
                        alert('Vui lòng chọn thời gian đăng khi chọn trạng thái "Hẹn giờ"');
                        $('#scheduledTime').focus();
                        return;
                    }

                    const selectedTime = new Date(scheduledTime);
                    const now = new Date();
                    if (selectedTime <= now) {
                        alert('Thời gian đăng phải lớn hơn thời gian hiện tại');
                        $('#scheduledTime').focus();
                        return;
                    }
                } else {
                    // Clear scheduledTime value if not scheduled to avoid validation issues
                    $('#scheduledTime').val('');
                    // Remove required attribute to avoid form validation errors
                    $('#scheduledTime').removeAttr('required');
                }

                // Show loading state
                const submitButtons = $(this).find('button[type="submit"]');
                submitButtons.prop('disabled', true);
                submitButtons.find('span').text('Đang xử lý...');
                submitButtons.prepend('<i class="mr-2 fas fa-spinner fa-spin"></i>');

                // Update content from TinyMCE
                try {
                    const mainEditor = tinymce.get('articleContent');
                    if (mainEditor) {
                        const content = mainEditor.getContent();
                        console.log('TinyMCE Content:', content);
                        $('#articleContent').val(content);
                    } else {
                        console.log('TinyMCE main editor not found');
                    }

                    // Update section contents
                    $('.section-content').each(function() {
                        const editorId = $(this).attr('id');
                        const editor = tinymce.get(editorId);
                        if (editor) {
                            $(this).val(editor.getContent());
                            console.log('Section content updated for:', editorId);
                        }
                    });

                    // Now submit the form
                    this.submit();
                } catch (error) {
                    console.error('Error processing TinyMCE content:', error);
                    // Re-enable buttons in case of error
                    submitButtons.prop('disabled', false);
                    submitButtons.find('span').text('Đăng bài');
                    submitButtons.find('.fa-spinner').remove();
                }
            });
        });
    </script>

    <!-- Include File Manager Modal -->
    @include('Admin::file-manager.modal')
@endpush
