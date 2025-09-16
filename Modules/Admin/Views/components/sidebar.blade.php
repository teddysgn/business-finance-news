<!-- Mobile Overlay -->
<div id="mobileOverlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden mobile-overlay"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar overflow-y-auto no-scroll-bar fixed left-0 top-0 z-50 h-full bg-white shadow-xl border-r border-gray-200 transform -translate-x-full lg:translate-x-0 w-64" data-collapsed="false">
    <!-- Sidebar Header -->
    <div class="flex items-center justify-between p-4 border-b border-gray-200 bg-gradient-to-r from-primary to-blue-600">
        <div class="flex items-center space-x-3 overflow-hidden">
            <div class="w-8 h-8 bg-white/20 backdrop-blur rounded-lg flex items-center justify-center flex-shrink-0">
                <i class="fas fa-cog text-white text-sm"></i>
            </div>
            <h1 class="sidebar-header-text text-xl font-bold text-white whitespace-nowrap transition-all duration-300">Admin Panel</h1>
        </div>
        <button id="closeSidebar" class="lg:hidden text-white/80 hover:text-white p-1 rounded">
            <i class="fas fa-times text-lg"></i>
        </button>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 p-4 custom-scrollbar overflow-y-auto">
        <ul class="space-y-2">
            @can('dashboard.view')
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-primary/10 text-primary' : '' }}" title="Dashboard">
                        <i class="fas fa-tachometer-alt {{ request()->routeIs('admin.dashboard') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Dashboard</span>
                    </a>
                </li>
            @endcan

            @can('config.view')
                <li>
                    <a href="{{ route('admin.config') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.config') ? 'bg-primary/10 text-primary' : '' }}" title="Cấu hình web">
                        <i class="fas fa-cogs {{ request()->routeIs('admin.config') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Cấu hình web</span>
                    </a>
                </li>
            @endcan
            @canany(['news.view', 'category.view'])
                <li class="dropdown">
                    <button class="dropdown-toggle nav-item group flex items-center justify-between w-full p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.news.*', 'admin.category.*', 'admin.tags.*') ? 'bg-primary/10 text-primary' : '' }}" title="Tin tức"
                        style="position: relative; overflow: hidden;">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-newspaper {{ request()->routeIs('admin.news.*', 'admin.category.*', 'admin.tags.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                            <span class="nav-text font-medium">Tin tức</span>
                        </div>
                        <i class="fas fa-chevron-down dropdown-arrow {{ request()->routeIs('admin.news.*', 'admin.category.*', 'admin.tags.*') ? 'text-primary' : 'text-gray-400' }} text-sm"></i>
                    </button>

                    <!-- Dropdown Menu -->
                    <div class="dropdown-menu mt-2 {{ request()->routeIs('admin.news.*', 'admin.category.*', 'admin.tags.*') ? '' : 'hidden' }}">
                        <div class="p-2">
                            @can('category.view')
                                <a href="{{ route('admin.category.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.category.*') ? 'bg-primary/10 text-primary' : '' }}" title="Thể loại tin tức"
                                    style="animation-delay: 50ms;">
                                    <i class="fas fa-folder {{ request()->routeIs('admin.category.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                    <span class="font-medium text-gray-700">Thể loại tin tức</span>
                                </a>
                            @endcan

                            @can('news.view')
                                <a href="{{ route('admin.news.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý tin tức" style="animation-delay: 0ms;">
                                    <i class="fas fa-newspaper {{ request()->routeIs('admin.news.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                    <span class="font-medium text-gray-700">Quản lý tin tức</span>
                                </a>
                            @endcan

                            @can('news.view')
                                <a href="{{ route('admin.tags.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.tags.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý Tags" style="animation-delay: 100ms;">
                                    <i class="fas fa-tags {{ request()->routeIs('admin.tags.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                    <span class="font-medium text-gray-700">Quản lý Tags</span>
                                </a>
                            @endcan
                        </div>
                    </div>
                </li>
            @endcanany

            {{-- <li class="dropdown">
                <button class="dropdown-toggle nav-item group flex items-center justify-between w-full p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.banner.*') ? 'bg-primary/10 text-primary' : '' }}" title="Banner"
                    style="position: relative; overflow: hidden;">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-image {{ request()->routeIs('admin.banner.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Banner</span>
                    </div>
                    <i class="fas fa-chevron-down dropdown-arrow {{ request()->routeIs('admin.banner.*') ? 'text-primary' : 'text-gray-400' }} text-sm"></i>
                </button>

                <!-- Dropdown Menu -->
                <div class="dropdown-menu mt-2 {{ request()->routeIs('admin.banner.*') ? '' : 'hidden' }}">
                    <div class="p-2">
                        <a href="{{ route('admin.banner.group') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.banner.group') ? 'bg-primary/10 text-primary' : '' }}" title="Thể loại banner"
                            style="animation-delay: 50ms;">
                            <i class="fas fa-folder {{ request()->routeIs('admin.banner.group') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                            <span class="font-medium text-gray-700">Thể loại banner</span>
                        </a>

                        <a href="{{ route('admin.banner.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.banner.index') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý banner"
                            style="animation-delay: 0ms;">
                            <i class="fas fa-image {{ request()->routeIs('admin.banner.index') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                            <span class="font-medium text-gray-700">Quản lý banner</span>
                        </a>
                    </div>
                </div>
            </li> --}}
            {{-- <li>
                <a href="#statistics" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200" title="Thống kê">
                    <i class="fas fa-chart-line text-secondary group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                    <span class="nav-text font-medium">Thống kê</span>
                </a>
            </li> --}}
            {{-- @can('chart.view')
                <li>
                    <a href="{{ route('admin.chart') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.chart') ? 'bg-primary/10 text-primary' : '' }}" title="Biểu đồ">
                        <i class="fas fa-chart-bar {{ request()->routeIs('admin.chart') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Biểu đồ</span>
                    </a>
                </li>
            @endcan --}}

            {{-- @can('video.view')
                <li>
                    <a href="{{ route('admin.videos.index') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.videos.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lí video">
                        <i class="fas fa-video {{ request()->routeIs('admin.videos.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Quản lí video</span>
                    </a>
                </li>
            @endcan --}}

            @can('file_manager.view')
                <li>
                    <a href="{{ route('admin.file-manager.index') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.file-manager.*') ? 'bg-primary/10 text-primary' : '' }}" title="File Manager">
                        <i class="fas fa-folder-open {{ request()->routeIs('admin.file-manager.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">File Manager</span>
                    </a>
                </li>
            @endcan

            <li class="dropdown">
                <button class="dropdown-toggle nav-item group flex items-center justify-between w-full p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.email-template.*', 'admin.news-email.*') ? 'bg-primary/10 text-primary' : '' }}" title="Email System"
                    style="position: relative; overflow: hidden;">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-envelope {{ request()->routeIs('admin.email-template.*', 'admin.news-email.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Email System</span>
                    </div>
                    <i class="fas fa-chevron-down dropdown-arrow {{ request()->routeIs('admin.email-template.*', 'admin.news-email.*') ? 'text-primary' : 'text-gray-400' }} text-sm"></i>
                </button>

                <!-- Dropdown Menu -->
                <div class="dropdown-menu mt-2 {{ request()->routeIs('admin.email-template.*', 'admin.news-email.*') ? '' : 'hidden' }}">
                    <div class="p-2">
                        <a href="{{ route('admin.email-template.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.email-template.*') ? 'bg-primary/10 text-primary' : '' }}" title="Template Email"
                            style="animation-delay: 0ms;">
                            <i class="fas fa-envelope-open-text {{ request()->routeIs('admin.email-template.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                            <span class="font-medium text-gray-700">Template Email</span>
                        </a>

                        <a href="{{ route('admin.news-email.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news-email.index') ? 'bg-primary/10 text-primary' : '' }}" title="Gửi Email Tin Tức"
                            style="animation-delay: 50ms;">
                            <i class="fas fa-paper-plane {{ request()->routeIs('admin.news-email.index') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                            <span class="font-medium text-gray-700">Gửi Email Tin Tức</span>
                        </a>

                        <a href="{{ route('admin.news-email.history') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.news-email.history') ? 'bg-primary/10 text-primary' : '' }}" title="Lịch Sử Email"
                            style="animation-delay: 100ms;">
                            <i class="fas fa-history {{ request()->routeIs('admin.news-email.history') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                            <span class="font-medium text-gray-700">Lịch Sử Email</span>
                        </a>
                    </div>
                </div>
            </li>
            <li class="dropdown">
                <button class="dropdown-toggle nav-item group flex items-center justify-between w-full p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.users.*', 'admin.permissions.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý người dùng"
                    style="position: relative; overflow: hidden;">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-users {{ request()->routeIs('admin.users.*', 'admin.permissions.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                        <span class="nav-text font-medium">Quản lý người dùng</span>
                    </div>
                    <i class="fas fa-chevron-down dropdown-arrow {{ request()->routeIs('admin.user*', 'admin.permissions.*') ? 'text-primary' : 'text-gray-400' }} text-sm"></i>
                </button>

                <!-- Dropdown Menu -->
                <div class="dropdown-menu mt-2 {{ request()->routeIs('admin.users.*', 'admin.permissions.*') ? '' : 'hidden' }}">
                    <div class="p-2">
                        @can('user.view')
                            <a href="{{ route('admin.users.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-primary/10 text-primary' : '' }}" title="Người dùng thường"
                                style="animation-delay: 0ms;">
                                <i class="fas fa-user {{ request()->routeIs('admin.users.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                <span class="font-medium text-gray-700">Người dùng thường</span>
                            </a>
                        @endcan

                        @can('user_admin.view')
                            <a href="{{ route('admin.user-admin.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.user-admin.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý Admin"
                                style="animation-delay: 50ms;">
                                <i class="fas fa-user-shield {{ request()->routeIs('admin.user-admin.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                <span class="font-medium text-gray-700">Quản lý Admin</span>
                            </a>
                        @endcan

                        @can('permissions.view')
                            <a href="{{ route('admin.permissions.index') }}" class="dropdown-item group flex items-center space-x-3 p-3 rounded-lg transition-all duration-200 {{ request()->routeIs('admin.permissions.*') ? 'bg-primary/10 text-primary' : '' }}" title="Phân quyền"
                                style="animation-delay: 100ms;">
                                <i class="fas fa-key {{ request()->routeIs('admin.permissions.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-4"></i>
                                <span class="font-medium text-gray-700">Phân quyền</span>
                            </a>
                        @endcan
                    </div>
                </div>
            </li>
            <li>
                <a href="{{ route('admin.comments.index') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.comments.*') ? 'bg-primary/10 text-primary' : '' }}" title="Quản lý Bình luận">
                    <i class="fas fa-comments {{ request()->routeIs('admin.comments.*') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                    <span class="nav-text font-medium">Quản lý Bình luận</span>
                </a>
            </li>
            @can('sensitive_words.view')
                <a href="{{ route('admin.sensitive-words.standalone') }}" class="nav-item group flex items-center space-x-3 p-3 rounded-xl hover:bg-gray-100 transition-all duration-200 {{ request()->routeIs('admin.sensitive-words.standalone') ? 'bg-primary/10 text-primary' : '' }}"
                    title="Từ khoá nhạy cảm">
                    <i class="fas fa-exclamation-triangle {{ request()->routeIs('admin.sensitive-words.standalone') ? 'text-primary' : 'text-secondary' }} group-hover:scale-110 transition-transform flex-shrink-0 w-5"></i>
                    <span class="nav-text font-medium">Từ khoá nhạy cảm</span>
                </a>
            @endcan
        </ul>
    </nav>
</aside>

<script>
    $(function() {
        // Sidebar dropdown toggle
        $('.dropdown-toggle').on('click', function(e) {
            e.preventDefault();
            var $dropdown = $(this).closest('.dropdown');
            var $menu = $dropdown.find('.dropdown-menu').first();
            $menu.slideToggle(180);
            $dropdown.toggleClass('open');
            // Đóng các dropdown khác
            $('.dropdown').not($dropdown).removeClass('open').find('.dropdown-menu').slideUp(180);
        });
        // Đóng dropdown khi click ngoài
        // $(document).on('click', function(e) {
        //     if (!$(e.target).closest('.dropdown').length) {
        //         $('.dropdown').removeClass('open').find('.dropdown-menu').slideUp(180);
        //     }
        // });
        // Ngăn click trong menu không đóng
        $('.dropdown-menu').on('click', function(e) {
            e.stopPropagation();
        });
    });
</script>
