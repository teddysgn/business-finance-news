/**
 * Sensitive Words Management JavaScript
 * Hỗ trợ cả trang riêng biệt và tab nhúng
 */

class SensitiveWordsManager {
    constructor() {
        this.isStandalone =
            window.location.pathname.includes("/tu-khoa-nhay-cam") &&
            !window.location.pathname.includes("/binh-luan");
        this.currentWordId = null;
        this.selectedWords = new Set();
        this.init();
    }

    init() {
        this.bindEvents();
        if (!this.isStandalone) {
            this.loadWords();
        }
        this.updateStats();
    }

    bindEvents() {
        // Modal events
        this.bindModalEvents();

        // Form events
        this.bindFormEvents();

        // Table events
        this.bindTableEvents();

        // Filter events
        this.bindFilterEvents();

        // Bulk actions
        this.bindBulkActions();

        // Search functionality
        this.bindSearchEvents();
    }

    bindModalEvents() {
        // Word modal
        $(document).on("click", "#addWordBtn, #addFirstWordBtn", () =>
            this.openWordModal()
        );
        $(document).on("click", "#closeWordModal, #cancelWordBtn", () =>
            this.closeWordModal()
        );

        // Import modal
        $(document).on("click", "#importBtn", () => this.openImportModal());
        $(document).on("click", "#closeImportModal, #cancelImportBtn", () =>
            this.closeImportModal()
        );

        // Delete modal
        $(document).on("click", "#closeDeleteModal, #cancelDeleteBtn", () =>
            this.closeDeleteModal()
        );

        // Close modals on backdrop click
        $(document).on("click", ".modal", (e) => {
            if (e.target === e.currentTarget) {
                this.closeAllModals();
            }
        });
    }

    bindFormEvents() {
        // Word form submission
        $(document).on("submit", "#wordForm", (e) => {
            e.preventDefault();
            this.saveWord();
        });

        // Import form submission
        $(document).on("submit", "#importForm", (e) => {
            e.preventDefault();
            this.importWords();
        });
    }

    bindTableEvents() {
        // Edit word
        $(document).on("click", ".edit-word-btn", (e) => {
            const wordId = $(e.currentTarget).data("word-id");
            this.editWord(wordId);
        });

        // Toggle status
        $(document).on("click", ".toggle-status-btn", (e) => {
            const wordId = $(e.currentTarget).data("word-id");
            this.toggleWordStatus(wordId);
        });

        // Delete word
        $(document).on("click", ".delete-word-btn", (e) => {
            const wordId = $(e.currentTarget).data("word-id");
            const wordText = $(e.currentTarget)
                .closest("tr")
                .find("td:nth-child(3) span")
                .text();
            this.confirmDeleteWord(wordId, wordText);
        });

        // Checkbox selection
        $(document).on("change", "#selectAll", (e) => {
            const isChecked = $(e.target).is(":checked");
            $(".word-checkbox").prop("checked", isChecked);
            this.updateSelectedWords();
        });

        $(document).on("change", ".word-checkbox", () => {
            this.updateSelectedWords();
        });
    }

    bindFilterEvents() {
        $(document).on("change", "#statusFilter, #sortFilter", () => {
            this.loadWords();
        });
    }

    bindBulkActions() {
        $(document).on("click", "#bulkDelete", () => {
            this.bulkDeleteWords();
        });
    }

    bindSearchEvents() {
        let searchTimeout;
        $(document).on("input", "#searchInput", (e) => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                this.loadWords();
            }, 500);
        });
    }

    // Modal Management
    openWordModal(wordId = null) {
        this.currentWordId = wordId;
        const isEdit = wordId !== null;

        $("#modalTitle").text(
            isEdit ? "Chỉnh sửa từ khóa nhạy cảm" : "Thêm từ khóa nhạy cảm"
        );
        $("#saveWordText").text(isEdit ? "Cập nhật" : "Lưu");

        if (isEdit) {
            this.loadWordData(wordId);
        } else {
            this.resetWordForm();
        }

        $("#wordModal").removeClass("hidden").addClass("flex");
    }

    closeWordModal() {
        $("#wordModal").removeClass("flex").addClass("hidden");
        this.currentWordId = null;
        this.resetWordForm();
    }

    openImportModal() {
        $("#importTextarea").val("");
        $("#importModal").removeClass("hidden").addClass("flex");
    }

    closeImportModal() {
        $("#importModal").removeClass("flex").addClass("hidden");
    }

    openDeleteModal(wordId, wordText) {
        this.currentWordId = wordId;
        $("#deleteWordText").text(wordText);
        $("#deleteModal").removeClass("hidden").addClass("flex");
    }

    closeDeleteModal() {
        $("#deleteModal").removeClass("flex").addClass("hidden");
        this.currentWordId = null;
    }

    closeAllModals() {
        this.closeWordModal();
        this.closeImportModal();
        this.closeDeleteModal();
    }

    // Form Management
    resetWordForm() {
        $("#wordForm")[0].reset();
        $("#wordId").val("");
        $("#wordError, #descriptionError").addClass("hidden");
        $("#isActiveInput").prop("checked", true);
    }

    loadWordData(wordId) {
        $.ajax({
            url: `/admin/binh-luan/tu-khoa-nhay-cam/${wordId}`,
            method: "GET",
            success: (response) => {
                if (response.success) {
                    const word = response.data;
                    $("#wordId").val(word.id);
                    $("#wordInput").val(word.word);
                    $("#descriptionInput").val(word.description || "");
                    $("#isActiveInput").prop("checked", word.is_active);
                }
            },
            error: (xhr) => {
                this.showError("Không thể tải dữ liệu từ khóa");
            },
        });
    }

    // Data Operations
    loadWords() {
        const params = {
            search: $("#searchInput").val(),
            status: $("#statusFilter").val(),
            sort: $("#sortFilter").val(),
        };

        this.showLoading();

        $.ajax({
            url: "/admin/binh-luan/tu-khoa-nhay-cam",
            method: "GET",
            data: params,
            headers: {
                Accept: "application/json",
            },
            success: (response) => {
                if (response.success) {
                    this.renderWordsTable(response.data);
                    this.updateStats();
                }
            },
            error: (xhr) => {
                this.showError("Không thể tải danh sách từ khóa");
            },
            complete: () => {
                this.hideLoading();
            },
        });
    }

    renderWordsTable(words) {
        const tbody = $("#wordsTableBody");
        tbody.empty();

        if (words.length === 0) {
            $("#emptyState").removeClass("hidden");
            return;
        }

        $("#emptyState").addClass("hidden");

        words.forEach((word, index) => {
            const row = `
                <tr class="hover:bg-blue-400 transition-colors duration-200" data-word-id="${
                    word.id
                }">
                    <td class="px-6 py-4">
                        <input type="checkbox" class="word-checkbox rounded border-gray-300 text-primary focus:ring-primary" value="${
                            word.id
                        }">
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900">${
                        index + 1
                    }</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            <span class="font-medium text-gray-900">${
                                word.word
                            }</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="max-w-xs">
                            <p class="text-sm text-gray-700 truncate" title="${
                                word.description || ""
                            }">
                                ${word.description || "Không có mô tả"}
                            </p>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium text-white ${
                            word.is_active ? "bg-green-500" : "bg-red-500"
                        }">
                            <i class="fas ${
                                word.is_active
                                    ? "fa-check-circle"
                                    : "fa-times-circle"
                            } mr-1"></i>
                            ${word.is_active ? "Đang hoạt động" : "Đã tắt"}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm text-gray-900">
                            ${
                                word.creator?.full_name ||
                                word.creator?.name ||
                                "Hệ thống"
                            }
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        ${new Date(word.created_at).toLocaleDateString("vi-VN")}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center space-x-2">
                            <button class="edit-word-btn text-blue-600 hover:text-blue-800 transition-colors duration-200"
                                    data-word-id="${word.id}" title="Chỉnh sửa">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="toggle-status-btn text-yellow-600 hover:text-yellow-800 transition-colors duration-200"
                                    data-word-id="${word.id}" title="${
                word.is_active ? "Tắt" : "Bật"
            }">
                                <i class="fas ${
                                    word.is_active
                                        ? "fa-toggle-on"
                                        : "fa-toggle-off"
                                }"></i>
                            </button>
                            <button class="delete-word-btn text-red-600 hover:text-red-800 transition-colors duration-200"
                                    data-word-id="${word.id}" title="Xóa">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
    }

    saveWord() {
        const formData = {
            word: $("#wordInput").val().trim(),
            description: $("#descriptionInput").val().trim(),
            is_active: $("#isActiveInput").is(":checked"),
        };

        // Validation
        if (!formData.word) {
            this.showFieldError("word", "Từ khóa không được để trống");
            return;
        }

        this.hideFieldErrors();
        this.setLoadingState("#saveWordBtn", true);

        const url = this.currentWordId
            ? `/admin/binh-luan/tu-khoa-nhay-cam/${this.currentWordId}`
            : "/admin/binh-luan/tu-khoa-nhay-cam";

        const method = this.currentWordId ? "PUT" : "POST";

        $.ajax({
            url: url,
            method: method,
            data: formData,
            headers: {
                Accept: "application/json",
            },
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: (response) => {
                if (response.success) {
                    this.showSuccess(response.message);
                    this.closeWordModal();
                    this.loadWords();
                }
            },
            error: (xhr) => {
                if (xhr.status === 422) {
                    this.showValidationErrors(xhr.responseJSON.errors);
                } else {
                    this.showError("Có lỗi xảy ra khi lưu từ khóa");
                }
            },
            complete: () => {
                this.setLoadingState("#saveWordBtn", false);
            },
        });
    }

    editWord(wordId) {
        this.openWordModal(wordId);
    }

    toggleWordStatus(wordId) {
        $.ajax({
            url: `/admin/binh-luan/tu-khoa-nhay-cam/${wordId}/doi-trang-thai`,
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: (response) => {
                console.log("Toggle status success:", response);
                if (response.success) {
                    this.showSuccess(response.message);
                    this.loadWords();
                }
            },
            error: (xhr, status, error) => {
                console.error("Toggle status error:", {
                    status: xhr.status,
                    statusText: xhr.statusText,
                    responseText: xhr.responseText,
                    error: error,
                });

                if (xhr.status === 404) {
                    this.showError(
                        "Không tìm thấy từ khóa hoặc route không tồn tại"
                    );
                } else if (xhr.status === 403) {
                    this.showError("Bạn không có quyền thực hiện thao tác này");
                } else if (xhr.status === 401) {
                    this.showError("Vui lòng đăng nhập lại");
                } else {
                    this.showError("Có lỗi xảy ra khi thay đổi trạng thái");
                }
            },
        });
    }

    confirmDeleteWord(wordId, wordText) {
        this.openDeleteModal(wordId, wordText);
    }

    deleteWord() {
        if (!this.currentWordId) return;

        this.setLoadingState("#confirmDeleteBtn", true);

        $.ajax({
            url: `/admin/binh-luan/tu-khoa-nhay-cam/${this.currentWordId}`,
            method: "DELETE",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: (response) => {
                if (response.success) {
                    this.showSuccess(response.message);
                    this.closeDeleteModal();
                    this.loadWords();
                }
            },
            error: (xhr) => {
                this.showError("Có lỗi xảy ra khi xóa từ khóa");
            },
            complete: () => {
                this.setLoadingState("#confirmDeleteBtn", false);
            },
        });
    }

    importWords() {
        const words = $("#importTextarea").val().trim();

        if (!words) {
            this.showFieldError("import", "Vui lòng nhập danh sách từ khóa");
            return;
        }

        this.hideFieldErrors();
        this.setLoadingState("#importSubmitBtn", true);

        $.ajax({
            url: "/admin/binh-luan/tu-khoa-nhay-cam/import",
            method: "POST",
            data: { words },
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: (response) => {
                if (response.success) {
                    this.showSuccess(response.message);
                    this.closeImportModal();
                    this.loadWords();
                }
            },
            error: (xhr) => {
                if (xhr.status === 422) {
                    this.showValidationErrors(xhr.responseJSON.errors);
                } else {
                    this.showError("Có lỗi xảy ra khi import từ khóa");
                }
            },
            complete: () => {
                this.setLoadingState("#importSubmitBtn", false);
            },
        });
    }

    bulkDeleteWords() {
        if (this.selectedWords.size === 0) {
            this.showError("Vui lòng chọn từ khóa cần xóa");
            return;
        }

        Swal.fire({
            title: "Xác nhận xóa",
            text: `Bạn có chắc chắn muốn xóa ${this.selectedWords.size} từ khóa đã chọn?`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#d33",
            cancelButtonColor: "#3085d6",
            confirmButtonText: "Xóa",
            cancelButtonText: "Hủy",
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "/admin/binh-luan/tu-khoa-nhay-cam/xoa-hang-loat",
                    method: "DELETE",
                    data: { ids: Array.from(this.selectedWords) },
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content"
                        ),
                    },
                    success: (response) => {
                        if (response.success) {
                            this.showSuccess(response.message);
                            this.selectedWords.clear();
                            this.updateSelectedWords();
                            this.loadWords();
                        }
                    },
                    error: (xhr) => {
                        this.showError("Có lỗi xảy ra khi xóa từ khóa");
                    },
                });
            }
        });
    }

    // Utility Methods
    updateSelectedWords() {
        this.selectedWords.clear();
        $(".word-checkbox:checked").each((index, element) => {
            this.selectedWords.add($(element).val());
        });

        const count = this.selectedWords.size;
        $("#selectedCount").text(`${count} đã chọn`);

        if (count > 0) {
            $("#bulkActions").removeClass("hidden");
        } else {
            $("#bulkActions").addClass("hidden");
        }
    }

    updateStats() {
        // Stats will be updated when words are loaded
        // This method can be extended to fetch real-time stats if needed
    }

    showLoading() {
        $("#loadingState").removeClass("hidden");
        $("#wordsTable").addClass("opacity-50");
    }

    hideLoading() {
        $("#loadingState").addClass("hidden");
        $("#wordsTable").removeClass("opacity-50");
    }

    setLoadingState(selector, isLoading) {
        const btn = $(selector);
        const textSpan = btn.find("span:first");
        const loadingSpan = btn.find("span:last");

        if (isLoading) {
            textSpan.addClass("hidden");
            loadingSpan.removeClass("hidden");
            btn.prop("disabled", true);
        } else {
            textSpan.removeClass("hidden");
            loadingSpan.addClass("hidden");
            btn.prop("disabled", false);
        }
    }

    showFieldError(field, message) {
        $(`#${field}Error`).text(message).removeClass("hidden");
    }

    hideFieldErrors() {
        $(".text-red-500.text-sm").addClass("hidden");
    }

    showValidationErrors(errors) {
        Object.keys(errors).forEach((field) => {
            const message = errors[field][0];
            this.showFieldError(field, message);
        });
    }

    showSuccess(message) {
        Swal.fire({
            icon: "success",
            title: "Thành công!",
            text: message,
            timer: 3000,
            showConfirmButton: false,
        });
    }

    showError(message) {
        Swal.fire({
            icon: "error",
            title: "Lỗi!",
            text: message,
        });
    }
}

// Initialize when document is ready
$(document).ready(function () {
    // Check if we're on the sensitive words page (either standalone or tab)
    if (
        window.location.pathname.includes("/tu-khoa-nhay-cam") ||
        (window.location.pathname.includes("/binh-luan") &&
            $("#sensitiveWordsTab").length > 0)
    ) {
        new SensitiveWordsManager();
    }
});

// For tab-based navigation (if used)
function loadSensitiveWordsTab() {
    if (!window.sensitiveWordsManager) {
        window.sensitiveWordsManager = new SensitiveWordsManager();
    }
}
