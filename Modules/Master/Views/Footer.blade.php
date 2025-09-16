<footer class="bg-gray-50 text-gray-700 pt-12 pb-8 border-t border-gray-200">
    <div class="container mx-auto px-4">
        <!-- Top Footer -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 mb-8">
            <!-- About -->
            <div>
                <div class="flex items-center mb-4">
                    @if ($master['site']['logo'])
                        <img src="{{ route('uploads', $master['site']['logo']) }}" alt="{{ $master['site']['name'] }}" class="h-8 w-8 mr-2">
                    @else
                        <i class="fas fa-newspaper text-2xl text-primary-600 mr-2"></i>
                    @endif
                    <span class="text-xl font-bold text-gray-800">{{ $master['site']['name'] }}</span>
                </div>
                <p class="text-gray-600 mb-4">{{ $master['site']['description'] }}</p>
                <div class="flex space-x-4">
                    @if ($master['site']['facebook'])
                        <a href="{{ $master['site']['facebook'] }}" target="_blank" class="social-icon text-gray-500 hover:text-primary-600" title="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                    @endif
                    @if ($master['site']['twitter'])
                        <a href="{{ $master['site']['twitter'] }}" target="_blank" class="social-icon text-gray-500 hover:text-primary-600" title="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                    @endif
                    @if ($master['site']['youtube'])
                        <a href="{{ $master['site']['youtube'] }}" target="_blank" class="social-icon text-gray-500 hover:text-primary-600" title="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    @endif
                    @if ($master['settings']['social_instagram'] ?? '')
                        <a href="{{ $master['settings']['social_instagram'] }}" target="_blank" class="social-icon text-gray-500 hover:text-primary-600" title="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                    @endif
                    @if ($master['settings']['social_tiktok'] ?? '')
                        <a href="{{ $master['settings']['social_tiktok'] }}" target="_blank" class="social-icon text-gray-500 hover:text-primary-600" title="TikTok">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Contact Info -->
            <div>
                <h3 class="text-lg font-semibold mb-4 border-b border-gray-300 pb-2 text-gray-800">Liên hệ</h3>
                <ul class="space-y-3 text-gray-600">
                    @if ($master['site']['address'])
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mt-1 mr-3 text-primary-600"></i>
                            <span>{{ $master['site']['address'] }}</span>
                        </li>
                    @endif
                    @if ($master['site']['phone'])
                        <li class="flex items-center">
                            <i class="fas fa-phone-alt mr-3 text-primary-600"></i>
                            <span>{{ $master['site']['phone'] }}@if ($master['settings']['contact_fax'] ?? '')
                                    - Fax: {{ $master['settings']['contact_fax'] }}
                                @endif
                            </span>
                        </li>
                    @endif
                    @if ($master['site']['email'])
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-primary-600"></i>
                            <a href="mailto:{{ $master['site']['email'] }}" class="hover:text-primary-600">{{ $master['site']['email'] }}</a>
                        </li>
                    @endif
                    @if ($master['settings']['contact_hotline'] ?? '')
                        <li class="flex items-center">
                            <i class="fas fa-headset mr-3 text-primary-600"></i>
                            <span>Đường dây nóng: {{ $master['settings']['contact_hotline'] }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Management -->
            <div>
                <h3 class="text-lg font-semibold mb-4 border-b border-gray-300 pb-2 text-gray-800">Người chịu trách nhiệm</h3>
                <ul class="space-y-3 text-gray-600">
                    @if ($master['settings']['editor_in_chief'] ?? '')
                        <li>
                            <span class="font-medium text-gray-800">Tổng Biên tập:</span>
                            <span>{{ $master['settings']['editor_in_chief'] }}</span>
                        </li>
                    @endif
                    @if ($master['settings']['deputy_editor_1'] ?? '')
                        <li>
                            <span class="font-medium text-gray-800">Phó Tổng Biên tập:</span>
                            <span>{{ $master['settings']['deputy_editor_1'] }}</span>
                        </li>
                    @endif
                    @if ($master['settings']['deputy_editor_2'] ?? '')
                        <li>
                            <span class="font-medium text-gray-800">Phó Tổng Biên tập:</span>
                            <span>{{ $master['settings']['deputy_editor_2'] }}</span>
                        </li>
                    @endif
                    @if ($master['settings']['license_number'] ?? '')
                        <li>
                            <span class="font-medium text-gray-800">Giấy phép số:</span>
                            <span>{{ $master['settings']['license_number'] }}</span>
                        </li>
                    @endif
                    @if ($master['settings']['license_date'] ?? '')
                        <li>
                            <span class="font-medium text-gray-800">Cấp ngày:</span>
                            <span>{{ $master['settings']['license_date'] }}</span>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Quick Links -->
            <div>
                <h3 class="text-lg font-semibold mb-4 border-b border-gray-300 pb-2 text-gray-800">Liên kết nhanh</h3>
                <ul class="space-y-2 text-gray-600">
                    <li>
                        <a href="{{ route('home') }}" class="footer-link hover:text-primary-600">Trang chủ</a>
                    </li>
                    <li>
                        <a href="{{ route('news') }}" class="footer-link hover:text-primary-600">Tin tức</a>
                    </li>
                    @foreach ($master['categories']->take(4) as $category)
                        <li>
                            <a href="{{ route('news.category', $category->friendly_link) }}" class="footer-link hover:text-primary-600">{{ $category->title }}</a>
                        </li>
                    @endforeach
                    @if ($master['settings']['about_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['about_url'] }}" class="footer-link hover:text-primary-600">Giới thiệu</a>
                        </li>
                    @endif
                    @if ($master['settings']['terms_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['terms_url'] }}" class="footer-link hover:text-primary-600">Điều khoản sử dụng</a>
                        </li>
                    @endif
                    @if ($master['settings']['privacy_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['privacy_url'] }}" class="footer-link hover:text-primary-600">Chính sách bảo mật</a>
                        </li>
                    @endif
                    @if ($master['settings']['advertising_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['advertising_url'] }}" class="footer-link hover:text-primary-600">Quảng cáo</a>
                        </li>
                    @endif
                    @if ($master['settings']['careers_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['careers_url'] }}" class="footer-link hover:text-primary-600">Tuyển dụng</a>
                        </li>
                    @endif
                    @if ($master['settings']['contact_url'] ?? '')
                        <li>
                            <a href="{{ $master['settings']['contact_url'] }}" class="footer-link hover:text-primary-600">Liên hệ</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <!-- Bottom Footer -->
        <div class="border-t border-gray-300 pt-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="text-gray-600 text-sm mb-4 md:mb-0">
                    <p>© {{ date('Y') }} {{ $master['site']['name'] }}. {{ $master['settings']['copyright_text'] ?? 'Ghi rõ nguồn "' . $master['site']['name'] . '" khi phát hành lại thông tin từ website này.' }}</p>
                    <p class="mt-1">{{ $master['settings']['copyright_disclaimer'] ?? 'Chỉ được phát hành lại thông tin từ website này sau khi có thỏa thuận bằng văn bản của báo.' }}</p>
                </div>
                <div class="flex items-center space-x-3">
                    @if ($master['settings']['dmca_badge'] ?? true)
                        <img src="https://placehold.co/120x40/e5e7eb/4b5563?text=DMCA+Protected" alt="DMCA Protected" class="h-8">
                    @endif
                    @if ($master['settings']['ssl_badge'] ?? true)
                        <img src="https://placehold.co/120x40/e5e7eb/4b5563?text=SSL+Secure" alt="SSL Secure" class="h-8">
                    @endif
                    @if ($master['settings']['government_verification_url'] ?? '')
                        <a href="{{ $master['settings']['government_verification_url'] }}" target="_blank">
                            <img src="https://placehold.co/120x40/e5e7eb/4b5563?text=Bộ+TT%26TT" alt="Bộ TT&TT" class="h-8">
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Mobile App Download (if configured) -->
        @if (($master['settings']['mobile_app_ios'] ?? '') || ($master['settings']['mobile_app_android'] ?? ''))
            <div class="border-t border-gray-300 pt-6 mt-6">
                <div class="text-center">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Tải ứng dụng {{ $master['site']['name'] }}</h4>
                    <div class="flex justify-center space-x-4">
                        @if ($master['settings']['mobile_app_ios'] ?? '')
                            <a href="{{ $master['settings']['mobile_app_ios'] }}" target="_blank" class="inline-block">
                                <img src="https://placehold.co/140x40/000000/FFFFFF?text=App+Store" alt="Download on App Store" class="h-10">
                            </a>
                        @endif
                        @if ($master['settings']['mobile_app_android'] ?? '')
                            <a href="{{ $master['settings']['mobile_app_android'] }}" target="_blank" class="inline-block">
                                <img src="https://placehold.co/140x40/000000/FFFFFF?text=Google+Play" alt="Get it on Google Play" class="h-10">
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Back to Top Button -->
    <button id="back-to-top" class="fixed bottom-6 right-6 bg-primary-600 text-white p-3 rounded-full shadow-lg hover:bg-primary-700 transition-all transform translate-y-20 opacity-0 z-50">
        <i class="fas fa-chevron-up"></i>
    </button>
</footer>

<script>
    // Back to Top functionality
    document.addEventListener('DOMContentLoaded', function() {
        const backToTopButton = document.getElementById('back-to-top');

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.remove('translate-y-20', 'opacity-0');
                backToTopButton.classList.add('translate-y-0', 'opacity-100');
            } else {
                backToTopButton.classList.add('translate-y-20', 'opacity-0');
                backToTopButton.classList.remove('translate-y-0', 'opacity-100');
            }
        });

        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    });
</script>
