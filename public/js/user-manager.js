class UserManager {
    constructor() {
        this.currentPage = 1;
        this.perPage = 10;
        this.sortBy = "created_at";
        this.sortDir = "desc";
        this.filters = {
            search: "",
            status: "",
            date_filter: "",
        };
    }

    init() {
        this.bindEvents();
        this.loadUsers();
    }

    bindEvents() {
        // Search
        $("#searchInput").on(
            "input",
            this.debounce(() => {
                this.filters.search = $("#searchInput").val();
                this.currentPage = 1;
                this.loadUsers();
            }, 500)
        );

        // Filters
        $("#statusFilter, #dateFilter").on("change", () => {
            this.filters.status = $("#statusFilter").val();
            this.filters.date_filter = $("#dateFilter").val();
            this.currentPage = 1;
            this.loadUsers();
        });

        // Reset filters
        $("#resetFilters").on("click", () => {
            this.resetFilters();
        });

        // Sort
        $(".sortable").on("click", (e) => {
            const column = $(e.currentTarget).data("sort");
            if (this.sortBy === column) {
                this.sortDir = this.sortDir === "asc" ? "desc" : "asc";
            } else {
                this.sortBy = column;
                this.sortDir = "asc";
            }
            this.updateSortIndicators();
            this.loadUsers();
        });

        // Per page
        $("#perPageSelect").on("change", () => {
            this.perPage = $("#perPageSelect").val();
            this.currentPage = 1;
            this.loadUsers();
        });

        // Refresh
        $("#refreshBtn").on("click", () => {
            this.loadUsers();
        });

        // Export
        $("#exportBtn").on("click", () => {
            this.exportUsers();
        });

        // Add new user
        $("#addNewUser").on("click", () => {
            window.showCreateUserModal();
        });

        // Select all
        $("#selectAll").on("change", (e) => {
            $(".user-checkbox").prop("checked", e.target.checked);
        });
    }

    loadUsers() {
        this.showLoading();

        const params = {
            page: this.currentPage,
            per_page: this.perPage,
            sort_by: this.sortBy,
            sort_dir: this.sortDir,
            ...this.filters,
        };

        $.ajax({
            url: "/admin/nguoi-dung",
            method: "GET",
            data: params,
            success: (response) => {
                if (response.success) {
                    this.hideLoading();
                    if (response.data.length > 0) {
                        this.renderUsers(response.data);
                        this.renderPagination(response.pagination);
                        this.updateCount(response.pagination);
                        this.bindUserEvents();
                    } else {
                        this.showEmptyState();
                    }
                    this.hideLoading();
                } else {
                    this.showError("Có lỗi xảy ra khi tải dữ liệu");
                }
            },
            error: (xhr) => {
                this.hideLoading();
                const message =
                    xhr.responseJSON?.message ||
                    "Có lỗi xảy ra khi tải dữ liệu";
                this.showError(message);
            },
        });
    }

    renderUsers(users) {
        const tbody = $("#usersTableBody");
        tbody.empty();

        this.hideEmptyState();

        users.forEach((user) => {
            const row = this.createUserRow(user);
            tbody.append(row);
        });
    }

    createUserRow(user) {
        const statusBadge = this.getStatusBadge(user.verified, user.is_show);
        const avatar = user.avatar_url || "/images/default-avatar.svg";

        return `
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                    <input type="checkbox" class="user-checkbox rounded border-gray-300 text-primary focus:ring-primary" value="${
                        user.id
                    }">
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 h-10 w-10">
                            <img class="h-10 w-10 rounded-full object-cover" src="${avatar}" alt="${
            user.full_name
        }" onerror="this.src='/images/default-avatar.svg'">
                        </div>
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">${
                                user.full_name || "Chưa có tên"
                            }</div>
                            <div class="text-sm text-gray-500">ID: ${
                                user.id
                            }</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    ${statusBadge}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">${
                        user.email || "Chưa có email"
                    }</div>
                    <div class="text-sm text-gray-500">${
                        user.phone || "Chưa có SĐT"
                    }</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    ${this.formatDate(user.created_at)}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <div class="flex items-center space-x-2">
                        <button class="view-user text-indigo-600 hover:text-indigo-900 p-1 rounded transition-colors" data-id="${
                            user.id
                        }" title="Xem chi tiết">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="edit-user text-green-600 hover:text-green-900 p-1 rounded transition-colors" data-id="${
                            user.id
                        }" title="Chỉnh sửa">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="delete-user text-red-600 hover:text-red-900 p-1 rounded transition-colors" data-id="${
                            user.id
                        }" title="Xóa">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    }

    getStatusBadge(verified, isShow) {
        let badgeClass = "";
        let text = "";

        // Chỉ 2 trạng thái: Hoạt động và Bị cấm
        if (verified == 1 && isShow == 1) {
            badgeClass = "bg-green-100 text-green-800";
            text = "Hoạt động";
        } else {
            badgeClass = "bg-red-100 text-red-800";
            text = "Bị cấm";
        }

        return `<span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${badgeClass}">
            <i class="fas fa-circle text-xs mr-1"></i>${text}
        </span>`;
    }

    formatDate(dateString) {
        if (!dateString) return "";
        const date = new Date(dateString);
        return (
            date.toLocaleDateString("vi-VN") +
            " " +
            date.toLocaleTimeString("vi-VN", {
                hour: "2-digit",
                minute: "2-digit",
            })
        );
    }

    renderPagination(pagination) {
        const container = $("#paginationButtons");
        container.empty();

        if (pagination.last_page <= 1) {
            $("#paginationContainer").hide();
            return;
        }

        $("#paginationContainer").show();

        // Previous button
        if (pagination.current_page > 1) {
            container.append(`
                <button class="pagination-btn px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors" data-page="${
                    pagination.current_page - 1
                }">
                    <i class="fas fa-chevron-left"></i>
                </button>
            `);
        }

        // Page numbers
        const startPage = Math.max(1, pagination.current_page - 2);
        const endPage = Math.min(
            pagination.last_page,
            pagination.current_page + 2
        );

        for (let i = startPage; i <= endPage; i++) {
            const isActive = i === pagination.current_page;
            container.append(`
                <button class="pagination-btn px-3 py-2 text-sm border rounded-md transition-colors ${
                    isActive
                        ? "bg-primary text-white border-primary"
                        : "bg-white border-gray-300 hover:bg-gray-50"
                }" data-page="${i}">
                    ${i}
                </button>
            `);
        }

        // Next button
        if (pagination.current_page < pagination.last_page) {
            container.append(`
                <button class="pagination-btn px-3 py-2 text-sm bg-white border border-gray-300 rounded-md hover:bg-gray-50 transition-colors" data-page="${
                    pagination.current_page + 1
                }">
                    <i class="fas fa-chevron-right"></i>
                </button>
            `);
        }

        // Bind pagination events
        $(".pagination-btn").on("click", (e) => {
            const page = parseInt($(e.currentTarget).data("page"));
            if (page !== this.currentPage) {
                this.currentPage = page;
                this.loadUsers();
            }
        });
    }

    updateCount(pagination) {
        const text = `Hiển thị ${pagination.from || 0}-${
            pagination.to || 0
        } của ${pagination.total || 0} user`;
        $("#usersCount").text(text);
    }

    updateSortIndicators() {
        $(".sortable i")
            .removeClass("fa-sort-up fa-sort-down")
            .addClass("fa-sort");

        const currentSortElement = $(`.sortable[data-sort="${this.sortBy}"] i`);
        currentSortElement.removeClass("fa-sort");

        if (this.sortDir === "asc") {
            currentSortElement.addClass("fa-sort-up");
        } else {
            currentSortElement.addClass("fa-sort-down");
        }
    }

    showLoading() {
        $("#loadingState").show();
        $("#tableViewContent").hide();
        $("#emptyState").hide();
    }

    hideLoading() {
        $("#loadingState").hide();
        $("#tableViewContent").show();
    }

    showEmptyState() {
        $("#emptyState").show();
        $("#tableViewContent").hide();
        $("#paginationContainer").hide();
    }

    hideEmptyState() {
        $("#emptyState").hide();
    }

    showError(message) {
        this.hideLoading();
        this.showToast(message, "error");
    }

    showToast(message, type = "success") {
        const bgClass = type === "success" ? "bg-green-500" : "bg-red-500";
        const icon =
            type === "success" ? "fa-check" : "fa-exclamation-triangle";

        const toast = $(`
            <div class="fixed top-4 right-4 ${bgClass} text-white px-6 py-3 rounded-lg shadow-lg z-50 toast animate-fade-in">
                <i class="fas ${icon} mr-2"></i>${message}
            </div>
        `);

        $("body").append(toast);

        setTimeout(() => {
            toast.fadeOut(300, () => {
                toast.remove();
            });
        }, 3000);
    }

    resetFilters() {
        this.filters = {
            search: "",
            status: "",
            date_filter: "",
        };
        $("#searchInput").val("");
        $("#statusFilter").val("");
        $("#dateFilter").val("");
        this.currentPage = 1;
        this.loadUsers();
    }

    bindUserEvents() {
        $(".view-user")
            .off("click")
            .on("click", (e) => {
                const userId = $(e.currentTarget).data("id");
                window.showUserDetail(userId);
            });

        $(".edit-user")
            .off("click")
            .on("click", (e) => {
                const userId = $(e.currentTarget).data("id");
                window.showEditUserModal(userId);
            });

        $(".delete-user")
            .off("click")
            .on("click", (e) => {
                const userId = $(e.currentTarget).data("id");
                this.deleteUser(userId);
            });
    }

    deleteUser(userId) {
        if (
            confirm(
                "Bạn có chắc chắn muốn xóa user này? Hành động này không thể hoàn tác."
            )
        ) {
            $.ajax({
                url: `/admin/nguoi-dung/${userId}`,
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                        "content"
                    ),
                },
                success: (response) => {
                    if (response.success) {
                        this.loadUsers();
                        this.showToast("Xóa user thành công");
                    } else {
                        this.showToast("Có lỗi xảy ra khi xóa user", "error");
                    }
                },
                error: (xhr) => {
                    const message =
                        xhr.responseJSON?.message ||
                        "Có lỗi xảy ra khi xóa user";
                    this.showToast(message, "error");
                },
            });
        }
    }

    debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    exportUsers() {
        const params = new URLSearchParams({
            ...this.filters,
        });

        // Show loading toast
        this.showToast("Đang xuất file...", "success");

        // Create download link
        const link = document.createElement("a");
        link.href = `/admin/nguoi-dung/export?${params.toString()}`;
        link.download = "";
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
}

// Make UserManager available globally
window.UserManager = UserManager;
