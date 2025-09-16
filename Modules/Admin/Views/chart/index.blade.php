@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/chart.css') }}">
@endsection
@section('content')
    <main class="bg-gray-50">

        <!-- Main Content -->
        <div class="main-content !ml-0" id="mainContent">
            @include('Admin::components.header', [
                'pageTitle' => 'Quản lý Biểu đồ',
                'pageDescription' => 'Quản lý và cấu hình các biểu đồ thống kê',
            ])

            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--primary), var(--primary-dark));">
                            <i class="fas fa-chart-area"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="totalCharts">6</div>
                            <div class="stat-label">Tổng biểu đồ</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span>+2 tháng này</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--success), #059669);">
                            <i class="fas fa-eye"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="activeCharts">6</div>
                            <div class="stat-label">Đang hoạt động</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span>+1 tuần này</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, var(--warning), #d97706);">
                            <i class="fas fa-code"></i>
                        </div>
                        <div>
                            <div class="stat-value" id="embedCharts">4</div>
                            <div class="stat-label">Cho phép nhúng</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span>+3 tháng này</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-header">
                        <div class="stat-icon" style="background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                            <i class="fas fa-mouse-pointer"></i>
                        </div>
                        <div>
                            <div class="stat-value">8.2K</div>
                            <div class="stat-label">Lượt xem</div>
                            <div class="stat-change positive">
                                <i class="fas fa-arrow-up"></i>
                                <span>+15% tuần này</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions Bar -->
            <div class="actions-bar">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Tìm kiếm biểu đồ..." id="searchInput">
                </div>
                <div class="filter-group">
                    <select class="filter-select" id="categoryFilter">
                        <option value="">Tất cả danh mục</option>
                        <option value="gold">Vàng</option>
                        <option value="forex">Ngoại tệ</option>
                        <option value="stock">Cổ phiếu</option>
                        <option value="crypto">Crypto</option>
                    </select>
                    <select class="filter-select" id="statusFilter">
                        <option value="">Tất cả trạng thái</option>
                        <option value="active">Hoạt động</option>
                        <option value="inactive">Không hoạt động</option>
                    </select>
                    <button class="btn btn-primary" onclick="openAddModal()">
                        <i class="fas fa-plus"></i>
                        Thêm biểu đồ
                    </button>
                </div>
            </div>

            <!-- Charts Grid -->
            <div class="charts-grid" id="chartsGrid">
                <!-- Charts will be populated by JavaScript -->
            </div>
        </div>

        <!-- Add/Edit Chart Modal -->
        <div class="modal" id="chartModal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title" id="modalTitle">Thêm biểu đồ mới</h3>
                    <button class="modal-close" onclick="closeModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="chartForm">
                        <div class="form-group">
                            <label class="form-label">Loại biểu đồ</label>
                            <div class="chart-type-selector">
                                <div class="chart-type-option active" data-type="tradingview">
                                    <i class="fas fa-chart-line"></i>
                                    <div>TradingView</div>
                                </div>
                                <div class="chart-type-option" data-type="custom">
                                    <i class="fas fa-chart-bar"></i>
                                    <div>Biểu đồ tùy chỉnh</div>
                                </div>
                                <div class="chart-type-option" data-type="iframe">
                                    <i class="fas fa-code"></i>
                                    <div>Iframe tùy chỉnh</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Tiêu đề biểu đồ *</label>
                                <input type="text" class="form-input" id="chartTitle" placeholder="Ví dụ: Giá vàng hôm nay" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Danh mục</label>
                                <select class="form-select" id="chartCategory">
                                    <option value="gold">Vàng</option>
                                    <option value="forex">Ngoại tệ</option>
                                    <option value="stock">Cổ phiếu</option>
                                    <option value="crypto">Crypto</option>
                                </select>
                            </div>
                        </div>

                        <!-- TradingView Options -->
                        <div id="tradingviewOptions">
                            <div class="form-group">
                                <label class="form-label">Symbol TradingView *</label>
                                <input type="text" class="form-input" id="tradingviewSymbol" placeholder="Ví dụ: TVC:GOLD, BINANCE:BTCUSDT">
                                <small class="text-xs text-gray-500">Nhập symbol từ TradingView (ví dụ: TVC:GOLD, FX:USDVND, BINANCE:BTCUSDT)</small>
                            </div>
                        </div>

                        <!-- Custom Chart Options -->
                        <div id="customOptions" class="hidden">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Loại biểu đồ</label>
                                    <select class="form-select" id="customChartType">
                                        <option value="line">Đường</option>
                                        <option value="bar">Cột</option>
                                        <option value="pie">Tròn</option>
                                        <option value="doughnut">Donut</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Màu chủ đạo</label>
                                    <input type="color" class="form-input" id="customChartColor" value="#3b82f6">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Dữ liệu (JSON)</label>
                                <textarea class="form-textarea" id="customChartData" placeholder='{"labels": ["Jan", "Feb", "Mar"], "data": [10, 20, 30]}'></textarea>
                            </div>
                        </div>

                        <!-- Iframe Options -->
                        <div id="iframeOptions" class="hidden">
                            <div class="form-group">
                                <label class="form-label">Mã nhúng iframe *</label>
                                <textarea class="form-textarea" id="chartIframe" placeholder='<iframe src="..." width="100%" height="300"></iframe>'></textarea>
                                <small class="text-xs text-gray-500">Nhập mã iframe từ nguồn cung cấp biểu đồ</small>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="form-checkbox">
                                <input type="checkbox" id="allowEmbed">
                                <label for="allowEmbed">Cho phép nhúng trong bài viết</label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Preview</label>
                            <div class="iframe-preview" id="chartPreview">
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--gray-500);">
                                    <i class="fas fa-chart-area" style="font-size: 2rem; margin-right: 0.5rem;"></i>
                                    Preview sẽ hiển thị ở đây
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal()">Hủy</button>
                    <button type="submit" class="btn btn-primary" form="chartForm">Lưu biểu đồ</button>
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal" id="deleteModal">
            <div class="modal-content" style="max-width: 400px;">
                <div class="modal-header">
                    <h3 class="modal-title">Xác nhận xóa</h3>
                    <button class="modal-close" onclick="closeDeleteModal()">&times;</button>
                </div>
                <div class="modal-body">
                    <p>Bạn có chắc chắn muốn xóa biểu đồ này không?</p>
                    <p class="text-sm text-gray-500 mt-2">Hành động này không thể hoàn tác.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeDeleteModal()">Hủy</button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">Xóa</button>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        // Sample data with working charts
        let charts = [{
                id: 1,
                title: "Giá vàng SJC hôm nay",
                category: "gold",
                type: "tradingview",
                symbol: "TVC:GOLD",
                allowEmbed: true,
                status: "active",
                createdAt: "2024-01-15",
                views: 1250
            },
            {
                id: 2,
                title: "Chỉ số VN-Index",
                category: "stock",
                type: "tradingview",
                symbol: "HOSE:VNINDEX",
                allowEmbed: false,
                status: "active",
                createdAt: "2024-01-10",
                views: 890
            },
            {
                id: 3,
                title: "Bitcoin BTC/USD",
                category: "crypto",
                type: "tradingview",
                symbol: "BINANCE:BTCUSDT",
                allowEmbed: true,
                status: "active",
                createdAt: "2024-01-08",
                views: 2100
            },
            {
                id: 4,
                title: "Thống kê doanh thu",
                category: "stock",
                type: "custom",
                chartType: "line",
                chartData: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun"],
                    data: [12, 19, 3, 5, 2, 3]
                },
                chartColor: "#3b82f6",
                allowEmbed: true,
                status: "active",
                createdAt: "2024-01-05",
                views: 567
            },
            {
                id: 5,
                title: "Phân bổ danh mục đầu tư",
                category: "stock",
                type: "custom",
                chartType: "pie",
                chartData: {
                    labels: ["Cổ phiếu", "Trái phiếu", "Vàng", "Tiền mặt"],
                    data: [40, 30, 20, 10]
                },
                chartColor: "#10b981",
                allowEmbed: false,
                status: "active",
                createdAt: "2024-01-03",
                views: 423
            },
            {
                id: 6,
                title: "Tỷ giá EUR/USD",
                category: "forex",
                type: "tradingview",
                symbol: "FX:EURUSD",
                allowEmbed: true,
                status: "active",
                createdAt: "2024-01-01",
                views: 789
            }
        ];

        let editingId = null;
        let deleteId = null;
        let currentChartType = 'tradingview';

        // Category names
        const categoryNames = {
            gold: "Vàng",
            forex: "Ngoại tệ",
            stock: "Cổ phiếu",
            crypto: "Crypto"
        };

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            renderCharts();
            updateStats();
            setupEventListeners();
        });

        function setupEventListeners() {
            // Sidebar toggle
            document.getElementById('sidebarToggle').addEventListener('click', function() {
                const sidebar = document.getElementById('sidebar');
                const mainContent = document.getElementById('mainContent');

                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            });

            // Search
            document.getElementById('searchInput').addEventListener('input', function() {
                renderCharts();
            });

            // Filters
            document.getElementById('categoryFilter').addEventListener('change', function() {
                renderCharts();
            });

            document.getElementById('statusFilter').addEventListener('change', function() {
                renderCharts();
            });

            // Form submission
            document.getElementById('chartForm').addEventListener('submit', function(e) {
                e.preventDefault();
                saveChart();
            });

            // Chart type selector
            document.querySelectorAll('.chart-type-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.chart-type-option').forEach(o => o.classList.remove('active'));
                    this.classList.add('active');
                    currentChartType = this.dataset.type;
                    toggleChartOptions();
                    updatePreview();
                });
            });

            // Preview updates
            document.getElementById('tradingviewSymbol').addEventListener('input', updatePreview);
            document.getElementById('customChartType').addEventListener('change', updatePreview);
            document.getElementById('customChartColor').addEventListener('change', updatePreview);
            document.getElementById('customChartData').addEventListener('input', updatePreview);
            document.getElementById('chartIframe').addEventListener('input', updatePreview);

            // Close modals on ESC
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModal();
                    closeDeleteModal();
                }
            });

            // Close modals on backdrop click
            document.getElementById('chartModal').addEventListener('click', function(e) {
                if (e.target === this) closeModal();
            });

            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) closeDeleteModal();
            });
        }

        function toggleChartOptions() {
            document.getElementById('tradingviewOptions').classList.toggle('hidden', currentChartType !== 'tradingview');
            document.getElementById('customOptions').classList.toggle('hidden', currentChartType !== 'custom');
            document.getElementById('iframeOptions').classList.toggle('hidden', currentChartType !== 'iframe');
        }

        function renderCharts() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const categoryFilter = document.getElementById('categoryFilter').value;
            const statusFilter = document.getElementById('statusFilter').value;

            let filteredCharts = charts.filter(chart => {
                const matchesSearch = chart.title.toLowerCase().includes(searchTerm);
                const matchesCategory = !categoryFilter || chart.category === categoryFilter;
                const matchesStatus = !statusFilter || chart.status === statusFilter;

                return matchesSearch && matchesCategory && matchesStatus;
            });

            const grid = document.getElementById('chartsGrid');
            grid.innerHTML = '';

            filteredCharts.forEach(chart => {
                const chartCard = document.createElement('div');
                chartCard.className = 'chart-card';
                chartCard.innerHTML = `
                    <div class="chart-header">
                        <div class="chart-info">
                            <h3>${chart.title}</h3>
                            <span class="chart-category category-${chart.category}">
                                ${categoryNames[chart.category]}
                            </span>
                        </div>
                        <div class="chart-actions">
                            <button class="btn btn-sm btn-warning" onclick="editChart(${chart.id})" title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteChart(${chart.id})" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <div class="chart-content" id="chart-${chart.id}">
                        ${chart.allowEmbed ? '<div class="embed-badge">Cho phép nhúng</div>' : ''}
                    </div>
                `;

                grid.appendChild(chartCard);

                // Render chart content
                renderChartContent(chart);
            });
        }

        function renderChartContent(chart) {
            const container = document.getElementById(`chart-${chart.id}`);

            if (chart.type === 'tradingview') {
                container.innerHTML += `
                    <iframe
                        src="https://s.tradingview.com/widgetembed/?frameElementId=tradingview_${chart.id}&symbol=${chart.symbol}&interval=D&hidesidetoolbar=1&hidetoptoolbar=1&symboledit=1&saveimage=1&toolbarbg=F1F3F6&studies=%5B%5D&hideideas=1&theme=White&style=1&timezone=Etc%2FUTC&studies_overrides=%7B%7D&overrides=%7B%7D&enabled_features=%5B%5D&disabled_features=%5B%5D&locale=vi&utm_source=localhost&utm_medium=widget&utm_campaign=chart&utm_term=${chart.symbol}"
                        width="100%"
                        height="300"
                        frameborder="0">
                    </iframe>
                `;
            } else if (chart.type === 'custom') {
                const canvas = document.createElement('canvas');
                canvas.id = `canvas-${chart.id}`;
                container.appendChild(canvas);

                // Create Chart.js chart
                setTimeout(() => {
                    createCustomChart(canvas, chart);
                }, 100);
            } else if (chart.type === 'iframe') {
                container.innerHTML += chart.iframe;
            }
        }

        function createCustomChart(canvas, chart) {
            const ctx = canvas.getContext('2d');

            const config = {
                type: chart.chartType,
                data: {
                    labels: chart.chartData.labels,
                    datasets: [{
                        label: chart.title,
                        data: chart.chartData.data,
                        backgroundColor: chart.chartType === 'pie' || chart.chartType === 'doughnut' ?
                            generateColors(chart.chartData.data.length) : chart.chartColor + '20',
                        borderColor: chart.chartColor,
                        borderWidth: 2,
                        fill: chart.chartType === 'line' ? false : true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: chart.chartType === 'pie' || chart.chartType === 'doughnut'
                        }
                    },
                    scales: chart.chartType === 'pie' || chart.chartType === 'doughnut' ? {} : {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            };

            new Chart(ctx, config);
        }

        function generateColors(count) {
            const colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#06b6d4'];
            return Array.from({
                length: count
            }, (_, i) => colors[i % colors.length]);
        }

        function updateStats() {
            const totalCharts = charts.length;
            const activeCharts = charts.filter(c => c.status === 'active').length;
            const embedCharts = charts.filter(c => c.allowEmbed).length;

            document.getElementById('totalCharts').textContent = totalCharts;
            document.getElementById('activeCharts').textContent = activeCharts;
            document.getElementById('embedCharts').textContent = embedCharts;
        }

        function openAddModal() {
            editingId = null;
            currentChartType = 'tradingview';
            document.getElementById('modalTitle').textContent = 'Thêm biểu đồ mới';
            document.getElementById('chartForm').reset();

            // Reset chart type selector
            document.querySelectorAll('.chart-type-option').forEach(o => o.classList.remove('active'));
            document.querySelector('[data-type="tradingview"]').classList.add('active');

            toggleChartOptions();
            clearPreview();
            document.getElementById('chartModal').classList.add('show');
        }

        function editChart(id) {
            const chart = charts.find(c => c.id === id);
            if (!chart) return;

            editingId = id;
            currentChartType = chart.type;
            document.getElementById('modalTitle').textContent = 'Chỉnh sửa biểu đồ';

            // Set form values
            document.getElementById('chartTitle').value = chart.title;
            document.getElementById('chartCategory').value = chart.category;
            document.getElementById('allowEmbed').checked = chart.allowEmbed;

            // Set chart type
            document.querySelectorAll('.chart-type-option').forEach(o => o.classList.remove('active'));
            document.querySelector(`[data-type="${chart.type}"]`).classList.add('active');

            // Set type-specific values
            if (chart.type === 'tradingview') {
                document.getElementById('tradingviewSymbol').value = chart.symbol;
            } else if (chart.type === 'custom') {
                document.getElementById('customChartType').value = chart.chartType;
                document.getElementById('customChartColor').value = chart.chartColor;
                document.getElementById('customChartData').value = JSON.stringify(chart.chartData);
            } else if (chart.type === 'iframe') {
                document.getElementById('chartIframe').value = chart.iframe;
            }

            toggleChartOptions();
            updatePreview();
            document.getElementById('chartModal').classList.add('show');
        }

        function deleteChart(id) {
            deleteId = id;
            document.getElementById('deleteModal').classList.add('show');
        }

        function confirmDelete() {
            if (deleteId) {
                charts = charts.filter(c => c.id !== deleteId);
                renderCharts();
                updateStats();
                closeDeleteModal();
                showNotification('Đã xóa biểu đồ thành công!', 'success');
            }
        }

        function saveChart() {
            const title = document.getElementById('chartTitle').value.trim();
            const category = document.getElementById('chartCategory').value;
            const allowEmbed = document.getElementById('allowEmbed').checked;

            if (!title) {
                showNotification('Vui lòng nhập tiêu đề biểu đồ!', 'error');
                return;
            }

            const chartData = {
                title,
                category,
                allowEmbed,
                type: currentChartType,
                status: 'active',
                views: 0
            };

            // Add type-specific data
            if (currentChartType === 'tradingview') {
                const symbol = document.getElementById('tradingviewSymbol').value.trim();
                if (!symbol) {
                    showNotification('Vui lòng nhập symbol TradingView!', 'error');
                    return;
                }
                chartData.symbol = symbol;
            } else if (currentChartType === 'custom') {
                const chartType = document.getElementById('customChartType').value;
                const chartColor = document.getElementById('customChartColor').value;
                const chartDataInput = document.getElementById('customChartData').value.trim();

                try {
                    const parsedData = chartDataInput ? JSON.parse(chartDataInput) : {
                        labels: ["Jan", "Feb", "Mar", "Apr", "May"],
                        data: [10, 20, 15, 25, 30]
                    };

                    chartData.chartType = chartType;
                    chartData.chartColor = chartColor;
                    chartData.chartData = parsedData;
                } catch (e) {
                    showNotification('Dữ liệu JSON không hợp lệ!', 'error');
                    return;
                }
            } else if (currentChartType === 'iframe') {
                const iframe = document.getElementById('chartIframe').value.trim();
                if (!iframe) {
                    showNotification('Vui lòng nhập mã iframe!', 'error');
                    return;
                }
                chartData.iframe = iframe;
            }

            if (editingId) {
                // Update existing chart
                const index = charts.findIndex(c => c.id === editingId);
                if (index !== -1) {
                    charts[index] = {
                        ...charts[index],
                        ...chartData
                    };
                    showNotification('Đã cập nhật biểu đồ thành công!', 'success');
                }
            } else {
                // Add new chart
                const newChart = {
                    id: Date.now(),
                    ...chartData,
                    createdAt: new Date().toISOString().split('T')[0]
                };
                charts.unshift(newChart);
                showNotification('Đã thêm biểu đồ thành công!', 'success');
            }

            renderCharts();
            updateStats();
            closeModal();
        }

        function updatePreview() {
            const preview = document.getElementById('chartPreview');

            if (currentChartType === 'tradingview') {
                const symbol = document.getElementById('tradingviewSymbol').value.trim();
                if (symbol) {
                    preview.innerHTML = `
                        <iframe
                            src="https://s.tradingview.com/widgetembed/?frameElementId=tradingview_preview&symbol=${symbol}&interval=D&hidesidetoolbar=1&hidetoptoolbar=1&symboledit=1&saveimage=1&toolbarbg=F1F3F6&studies=%5B%5D&hideideas=1&theme=White&style=1&timezone=Etc%2FUTC&studies_overrides=%7B%7D&overrides=%7B%7D&enabled_features=%5B%5D&disabled_features=%5B%5D&locale=vi&utm_source=localhost&utm_medium=widget&utm_campaign=chart&utm_term=${symbol}"
                            width="100%"
                            height="300"
                            frameborder="0">
                        </iframe>
                    `;
                } else {
                    clearPreview();
                }
            } else if (currentChartType === 'custom') {
                const chartType = document.getElementById('customChartType').value;
                const chartColor = document.getElementById('customChartColor').value;
                const chartDataInput = document.getElementById('customChartData').value.trim();

                try {
                    const parsedData = chartDataInput ? JSON.parse(chartDataInput) : {
                        labels: ["Jan", "Feb", "Mar", "Apr", "May"],
                        data: [10, 20, 15, 25, 30]
                    };

                    preview.innerHTML = '<canvas id="previewCanvas"></canvas>';

                    setTimeout(() => {
                        const canvas = document.getElementById('previewCanvas');
                        if (canvas) {
                            createCustomChart(canvas, {
                                title: 'Preview',
                                chartType,
                                chartColor,
                                chartData: parsedData
                            });
                        }
                    }, 100);
                } catch (e) {
                    preview.innerHTML = `
                        <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--danger);">
                            <i class="fas fa-exclamation-triangle" style="font-size: 2rem; margin-right: 0.5rem;"></i>
                            Dữ liệu JSON không hợp lệ
                        </div>
                    `;
                }
            } else if (currentChartType === 'iframe') {
                const iframe = document.getElementById('chartIframe').value.trim();
                if (iframe && iframe.includes('<iframe') && iframe.includes('</iframe>')) {
                    preview.innerHTML = iframe;
                } else {
                    clearPreview();
                }
            }
        }

        function clearPreview() {
            document.getElementById('chartPreview').innerHTML = `
                <div style="display: flex; align-items: center; justify-content: center; height: 100%; color: var(--gray-500);">
                    <i class="fas fa-chart-area" style="font-size: 2rem; margin-right: 0.5rem;"></i>
                    Preview sẽ hiển thị ở đây
                </div>
            `;
        }

        function closeModal() {
            document.getElementById('chartModal').classList.remove('show');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.remove('show');
            deleteId = null;
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('vi-VN');
        }

        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                padding: 1rem 1.5rem;
                border-radius: 0.5rem;
                color: white;
                font-weight: 500;
                z-index: 9999;
                animation: slideInRight 0.3s ease;
                max-width: 300px;
            `;

            switch (type) {
                case 'success':
                    notification.style.background = 'var(--success)';
                    break;
                case 'error':
                    notification.style.background = 'var(--danger)';
                    break;
                default:
                    notification.style.background = 'var(--primary)';
            }

            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideOutRight 0.3s ease';
                setTimeout(() => {
                    if (document.body.contains(notification)) {
                        document.body.removeChild(notification);
                    }
                }, 300);
            }, 3000);
        }

        // Add CSS for notification animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideInRight {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }

            @keyframes slideOutRight {
                from {
                    transform: translateX(0);
                    opacity: 1;
                }
                to {
                    transform: translateX(100%);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    </script>
@endsection
