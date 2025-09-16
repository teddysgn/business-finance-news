document.addEventListener("DOMContentLoaded", function () {
    // Comment form submission
    // Like button functionality
    const likeButtons = document.querySelectorAll("button:has(.fa-thumbs-up)");
    likeButtons.forEach((button) => {
        button.addEventListener("click", function () {
            const likeText = this.textContent;
            const likeCount = parseInt(likeText.match(/\d+/)[0]);
            const newLikeCount = likeCount + 1;
            this.innerHTML = `<i class="far fa-thumbs-up mr-1"></i> Thích (${newLikeCount})`;
            this.classList.add("text-primary-600");
            this.disabled = true;
        });
    });

    // Newsletter form submission
    const newsletterForm = document.querySelector(".bg-primary-50 form");
    if (newsletterForm) {
        newsletterForm.addEventListener("submit", function (e) {
            e.preventDefault();
            alert("Cảm ơn bạn đã đăng ký nhận tin!");
            this.reset();
        });
    }
});
