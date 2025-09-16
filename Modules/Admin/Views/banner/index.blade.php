@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/banner.css') }}">
@endsection
@section('content')
    <main class="bg-gray-50">

        <div class="min-h-screen">
            @include('Admin::components.header', [
                'pageTitle' => 'Quản lý Banner',
                'pageDescription' => 'Quản lý banner của hệ thống',
            ])

            <!-- Stats Cards -->
            <div class="px-4 lg:px-6 py-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Tổng Banner</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2" id="totalBanners">24</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-arrow-up text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">+8%</span>
                                    <span class="text-gray-500 ml-1">tháng trước</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-primary to-blue-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-images text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Đang hoạt động</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2" id="activeBanners">18</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-check-circle text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">75%</span>
                                    <span class="text-gray-500 ml-1">tổng banner</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-success to-green-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-eye text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Lượt click</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2">12.5K</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-arrow-up text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">+15%</span>
                                    <span class="text-gray-500 ml-1">tuần trước</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-mouse-pointer text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Nhóm Banner</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2" id="totalGroups">6</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-layer-group text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">+2</span>
                                    <span class="text-gray-500 ml-1">nhóm mới</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-warning to-orange-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-layer-group text-white text-xl"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Banner Management -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6">
                        <!-- Filters -->
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6 space-y-4 lg:space-y-0">
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                                <div class="relative">
                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" id="bannerSearch" placeholder="Tìm kiếm banner..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent w-full sm:w-64">
                                </div>
                                <select id="bannerGroupFilter" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Tất cả nhóm</option>
                                </select>
                                <select id="bannerStatusFilter" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="active">Đang hoạt động</option>
                                    <option value="inactive">Tạm dừng</option>
                                </select>
                            </div>
                            <div class="flex space-x-3">

                                <button onclick="openAddBannerModal()" class="bg-primary text-white px-4 py-2 rounded-xl hover:bg-blue-600 transition-all duration-200 font-medium">
                                    <i class="fas fa-plus mr-2"></i>Thêm banner mới
                                </button>
                            </div>
                        </div>

                        <!-- Banners List -->
                        <div id="bannersList" class="">
                            <div class="overflow-x-auto">
                                <table id="bannerTable" class="w-full">
                                    <thead>
                                        <tr class="border-b border-gray-200">
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Hình ảnh</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Tiêu đề</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Nhóm</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Trạng thái</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Lượt click</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Ngày tạo</th>
                                            <th class="text-left py-3 px-4 font-semibold text-gray-700">Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody id="bannersTableBody">
                                        <!-- Banners will be populated here -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Banner Modal -->
        <div id="bannerModal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-6 w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 id="bannerModalTitle" class="text-xl font-semibold text-gray-900">Thêm banner</h3>
                    <button onclick="closeBannerModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="bannerForm" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tiêu đề *</label>
                            <input type="text" id="bannerTitle" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập tiêu đề banner">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Nhóm banner *</label>
                            <select id="bannerGroup" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Chọn nhóm banner</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Hình ảnh *</label>
                        <div id="imageUpload" class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center cursor-pointer hover:border-primary transition-colors">
                            <div id="uploadPlaceholder">
                                <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-4"></i>
                                <p class="text-gray-600 mb-2">Kéo thả hình ảnh vào đây hoặc click để chọn</p>
                                <p class="text-sm text-gray-400">Hỗ trợ: JPG, PNG, GIF (tối đa 5MB)</p>
                            </div>
                            <div id="imagePreview" class="hidden">
                                <img id="previewImg" class="image-preview mx-auto rounded-lg mb-4">
                                <button type="button" onclick="removeImage()" class="text-danger hover:text-red-700 transition-colors">
                                    <i class="fas fa-trash mr-1"></i>Xóa hình ảnh
                                </button>
                            </div>
                        </div>
                        <input type="file" id="imageInput" accept="image/*" class="hidden">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link đích</label>
                        <input type="url" id="bannerLink" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="https://example.com">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                        <textarea id="bannerDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập mô tả cho banner"></textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Thứ tự hiển thị</label>
                            <input type="number" id="bannerOrder" min="0" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="0">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Trạng thái</label>
                            <select id="bannerStatus" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="active">Đang hoạt động</option>
                                <option value="inactive">Tạm dừng</option>
                            </select>
                        </div>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="closeBannerModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                            Hủy
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-primary text-white rounded-xl hover:bg-blue-600 transition-colors">
                            <span id="bannerSubmitText">Thêm banner</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-trash text-2xl text-danger"></i>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Xác nhận xóa</h3>
                    <p id="deleteMessage" class="text-gray-600 mb-6">Bạn có chắc chắn muốn xóa banner này?</p>
                    <div class="flex space-x-3">
                        <button onclick="closeDeleteModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                            Hủy
                        </button>
                        <button onclick="confirmDelete()" class="flex-1 px-4 py-2 bg-danger text-white rounded-xl hover:bg-red-600 transition-colors">
                            Xóa
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Notification -->
        <div id="notification" class="fixed top-4 right-4 z-50 hidden">
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-4 min-w-[300px]">
                <div class="flex items-center">
                    <div id="notificationIcon" class="w-8 h-8 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-check text-white"></i>
                    </div>
                    <div class="flex-1">
                        <p id="notificationMessage" class="text-sm font-medium text-gray-900"></p>
                    </div>
                    <button onclick="hideNotification()" class="text-gray-400 hover:text-gray-600 ml-2">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    </main>
@endsection

@section('js')
    <script>
        // Sample data
        let bannerGroups = [{
                id: 1,
                name: 'Trang chủ',
                description: 'Banner hiển thị trên trang chủ',
                status: 'active',
                createdAt: '2024-01-15',
                bannerCount: 8
            },
            {
                id: 2,
                name: 'Tin tức',
                description: 'Banner cho trang tin tức',
                status: 'active',
                createdAt: '2024-01-20',
                bannerCount: 5
            },
            {
                id: 3,
                name: 'Sản phẩm',
                description: 'Banner quảng cáo sản phẩm',
                status: 'active',
                createdAt: '2024-02-01',
                bannerCount: 6
            },
            {
                id: 4,
                name: 'Khuyến mãi',
                description: 'Banner khuyến mãi đặc biệt',
                status: 'active',
                createdAt: '2024-02-10',
                bannerCount: 3
            },
            {
                id: 5,
                name: 'Sidebar',
                description: 'Banner thanh bên',
                status: 'inactive',
                createdAt: '2024-02-15',
                bannerCount: 2
            },
            {
                id: 6,
                name: 'Footer',
                description: 'Banner cuối trang',
                status: 'active',
                createdAt: '2024-02-20',
                bannerCount: 0
            }
        ];

        let banners = [{
                id: 1,
                title: 'Banner Tết 2024',
                groupId: 1,
                groupName: 'Trang chủ',
                image: '/placeholder.svg?height=200&width=400&text=Banner+Tết+2024',
                link: 'https://example.com/tet',
                description: 'Banner chúc mừng năm mới',
                order: 1,
                status: 'active',
                createdAt: '2024-01-15',
                clicks: 1250
            },
            {
                id: 2,
                title: 'Khuyến mãi mùa hè',
                groupId: 4,
                groupName: 'Khuyến mãi',
                image: '/placeholder.svg?height=200&width=400&text=Khuyến+mãi+mùa+hè',
                link: 'https://example.com/summer',
                description: 'Giảm giá đến 50%',
                order: 1,
                status: 'active',
                createdAt: '2024-01-20',
                clicks: 890
            },
            {
                id: 3,
                title: 'Sản phẩm mới',
                groupId: 3,
                groupName: 'Sản phẩm',
                image: '/placeholder.svg?height=200&width=400&text=Sản+phẩm+mới',
                link: 'https://example.com/new',
                description: 'Ra mắt sản phẩm mới',
                order: 2,
                status: 'active',
                createdAt: '2024-02-01',
                clicks: 650
            },
            {
                id: 4,
                title: 'Tin tức nổi bật',
                groupId: 2,
                groupName: 'Tin tức',
                image: '/placeholder.svg?height=200&width=400&text=Tin+tức+nổi+bật',
                link: 'https://example.com/news',
                description: 'Cập nhật tin tức mới nhất',
                order: 1,
                status: 'inactive',
                createdAt: '2024-02-05',
                clicks: 420
            },
            {
                id: 5,
                title: 'Black Friday',
                groupId: 4,
                groupName: 'Khuyến mãi',
                image: '/placeholder.svg?height=200&width=400&text=Black+Friday',
                link: 'https://example.com/blackfriday',
                description: 'Siêu sale Black Friday',
                order: 2,
                status: 'active',
                createdAt: '2024-02-10',
                clicks: 1580
            },
            {
                id: 6,
                title: 'Đăng ký thành viên',
                groupId: 1,
                groupName: 'Trang chủ',
                image: '/placeholder.svg?height=200&width=400&text=Đăng+ký+thành+viên',
                link: 'https://example.com/register',
                description: 'Ưu đãi cho thành viên mới',
                order: 3,
                status: 'active',
                createdAt: '2024-02-15',
                clicks: 320
            }
        ];

        let currentEditingBanner = null;
        let deleteTarget = null;
        let currentViewMode = 'grid';

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            renderBanners();
            updateStats();

            populateGroupDropdowns();
        });



        function changeViewMode() {
            currentViewMode = document.getElementById('viewMode').value;
            if (currentViewMode === 'grid') {
                document.getElementById('bannersGrid').classList.remove('hidden');
                document.getElementById('bannersList').classList.add('hidden');
            } else {
                document.getElementById('bannersGrid').classList.add('hidden');
                document.getElementById('bannersList').classList.remove('hidden');
                renderBannersTable();
            }
        }

        function renderBanners() {
            if (currentViewMode === 'list') {
                renderBannersGrid();
            } else {
                renderBannersTable();
            }
        }

        function renderBannersGrid() {
            const grid = document.getElementById('bannersGrid');
            grid.innerHTML = '';

            banners.forEach(banner => {
                const card = document.createElement('div');
                card.className = 'bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover-lift';
                card.innerHTML = `
                    <div class="relative">
                        <img src="${banner.image}" alt="${banner.title}" class="w-full h-48 object-cover">
                        <div class="absolute top-3 right-3">
                            <span class="status-badge ${banner.status === 'active' ? 'status-active' : 'status-inactive'}">
                                <i class="fas fa-circle text-xs"></i>
                                ${banner.status === 'active' ? 'Hoạt động' : 'Tạm dừng'}
                            </span>
                        </div>
                        <div class="absolute bottom-3 left-3">
                            <span class="bg-black bg-opacity-50 text-white px-2 py-1 rounded-lg text-sm">
                                <i class="fas fa-mouse-pointer mr-1"></i>
                                ${banner.clicks} clicks
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-semibold text-gray-900 truncate">${banner.title}</h3>
                            <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                #${banner.order}
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 mb-2">${banner.groupName}</p>
                        <p class="text-sm text-gray-500 mb-4 line-clamp-2">${banner.description || '-'}</p>
                        <div class="flex items-center justify-between">
                            <span class="text-xs text-gray-400">${formatDate(banner.createdAt)}</span>
                            <div class="flex space-x-2">
                                <button onclick="editBanner(${banner.id})" class="text-primary hover:text-blue-700 transition-colors">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button onclick="deleteBanner(${banner.id})" class="text-danger hover:text-red-700 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                grid.appendChild(card);
            });
        }

        function renderBannersTable() {
            const tbody = document.getElementById('bannersTableBody');
            tbody.innerHTML = '';

            banners.forEach(banner => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-100 hover:bg-gray-50 transition-colors';
                row.innerHTML = `
                    <td class="py-4 px-4">
                        <img src="${banner.image}" alt="${banner.title}" class="w-16 h-10 object-cover rounded-lg">
                    </td>
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-900">${banner.title}</div>
                        <div class="text-sm text-gray-500">${banner.description || '-'}</div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">
                            ${banner.groupName}
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="status-badge ${banner.status === 'active' ? 'status-active' : 'status-inactive'}">
                            <i class="fas fa-circle text-xs"></i>
                            ${banner.status === 'active' ? 'Hoạt động' : 'Tạm dừng'}
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="font-medium text-gray-900">${banner.clicks}</span>
                    </td>
                    <td class="py-4 px-4 text-gray-600">${formatDate(banner.createdAt)}</td>
                    <td class="py-4 px-4">
                        <div class="flex space-x-2">
                            <button onclick="editBanner(${banner.id})" class="text-primary hover:text-blue-700 transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteBanner(${banner.id})" class="text-danger hover:text-red-700 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function updateStats() {
            document.getElementById('totalBanners').textContent = banners.length;
            document.getElementById('totalGroups').textContent = bannerGroups.length;
            document.getElementById('activeBanners').textContent = banners.filter(b => b.status === 'active').length;
        }

        function populateGroupDropdowns() {
            const selects = ['bannerGroup', 'bannerGroupFilter'];
            selects.forEach(selectId => {
                const select = document.getElementById(selectId);
                if (selectId === 'bannerGroupFilter') {
                    select.innerHTML = '<option value="">Tất cả nhóm</option>';
                } else {
                    select.innerHTML = '<option value="">Chọn nhóm banner</option>';
                }

                bannerGroups.forEach(group => {
                    const option = document.createElement('option');
                    option.value = group.id;
                    option.textContent = group.name;
                    select.appendChild(option);
                });
            });
        }

        // Banner Management
        function openAddBannerModal() {
            currentEditingBanner = null;
            document.getElementById('bannerModalTitle').textContent = 'Thêm banner';
            document.getElementById('bannerSubmitText').textContent = 'Thêm banner';
            document.getElementById('bannerForm').reset();
            resetImageUpload();
            document.getElementById('bannerModal').classList.remove('hidden');
            document.getElementById('bannerModal').classList.add('flex');
        }

        function editBanner(id) {
            currentEditingBanner = banners.find(b => b.id === id);
            if (!currentEditingBanner) return;

            document.getElementById('bannerModalTitle').textContent = 'Chỉnh sửa banner';
            document.getElementById('bannerSubmitText').textContent = 'Cập nhật';
            document.getElementById('bannerTitle').value = currentEditingBanner.title;
            document.getElementById('bannerGroup').value = currentEditingBanner.groupId;
            document.getElementById('bannerLink').value = currentEditingBanner.link || '';
            document.getElementById('bannerDescription').value = currentEditingBanner.description || '';
            document.getElementById('bannerOrder').value = currentEditingBanner.order;
            document.getElementById('bannerStatus').value = currentEditingBanner.status;

            // Show existing image
            if (currentEditingBanner.image) {
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('previewImg').src = currentEditingBanner.image;
            }

            document.getElementById('bannerModal').classList.remove('hidden');
            document.getElementById('bannerModal').classList.add('flex');
        }

        function closeBannerModal() {
            document.getElementById('bannerModal').classList.add('hidden');
            document.getElementById('bannerModal').classList.remove('flex');
            currentEditingBanner = null;
            resetImageUpload();
        }

        function handleBannerSubmit(e) {
            e.preventDefault();

            const groupId = parseInt(document.getElementById('bannerGroup').value);
            const group = bannerGroups.find(g => g.id === groupId);

            const formData = {
                title: document.getElementById('bannerTitle').value,
                groupId: groupId,
                groupName: group ? group.name : '',
                link: document.getElementById('bannerLink').value,
                description: document.getElementById('bannerDescription').value,
                order: parseInt(document.getElementById('bannerOrder').value) || 0,
                status: document.getElementById('bannerStatus').value,
                image: document.getElementById('previewImg').src || '/placeholder.svg?height=200&width=400&text=Default+Banner'
            };

            if (currentEditingBanner) {
                // Update existing banner
                Object.assign(currentEditingBanner, formData);
                showNotification('Cập nhật banner thành công!', 'success');
            } else {
                // Add new banner
                const newBanner = {
                    id: Date.now(),
                    ...formData,
                    createdAt: new Date().toISOString().split('T')[0],
                    clicks: 0
                };
                banners.push(newBanner);

                // Update group banner count
                if (group) {
                    group.bannerCount++;
                }

                showNotification('Thêm banner thành công!', 'success');
            }

            renderBanners();
            updateStats();
            closeBannerModal();
        }

        function deleteBanner(id) {
            const banner = banners.find(b => b.id === id);
            if (!banner) return;

            deleteTarget = {
                type: 'banner',
                id
            };
            document.getElementById('deleteMessage').textContent =
                `Bạn có chắc chắn muốn xóa banner "${banner.title}"?`;
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModal').classList.add('flex');
        }

        // Image Upload
        function handleDragOver(e) {
            e.preventDefault();
            e.currentTarget.classList.add('drag-over');
        }

        function handleDrop(e) {
            e.preventDefault();
            e.currentTarget.classList.remove('drag-over');

            const files = e.dataTransfer.files;
            if (files.length > 0) {
                handleImageFile(files[0]);
            }
        }

        function handleImageSelect(e) {
            const file = e.target.files[0];
            if (file) {
                handleImageFile(file);
            }
        }

        function handleImageFile(file) {
            if (!file.type.startsWith('image/')) {
                showNotification('Vui lòng chọn file hình ảnh!', 'error');
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                showNotification('File quá lớn! Vui lòng chọn file nhỏ hơn 5MB.', 'error');
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('uploadPlaceholder').classList.add('hidden');
                document.getElementById('imagePreview').classList.remove('hidden');
                document.getElementById('previewImg').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }

        function removeImage() {
            resetImageUpload();
        }

        function resetImageUpload() {
            document.getElementById('uploadPlaceholder').classList.remove('hidden');
            document.getElementById('imagePreview').classList.add('hidden');
            document.getElementById('previewImg').src = '';
            document.getElementById('imageInput').value = '';
        }

        // Delete Modal
        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            document.getElementById('deleteModal').classList.remove('flex');
            deleteTarget = null;
        }

        function confirmDelete() {
            if (!deleteTarget) return;

            if (deleteTarget.type === 'banner') {
                // Delete banner and update group count
                const banner = banners.find(b => b.id === deleteTarget.id);
                if (banner) {
                    const group = bannerGroups.find(g => g.id === banner.groupId);
                    if (group) {
                        group.bannerCount--;
                    }
                }
                banners = banners.filter(b => b.id !== deleteTarget.id);
                renderBanners();
                showNotification('Xóa banner thành công!', 'success');
            }

            updateStats();
            closeDeleteModal();
        }

        // Filters
        function filterBanners() {
            const search = document.getElementById('bannerSearch').value.toLowerCase();
            const groupFilter = document.getElementById('bannerGroupFilter').value;
            const status = document.getElementById('bannerStatusFilter').value;

            if (currentViewMode === 'grid') {
                const cards = document.querySelectorAll('#bannersGrid > div');
                cards.forEach((card, index) => {
                    const banner = banners[index];
                    if (!banner) return;

                    const matchesSearch = banner.title.toLowerCase().includes(search) ||
                        banner.description.toLowerCase().includes(search);
                    const matchesGroup = !groupFilter || banner.groupId.toString() === groupFilter;
                    const matchesStatus = !status || banner.status === status;

                    card.style.display = matchesSearch && matchesGroup && matchesStatus ? '' : 'none';
                });
            } else {
                const rows = document.querySelectorAll('#bannersTableBody tr');
                rows.forEach((row, index) => {
                    const banner = banners[index];
                    if (!banner) return;

                    const matchesSearch = banner.title.toLowerCase().includes(search) ||
                        banner.description.toLowerCase().includes(search);
                    const matchesGroup = !groupFilter || banner.groupId.toString() === groupFilter;
                    const matchesStatus = !status || banner.status === status;

                    row.style.display = matchesSearch && matchesGroup && matchesStatus ? '' : 'none';
                });
            }
        }

        // Utility functions
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('vi-VN');
        }

        function showNotification(message, type = 'success') {
            const notification = document.getElementById('notification');
            const icon = document.getElementById('notificationIcon');
            const messageEl = document.getElementById('notificationMessage');

            messageEl.textContent = message;

            if (type === 'success') {
                icon.className = 'w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-success';
                icon.innerHTML = '<i class="fas fa-check text-white"></i>';
            } else if (type === 'error') {
                icon.className = 'w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-danger';
                icon.innerHTML = '<i class="fas fa-times text-white"></i>';
            }

            notification.classList.remove('hidden');

            setTimeout(() => {
                hideNotification();
            }, 3000);
        }

        function hideNotification() {
            document.getElementById('notification').classList.add('hidden');
        }

        function exportData() {
            const data = {
                banners: banners,
                exportDate: new Date().toISOString()
            };

            const blob = new Blob([JSON.stringify(data, null, 2)], {
                type: 'application/json'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `banner-data-${new Date().toISOString().split('T')[0]}.json`;
            a.click();
            URL.revokeObjectURL(url);

            showNotification('Xuất dữ liệu thành công!', 'success');
        }

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('modal')) {
                if (e.target.id === 'bannerModal') closeBannerModal();
                if (e.target.id === 'deleteModal') closeDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeBannerModal();
                closeDeleteModal();
            }
        });


        $(document).ready(function() {
            $('#bannerTable').DataTable();
        });
    </script>
@endsection
