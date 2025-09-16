/**
 * Reading History Management
 * Lưu và quản lý lịch sử đọc tin tức trong localStorage
 */

class ReadingHistory {
    constructor() {
        this.storageKey = "readingHistory";
        this.maxHistory = 50; // Giới hạn số lượng tin tức trong lịch sử
    }

    /**
     * Thêm tin tức vào lịch sử đọc
     * @param {number} newsId - ID của tin tức
     */
    addToHistory(newsId) {
        if (!newsId || !this.isValidId(newsId)) {
            return false;
        }

        try {
            let history = this.getHistory();

            // Loại bỏ ID cũ nếu đã tồn tại (để đưa lên đầu)
            history = history.filter((id) => id !== newsId);

            // Thêm ID mới vào đầu mảng
            history.unshift(newsId);

            // Giới hạn số lượng
            if (history.length > this.maxHistory) {
                history = history.slice(0, this.maxHistory);
            }

            // Lưu vào localStorage
            localStorage.setItem(this.storageKey, history.join(","));

            return true;
        } catch (error) {
            console.error("Error adding to reading history:", error);
            return false;
        }
    }

    /**
     * Lấy danh sách ID tin tức từ lịch sử
     * @returns {Array} Mảng các ID tin tức
     */
    getHistory() {
        try {
            const history = localStorage.getItem(this.storageKey);
            if (!history) {
                return [];
            }

            return history.split(",").filter((id) => this.isValidId(id));
        } catch (error) {
            console.error("Error getting reading history:", error);
            return [];
        }
    }

    /**
     * Xóa tin tức khỏi lịch sử
     * @param {number} newsId - ID của tin tức cần xóa
     */
    removeFromHistory(newsId) {
        try {
            let history = this.getHistory();
            history = history.filter((id) => id !== newsId);
            localStorage.setItem(this.storageKey, history.join(","));
            return true;
        } catch (error) {
            console.error("Error removing from reading history:", error);
            return false;
        }
    }

    /**
     * Xóa toàn bộ lịch sử đọc
     */
    clearHistory() {
        try {
            localStorage.removeItem(this.storageKey);
            return true;
        } catch (error) {
            console.error("Error clearing reading history:", error);
            return false;
        }
    }

    /**
     * Kiểm tra ID có hợp lệ không
     * @param {any} id - ID cần kiểm tra
     * @returns {boolean}
     */
    isValidId(id) {
        return id && !isNaN(id) && parseInt(id) > 0;
    }

    /**
     * Lấy số lượng tin tức trong lịch sử
     * @returns {number}
     */
    getCount() {
        return this.getHistory().length;
    }

    /**
     * Kiểm tra tin tức đã được đọc chưa
     * @param {number} newsId - ID của tin tức
     * @returns {boolean}
     */
    isRead(newsId) {
        const history = this.getHistory();
        return history.includes(newsId.toString());
    }
}

// Khởi tạo instance global
window.readingHistory = new ReadingHistory();

// Auto-save reading history khi user xem tin tức
$(document).ready(function () {
    // Kiểm tra nếu đang ở trang chi tiết tin tức
    const newsId = $('meta[name="news-id"]').attr("content");
    if (newsId && window.readingHistory.isValidId(newsId)) {
        // Thêm vào lịch sử sau 3 giây (để đảm bảo user thực sự đọc)
        setTimeout(() => {
            window.readingHistory.addToHistory(newsId);
        }, 3000);
    }
});

// Export cho sử dụng trong các module khác
if (typeof module !== "undefined" && module.exports) {
    module.exports = ReadingHistory;
}
