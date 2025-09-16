@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ asset('Modules/Admin/Views/assets/config.css') }}">
@endsection

@section('content')
    <!-- Success/Error Messages -->
    @if (session('success'))
        <div id="success-toast" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span id="toast-message">{{ session('success') }}</span>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toast = document.getElementById('success-toast');
                toast.classList.remove('translate-x-full');
                setTimeout(() => {
                    toast.classList.add('translate-x-full');
                }, 3000);
            });
        </script>
    @endif

    @if (session('error'))
        <div id="error-toast" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const toast = document.getElementById('error-toast');
                toast.classList.remove('translate-x-full');
                setTimeout(() => {
                    toast.classList.add('translate-x-full');
                }, 3000);
            });
        </script>
    @endif

    <!-- Main Dashboard Content -->
    <main class="p-4 lg:p-6 space-y-6">
        @include('Admin::components.header', [
            'pageTitle' => 'Cấu hình Hệ thống',
            'pageDescription' => 'Quản lý cấu hình website và email',
        ])

        <div class="mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Tab Navigation -->
            <div class="mb-8">
                <nav class="flex space-x-8" aria-label="Tabs">
                    <button id="tab-site-info" class="tab-button active whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-primary text-primary">
                        <i class="fas fa-building mr-2"></i>
                        Thông tin website
                    </button>
                    <button id="tab-email-template" class="tab-button whitespace-nowrap py-2 px-1 border-b-2 font-medium text-sm border-transparent text-gray-500 hover:text-gray-700">
                        <i class="fas fa-envelope mr-2"></i>
                        Template email
                    </button>
                </nav>
            </div>

            <!-- Single Form for both tabs -->
            <form id="config-form" action="{{ route('admin.config.save') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Site Information Tab -->
                <div id="content-site-info" class="tab-content">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">
                                <i class="fas fa-info-circle mr-2 text-primary"></i>
                                Thông tin website
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Cấu hình thông tin cơ bản của website</p>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Company Name -->
                                <div>
                                    <label for="company-name" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-building mr-1 text-primary"></i>
                                        Tên công ty *
                                    </label>
                                    <input type="text" id="company-name" name="company_name" value="{{ old('company_name', $config['company_name'] ?? '') }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Nhập tên công ty">
                                    @error('company_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Email -->
                                <div>
                                    <label for="company-email" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-envelope mr-1 text-primary"></i>
                                        Email liên hệ *
                                    </label>
                                    <input type="email" id="company-email" name="company_email" value="{{ old('company_email', $config['company_email'] ?? '') }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="contact@company.com">
                                    @error('company_email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Phone -->
                                <div>
                                    <label for="company-phone" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-phone mr-1 text-primary"></i>
                                        Số điện thoại *
                                    </label>
                                    <input type="tel" id="company-phone" name="company_phone" value="{{ old('company_phone', $config['company_phone'] ?? '') }}" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="0123 456 789">
                                    @error('company_phone')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Logo Upload -->
                                <div>
                                    <label for="company-logo" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-image mr-1 text-primary"></i>
                                        Logo công ty
                                    </label>
                                    <div class="flex items-center space-x-4">
                                        <div id="logo-preview" class="w-16 h-16 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                                            @if (!empty($config['company_logo']))
                                                <img src="{{ route('uploads', $config['company_logo']) }}" alt="Logo" class="w-full h-full object-cover rounded">
                                            @else
                                                <i class="fas fa-image text-gray-400"></i>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <input type="hidden" id="company-logo-path" name="company_logo" value="{{ old('company_logo', $config['company_logo'] ?? '') }}">
                                            <div class="flex space-x-2">
                                                <button type="button" id="select-logo-btn" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <i class="fas fa-folder-open mr-2"></i>
                                                    Chọn từ thư viện
                                                </button>
                                                <button type="button" id="remove-logo-btn" class="px-4 py-2 bg-red-500 text-white rounded-md text-sm font-medium hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                    style="display: {{ !empty($config['company_logo']) ? 'block' : 'none' }}">
                                                    <i class="fas fa-trash mr-2"></i>
                                                    Xóa logo
                                                </button>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500">Chọn ảnh từ thư viện file manager</p>
                                            @error('company_logo')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Favicon Upload -->
                                <div>
                                    <label for="site-favicon" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-star mr-1 text-primary"></i>
                                        Favicon website
                                    </label>
                                    <div class="flex items-center space-x-4">
                                        <div id="favicon-preview" class="w-10 h-10 border-2 border-dashed border-gray-300 rounded-lg flex items-center justify-center bg-gray-50">
                                            @if (!empty($config['site_favicon']))
                                                <img src="{{ route('uploads', $config['site_favicon']) }}" alt="Favicon" class="w-full h-full object-cover rounded">
                                            @else
                                                <i class="fas fa-star text-gray-400"></i>
                                            @endif
                                        </div>
                                        <div class="flex-1">
                                            <input type="hidden" id="site-favicon-path" name="site_favicon" value="{{ old('site_favicon', $config['site_favicon'] ?? '') }}">
                                            <div class="flex space-x-2">
                                                <button type="button" id="select-favicon-btn" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                    <i class="fas fa-folder-open mr-2"></i>
                                                    Chọn favicon
                                                </button>
                                                <button type="button" id="remove-favicon-btn" class="px-4 py-2 bg-red-500 text-white rounded-md text-sm font-medium hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                    style="display: {{ !empty($config['site_favicon']) ? 'block' : 'none' }}">
                                                    <i class="fas fa-trash mr-2"></i>
                                                    Xóa favicon
                                                </button>
                                            </div>
                                            <p class="mt-1 text-xs text-gray-500">Chọn ảnh .ico hoặc .png vuông nhỏ (16x16, 32x32, 48x48...)</p>
                                            @error('site_favicon')
                                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <!-- Tổng Biên tập -->
                                <div>
                                    <label for="editor-in-chief" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user-tie mr-1 text-primary"></i>
                                        Tổng Biên tập
                                    </label>
                                    <input type="text" id="editor-in-chief" name="editor_in_chief" value="{{ old('editor_in_chief', $config['editor_in_chief'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Tên tổng biên tập">
                                </div>
                                <!-- Phó Tổng Biên tập 1 -->
                                <div>
                                    <label for="deputy-editor-1" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user-tie mr-1 text-primary"></i>
                                        Phó Tổng Biên tập 1
                                    </label>
                                    <input type="text" id="deputy-editor-1" name="deputy_editor_1" value="{{ old('deputy_editor_1', $config['deputy_editor_1'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Tên phó tổng biên tập 1">
                                </div>
                                <!-- Phó Tổng Biên tập 2 -->
                                <div>
                                    <label for="deputy-editor-2" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user-tie mr-1 text-primary"></i>
                                        Phó Tổng Biên tập 2
                                    </label>
                                    <input type="text" id="deputy-editor-2" name="deputy_editor_2" value="{{ old('deputy_editor_2', $config['deputy_editor_2'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Tên phó tổng biên tập 2">
                                </div>
                                <!-- Giấy phép số -->
                                <div>
                                    <label for="license-number" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-id-card mr-1 text-primary"></i>
                                        Giấy phép số
                                    </label>
                                    <input type="text" id="license-number" name="license_number" value="{{ old('license_number', $config['license_number'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Số giấy phép">
                                </div>
                                <!-- Ngày cấp giấy phép -->
                                <div>
                                    <label for="license-date" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-calendar-alt mr-1 text-primary"></i>
                                        Ngày cấp giấy phép
                                    </label>
                                    <input type="text" id="license-date" name="license_date" value="{{ old('license_date', $config['license_date'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="dd/mm/yyyy">
                                </div>
                                <!-- Copyright -->
                                <div>
                                    <label for="copyright-text" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-copyright mr-1 text-primary"></i>
                                        Copyright
                                    </label>
                                    <input type="text" id="copyright-text" name="copyright_text" value="{{ old('copyright_text', $config['copyright_text'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Nội dung copyright">
                                </div>
                                <!-- Copyright Disclaimer -->
                                <div>
                                    <label for="copyright-disclaimer" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-exclamation-circle mr-1 text-primary"></i>
                                        Chú thích copyright
                                    </label>
                                    <input type="text" id="copyright-disclaimer" name="copyright_disclaimer" value="{{ old('copyright_disclaimer', $config['copyright_disclaimer'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Chú thích copyright">
                                </div>
                                <!-- DMCA Badge -->
                                <div>
                                    <label for="dmca-badge" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-shield-alt mr-1 text-primary"></i>
                                        Hiển thị DMCA Badge
                                    </label>
                                    <select id="dmca-badge" name="dmca_badge" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                                        <option value="1" {{ old('dmca_badge', $config['dmca_badge'] ?? true) ? 'selected' : '' }}>Có</option>
                                        <option value="0" {{ !old('dmca_badge', $config['dmca_badge'] ?? true) ? 'selected' : '' }}>Không</option>
                                    </select>
                                </div>
                                <!-- SSL Badge -->
                                <div>
                                    <label for="ssl-badge" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-lock mr-1 text-primary"></i>
                                        Hiển thị SSL Badge
                                    </label>
                                    <select id="ssl-badge" name="ssl_badge" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                                        <option value="1" {{ old('ssl_badge', $config['ssl_badge'] ?? true) ? 'selected' : '' }}>Có</option>
                                        <option value="0" {{ !old('ssl_badge', $config['ssl_badge'] ?? true) ? 'selected' : '' }}>Không</option>
                                    </select>
                                </div>
                                <!-- Government Verification URL -->
                                <div>
                                    <label for="government-verification-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-university mr-1 text-primary"></i>
                                        Link xác thực Bộ TT&TT
                                    </label>
                                    <input type="text" id="government-verification-url" name="government_verification_url" value="{{ old('government_verification_url', $config['government_verification_url'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="URL xác thực">
                                </div>
                                <!-- Mobile App iOS -->
                                <div>
                                    <label for="mobile-app-ios" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fab fa-apple mr-1 text-primary"></i>
                                        Link App iOS
                                    </label>
                                    <input type="text" id="mobile-app-ios" name="mobile_app_ios" value="{{ old('mobile_app_ios', $config['mobile_app_ios'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Link App Store">
                                </div>
                                <!-- Mobile App Android -->
                                <div>
                                    <label for="mobile-app-android" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fab fa-android mr-1 text-primary"></i>
                                        Link App Android
                                    </label>
                                    <input type="text" id="mobile-app-android" name="mobile_app_android" value="{{ old('mobile_app_android', $config['mobile_app_android'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Link Google Play">
                                </div>
                                <!-- Các link nhanh -->
                                <div>
                                    <label for="about-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-info-circle mr-1 text-primary"></i>
                                        Link Giới thiệu
                                    </label>
                                    <input type="text" id="about-url" name="about_url" value="{{ old('about_url', $config['about_url'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Link giới thiệu">
                                </div>
                                <div>
                                    <label for="terms-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-file-contract mr-1 text-primary"></i>
                                        Link Điều khoản sử dụng
                                    </label>
                                    <input type="text" id="terms-url" name="terms_url" value="{{ old('terms_url', $config['terms_url'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Link điều khoản">
                                </div>
                                <div>
                                    <label for="privacy-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user-secret mr-1 text-primary"></i>
                                        Link Chính sách bảo mật
                                    </label>
                                    <input type="text" id="privacy-url" name="privacy_url" value="{{ old('privacy_url', $config['privacy_url'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Link chính sách bảo mật">
                                </div>
                                <div>
                                    <label for="advertising-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-bullhorn mr-1 text-primary"></i>
                                        Link Quảng cáo
                                    </label>
                                    <input type="text" id="advertising-url" name="advertising_url" value="{{ old('advertising_url', $config['advertising_url'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Link quảng cáo">
                                </div>
                                <div>
                                    <label for="careers-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-briefcase mr-1 text-primary"></i>
                                        Link Tuyển dụng
                                    </label>
                                    <input type="text" id="careers-url" name="careers_url" value="{{ old('careers_url', $config['careers_url'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Link tuyển dụng">
                                </div>
                                <div>
                                    <label for="contact-url" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-envelope mr-1 text-primary"></i>
                                        Link Liên hệ
                                    </label>
                                    <input type="text" id="contact-url" name="contact_url" value="{{ old('contact_url', $config['contact_url'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Link liên hệ">
                                </div>
                                <!-- Social Instagram -->
                                <div>
                                    <label for="social-instagram" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fab fa-instagram mr-1 text-primary"></i>
                                        Instagram
                                    </label>
                                    <input type="text" id="social-instagram" name="social_instagram" value="{{ old('social_instagram', $config['social_instagram'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Link Instagram">
                                </div>
                                <!-- Social TikTok -->
                                <div>
                                    <label for="social-tiktok" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fab fa-tiktok mr-1 text-primary"></i>
                                        TikTok
                                    </label>
                                    <input type="text" id="social-tiktok" name="social_tiktok" value="{{ old('social_tiktok', $config['social_tiktok'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Link TikTok">
                                </div>
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="company-address" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-map-marker-alt mr-1 text-primary"></i>
                                    Địa chỉ công ty *
                                </label>
                                <textarea id="company-address" name="company_address" rows="3" required class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Nhập địa chỉ đầy đủ của công ty">{{ old('company_address', $config['company_address'] ?? '') }}</textarea>
                                @error('company_address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Email Template Tab -->
                <div id="content-email-template" class="tab-content hidden">
                    <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-lg font-medium text-gray-900">
                                <i class="fas fa-envelope-open-text mr-2 text-primary"></i>
                                Cấu hình template email
                            </h2>
                            <p class="mt-1 text-sm text-gray-500">Thiết lập mẫu email gửi tự động</p>
                        </div>

                        <div class="p-6 space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Sender Name -->
                                <div>
                                    <label for="sender-name" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-user mr-1 text-primary"></i>
                                        Tên người gửi *
                                    </label>
                                    <input type="text" id="sender-name" name="sender_name" value="{{ old('sender_name', $config['sender_name'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                        placeholder="Tên hiển thị khi gửi email">
                                    @error('sender_name')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Sender Email -->
                                <div>
                                    <label for="sender-email" class="block text-sm font-medium text-gray-700 mb-2">
                                        <i class="fas fa-at mr-1 text-primary"></i>
                                        Email người gửi *
                                    </label>
                                    <input type="email" id="sender-email" name="sender_email" value="{{ old('sender_email', $config['sender_email'] ?? '') }}"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="noreply@company.com">
                                    @error('sender_email')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- SMTP Configuration Section -->
                            <div class="bg-blue-50 rounded-lg p-4 mb-6">
                                <h3 class="text-md font-medium text-gray-900 mb-4">
                                    <i class="fas fa-server mr-2 text-primary"></i>
                                    Cấu hình SMTP
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- Mail Driver -->
                                    <div>
                                        <label for="mail-driver" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-cog mr-1 text-primary"></i>
                                            Mail Driver *
                                        </label>
                                        <select id="mail-driver" name="mail_driver" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                                            <option value="smtp" {{ old('mail_driver', $config['mail_driver'] ?? '') == 'smtp' ? 'selected' : '' }}>SMTP</option>
                                            <option value="sendmail" {{ old('mail_driver', $config['mail_driver'] ?? '') == 'sendmail' ? 'selected' : '' }}>Sendmail</option>
                                            <option value="mailgun" {{ old('mail_driver', $config['mail_driver'] ?? '') == 'mailgun' ? 'selected' : '' }}>Mailgun</option>
                                        </select>
                                        @error('mail_driver')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- SMTP Host -->
                                    <div>
                                        <label for="smtp-host" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-server mr-1 text-primary"></i>
                                            SMTP Host *
                                        </label>
                                        <input type="text" id="smtp-host" name="smtp_host" value="{{ old('smtp_host', $config['smtp_host'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                            placeholder="smtp.gmail.com">
                                        @error('smtp_host')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- SMTP Port -->
                                    <div>
                                        <label for="smtp-port" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-plug mr-1 text-primary"></i>
                                            SMTP Port *
                                        </label>
                                        <input type="number" id="smtp-port" name="smtp_port" value="{{ old('smtp_port', $config['smtp_port'] ?? '') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary"
                                            placeholder="587">
                                        @error('smtp_port')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- SMTP Encryption -->
                                    <div>
                                        <label for="smtp-encryption" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-shield-alt mr-1 text-primary"></i>
                                            Mã hóa *
                                        </label>
                                        <select id="smtp-encryption" name="smtp_encryption" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                                            <option value="">Không mã hóa</option>
                                            <option value="tls" {{ old('smtp_encryption', $config['smtp_encryption'] ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                                            <option value="ssl" {{ old('smtp_encryption', $config['smtp_encryption'] ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                        </select>
                                        @error('smtp_encryption')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- SMTP Username -->
                                    <div>
                                        <label for="smtp-username" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-user-circle mr-1 text-primary"></i>
                                            SMTP Username *
                                        </label>
                                        <input type="text" id="smtp-username" name="smtp_username" value="{{ old('smtp_username', $config['smtp_username'] ?? '') }}"
                                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="your-email@gmail.com">
                                        @error('smtp_username')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- SMTP Password -->
                                    <div>
                                        <label for="smtp-password" class="block text-sm font-medium text-gray-700 mb-2">
                                            <i class="fas fa-key mr-1 text-primary"></i>
                                            SMTP Password *
                                        </label>
                                        <div class="relative">
                                            <input type="password" id="smtp-password" name="smtp_password" value="{{ old('smtp_password', $config['smtp_password'] ?? '') }}"
                                                class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="••••••••••••">
                                            <button type="button" class="absolute inset-y-0 right-0 pr-3 flex items-center" onclick="togglePassword('smtp-password')">
                                                <i class="fas fa-eye text-gray-400" id="smtp-password-icon"></i>
                                            </button>
                                        </div>
                                        @error('smtp_password')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                        <p class="mt-1 text-xs text-gray-500">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            Với Gmail, sử dụng App Password thay vì mật khẩu thường
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Email Subject -->
                            <div>
                                <label for="email-subject" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-heading mr-1 text-primary"></i>
                                    Chủ đề email *
                                </label>
                                <input type="text" id="email-subject" name="email_subject" value="{{ old('email_subject', $config['email_subject'] ?? '') }}"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary" placeholder="Chủ đề email mặc định">
                                @error('email_subject')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email Content -->
                            <div>
                                <label for="email-content" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-edit mr-1 text-primary"></i>
                                    Nội dung email *
                                </label>
                                <div class="border border-gray-300 rounded-md">
                                    <!-- Toolbar -->
                                    <div class="flex items-center space-x-2 p-3 border-b border-gray-200 bg-gray-50">
                                        <button type="button" class="toolbar-btn" data-action="bold">
                                            <i class="fas fa-bold"></i>
                                        </button>
                                        <button type="button" class="toolbar-btn" data-action="italic">
                                            <i class="fas fa-italic"></i>
                                        </button>
                                        <button type="button" class="toolbar-btn" data-action="underline">
                                            <i class="fas fa-underline"></i>
                                        </button>
                                        <div class="w-px h-6 bg-gray-300"></div>
                                        <button type="button" class="toolbar-btn" data-action="insertUnorderedList">
                                            <i class="fas fa-list-ul"></i>
                                        </button>
                                        <button type="button" class="toolbar-btn" data-action="insertOrderedList">
                                            <i class="fas fa-list-ol"></i>
                                        </button>
                                        <div class="w-px h-6 bg-gray-300"></div>
                                        <button type="button" class="toolbar-btn" data-action="createLink">
                                            <i class="fas fa-link"></i>
                                        </button>
                                    </div>
                                    <!-- Editor -->
                                    <div id="email-editor" contenteditable="true" class="min-h-[200px] p-4 focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Nhập nội dung email...">
                                        {!! old('email_content', $config['email_content'] ?? '') ?: '<p>Xin chào,</p><p>Cảm ơn bạn đã liên hệ với chúng tôi.</p><p>Trân trọng,<br>Đội ngũ hỗ trợ</p>' !!}
                                    </div>
                                    <input type="hidden" id="email-content-input" name="email_content" value="{{ old('email_content', $config['email_content'] ?? '') }}">
                                    @error('email_content')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <p class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Bạn có thể sử dụng các biến: {name}, {email}, {phone}, {message}
                                </p>
                            </div>

                            <!-- Preview Section -->
                            <div class="bg-gray-50 rounded-lg p-4">
                                <h3 class="text-sm font-medium text-gray-900 mb-3">
                                    <i class="fas fa-eye mr-1 text-primary"></i>
                                    Xem trước email
                                </h3>
                                <div id="email-preview" class="bg-white border border-gray-200 rounded p-4 min-h-[100px]">
                                    <div class="text-sm text-gray-500 mb-2">
                                        <strong>Từ:</strong> <span id="preview-sender"></span><br>
                                        <strong>Chủ đề:</strong> <span id="preview-subject"></span>
                                    </div>
                                    <hr class="my-3">
                                    <div id="preview-content" class="text-sm"></div>
                                </div>
                            </div>

                            <!-- Test Buttons -->
                            <div class="flex space-x-3">
                                <button type="button" id="test-connection-btn" class="px-4 py-2 border border-green-600 text-green-600 rounded-md text-sm font-medium hover:bg-green-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-green-600">
                                    <i class="fas fa-wifi mr-2"></i>
                                    Kiểm tra kết nối
                                </button>
                                <button type="button" id="test-email-btn" class="px-4 py-2 border border-blue-600 text-blue-600 rounded-md text-sm font-medium hover:bg-blue-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-600">
                                    <i class="fas fa-paper-plane mr-2"></i>
                                    Gửi email thử
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200 mt-6">
                    <button type="button" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary">
                        Hủy bỏ
                    </button>
                    <button type="submit" class="px-4 py-2 bg-primary text-white rounded-md text-sm font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-primary">
                        <i class="fas fa-save mr-2"></i>
                        Lưu cấu hình
                    </button>
                </div>
            </form>
        </div>

        <!-- Logo File Manager Modal -->
        <div id="logo-file-manager-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-2/3 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-medium text-gray-900">
                            <i class="fas fa-folder-open mr-2 text-blue-500"></i>
                            Chọn ảnh từ thư viện
                        </h3>
                        <button type="button" id="close-logo-manager" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>

                    <!-- Breadcrumb -->
                    <div class="mb-4 p-2 bg-gray-100 rounded text-sm">
                        <span id="logo-breadcrumb">🏠 Home</span>
                    </div>

                    <!-- Loading -->
                    <div id="files-loading" class="text-center py-8 hidden">
                        <i class="fas fa-spinner fa-spin text-2xl text-blue-500"></i>
                        <div class="mt-2">Đang tải...</div>
                    </div>

                    <!-- Files Container -->
                    <div id="files-container" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4 max-h-96 overflow-y-auto border border-gray-300 rounded-lg p-4">
                        <!-- Files will be loaded here -->
                    </div>

                    <!-- Selected File Info -->
                    <div id="selected-logo-info" class="hidden mt-4 p-4 bg-blue-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <img id="selected-logo-preview" src="" alt="Preview" class="w-16 h-16 object-cover rounded border">
                            <div>
                                <h4 id="selected-logo-name" class="font-semibold text-gray-900"></h4>
                                <p class="text-sm text-gray-500">Ảnh đã chọn</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3 mt-4">
                        <button type="button" id="cancel-logo-select" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Hủy bỏ
                        </button>
                        <button type="button" id="confirm-logo-select" class="px-4 py-2 bg-blue-500 text-white rounded-md text-sm font-medium hover:bg-blue-600" disabled>
                            Chọn ảnh này
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script type="module">
        // Tab switching functionality
        $(function() {
            // Tab switching
            $('.tab-button').on('click', function() {
                const targetId = this.id.replace('tab-', 'content-');

                // Remove active class from all tabs
                $('.tab-button').removeClass('active');
                $('.tab-content').addClass('hidden');

                // Add active class to clicked tab
                $(this).addClass('active');
                $('#' + targetId).removeClass('hidden');
            });

            // Logo preview functionality - updated to use hidden input
            const logoInput = $('#company-logo-path');
            const logoPreview = $('#logo-preview');

            // Email editor functionality
            $('.toolbar-btn').on('click', function(e) {
                e.preventDefault();
                const action = $(this).data('action');

                if (action === 'createLink') {
                    const url = prompt('Nhập URL:');
                    if (url) {
                        document.execCommand(action, false, url);
                    }
                } else {
                    document.execCommand(action, false, null);
                }
                $('#email-editor').focus();
            });

            // Email preview functionality
            function updateEmailPreview() {
                const senderName = $('#sender-name').val() || 'Tên người gửi';
                const senderEmail = $('#sender-email').val() || 'email@company.com';
                const subject = $('#email-subject').val() || 'Chủ đề email';
                const content = $('#email-editor').html();

                $('#preview-sender').text(`${senderName} <${senderEmail}>`);
                $('#preview-subject').text(subject);
                $('#preview-content').html(content);
            }

            // Update preview on input change
            $('#sender-name, #sender-email, #email-subject').on('input', updateEmailPreview);

            $('#email-editor').on('input', function() {
                updateEmailPreview();
                // Sync content to hidden input
                $('#email-content-input').val($(this).html());
            });

            // Initialize preview
            updateEmailPreview();

            // Toggle password visibility
            window.togglePassword = function(inputId) {
                const input = $('#' + inputId);
                const icon = $('#' + inputId + '-icon');

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            };

            // Toggle SMTP fields based on mail driver
            const mailDriverSelect = $('#mail-driver');

            function toggleSmtpFields() {
                const isSmtp = mailDriverSelect.val() === 'smtp';
                $('#smtp-host, #smtp-port, #smtp-username, #smtp-password, #smtp-encryption').each(function() {
                    const container = $(this).closest('div');
                    if (isSmtp) {
                        container.show();
                        $(this).attr('required', 'required');
                    } else {
                        container.hide();
                        $(this).removeAttr('required');
                    }
                });
            }

            mailDriverSelect.on('change', toggleSmtpFields);
            toggleSmtpFields(); // Initialize on page load

            // Form submissions - sync editor content before submit
            $('#config-form').on('submit', function(e) {
                // Sync editor content to hidden input before submit
                $('#email-content-input').val($('#email-editor').html());
            });

            // Test connection functionality
            $('#test-connection-btn').on('click', async function() {
                const btn = $(this);
                const originalText = btn.html();

                btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Đang kiểm tra...').prop('disabled', true);

                try {
                    const response = await $.ajax({
                        url: '{{ route('admin.config.test-connection') }}',
                        method: 'POST',
                        data: {
                            _token: $('[name="_token"]').val(),
                            smtp_host: $('#smtp-host').val(),
                            smtp_port: $('#smtp-port').val(),
                            smtp_username: $('#smtp-username').val(),
                            smtp_password: $('#smtp-password').val(),
                            smtp_encryption: $('#smtp-encryption').val()
                        }
                    });

                    if (response.success) {
                        showToast('Kết nối SMTP thành công!', 'success');
                    } else {
                        showToast('Kết nối thất bại: ' + response.message, 'error');
                    }
                } catch (error) {
                    showToast('Có lỗi xảy ra khi kiểm tra kết nối', 'error');
                } finally {
                    btn.html(originalText).prop('disabled', false);
                }
            });

            // Test email functionality
            $('#test-email-btn').on('click', async function() {
                const email = prompt('Nhập email để gửi thử:');
                if (!email) return;

                const btn = $(this);
                const originalText = btn.html();

                btn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Đang gửi...').prop('disabled', true);

                try {
                    const response = await $.ajax({
                        url: '{{ route('admin.config.test-email') }}',
                        method: 'POST',
                        data: {
                            _token: $('[name="_token"]').val(),
                            test_email: email,
                            sender_name: $('#sender-name').val(),
                            sender_email: $('#sender-email').val(),
                            email_subject: $('#email-subject').val(),
                            email_content: $('#email-editor').html()
                        }
                    });

                    if (response.success) {
                        showToast('Email thử đã được gửi thành công đến ' + email, 'success');
                    } else {
                        showToast('Gửi email thất bại: ' + response.message, 'error');
                    }
                } catch (error) {
                    showToast('Có lỗi xảy ra khi gửi email', 'error');
                } finally {
                    btn.html(originalText).prop('disabled', false);
                }
            });

            // File Manager functionality for logo selection
            $('#select-logo-btn').on('click', function() {
                openLogoFileManager();
            });

            // Open Logo File Manager Modal
            function openLogoFileManager() {
                $('#logo-file-manager-modal').removeClass('hidden');
                loadFiles('');
            }

            // Close Logo File Manager Modal
            function closeLogoFileManager() {
                $('#logo-file-manager-modal').addClass('hidden');
                selectedFileData = null;
            }

            let selectedFileData = null;
            let currentPath = '';

            // Load files via AJAX
            async function loadFiles(path) {
                currentPath = path;
                const $loadingDiv = $('#files-loading');
                const $filesContainer = $('#files-container');

                $loadingDiv.removeClass('hidden');
                $filesContainer.empty();

                try {
                    const response = await $.ajax({
                        url: '{{ route('admin.file-manager.index') }}',
                        method: 'GET',
                        data: {
                            path: path
                        },
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    });

                    // Update breadcrumb
                    updateBreadcrumb(path);

                    // Render files
                    if (!response.files || response.files.length === 0) {
                        $filesContainer.html('<div class="text-center py-8 text-gray-500">Không có file nào</div>');
                    } else {
                        $.each(response.files, function(index, file) {
                            if (file.type === 'dir') {
                                renderFolder(file.name, file.path);
                            } else if (file.isImage) {
                                renderImageFile(file.name, file.path);
                            }
                        });
                    }
                } catch (error) {
                    console.error('Error loading files:', error);
                    $filesContainer.html('<div class="text-center py-8 text-red-500">Lỗi tải files</div>');
                } finally {
                    $loadingDiv.addClass('hidden');
                }
            }

            // Update breadcrumb
            function updateBreadcrumb(path) {
                const $breadcrumb = $('#logo-breadcrumb');
                const parts = path ? path.split('/') : [];

                let html = '<button onclick="loadFiles(\'\')">🏠 Home</button>';
                let currentPath = '';

                $.each(parts, function(index, part) {
                    currentPath += (index > 0 ? '/' : '') + part;
                    html += ` / <button onclick="loadFiles('${currentPath}')">${part}</button>`;
                });

                $breadcrumb.html(html);
            }

            // Render folder
            function renderFolder(name, path) {
                const $filesContainer = $('#files-container');
                const $div = $('<div>').addClass('p-3 border rounded cursor-pointer hover:bg-gray-50').html(`
                    <div class="text-center">
                        <i class="fas fa-folder text-yellow-500 text-2xl mb-2"></i>
                        <div class="text-sm">${name}</div>
                    </div>
                `).on('click', function() {
                    loadFiles(path);
                });
                $filesContainer.append($div);
            }

            // Render image file
            function renderImageFile(name, path) {
                const $filesContainer = $('#files-container');
                const $div = $('<div>').addClass('p-3 border rounded cursor-pointer hover:bg-blue-50 file-select-item').html(`
                    <div class="text-center">
                        <img src="{{ asset('uploads/') }}/${path}" alt="${name}" class="w-16 h-16 mx-auto object-cover rounded mb-2">
                        <div class="text-xs">${name}</div>
                    </div>
                `).on('click', function() {
                    selectFile(name, path, $(this));
                });
                $filesContainer.append($div);
            }

            // Select file
            function selectFile(name, path, $element) {
                selectedFileData = {
                    name,
                    path
                };

                // Remove previous selection
                $('.file-select-item').removeClass('border-blue-500 bg-blue-50');

                // Highlight selected
                $element.addClass('border-blue-500 bg-blue-50');

                // Enable confirm button
                $('#confirm-logo-select').prop('disabled', false);

                // Show selected info
                $('#selected-logo-info').removeClass('hidden');
                $('#selected-logo-name').text(name);
                $('#selected-logo-preview').attr('src', `{{ asset('uploads/') }}/${path}`);
            }

            // Favicon File Manager
            $('#select-favicon-btn').on('click', function() {
                window._selectingFavicon = true;
                openLogoFileManager();
            });

            // Khi chọn file xong
            $('#confirm-logo-select').on('click', function() {
                if (selectedFileData) {
                    if (window._selectingFavicon) {
                        $('#site-favicon-path').val(selectedFileData.path);
                        $('#favicon-preview').html(`<img src="{{ asset('uploads/') }}/${selectedFileData.path}" alt="Favicon" class="w-full h-full object-cover rounded">`);
                        $('#remove-favicon-btn').show();
                        window._selectingFavicon = false;
                        closeLogoFileManager();
                        showToast('Favicon đã được cập nhật thành công!', 'success');
                        return;
                    }
                    // ... logic chọn logo như cũ
                    $('#company-logo-path').val(selectedFileData.path);
                    $('#logo-preview').html(`<img src="{{ asset('uploads/') }}/${selectedFileData.path}" alt="Logo" class="w-full h-full object-cover rounded">`);
                    $('#remove-logo-btn').show();
                    closeLogoFileManager();
                    showToast('Logo đã được cập nhật thành công!', 'success');
                }
            });

            // Xóa favicon
            $('#remove-favicon-btn').on('click', function() {
                if (confirm('Bạn có chắc chắn muốn xóa favicon không?')) {
                    $('#site-favicon-path').val('');
                    $('#favicon-preview').html('<i class="fas fa-star text-gray-400"></i>');
                    $(this).hide();
                    showToast('Favicon đã được xóa thành công!', 'success');
                }
            });

            // Toast notification
            function showToast(message, type = 'success') {
                // Remove any existing toasts
                $('.toast-notification').remove();

                // Create new toast
                const $toast = $('<div>').addClass(`toast-notification fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'} text-white`).html(`
                    <div class="flex items-center">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'} mr-2"></i>
                        <span>${message}</span>
                    </div>
                `);

                $('body').append($toast);

                // Show toast
                setTimeout(() => {
                    $toast.removeClass('translate-x-full');
                }, 100);

                // Hide toast
                setTimeout(() => {
                    $toast.addClass('translate-x-full');
                    setTimeout(() => $toast.remove(), 300);
                }, 5000);
            }

            // Make functions available globally for onclick handlers
            window.loadFiles = loadFiles;
            window.showToast = showToast;
        });

        $(document).ready(function() {
            // Đóng modal khi nhấn nút Hủy hoặc dấu X
            $('#cancel-logo-select, #close-logo-manager').on('click', function() {
                $('#logo-file-manager-modal').addClass('hidden');
            });
        });
    </script>
@endsection
