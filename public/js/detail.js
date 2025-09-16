(self["webpackChunk"] = self["webpackChunk"] || []).push([["/js/detail"],{

/***/ "./Modules/News/Views/detail.js":
/*!**************************************!*\
  !*** ./Modules/News/Views/detail.js ***!
  \**************************************/
/***/ (() => {

document.addEventListener("DOMContentLoaded", function () {
  // Comment form submission
  // Like button functionality
  var likeButtons = document.querySelectorAll("button:has(.fa-thumbs-up)");
  likeButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      var likeText = this.textContent;
      var likeCount = parseInt(likeText.match(/\d+/)[0]);
      var newLikeCount = likeCount + 1;
      this.innerHTML = "<i class=\"far fa-thumbs-up mr-1\"></i> Th\xEDch (".concat(newLikeCount, ")");
      this.classList.add("text-primary-600");
      this.disabled = true;
    });
  });

  // Newsletter form submission
  var newsletterForm = document.querySelector(".bg-primary-50 form");
  if (newsletterForm) {
    newsletterForm.addEventListener("submit", function (e) {
      e.preventDefault();
      alert("Cảm ơn bạn đã đăng ký nhận tin!");
      this.reset();
    });
  }
});

/***/ })

},
/******/ __webpack_require__ => { // webpackRuntimeModules
/******/ var __webpack_exec__ = (moduleId) => (__webpack_require__(__webpack_require__.s = moduleId))
/******/ var __webpack_exports__ = (__webpack_exec__("./Modules/News/Views/detail.js"));
/******/ }
]);
//# sourceMappingURL=detail.js.map