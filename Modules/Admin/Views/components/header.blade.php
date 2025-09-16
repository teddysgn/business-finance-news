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
                <h2 id="pageTitle" class="text-xl font-bold text-gray-800 lg:text-2xl">{{ $pageTitle ?? 'Dashboard' }}</h2>
                <p class="hidden text-sm text-gray-500 sm:block">{{ $pageDescription ?? 'Quản lý hệ thống' }}</p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="flex items-center space-x-2 lg:space-x-4">
            <!-- Search -->
            {{-- <div class="hidden md:block relative">
                <input type="text" placeholder="Tìm kiếm..." class="w-64 pl-10 pr-4 py-2 bg-gray-100 border-0 rounded-xl focus:outline-none focus:ring-2 focus:ring-primary focus:bg-white transition-all duration-200">
                <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
            </div>

            <!-- Mobile Search -->
            <button class="md:hidden p-2 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-xl transition-all duration-200">
                <i class="fas fa-search text-lg"></i>
            </button> --}}

            <!-- Notifications -->
            {{-- <div class="relative">
                <button id="notificationBtn" class="relative p-2 text-gray-600 transition-all duration-200 hover:text-primary hover:bg-gray-100 rounded-xl">
                    <i class="text-lg fas fa-bell"></i>
                    <span class="absolute flex items-center justify-center w-5 h-5 text-xs text-white rounded-full -top-1 -right-1 bg-error animate-pulse">3</span>
                </button>

                <!-- Notification Dropdown -->
                <div id="notificationDropdown" class="absolute right-0 z-50 hidden mt-2 overflow-hidden bg-white border border-gray-200 shadow-xl w-80 rounded-2xl">
                    <div class="p-4 text-white bg-gradient-to-r from-primary to-blue-600">
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold">Thông báo</h3>
                            <span class="px-2 py-1 text-xs rounded-full bg-white/20">3 mới</span>
                        </div>
                    </div>
                    <div class="overflow-y-auto max-h-64 custom-scrollbar">
                        <div class="p-4 transition-colors border-b border-gray-100 cursor-pointer hover:bg-gray-50">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-primary"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Có tin tức mới cần duyệt</p>
                                    <p class="mt-1 text-xs text-gray-500">5 phút trước</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 transition-colors border-b border-gray-100 cursor-pointer hover:bg-gray-50">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-warning"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Bình luận mới cần kiểm duyệt</p>
                                    <p class="mt-1 text-xs text-gray-500">10 phút trước</p>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 transition-colors cursor-pointer hover:bg-gray-50">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-2 h-2 mt-2 rounded-full bg-success"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Người dùng mới đăng ký</p>
                                    <p class="mt-1 text-xs text-gray-500">1 giờ trước</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 border-t border-gray-100 bg-gray-50">
                        <a href="#" class="text-sm font-medium text-primary hover:underline">Xem tất cả thông báo</a>
                    </div>
                </div>
            </div> --}}

            <!-- User Menu -->
            <div class="relative">
                <button id="userMenuBtn" class="flex items-center p-2 space-x-2 transition-all duration-200 hover:bg-gray-100 rounded-xl">
                    <img src="{{ auth()->user()->avatar ? route('uploads', auth()->user()->avatar) : asset('images/default-avatar.svg') }}" alt="Avatar" class="object-cover w-8 h-8 rounded-full ring-2 ring-gray-200">
                    <span class="hidden text-sm font-medium text-gray-700 md:block">{{ auth()->user()->full_name ?? 'Admin User' }}</span>
                    <i class="text-xs text-gray-500 fas fa-chevron-down"></i>
                </button>

                <!-- User Dropdown -->
                <div id="userDropdown" class="absolute right-0 z-50 hidden w-48 mt-2 overflow-hidden bg-white border border-gray-200 shadow-xl rounded-2xl">
                    <div class="p-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                        <p class="text-sm font-medium text-gray-800">{{ auth()->user()->full_name ?? 'Admin User' }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email ?? 'admin@example.com' }}</p>
                    </div>
                    <div class="py-2">
                        {{-- <a href="#profile" class="flex items-center px-4 py-3 space-x-3 text-sm text-gray-700 transition-colors hover:bg-gray-50">
                            <i class="w-4 text-gray-400 fas fa-user"></i>
                            <span>Hồ sơ</span>
                        </a>
                        <a href="#settings" class="flex items-center px-4 py-3 space-x-3 text-sm text-gray-700 transition-colors hover:bg-gray-50">
                            <i class="w-4 text-gray-400 fas fa-cog"></i>
                            <span>Cài đặt</span>
                        </a> --}}
                        <hr class="my-2 border-gray-200">
                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-3 space-x-3 text-sm transition-colors text-error hover:bg-red-50">
                                <i class="w-4 fas fa-sign-out-alt"></i>
                                <span>Đăng xuất</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
