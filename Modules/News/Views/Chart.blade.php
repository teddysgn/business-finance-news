@extends('Master::Master')

@section('content')
    {{-- content file ở đâyđây --}}

    {{-- script cnd tailwind  --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/6.6.6/css/flag-icons.min.css" rel="stylesheet">

    <main class="min-h-screen text-gray-900 bg-gray-50">
        <div class="container p-4 mx-auto max-w-7xl">
            <!-- Title Section -->
            <div class="flex items-center justify-center mb-6 text-gray-800">
                <div class="flex items-start gap-3">
                    <i class="text-3xl fas fa-chart-line text-trading-blue"></i>
                    <div class="text-center">
                        <h1 class="text-3xl font-bold text-gray-800 bg-clip-text">
                            TradingView Dashboard
                        </h1>
                        <p class="text-sm text-gray-600">Việt Nam & Thế Giới</p>
                    </div>
                </div>
            </div>

            <!-- Search and Controls Section -->
            <div class="p-6 mb-6 bg-white border border-gray-200 shadow-xl rounded-xl">
                <div class="flex flex-col items-center justify-between gap-4 lg:flex-row">
                    <!-- Search Input -->
                    <div class="relative flex-1 max-w-md">
                        <input type="text" id="symbolSearch" placeholder="Nhập mã cổ phiếu, crypto hoặc vàng..."
                            class="w-full px-4 py-3 pl-12 text-gray-900 placeholder-gray-500 transition-all bg-gray-100 border border-gray-300 rounded-lg focus:border-trading-blue focus:outline-none focus:ring-2 focus:ring-trading-blue/20">
                        <i class="absolute text-gray-500 transform -translate-y-1/2 fas fa-search left-4 top-1/2"></i>
                    </div>

                    <!-- Category Buttons -->
                    <div class="flex flex-wrap gap-2">
                        <button onclick="setCategory('vietnam-stocks')" class="px-4 py-2 font-medium text-white transition-all duration-200 rounded-lg shadow-lg category-btn bg-[#da251d] hover:bg-red-700">
                            <span class="flag-vn"></span>CK Việt Nam
                        </button>
                        <button onclick="setCategory('global-stocks')" class="px-4 py-2 font-medium text-white transition-all duration-200 rounded-lg shadow-lg category-btn bg-trading-blue bg-blue-500 hover:bg-blue-600">
                            <span class="flag-us"></span>CK Thế Giới
                        </button>
                        <button onclick="setCategory('crypto')" class="px-4 py-2 font-medium text-white transition-all duration-200 rounded-lg shadow-lg category-btn bg-green-500 hover:bg-green-600">
                            <i class="mr-2 fab fa-bitcoin"></i>Crypto
                        </button>
                        <button onclick="setCategory('gold')" class="px-4 py-2 font-medium text-white transition-all duration-200 rounded-lg shadow-lg category-btn bg-yellow-500 hover:bg-yellow-600">
                            <i class="mr-2 fas fa-coins"></i>Vàng & Hàng hóa
                        </button>
                    </div>

                    <!-- Search Button -->
                    <button onclick="searchSymbol()" class="flex items-center gap-2 px-6 py-3 font-medium text-white transition-all duration-200 rounded-lg shadow-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 min-w-fit">
                        <i class="fas fa-search"></i>
                        Tìm kiếm
                    </button>
                </div>

                <!-- Quick Access Symbols -->
                <div class="pt-4 mt-6 border-t border-gray-200">
                    <h3 class="mb-3 text-sm font-semibold text-gray-600">Truy cập nhanh:</h3>

                    <!-- Global Stocks -->
                    <div class="mb-4">
                        <h4 class="flex items-center mb-2 text-xs font-semibold text-trading-blue">
                            <span class="flag-us"></span>Chứng khoán Thế Giới
                        </h4>
                        <div class="flex flex-wrap gap-2">
                            <button onclick="loadSymbol('AAPL')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">AAPL</button>
                            <button onclick="loadSymbol('GOOGL')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">GOOGL</button>
                            <button onclick="loadSymbol('MSFT')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">MSFT</button>
                            <button onclick="loadSymbol('TSLA')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">TSLA</button>
                            <button onclick="loadSymbol('NVDA')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">NVDA</button>
                            <button onclick="loadSymbol('AMZN')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-blue/10 hover:bg-trading-blue/20 text-trading-blue border-trading-blue/30">AMZN</button>
                        </div>
                    </div>

                    <!-- Crypto & Gold -->
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <h4 class="flex items-center mb-2 text-xs font-semibold text-trading-green">
                                <i class="mr-2 fab fa-bitcoin"></i>Cryptocurrency
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                <button onclick="loadSymbol('BTCUSD')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-green/10 hover:bg-trading-green/20 text-trading-green border-trading-green/30">BTC/USD</button>
                                <button onclick="loadSymbol('ETHUSD')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-green/10 hover:bg-trading-green/20 text-trading-green border-trading-green/30">ETH/USD</button>
                                <button onclick="loadSymbol('BNBUSD')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-green/10 hover:bg-trading-green/20 text-trading-green border-trading-green/30">BNB/USD</button>
                            </div>
                        </div>
                        <div>
                            <h4 class="flex items-center mb-2 text-xs font-semibold text-trading-yellow">
                                <i class="mr-2 fas fa-coins"></i>Vàng & Hàng hóa
                            </h4>
                            <div class="flex flex-wrap gap-2">
                                <button onclick="loadSymbol('XAUUSD')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-yellow/10 hover:bg-trading-yellow/20 text-trading-yellow border-trading-yellow/30">Gold</button>
                                <button onclick="loadSymbol('XAGUSD')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-yellow/10 hover:bg-trading-yellow/20 text-trading-yellow border-trading-yellow/30">Silver</button>
                                <button onclick="loadSymbol('USOIL')" class="px-3 py-2 text-sm font-medium transition-all border rounded-lg quick-symbol bg-trading-yellow/10 hover:bg-trading-yellow/20 text-trading-yellow border-trading-yellow/30">Oil</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Symbol Display -->
            <div class="p-4 mb-6 bg-white border border-gray-200 shadow-xl rounded-xl">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 rounded-lg bg-trading-blue/10">
                            <i class="text-xl fas fa-chart-area text-trading-blue"></i>
                        </div>
                        <span class="text-lg font-semibold text-gray-700">Đang xem: </span>
                        <span id="currentSymbol" class="text-xl font-bold text-trading-green">BTC/USDT</span>
                        <div id="symbolType" class="px-2 py-1 text-xs font-medium rounded-full bg-trading-green/10 text-trading-green">
                            Crypto
                        </div>
                        <div class="px-2 py-1 text-xs font-medium text-green-800 bg-green-100 rounded-full">
                            Live
                        </div>
                    </div>
                    <div class="flex gap-2">
                        <button onclick="toggleFullscreen()" class="px-3 py-2 text-gray-700 transition-all bg-gray-100 border border-gray-200 rounded-lg hover:bg-gray-200" title="Toàn màn hình">
                            <i class="fas fa-expand"></i>
                        </button>
                        <button onclick="refreshChart()" class="px-3 py-2 text-gray-700 transition-all bg-gray-100 border border-gray-200 rounded-lg hover:bg-gray-200" title="Làm mới">
                            <i class="fas fa-sync"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- TradingView Chart Container -->
            <div class="overflow-hidden bg-white border border-gray-200 shadow-xl rounded-xl">
                <div id="chartContainer" class="relative">
                    <iframe id="tradingViewChart"
                        src="https://s.tradingview.com/widgetembed/?frameElementId=tradingview_chart&symbol=BINANCE:BTCUSDT&interval=D&hidesidetoolbar=1&hidetoptoolbar=0&symboledit=1&saveimage=1&toolbarbg=f1f3f6&studies=[]&hideideas=1&theme=light&style=1&timezone=Etc%2FUTC&studies_overrides={}&overrides={}&enabled_features=[]&disabled_features=[]&locale=vi&utm_source=localhost&utm_medium=widget&utm_campaign=chart&utm_term=BINANCE:BTCUSDT"
                        class="w-full h-[600px] border-0" allowtransparency="true" scrolling="no" allowfullscreen></iframe>

                    <!-- Loading Overlay -->
                    <div id="loadingOverlay" class="absolute inset-0 flex items-center justify-center hidden bg-white bg-opacity-95 backdrop-blur-sm">
                        <div class="text-center">
                            <div class="w-12 h-12 mx-auto mb-4 border-b-2 rounded-full animate-spin border-trading-blue"></div>
                            <p class="font-medium text-gray-600">Đang tải biểu đồ...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="py-6 mt-8 text-center border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Dữ liệu được cung cấp bởi TradingView •
                    <span class="font-medium text-trading-blue">Real-time Market Data</span> •
                    <span class="font-medium text-[#da251d]">Hỗ trợ TTCK Việt Nam</span>
                </p>
            </div>
        </div>
    </main>
@endsection

@section('js')
    {{-- script ở đây --}}
    <script>
        let currentSymbol = 'BINANCE:BTCUSDT'; // Biểu tượng Bitcoin trên sàn Binance
        let currentCategory = 'crypto'; // Danh mục là tiền điện tử


        // Load symbol function
        function loadSymbol(symbol) {
            currentSymbol = symbol;
            document.getElementById('currentSymbol').textContent = symbol;

            // Update symbol type badge
            const symbolTypeElement = document.getElementById('symbolType');
            if (symbol.includes('HOSE:') || symbol.includes('HNX:')) {
                symbolTypeElement.textContent = 'Chứng khoán VN';
                symbolTypeElement.className = 'px-2 py-1 text-xs font-medium rounded-full bg-[#da251d]/10 text-[#da251d]';
            } else if (symbol.includes('BTC') || symbol.includes('ETH') || symbol.includes('BNB')) {
                symbolTypeElement.textContent = 'Cryptocurrency';
                symbolTypeElement.className = 'px-2 py-1 text-xs font-medium rounded-full bg-trading-green/10 text-trading-green';
            } else if (symbol.includes('XAU') || symbol.includes('XAG') || symbol.includes('OIL')) {
                symbolTypeElement.textContent = 'Hàng hóa';
                symbolTypeElement.className = 'px-2 py-1 text-xs font-medium rounded-full bg-trading-yellow/10 text-trading-yellow';
            } else {
                symbolTypeElement.textContent = 'Chứng khoán QT';
                symbolTypeElement.className = 'px-2 py-1 text-xs font-medium rounded-full bg-trading-blue/10 text-trading-blue';
            }

            // Update chart
            updateChart(symbol);
            showNotification(`Đã tải biểu đồ ${symbol}`, 'success');
        }

        // Search symbol function
        function searchSymbol() {
            const searchInput = document.getElementById('symbolSearch');
            const symbol = searchInput.value.trim().toUpperCase();

            if (symbol) {
                loadSymbol(symbol);
            } else {
                showNotification('Vui lòng nhập mã chứng khoán!', 'error');
            }
        }

        // Set category function
        function setCategory(category) {
            currentCategory = category;
            // Visual feedback for category selection
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.style.transform = 'scale(1)';
            });
            event.target.style.transform = 'scale(0.95)';
            setTimeout(() => {
                event.target.style.transform = 'scale(1)';
            }, 150);
        }

        // Update chart function
        function updateChart(symbol) {
            const iframe = document.getElementById('tradingViewChart');
            const loadingOverlay = document.getElementById('loadingOverlay');

            // Show loading
            loadingOverlay.classList.remove('hidden');

            // Update iframe src with light theme
            const newSrc =
                `https://s.tradingview.com/widgetembed/?frameElementId=tradingview_chart&symbol=${symbol}&interval=D&hidesidetoolbar=1&hidetoptoolbar=0&symboledit=1&saveimage=1&toolbarbg=f1f3f6&studies=[]&hideideas=1&theme=light&style=1&timezone=Etc%2FUTC&studies_overrides={}&overrides={}&enabled_features=[]&disabled_features=[]&locale=vi&utm_source=localhost&utm_medium=widget&utm_campaign=chart&utm_term=${symbol}`;

            iframe.src = newSrc;

            // Hide loading after delay
            setTimeout(() => {
                loadingOverlay.classList.add('hidden');
            }, 2000);
        }

        // Refresh chart function
        function refreshChart() {
            updateChart(currentSymbol);
            showNotification('Đã làm mới biểu đồ', 'info');
        }

        // Toggle fullscreen function
        function toggleFullscreen() {
            const chartContainer = document.getElementById('chartContainer');
            if (!document.fullscreenElement) {
                chartContainer.requestFullscreen().catch(err => {
                    showNotification('Không thể chuyển toàn màn hình', 'error');
                });
            } else {
                document.exitFullscreen();
            }
        }

        // Show notification function
        function showNotification(message, type = 'info') {
            // Remove existing notification
            const existingNotification = document.getElementById('notification');
            if (existingNotification) {
                existingNotification.remove();
            }

            // Create notification
            const notification = document.createElement('div');
            notification.id = 'notification';
            notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' :
                type === 'error' ? 'bg-red-500 text-white' :
                'bg-blue-500 text-white'
            }`;
            notification.textContent = message;

            document.body.appendChild(notification);

            // Auto remove after 3 seconds
            setTimeout(() => {
                if (notification) {
                    notification.style.opacity = '0';
                    setTimeout(() => notification.remove(), 300);
                }
            }, 3000);
        }

        // Handle Enter key in search input
        document.getElementById('symbolSearch').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchSymbol();
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            showNotification('TradingView Dashboard đã sẵn sàng!', 'success');
        });
    </script>
@endsection
