@extends('Admin::master')
@section('content')
    <style>
        /* Custom scrollbar */
        .no-scroll-bar::-webkit-scrollbar {
            display: none;
        }

        .no-scroll-bar {
            -ms-overflow-style: none;
            /* IE and Edge */
            scrollbar-width: none;
            /* Firefox */
        }

        /* Custom CSS for smooth transitions */
        .sidebar {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .main-content {
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .nav-text {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar-collapsed .nav-text {
            opacity: 0;
            transform: translateX(-10px);
        }

        .sidebar-collapsed .nav-item {
            justify-content: center;
        }

        .sidebar-collapsed .nav-item .nav-text {
            display: none;
        }

        .sidebar-collapsed .sidebar-header-text {
            opacity: 0;
            transform: translateX(-10px);
        }

        /* Mobile overlay */
        .mobile-overlay {
            backdrop-filter: blur(4px);
        }

        /* Smooth hover effects */
        .hover-lift:hover {
            transform: translateY(-2px);
        }

        /* Custom scrollbar */
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 2px;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Toggle button animation */
        .toggle-btn {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .toggle-btn:hover {
            transform: scale(1.05);
        }

        .toggle-btn.active {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
        }

        /* Tab Styles */
        .tab-btn {
            color: #6b7280;
            background: transparent;
            position: relative;
            z-index: 2;
        }

        .tab-btn.active {
            color: #3b82f6;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Chart Period Button Styles */
        .chart-period-btn {
            transition: all 0.2s ease-in-out;
        }

        .chart-period-btn:hover {
            transform: translateY(-1px);
        }

        .chart-period-btn.active {
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.3);
        }
    </style>

    <!-- Main Content -->
    @include('Admin::components.header', [
        'pageTitle' => 'Dashboard',
        'pageDescription' => 'Quản lý hệ thống',
    ])

    <!-- Main Dashboard Content -->
    <main class="p-4 space-y-6 lg:p-6">
        <!-- Welcome Section -->
        <div class="p-6 text-white bg-gradient-to-r from-primary to-blue-600 rounded-2xl">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="mb-2 text-2xl font-bold lg:text-3xl">Chào mừng trở lại! 👋</h1>
                    <p class="mb-4 text-blue-100 lg:mb-0">Đây là tổng quan về hệ thống quản lý của bạn</p>
                </div>
                {{-- <div class="flex space-x-3">
                    <button class="px-4 py-2 text-white transition-all duration-200 bg-white/20 backdrop-blur rounded-xl hover:bg-white/30">
                        <i class="mr-2 fas fa-download"></i>Báo cáo
                    </button>
                    <button class="px-4 py-2 font-medium transition-all duration-200 bg-white text-primary rounded-xl hover:bg-gray-100">
                        <i class="mr-2 fas fa-plus"></i>Thêm mới
                    </button>
                </div> --}}
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
            <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600">Tổng tin tức</p>
                        <p class="mb-2 text-3xl font-bold text-gray-900" id="dashboard-total-news"></p>
                        <div class="flex items-center text-sm" id="dashboard-news-growth">
                            <i class="mr-1 text-xs fas fa-arrow-up text-success"></i>
                            <span class="font-medium text-success">+12%</span>
                            <span class="ml-1 text-gray-500">tháng trước</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-primary to-blue-600 rounded-2xl">
                        <i class="text-xl text-white fas fa-newspaper"></i>
                    </div>
                </div>
            </div>

            <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600">Người dùng</p>
                        <p class="mb-2 text-3xl font-bold text-gray-900" id="dashboard-total-users"></p>
                        <div class="flex items-center text-sm" id="dashboard-users-growth">
                            <i class="mr-1 text-xs fas fa-arrow-up text-success"></i>
                            <span class="font-medium text-success">+8%</span>
                            <span class="ml-1 text-gray-500">tháng trước</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-success to-green-600 rounded-2xl">
                        <i class="text-xl text-white fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600">Bình luận</p>
                        <p class="mb-2 text-3xl font-bold text-gray-900" id="dashboard-total-comments"></p>
                        <div class="flex items-center text-sm" id="dashboard-comments-growth">
                            <i class="mr-1 text-xs fas fa-arrow-up text-warning"></i>
                            <span class="font-medium text-warning">+3%</span>
                            <span class="ml-1 text-gray-500">tháng trước</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-warning to-orange-600 rounded-2xl">
                        <i class="text-xl text-white fas fa-comments"></i>
                    </div>
                </div>
            </div>

            <div class="p-6 transition-all duration-300 bg-white border border-gray-100 shadow-sm rounded-2xl hover-lift hover:shadow-md">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="mb-1 text-sm font-medium text-gray-600">Lượt xem</p>
                        <p class="mb-2 text-3xl font-bold text-gray-900" id="dashboard-total-views"></p>
                        <div class="flex items-center text-sm" id="dashboard-views-growth">
                            <i class="mr-1 text-xs fas fa-arrow-up text-success"></i>
                            <span class="font-medium text-success">+15%</span>
                            <span class="ml-1 text-gray-500">tháng trước</span>
                        </div>
                    </div>
                    <div class="flex items-center justify-center w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl">
                        <i class="text-xl text-white fas fa-eye"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Recent Activity -->
        {{-- <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <!-- Quick Actions -->
            <div class="xl:col-span-1">
                <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-800">
                        <i class="mr-2 fas fa-bolt text-primary"></i>
                        Thao tác nhanh
                    </h3>
                    <div class="grid grid-cols-2 gap-3">
                        <button class="flex flex-col items-center p-4 transition-all duration-200 border-2 border-gray-200 rounded-xl hover:border-primary hover:bg-primary/5 group">
                            <i class="mb-2 text-2xl transition-transform fas fa-plus text-primary group-hover:scale-110"></i>
                            <span class="text-sm font-medium text-center">Thêm tin tức</span>
                        </button>
                        <button class="flex flex-col items-center p-4 transition-all duration-200 border-2 border-gray-200 rounded-xl hover:border-success hover:bg-success/5 group">
                            <i class="mb-2 text-2xl transition-transform fas fa-image text-success group-hover:scale-110"></i>
                            <span class="text-sm font-medium text-center">Thêm banner</span>
                        </button>
                        <button class="flex flex-col items-center p-4 transition-all duration-200 border-2 border-gray-200 rounded-xl hover:border-warning hover:bg-warning/5 group">
                            <i class="mb-2 text-2xl transition-transform fas fa-video text-warning group-hover:scale-110"></i>
                            <span class="text-sm font-medium text-center">Thêm video</span>
                        </button>
                        <button class="flex flex-col items-center p-4 transition-all duration-200 border-2 border-gray-200 rounded-xl hover:border-purple-500 hover:bg-purple-50 group">
                            <i class="mb-2 text-2xl text-purple-500 transition-transform fas fa-user-plus group-hover:scale-110"></i>
                            <span class="text-sm font-medium text-center">Thêm user</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="xl:col-span-2">
                <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
                    <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-800">
                        <i class="mr-2 fas fa-clock text-primary"></i>
                        Hoạt động gần đây
                    </h3>
                    <div class="space-y-4">
                        <div class="flex items-center p-3 space-x-4 transition-colors rounded-xl hover:bg-gray-50">
                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gradient-to-br from-primary to-blue-600 rounded-xl">
                                <i class="text-sm text-white fas fa-newspaper"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">Tin tức mới được đăng</p>
                                <p class="text-xs text-gray-500">5 phút trước</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full bg-primary/10 text-primary">Mới</span>
                        </div>
                        <div class="flex items-center p-3 space-x-4 transition-colors rounded-xl hover:bg-gray-50">
                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gradient-to-br from-success to-green-600 rounded-xl">
                                <i class="text-sm text-white fas fa-user"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">Người dùng mới đăng ký</p>
                                <p class="text-xs text-gray-500">10 phút trước</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full bg-success/10 text-success">Thành công</span>
                        </div>
                        <div class="flex items-center p-3 space-x-4 transition-colors rounded-xl hover:bg-gray-50">
                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gradient-to-br from-warning to-orange-600 rounded-xl">
                                <i class="text-sm text-white fas fa-comment"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">Bình luận mới cần duyệt</p>
                                <p class="text-xs text-gray-500">15 phút trước</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full bg-warning/10 text-warning">Chờ duyệt</span>
                        </div>
                        <div class="flex items-center p-3 space-x-4 transition-colors rounded-xl hover:bg-gray-50">
                            <div class="flex items-center justify-center flex-shrink-0 w-10 h-10 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl">
                                <i class="text-sm text-white fas fa-chart-line"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-800">Báo cáo thống kê tuần</p>
                                <p class="text-xs text-gray-500">2 giờ trước</p>
                            </div>
                            <span class="px-2 py-1 text-xs text-purple-600 bg-purple-100 rounded-full">Hoàn thành</span>
                        </div>
                    </div>
                </div>
            </div>
        </div> --}}

        <!-- Chart Section -->
        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
            <div class="flex flex-col mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-800 sm:mb-0">
                    <i class="mr-2 fas fa-chart-area text-primary"></i>
                    Thống kê truy cập
                </h3>
                <div class="flex flex-wrap gap-2">
                    <button class="px-4 py-2 text-sm font-medium text-white chart-period-btn active bg-primary rounded-xl" data-period="7">7 ngày</button>
                    <button class="px-4 py-2 text-sm text-gray-700 transition-colors bg-gray-100 chart-period-btn rounded-xl hover:bg-gray-200" data-period="30">30 ngày</button>
                    <button class="px-4 py-2 text-sm text-gray-700 transition-colors bg-gray-100 chart-period-btn rounded-xl hover:bg-gray-200" data-period="90">90 ngày</button>
                </div>
            </div>
            <div class="flex items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed bg-gradient-to-br from-gray-50 to-gray-100 rounded-xl">
                <canvas id="viewsChart" height="220" class="w-full"></canvas>
            </div>
        </div>

        <!-- Top Articles Section -->
        <div class="p-6 bg-white border border-gray-100 shadow-sm rounded-2xl">
            <div class="flex flex-col mb-6 sm:flex-row sm:items-center sm:justify-between">
                <h3 class="flex items-center mb-4 text-lg font-semibold text-gray-800 sm:mb-0">
                    <i class="mr-2 fas fa-fire text-primary"></i>
                    Top bài báo được đọc nhiều
                </h3>
                <div class="flex items-center p-1 space-x-1 bg-gray-100 rounded-xl">
                    <button class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-lg tab-btn active" data-tab="today">
                        Hôm nay
                    </button>
                    <button class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-lg tab-btn" data-tab="week">
                        Tuần này
                    </button>
                    <button class="px-4 py-2 text-sm font-medium transition-all duration-300 rounded-lg tab-btn" data-tab="month">
                        Tháng này
                    </button>
                </div>
            </div>

            <!-- Tab Content Container -->
            <div class="relative overflow-hidden tab-content-container">
                <!-- Today Tab -->
                <div class="active" id="today-content">
                    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2" id="top-news-list">
                        <!-- Top news will be rendered here by jQuery -->
                    </div>
                </div>

            </div>

            <!-- View All Button -->
            <div class="mt-6 text-center">
                <button class="inline-flex items-center px-6 py-3 font-medium text-white transition-all duration-200 bg-primary rounded-xl hover:bg-primary/90">
                    <span>Xem tất cả bài viết</span>
                    <i class="ml-2 fas fa-arrow-right"></i>
                </button>
            </div>
        </div>
    </main>
@endsection
@section('css')
    <style>
        /* Tab Styles */
        .tab-btn {
            color: #6b7280;
            background: transparent;
            position: relative;
            z-index: 2;
        }

        .tab-btn.active {
            color: #3b82f6;
            background: white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Tab Content Styles */
        .tab-content-container {
            position: relative;
            min-height: 400px;
        }

        .tab-content {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            opacity: 0;
            visibility: hidden;
            transform: translateX(20px);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .tab-content.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
            position: relative;
        }

        /* Article Card Styles */
        .article-card {
            transition: all 0.3s ease;
        }

        .article-card:hover {
            transform: translateY(-2px);
        }

        /* Line Clamp Utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .tab-content-container {
                min-height: 600px;
            }

            .grid.lg\\:grid-cols-2 {
                grid-template-columns: 1fr;
            }

            .tab-btn {
                padding: 8px 12px;
                font-size: 0.875rem;
            }
        }

        @media (max-width: 640px) {
            .article-card .flex {
                flex-direction: column;
                text-align: center;
            }

            .article-card .flex-shrink-0 {
                align-self: center;
                margin-bottom: 1rem;
            }

            .article-card .w-20.h-20 {
                width: 5rem;
                height: 5rem;
            }
        }
    </style>
@endsection
@section('js')
    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        $(function() {
            var dashboardData = null;
            var viewsChart = null;
            var currentPeriod = 30; // Default period

            function renderStats(data) {
                $('#dashboard-total-news').text(data.total_news);
                $('#dashboard-total-users').text(data.total_users ?? '---');
                $('#dashboard-total-comments').text(data.total_comments);
                $('#dashboard-total-views').text(data.total_views.toLocaleString());

                // Update growth percentages
                updateGrowthPercentage('news', data.growth?.news || 0);
                updateGrowthPercentage('users', data.growth?.users || 0);
                updateGrowthPercentage('comments', data.growth?.comments || 0);
                updateGrowthPercentage('views', data.growth?.views || 0);
            }

            function updateGrowthPercentage(type, percentage) {
                const growthElement = $(`#dashboard-${type}-growth`);
                if (growthElement.length) {
                    const isPositive = percentage >= 0;
                    const icon = isPositive ? 'fas fa-arrow-up' : 'fas fa-arrow-down';
                    const colorClass = isPositive ? 'text-success' : 'text-error';
                    const sign = isPositive ? '+' : '';

                    growthElement.html(`
                        <i class="${icon} ${colorClass} text-xs mr-1"></i>
                        <span class="${colorClass} font-medium">${sign}${percentage}%</span>
                        <span class="ml-1 text-gray-500">tháng trước</span>
                    `);
                }
            }

            function renderViewsChart(data) {
                // Destroy existing chart if it exists
                if (viewsChart) {
                    viewsChart.destroy();
                }

                var ctx = document.getElementById('viewsChart').getContext('2d');
                var labels = data.views_by_day.map(item => item.date);
                var values = data.views_by_day.map(item => item.views);

                viewsChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Lượt xem',
                            data: values,
                            borderColor: '#3b82f6',
                            backgroundColor: 'rgba(59,130,246,0.1)',
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                            pointBackgroundColor: '#3b82f6',
                            pointBorderColor: '#fff',
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            title: {
                                display: false
                            }
                        },
                        scales: {
                            x: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Ngày'
                                }
                            },
                            y: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Lượt xem'
                                },
                                beginAtZero: true
                            }
                        }
                    }
                });
            }

            function renderTopNews(topNews) {
                var $list = $('#top-news-list');
                $list.empty();
                if (!topNews || !topNews.length) {
                    $list.append('<div class="col-span-2 py-8 text-center text-gray-500">Không có dữ liệu</div>');
                    return;
                }
                topNews.forEach(function(news, idx) {
                    var img = news.picture ? '/uploads/' + news.picture : '/uploads/demo.png';
                    var link = '/tin-tuc/' + news.friendly_link;
                    var badge = '';
                    if (idx === 0) badge = '<span class="px-2 py-1 text-xs font-medium text-red-600 bg-red-100 rounded-full">Hot</span>';
                    else if (idx === 1) badge = '<span class="px-2 py-1 text-xs font-medium text-orange-600 bg-orange-100 rounded-full">Trending</span>';
                    else if (idx === 2) badge = '<span class="px-2 py-1 text-xs font-medium text-blue-600 bg-blue-100 rounded-full">New</span>';
                    else badge = '<span class="px-2 py-1 text-xs font-medium text-green-600 bg-green-100 rounded-full">Rising</span>';
                    $list.append(`
                    <div class="cursor-pointer article-card group">
                        <div class="flex items-start p-4 space-x-4 transition-all duration-300 border border-gray-200 rounded-xl hover:border-primary/30 hover:shadow-md">
                            <div class="relative flex-shrink-0">
                                <img src="${img}" alt="Article" class="object-cover w-20 h-20 transition-transform duration-300 rounded-xl group-hover:scale-105">
                                <div class="absolute flex items-center justify-center w-6 h-6 text-xs font-bold text-white rounded-full -top-2 -left-2 bg-gradient-to-br from-yellow-400 to-yellow-600">
                                    ${idx+1}
                                </div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="mb-2 font-semibold text-gray-800 transition-colors duration-200 line-clamp-2 group-hover:text-primary">
                                    <a href="${link}" target="_blank">${news.title}</a>
                                </h4>
                                <div class="flex items-center justify-between text-sm">
                                    <div class="flex items-center space-x-3">
                                        <span class="flex items-center text-gray-600">
                                            <i class="mr-1 fas fa-eye"></i>
                                            <span class="font-medium">${news.num_view.toLocaleString()}</span>
                                        </span>
                                    </div>
                                    ${badge}
                                </div>
                                <p class="mt-1 text-xs text-gray-500">${news.created_at ? news.created_at.substring(0,10) : ''}</p>
                            </div>
                        </div>
                    </div>
                    `);
                });
            }

            function loadDashboardData(period = 30) {
                $.get('/admin/dashboard-stats', {
                    period: period
                }, function(res) {
                    dashboardData = res;
                    renderStats(res);
                    renderViewsChart(res);
                    renderTopNews(res.top_news_today);
                });
            }

            // Load initial data
            loadDashboardData(currentPeriod);

            // Chart period switching
            $('.chart-period-btn').on('click', function() {
                var period = $(this).data('period');

                // Update button states
                $('.chart-period-btn').removeClass('active bg-primary text-white').addClass('bg-gray-100 text-gray-700');
                $(this).removeClass('bg-gray-100 text-gray-700').addClass('active bg-primary text-white');

                // Load new data
                currentPeriod = period;
                loadDashboardData(period);
            });

            // Tab switching for top news
            $('.tab-btn').on('click', function() {
                $('.tab-btn').removeClass('active');
                $(this).addClass('active');
                var tab = $(this).data('tab');
                $('.tab-content').removeClass('active');
                $('#' + tab + '-content').addClass('active');
                // Render top news for selected tab
                if (dashboardData) {
                    if (tab === 'today') renderTopNews(dashboardData.top_news_today);
                    else if (tab === 'week') renderTopNews(dashboardData.top_news_week);
                    else if (tab === 'month') renderTopNews(dashboardData.top_news_month);
                }
            });
        });
    </script>
@endsection
