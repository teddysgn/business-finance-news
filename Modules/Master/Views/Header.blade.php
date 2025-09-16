<header class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200 shadow-sm">
    <!-- Top bar with logo and search -->
    <div class="container px-4 py-3 mx-auto">
        <div class="flex items-center justify-between">
            <!-- Logo -->
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}" class="flex items-center">
                    @if ($master['site']['logo'])
                        <img src="{{ route('uploads', $master['site']['logo']) }}" alt="{{ $master['site']['name'] }}" class="w-10 h-10 mr-2">
                    @else
                        <i class="mr-2 text-3xl fas fa-newspaper text-primary-600"></i>
                    @endif
                    <div>
                        <span class="block text-2xl leading-none text-gray-800 font-InterSemiBold">{{ $master['site']['name'] }}</span>
                        <span class="text-xs text-gray-500">{{ $master['site']['description'] }}</span>
                    </div>
                </a>
            </div>

            <!-- Search and User Actions - Hidden on mobile -->
            <div class="items-center hidden space-x-4 md:flex">
                <!-- Search -->
                <div class="relative">
                    <form action="{{ route('news') }}" method="GET" class="relative">
                        <input type="text" name="search" placeholder="Tìm kiếm..." value="{{ request('search') }}" class="w-64 py-2 pl-10 pr-4 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                        <button type="submit" class="absolute text-gray-400 transform -translate-y-1/2 left-3 top-1/2 hover:text-gray-600">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>

                <!-- Weather -->
                <div class="flex items-center text-sm text-gray-600 weather-info">
                    <i class="mr-1 text-gray-400 fas fa-spinner fa-spin"></i>
                    <span class="text-gray-500">Đang tải...</span>
                </div>

                <!-- Dark Mode Toggle -->
                {{-- <button id="dark-mode-toggle" class="p-2 rounded-full hover:bg-gray-100 focus:outline-none">
                    <i class="text-gray-600 fas fa-moon"></i>
                </button> --}}

                <!-- User Actions -->
                <div class="flex items-center space-x-2">
                    @auth
                        <div class="relative" id="user-dropdown">
                            <button id="user-dropdown-toggle" class="flex items-center space-x-2 text-sm text-gray-600 transition-colors hover:text-primary-600">
                                <img src="{{ auth()->user()->avatar ? route('uploads', auth()->user()->avatar) : route('uploads', 'images/default-avatar.svg') }}" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                                <span>{{ auth()->user()->full_name ?? (auth()->user()->name ?? auth()->user()->username) }}</span>
                                <i class="text-xs transition-transform duration-200 fas fa-chevron-down" id="dropdown-arrow"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="user-dropdown-menu" class="absolute right-0 z-50 hidden w-48 py-1 mt-2 bg-white border border-gray-200 rounded-md shadow-lg">
                                <a href="{{ route('user.profile') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100">
                                    <i class="mr-2 text-gray-400 fas fa-user"></i>
                                    Thông tin cá nhân
                                </a>
                                @if (auth()->user()->is_admin)
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 transition-colors hover:bg-gray-100">
                                        <i class="mr-2 text-gray-400 fas fa-cog"></i>
                                        Quản trị hệ thống
                                    </a>
                                @endif
                                <div class="border-t border-gray-100"></div>
                                <form method="POST" action="{{ route('logout') }}" class="block">
                                    @csrf
                                    <button type="submit" class="w-full px-4 py-2 text-sm text-left text-gray-700 transition-colors hover:bg-gray-100">
                                        <i class="mr-2 text-gray-400 fas fa-sign-out-alt"></i>
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 text-sm transition-colors font-InterMedium text-primary-600 hover:text-primary-700">Đăng nhập</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 text-sm text-white transition-colors rounded-md font-InterMedium bg-primary-600 hover:bg-primary-700">Đăng ký</a>
                    @endauth
                </div>
            </div>

            <!-- Mobile menu button -->
            <button class="p-2 rounded-md md:hidden focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary-500" id="mobile-menu-button">
                <i class="text-gray-600 fas fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- Mobile search - visible only on mobile -->
    <div class="px-4 py-2 border-t border-gray-200 md:hidden">
        <div class="relative">
            <form action="{{ route('news') }}" method="GET">
                <input type="text" name="search" placeholder="Tìm kiếm..." value="{{ request('search') }}" class="w-full py-2 pl-10 pr-4 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                <button type="submit" class="absolute text-gray-400 transform -translate-y-1/2 left-3 top-1/2">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Enhanced Categories Slider -->
    <div class="relative bg-white border-t border-gray-200">
        <!-- Left scroll button -->
        <button id="scroll-left" class="absolute z-20 flex items-center justify-center w-8 h-8 transform -translate-y-1/2 bg-white rounded-full shadow-md scroll-btn left-2 top-1/2">
            <i class="text-sm text-gray-600 fas fa-chevron-left"></i>
        </button>

        <!-- Left fade indicator -->
        <div id="fade-left" class="absolute top-0 bottom-0 left-0 z-10 w-12 opacity-0 pointer-events-none fade-left"></div>

        <!-- Scrollable categories container -->
        <div class="container relative px-4 mx-auto">
            <div id="categories-slider" class="flex items-center py-3 space-x-6 overflow-x-auto scrollbar-hide smooth-scroll drag-cursor">
                <!-- Home link -->
                <a href="{{ route('home') }}" class="category-item {{ request()->routeIs('home') ? 'active text-primary-600' : 'text-gray-600 hover:text-primary-600' }} whitespace-nowrap font-InterMedium px-3 py-1 rounded-md hover:bg-gray-50">
                    Trang chủ
                </a>

                <!-- All News link -->
                <a href="{{ route('news.charts') }}" class="category-item {{ request()->routeIs('news.charts') ? 'active text-primary-600' : 'text-gray-600 hover:text-primary-600' }} whitespace-nowrap font-InterMedium px-3 py-1 rounded-md hover:bg-gray-50">
                    Biểu đồ thị trường
                </a>

                <!-- Dynamic Categories -->
                @foreach ($master['categories'] as $category)
                    <a href="{{ route('news.category', $category->friendly_link) }}"
                        class="category-item {{ request()->route('category_slug') === $category->friendly_link ? 'active text-primary-600' : 'text-gray-600 hover:text-primary-600' }} whitespace-nowrap font-InterMedium px-3 py-1 rounded-md hover:bg-gray-50">
                        {{ $category->title }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Right fade indicator -->
        <div id="fade-right" class="absolute top-0 bottom-0 right-0 z-10 w-12 pointer-events-none fade-right"></div>

        <!-- Right scroll button -->
        <button id="scroll-right" class="absolute z-20 flex items-center justify-center visible w-8 h-8 transform -translate-y-1/2 bg-white rounded-full shadow-md scroll-btn right-2 top-1/2">
            <i class="text-sm text-gray-600 fas fa-chevron-right"></i>
        </button>
    </div>

    <!-- Mobile menu (hidden by default) -->
    <div class="hidden bg-white border-t border-gray-200 md:hidden" id="mobile-menu">
        <div class="px-4 py-3 space-y-1">
            <!-- Weather and Dark Mode -->
            <div class="flex items-center justify-between py-2">
                <span class="text-sm text-gray-600 mobile-weather-info">
                    <i class="mr-1 text-gray-400 fas fa-spinner fa-spin"></i>
                    <span class="text-gray-500">Đang tải...</span>
                </span>
                <button id="mobile-dark-mode-toggle" class="p-2 rounded-full hover:bg-gray-100 focus:outline-none">
                    <i class="text-gray-600 fas fa-moon"></i>
                </button>
            </div>

            <!-- Auth Links -->
            <div class="py-2 border-t border-gray-200">
                @auth
                    <div class="mb-2">
                        <div class="flex items-center py-2">
                            <img src="{{ auth()->user()->avatar ? route('uploads', auth()->user()->avatar) : route('uploads', 'images/default-avatar.svg') }}" alt="Avatar" class="w-8 h-8 mr-3 rounded-full">
                            <span class="text-base text-gray-800 font-InterMedium">{{ auth()->user()->full_name ?? (auth()->user()->name ?? auth()->user()->username) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('user.profile') }}" class="block py-2 text-base text-gray-600 transition-colors font-InterMedium hover:text-primary-600">
                        <i class="mr-2 fas fa-user"></i> Thông tin cá nhân
                    </a>
                    {{-- <a href="#" class="block py-2 text-base text-gray-600 transition-colors font-InterMedium hover:text-primary-600">
                        <i class="mr-2 fas fa-cog"></i> Cài đặt
                    </a> --}}
                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit" class="block w-full py-2 text-base text-left text-gray-600 transition-colors font-InterMedium hover:text-primary-600">
                            <i class="mr-2 fas fa-sign-out-alt"></i> Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-base text-gray-600 transition-colors font-InterMedium hover:text-primary-600">
                        <i class="mr-2 fas fa-sign-in-alt"></i> Đăng nhập
                    </a>
                    <a href="{{ route('register') }}" class="block py-2 text-base text-gray-600 transition-colors font-InterMedium hover:text-primary-600">
                        <i class="mr-2 fas fa-user-plus"></i> Đăng ký
                    </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<!-- Spacer to prevent content from being hidden behind fixed header -->
<div id="header-spacer" class="h-0"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // User dropdown functionality
        const userDropdown = document.getElementById('user-dropdown');
        const userDropdownToggle = document.getElementById('user-dropdown-toggle');
        const userDropdownMenu = document.getElementById('user-dropdown-menu');
        const dropdownArrow = document.getElementById('dropdown-arrow');

        if (userDropdownToggle && userDropdownMenu) {
            // Toggle dropdown on click
            userDropdownToggle.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const isHidden = userDropdownMenu.classList.contains('hidden');

                if (isHidden) {
                    userDropdownMenu.classList.remove('hidden');
                    dropdownArrow.style.transform = 'rotate(180deg)';
                } else {
                    userDropdownMenu.classList.add('hidden');
                    dropdownArrow.style.transform = 'rotate(0deg)';
                }
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!userDropdown.contains(e.target)) {
                    userDropdownMenu.classList.add('hidden');
                    dropdownArrow.style.transform = 'rotate(0deg)';
                }
            });

            // Close dropdown on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    userDropdownMenu.classList.add('hidden');
                    dropdownArrow.style.transform = 'rotate(0deg)';
                }
            });
        }
    });
</script>
