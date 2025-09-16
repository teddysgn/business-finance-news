@extends('Admin::master')
@section('css')
    <link rel="stylesheet" href="{{ mix('css/banner-group.css') }}">
@endsection
@section('content')
    <main class="bg-gray-50">
        <div class="min-h-screen">
            <!-- Header -->
            <div class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
                <div class="px-4 lg:px-6 py-4">
                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                        <!-- Mobile Toggle Button -->
                        <button id="toggleSidebarMobile" class="lg:hidden p-2 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-xl transition-all duration-200">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Desktop Toggle Button -->
                        <button id="toggleSidebarDesktop" class="hidden lg:flex items-center justify-center w-10 h-10 text-gray-600 hover:text-primary hover:bg-gray-100 rounded-xl transition-all duration-200 toggle-btn" title="Toggle Sidebar (Ctrl+B)">
                            <i class="fas fa-bars text-lg" id="desktopToggleIcon"></i>
                        </button>
                        <div>
                            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 mb-2">
                                <i class="fas fa-layer-group text-primary mr-3"></i>
                                Quản lý Nhóm Banner
                            </h1>
                            <p class="text-gray-600">Quản lý các nhóm banner của hệ thống</p>
                        </div>
                        <div class="flex space-x-3 mt-4 lg:mt-0">
                            <a href="banners.html" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-200 transition-all duration-200">
                                <i class="fas fa-images mr-2"></i>Quản lý Banner
                            </a>
                            <button onclick="exportData()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-xl hover:bg-gray-200 transition-all duration-200">
                                <i class="fas fa-download mr-2"></i>Xuất dữ liệu
                            </button>
                            <button onclick="openAddGroupModal()" class="bg-primary text-white px-4 py-2 rounded-xl hover:bg-blue-600 transition-all duration-200 font-medium">
                                <i class="fas fa-plus mr-2"></i>Thêm nhóm mới
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="px-4 lg:px-6 py-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6 mb-6">
                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Tổng Nhóm</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2" id="totalGroups">6</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-arrow-up text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">+2</span>
                                    <span class="text-gray-500 ml-1">nhóm mới</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-success to-green-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-layer-group text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100 hover-lift">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600 mb-1">Đang hoạt động</p>
                                <p class="text-3xl font-bold text-gray-900 mb-2" id="activeGroups">5</p>
                                <div class="flex items-center text-sm">
                                    <i class="fas fa-check-circle text-success text-xs mr-1"></i>
                                    <span class="text-success font-medium">83%</span>
                                    <span class="text-gray-500 ml-1">tổng nhóm</span>
                                </div>
                            </div>
                            <div class="w-14 h-14 bg-gradient-to-br from-primary to-blue-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-eye text-white text-xl"></i>
                            </div>
                        </div>
                    </div>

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
                            <div class="w-14 h-14 bg-gradient-to-br from-warning to-orange-600 rounded-2xl flex items-center justify-center">
                                <i class="fas fa-images text-white text-xl"></i>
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
                </div>

                <!-- Groups Management -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
                    <div class="p-6">
                        <!-- Filters -->
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between mb-6 space-y-4 lg:space-y-0">
                            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-4">
                                <div class="relative">
                                    <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                                    <input type="text" id="groupSearch" placeholder="Tìm kiếm nhóm banner..." class="pl-10 pr-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent w-full sm:w-64">
                                </div>
                                <select id="groupStatusFilter" class="px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                                    <option value="">Tất cả trạng thái</option>
                                    <option value="active">Đang hoạt động</option>
                                    <option value="inactive">Tạm dừng</option>
                                </select>
                            </div>
                        </div>

                        <!-- Groups Table -->
                        <div class="overflow-x-auto">
                            <table id="bannerTable" class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">STT</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Tên nhóm</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Mô tả</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Số banner</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Trạng thái</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Ngày tạo</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-700">Thao tác</th>
                                    </tr>
                                </thead>
                                <tbody id="groupsTableBody">
                                    <!-- Groups will be populated here -->
                                </tbody>
                            </table>
                            <script>
                                $(document).ready(function() {
                                    $('#bannerTable').DataTable();
                                });
                            </script>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Add/Edit Group Modal -->
        <div id="groupModal" class="fixed inset-0 bg-black bg-opacity-50 modal hidden items-center justify-center z-50">
            <div class="bg-white rounded-2xl p-6 w-full max-w-md mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-6">
                    <h3 id="groupModalTitle" class="text-xl font-semibold text-gray-900">Thêm nhóm banner</h3>
                    <button onclick="closeGroupModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>

                <form id="groupForm" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tên nhóm *</label>
                        <input type="text" id="groupName" required class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập tên nhóm banner">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Mô tả</label>
                        <textarea id="groupDescription" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Nhập mô tả cho nhóm banner"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Trạng thái</label>
                        <select id="groupStatus" class="w-full px-4 py-2 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary focus:border-transparent">
                            <option value="active">Đang hoạt động</option>
                            <option value="inactive">Tạm dừng</option>
                        </select>
                    </div>

                    <div class="flex space-x-3 pt-4">
                        <button type="button" onclick="closeGroupModal()" class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                            Hủy
                        </button>
                        <button type="submit" class="flex-1 px-4 py-2 bg-primary text-white rounded-xl hover:bg-blue-600 transition-colors">
                            <span id="groupSubmitText">Thêm nhóm</span>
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
                    <p id="deleteMessage" class="text-gray-600 mb-6">Bạn có chắc chắn muốn xóa nhóm này?</p>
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
                name: "Trang chủ",
                description: "Banner hiển thị trên trang chủ",
                status: "active",
                createdAt: "2024-01-15",
                bannerCount: 8,
            },
            {
                id: 2,
                name: "Tin tức",
                description: "Banner cho trang tin tức",
                status: "active",
                createdAt: "2024-01-20",
                bannerCount: 5,
            },
            {
                id: 3,
                name: "Sản phẩm",
                description: "Banner quảng cáo sản phẩm",
                status: "active",
                createdAt: "2024-02-01",
                bannerCount: 6,
            },
            {
                id: 4,
                name: "Khuyến mãi",
                description: "Banner khuyến mãi đặc biệt",
                status: "active",
                createdAt: "2024-02-10",
                bannerCount: 3,
            },
            {
                id: 5,
                name: "Sidebar",
                description: "Banner thanh bên",
                status: "inactive",
                createdAt: "2024-02-15",
                bannerCount: 2,
            },
            {
                id: 6,
                name: "Footer",
                description: "Banner cuối trang",
                status: "active",
                createdAt: "2024-02-20",
                bannerCount: 0,
            },
        ];

        let currentEditingGroup = null;
        let deleteTarget = null;

        // Initialize
        document.addEventListener("DOMContentLoaded", function() {
            // Load data from localStorage if available
            const savedGroups = localStorage.getItem("bannerGroups");
            if (savedGroups) {
                bannerGroups = JSON.parse(savedGroups);
            }

            renderGroups();
            updateStats();
            setupEventListeners();
        });

        function setupEventListeners() {
            // Search functionality
            document
                .getElementById("groupSearch")
                .addEventListener("input", filterGroups);
            document
                .getElementById("groupStatusFilter")
                .addEventListener("change", filterGroups);

            // Form submissions
            document
                .getElementById("groupForm")
                .addEventListener("submit", handleGroupSubmit);
        }

        function renderGroups() {
            const tbody = document.getElementById("groupsTableBody");
            tbody.innerHTML = "";

            bannerGroups.forEach((group, index) => {
                const row = document.createElement("tr");
                row.className =
                    "border-b border-gray-100 hover:bg-gray-50 transition-colors";
                row.innerHTML = `
                    <td class="py-4 px-4">${index + 1}</td>
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-900">${
                          group.name
                        }</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="text-gray-600 max-w-xs truncate">${
                          group.description || "-"
                        }</div>
                    </td>
                    <td class="py-4 px-4">
                        <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-sm font-medium">
                            ${group.bannerCount} banner
                        </span>
                    </td>
                    <td class="py-4 px-4">
                        <span class="status-badge ${
                          group.status === "active"
                            ? "status-active"
                            : "status-inactive"
                        }">
                            <i class="fas fa-circle text-xs"></i>
                            ${
                              group.status === "active"
                                ? "Hoạt động"
                                : "Tạm dừng"
                            }
                        </span>
                    </td>
                    <td class="py-4 px-4 text-gray-600">${formatDate(
                      group.createdAt
                    )}</td>
                    <td class="py-4 px-4">
                        <div class="flex space-x-2">
                            <button onclick="editGroup(${
                              group.id
                            })" class="text-primary hover:text-blue-700 transition-colors">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="deleteGroup(${
                              group.id
                            })" class="text-danger hover:text-red-700 transition-colors">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tbody.appendChild(row);
            });
        }

        function updateStats() {
            const totalBanners = bannerGroups.reduce(
                (sum, group) => sum + group.bannerCount,
                0
            );
            const activeGroups = bannerGroups.filter((g) => g.status === "active").length;

            document.getElementById("totalGroups").textContent = bannerGroups.length;
            document.getElementById("activeGroups").textContent = activeGroups;
            document.getElementById("totalBanners").textContent = totalBanners;
        }

        function saveData() {
            localStorage.setItem("bannerGroups", JSON.stringify(bannerGroups));
        }

        // Group Management
        function openAddGroupModal() {
            currentEditingGroup = null;
            document.getElementById("groupModalTitle").textContent = "Thêm nhóm banner";
            document.getElementById("groupSubmitText").textContent = "Thêm nhóm";
            document.getElementById("groupForm").reset();
            document.getElementById("groupModal").classList.remove("hidden");
            document.getElementById("groupModal").classList.add("flex");
        }

        function editGroup(id) {
            currentEditingGroup = bannerGroups.find((g) => g.id === id);
            if (!currentEditingGroup) return;

            document.getElementById("groupModalTitle").textContent =
                "Chỉnh sửa nhóm banner";
            document.getElementById("groupSubmitText").textContent = "Cập nhật";
            document.getElementById("groupName").value = currentEditingGroup.name;
            document.getElementById("groupDescription").value =
                currentEditingGroup.description || "";
            document.getElementById("groupStatus").value = currentEditingGroup.status;

            document.getElementById("groupModal").classList.remove("hidden");
            document.getElementById("groupModal").classList.add("flex");
        }

        function closeGroupModal() {
            document.getElementById("groupModal").classList.add("hidden");
            document.getElementById("groupModal").classList.remove("flex");
            currentEditingGroup = null;
        }

        function handleGroupSubmit(e) {
            e.preventDefault();

            const formData = {
                name: document.getElementById("groupName").value,
                description: document.getElementById("groupDescription").value,
                status: document.getElementById("groupStatus").value,
            };

            if (currentEditingGroup) {
                // Update existing group
                Object.assign(currentEditingGroup, formData);
                showNotification("Cập nhật nhóm banner thành công!", "success");
            } else {
                // Add new group
                const newGroup = {
                    id: Date.now(),
                    ...formData,
                    createdAt: new Date().toISOString().split("T")[0],
                    bannerCount: 0,
                };
                bannerGroups.push(newGroup);
                showNotification("Thêm nhóm banner thành công!", "success");
            }

            saveData();
            renderGroups();
            updateStats();
            closeGroupModal();
        }

        function deleteGroup(id) {
            const group = bannerGroups.find((g) => g.id === id);
            if (!group) return;

            deleteTarget = {
                type: "group",
                id
            };
            document.getElementById(
                "deleteMessage"
            ).textContent = `Bạn có chắc chắn muốn xóa nhóm "${group.name}"? Tất cả banner trong nhóm này cũng sẽ bị xóa.`;
            document.getElementById("deleteModal").classList.remove("hidden");
            document.getElementById("deleteModal").classList.add("flex");
        }

        // Delete Modal
        function closeDeleteModal() {
            document.getElementById("deleteModal").classList.add("hidden");
            document.getElementById("deleteModal").classList.remove("flex");
            deleteTarget = null;
        }

        function confirmDelete() {
            if (!deleteTarget) return;

            if (deleteTarget.type === "group") {
                bannerGroups = bannerGroups.filter((g) => g.id !== deleteTarget.id);
                renderGroups();
                updateStats();
                saveData();
                showNotification("Xóa nhóm banner thành công!", "success");
            }

            closeDeleteModal();
        }

        // Filters
        function filterGroups() {
            const search = document.getElementById("groupSearch").value.toLowerCase();
            const status = document.getElementById("groupStatusFilter").value;

            const rows = document.querySelectorAll("#groupsTableBody tr");
            rows.forEach((row) => {
                const name = row.cells[1].textContent.toLowerCase();
                const description = row.cells[2].textContent.toLowerCase();
                const rowStatus = row
                    .querySelector(".status-badge")
                    .textContent.includes("Hoạt động") ?
                    "active" :
                    "inactive";

                const matchesSearch = name.includes(search) || description.includes(search);
                const matchesStatus = !status || rowStatus === status;

                row.style.display = matchesSearch && matchesStatus ? "" : "none";
            });
        }

        // Utility functions
        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString("vi-VN");
        }

        function showNotification(message, type = "success") {
            const notification = document.getElementById("notification");
            const icon = document.getElementById("notificationIcon");
            const messageEl = document.getElementById("notificationMessage");

            messageEl.textContent = message;

            if (type === "success") {
                icon.className =
                    "w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-success";
                icon.innerHTML = '<i class="fas fa-check text-white"></i>';
            } else if (type === "error") {
                icon.className =
                    "w-8 h-8 rounded-full flex items-center justify-center mr-3 bg-danger";
                icon.innerHTML = '<i class="fas fa-times text-white"></i>';
            }

            notification.classList.remove("hidden");

            setTimeout(() => {
                hideNotification();
            }, 3000);
        }

        function hideNotification() {
            document.getElementById("notification").classList.add("hidden");
        }

        function exportData() {
            const data = {
                groups: bannerGroups,
                exportDate: new Date().toISOString(),
            };

            const blob = new Blob([JSON.stringify(data, null, 2)], {
                type: "application/json",
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement("a");
            a.href = url;
            a.download = `banner-groups-${new Date().toISOString().split("T")[0]}.json`;
            a.click();
            URL.revokeObjectURL(url);

            showNotification("Xuất dữ liệu thành công!", "success");
        }

        // Close modals when clicking outside
        document.addEventListener("click", function(e) {
            if (e.target.classList.contains("modal")) {
                if (e.target.id === "groupModal") closeGroupModal();
                if (e.target.id === "deleteModal") closeDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener("keydown", function(e) {
            if (e.key === "Escape") {
                closeGroupModal();
                closeDeleteModal();
            }
        });
    </script>
@endsection
