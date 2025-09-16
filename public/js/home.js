(self["webpackChunk"] = self["webpackChunk"] || []).push([["/js/home"],{

/***/ "./Modules/Home/Views/home.js":
/*!************************************!*\
  !*** ./Modules/Home/Views/home.js ***!
  \************************************/
/***/ (() => {

// Slider functionality
document.addEventListener("DOMContentLoaded", function () {
  var slider = document.querySelector(".slider");
  var slides = document.querySelectorAll(".slide");
  var prevButton = document.getElementById("prevSlide");
  var nextButton = document.getElementById("nextSlide");
  var indicators = document.querySelectorAll(".slider-indicator");
  var currentSlide = 0;
  var slideCount = slides.length;

  // Function to update slider position
  function updateSlider() {
    slider.style.transform = "translateX(-".concat(currentSlide * 100, "%)");

    // Update indicators
    indicators.forEach(function (indicator, index) {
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
  prevButton.addEventListener("click", function () {
    currentSlide = (currentSlide - 1 + slideCount) % slideCount;
    updateSlider();
  });

  // Next slide
  nextButton.addEventListener("click", function () {
    currentSlide = (currentSlide + 1) % slideCount;
    updateSlider();
  });

  // Indicator clicks
  indicators.forEach(function (indicator, index) {
    indicator.addEventListener("click", function () {
      currentSlide = index;
      updateSlider();
    });
  });

  // Auto slide
  var slideInterval = setInterval(function () {
    currentSlide = (currentSlide + 1) % slideCount;
    updateSlider();
  }, 5000);

  // Pause auto slide on hover
  slider.addEventListener("mouseenter", function () {
    clearInterval(slideInterval);
  });

  // Resume auto slide on mouse leave
  slider.addEventListener("mouseleave", function () {
    slideInterval = setInterval(function () {
      currentSlide = (currentSlide + 1) % slideCount;
      updateSlider();
    }, 5000);
  });
});

/***/ })

},
/******/ __webpack_require__ => { // webpackRuntimeModules
/******/ var __webpack_exec__ = (moduleId) => (__webpack_require__(__webpack_require__.s = moduleId))
/******/ var __webpack_exports__ = (__webpack_exec__("./Modules/Home/Views/home.js"));
/******/ }
]);
//# sourceMappingURL=home.js.map