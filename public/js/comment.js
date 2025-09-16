/**
 * Comment functionality with AJAX for authenticated users only
 */
class CommentManager {
    constructor() {
        this.commentForm = document.getElementById("commentForm");
        this.commentContentInput = document.getElementById("commentContent");
        this.submitButton = document.getElementById("submitComment");
        this.submitText = document.getElementById("submitText");
        this.submitLoading = document.getElementById("submitLoading");

        this.init();
    }

    init() {
        if (this.commentForm) {
            this.bindEvents();
        }
        this.bindReplyButtons();
    }

    // Clear error messages
    clearErrors() {
        document.querySelectorAll('[id$="Error"]').forEach((error) => {
            error.classList.add("hidden");
            error.textContent = "";
        });

        // Clear visual feedback from input fields
        document
            .querySelectorAll("#commentForm input, #commentForm textarea")
            .forEach((input) => {
                input.classList.remove(
                    "border-red-500",
                    "focus:border-red-500",
                    "focus:ring-red-500"
                );
                input.classList.add(
                    "border-gray-300",
                    "focus:border-primary-500",
                    "focus:ring-primary-500"
                );
            });
    }

    // Show error message
    showError(fieldId, message) {
        const errorElement = document.getElementById(fieldId + "Error");
        const inputElement = document.getElementById(fieldId);

        if (errorElement) {
            errorElement.textContent = message;
            errorElement.classList.remove("hidden");
        }

        // Add visual feedback to input field
        if (inputElement) {
            inputElement.classList.add(
                "border-red-500",
                "focus:border-red-500",
                "focus:ring-red-500"
            );
            inputElement.classList.remove(
                "border-gray-300",
                "focus:border-primary-500",
                "focus:ring-primary-500"
            );
        }
    }

    // Show loading state
    setLoading(loading) {
        if (loading) {
            this.submitButton.disabled = true;
            this.submitText.classList.add("hidden");
            this.submitLoading.classList.remove("hidden");
        } else {
            this.submitButton.disabled = false;
            this.submitText.classList.remove("hidden");
            this.submitLoading.classList.add("hidden");
        }
    }

    // Show SweetAlert message
    showAlert(icon, title, text, options = {}) {
        console.log("Showing alert:", { icon, title, text, options });

        if (typeof Swal !== "undefined") {
            try {
                Swal.fire({
                    icon: icon,
                    title: title,
                    text: text,
                    ...options,
                });
                console.log("SweetAlert fired successfully");
            } catch (error) {
                console.error("Error firing SweetAlert:", error);
                alert(text); // Fallback
            }
        } else {
            console.warn("SweetAlert not available, using fallback alert");
            alert(text);
        }
    }

    // Handle form submission
    async handleSubmit(e) {
        e.preventDefault();

        this.clearErrors();

        // Basic client-side validation
        const content = this.commentContentInput.value.trim();

        if (!content) {
            this.showError(
                "commentContent",
                "Vui lòng nhập nội dung bình luận"
            );
            this.showAlert(
                "error",
                "Lỗi validation!",
                "Vui lòng nhập nội dung bình luận",
                {
                    confirmButtonText: "Đóng",
                }
            );
            return;
        }

        if (content.length < 10) {
            this.showError(
                "commentContent",
                "Nội dung bình luận phải có ít nhất 10 ký tự"
            );
            this.showAlert(
                "error",
                "Lỗi validation!",
                "Nội dung bình luận phải có ít nhất 10 ký tự",
                {
                    confirmButtonText: "Đóng",
                }
            );
            return;
        }

        this.setLoading(true);

        const formData = new FormData(this.commentForm);
        formData.append("news_id", this.commentForm.dataset.newsId);

        try {
            const response = await fetch("/news/comment", {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                },
                body: formData,
            });

            const data = await response.json();

            this.setLoading(false);

            // Debug logging
            console.log("Response data:", data);

            if (data.success) {
                // Show success message
                this.showAlert("success", "Thành công!", data.message, {
                    timer: 3000,
                    showConfirmButton: false,
                });

                // Clear form
                this.commentForm.reset();

                // Refresh page to show new comment
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                // Handle authentication error
                if (response.status === 401) {
                    this.showAlert(
                        "warning",
                        "Yêu cầu đăng nhập",
                        data.message,
                        {
                            confirmButtonText: "Đăng nhập",
                            showCancelButton: true,
                            cancelButtonText: "Hủy",
                        }
                    ).then((result) => {
                        if (result.isConfirmed && data.redirect) {
                            window.location.href = data.redirect;
                        }
                    });
                    return;
                }

                console.log("Server returned error:", data);

                // Show field errors if any
                if (data.errors && Object.keys(data.errors).length > 0) {
                    console.log("Processing field errors:", data.errors);

                    Object.keys(data.errors).forEach((field) => {
                        const fieldName = field.replace("_", "");
                        console.log(
                            "Showing error for field:",
                            fieldName,
                            data.errors[field][0]
                        );
                        this.showError(fieldName, data.errors[field][0]);
                    });

                    // Show error message with details
                    const errorMessages = Object.values(data.errors).flat();
                    console.log("Error messages for alert:", errorMessages);

                    this.showAlert(
                        "error",
                        "Lỗi validation!",
                        errorMessages.join("\n"),
                        {
                            confirmButtonText: "Đóng",
                        }
                    );
                } else {
                    console.log(
                        "No field errors, showing general error message"
                    );

                    // Show general error message if no specific errors
                    this.showAlert(
                        "error",
                        "Lỗi!",
                        data.message || "Có lỗi xảy ra khi gửi bình luận",
                        {
                            confirmButtonText: "Đóng",
                        }
                    );
                }
            }
        } catch (error) {
            this.setLoading(false);
            console.error("Error:", error);

            this.showAlert(
                "error",
                "Lỗi!",
                "Có lỗi xảy ra khi gửi bình luận. Vui lòng thử lại sau.",
                {
                    confirmButtonText: "Đóng",
                }
            );
        }
    }

    // Thêm hàm bindReplyButtons
    bindReplyButtons() {
        document.querySelectorAll(".reply-btn").forEach((btn) => {
            btn.addEventListener("click", (e) => {
                e.preventDefault();
                const commentId = btn.getAttribute("data-id");
                const container = btn
                    .closest(".flex-1")
                    .querySelector(".reply-form-container");
                // Nếu đã có form thì toggle
                if (container.querySelector(".reply-form")) {
                    container.innerHTML = "";
                    return;
                }
                // Tạo form reply
                container.innerHTML = this.renderReplyForm(commentId);
                // Gắn lại giá trị parent_id đúng id
                const parentInput = container.querySelector(
                    'input[name="parent_id"]'
                );
                if (parentInput) parentInput.value = commentId;
                // Focus textarea
                container.querySelector("textarea").focus();
                // Bind submit event
                container
                    .querySelector("form")
                    .addEventListener("submit", (ev) =>
                        this.handleReplySubmit(ev, commentId, container)
                    );
            });
        });
    }

    renderReplyForm(parentId) {
        return `
            <form class="reply-form bg-gray-50 rounded-lg p-4 border border-gray-200 mt-2">
                <input type="hidden" name="parent_id" value="${parentId}">
                <textarea name="content" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Nhập nội dung trả lời..." required></textarea>
                <div class="text-red-500 text-sm mt-1 reply-content-error hidden"></div>
                <div class="flex justify-end mt-2 gap-2">
                    <button type="button" class="cancel-reply px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300">Huỷ</button>
                    <button type="submit" class="px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700">Gửi trả lời</button>
                </div>
            </form>
        `;
    }

    async handleReplySubmit(e, parentId, container) {
        e.preventDefault();
        const textarea = container.querySelector("textarea");
        const errorDiv = container.querySelector(".reply-content-error");
        const content = textarea.value.trim();
        const parentInput = container.querySelector('input[name="parent_id"]');
        let parentValue = parentInput ? parentInput.value : null;
        errorDiv.classList.add("hidden");
        errorDiv.textContent = "";
        if (!content) {
            errorDiv.textContent = "Vui lòng nhập nội dung trả lời";
            errorDiv.classList.remove("hidden");
            return;
        }
        if (content.length < 10) {
            errorDiv.textContent = "Nội dung trả lời phải có ít nhất 10 ký tự";
            errorDiv.classList.remove("hidden");
            return;
        }
        // Disable button
        const submitBtn = container.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.textContent = "Đang gửi...";
        try {
            const formData = new FormData();
            formData.append("news_id", this.commentForm.dataset.newsId);
            formData.append("content", content);
            // Chỉ append parent_id nếu là số hợp lệ và khác 0
            if (parentValue && parentValue !== "0" && parentValue !== 0) {
                formData.append("parent_id", parentValue);
            }
            const response = await fetch("/news/comment", {
                method: "POST",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "X-CSRF-TOKEN": document
                        .querySelector('meta[name="csrf-token"]')
                        .getAttribute("content"),
                },
                body: formData,
            });
            const data = await response.json();
            if (data.success) {
                this.showAlert("success", "Thành công!", data.message, {
                    timer: 2000,
                    showConfirmButton: false,
                });
                // Reload page để hiển thị reply mới
                setTimeout(() => location.reload(), 1200);
            } else {
                if (data.errors && data.errors.content) {
                    errorDiv.textContent = data.errors.content[0];
                    errorDiv.classList.remove("hidden");
                } else {
                    this.showAlert(
                        "error",
                        "Lỗi!",
                        data.message || "Có lỗi xảy ra khi gửi trả lời"
                    );
                }
            }
        } catch (err) {
            this.showAlert(
                "error",
                "Lỗi!",
                "Có lỗi xảy ra khi gửi trả lời. Vui lòng thử lại sau."
            );
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = "Gửi trả lời";
        }
    }

    // Bind event listeners
    bindEvents() {
        this.commentForm.addEventListener("submit", (e) =>
            this.handleSubmit(e)
        );
    }
}

// Initialize comment manager when DOM is loaded
document.addEventListener("DOMContentLoaded", function () {
    new CommentManager();
});
