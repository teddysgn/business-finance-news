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
                <h2 id="pageTitle" class="text-xl lg:text-2xl font-bold text-gray-800">Quản lý Tin tức</h2>
                <p class="text-sm text-gray-500 hidden sm:block">Quản lý và chỉnh sửa các bài viết tin tức</p>
            </div>
        </div>

        <!-- Right Section -->
        <div class="flex items-center space-x-2 lg:space-x-4">
            <!-- View Toggle -->
            <!-- <div class="hidden md:flex bg-gray-100 rounded-lg p-1">
                        <button id="tableView" class="view-toggle active px-3 py-1 rounded-md text-sm font-medium transition-all">
                            <i class="fas fa-list mr-1"></i>Bảng
                        </button>
                        <button id="gridView" class="view-toggle px-3 py-1 rounded-md text-sm font-medium transition-all">
                            <i class="fas fa-th-large mr-1"></i>Lưới
                        </button>
                    </div> -->

            <!-- Add New Button -->
            <button id="addNewArticle" class="flex items-center px-4 py-2 bg-primary border border-transparent rounded-lg text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Thêm bài viết
            </button>
        </div>
    </div>
</header>