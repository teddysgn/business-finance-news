// Slider functionality
document.addEventListener("DOMContentLoaded", function () {
    const slider = document.querySelector(".slider");
    const slides = document.querySelectorAll(".slide");
    const prevButton = document.getElementById("prevSlide");
    const nextButton = document.getElementById("nextSlide");
    const indicators = document.querySelectorAll(".slider-indicator");

    let currentSlide = 0;
    const slideCount = slides.length;

    // Function to update slider position
    function updateSlider() {
        slider.style.transform = `translateX(-${currentSlide * 100}%)`;

        // Update indicators
        indicators.forEach((indicator, index) => {
            if (index === currentSlide) {
                indicator.classList.add("active", "bg-white/70");
                indicator.classList.remove("bg-white/40");
            } else {
                indicator.classList.remove("active", "bg-white/70");
                indicator.classList.add("bg-white/40");
            }
        });
    }

    // Previous slide
    prevButton.addEventListener("click", () => {
        currentSlide = (currentSlide - 1 + slideCount) % slideCount;
        updateSlider();
    });

    // Next slide
    nextButton.addEventListener("click", () => {
        currentSlide = (currentSlide + 1) % slideCount;
        updateSlider();
    });

    // Indicator clicks
    indicators.forEach((indicator, index) => {
        indicator.addEventListener("click", () => {
            currentSlide = index;
            updateSlider();
        });
    });

    // Auto slide
    let slideInterval = setInterval(() => {
        currentSlide = (currentSlide + 1) % slideCount;
        updateSlider();
    }, 5000);

    // Pause auto slide on hover
    slider.addEventListener("mouseenter", () => {
        clearInterval(slideInterval);
    });

    // Resume auto slide on mouse leave
    slider.addEventListener("mouseleave", () => {
        slideInterval = setInterval(() => {
            currentSlide = (currentSlide + 1) % slideCount;
            updateSlider();
        }, 5000);
    });
});
