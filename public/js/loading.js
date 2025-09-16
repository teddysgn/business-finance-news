(self["webpackChunk"] = self["webpackChunk"] || []).push([["/js/loading"],{

/***/ "./resources/js/loading.js":
/*!*********************************!*\
  !*** ./resources/js/loading.js ***!
  \*********************************/
/***/ ((__unused_webpack_module, __unused_webpack_exports, __webpack_require__) => {

/* provided dependency */ var $ = __webpack_require__(/*! jquery */ "./node_modules/jquery/dist/jquery.js");
$.loading = {
  start: function start() {
    var loadingTips = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : '';
    var _LoadingHtml = '<div class="spin spin-lg spin-spinning">' + '<span class="spin-dot spin-dot-spin">' + '<i class="spin-dot-item"></i>' + '<i class="spin-dot-item"></i>' + '<i class="spin-dot-item"></i>' + '<i class="spin-dot-item"></i>' + '</span>' + '<span class="tips">' + loadingTips + '</span>' + '</div>';
    $('body').append(_LoadingHtml);
  },
  end: function end() {
    $(".spin").remove();
  }
};

/***/ })

},
/******/ __webpack_require__ => { // webpackRuntimeModules
/******/ var __webpack_exec__ = (moduleId) => (__webpack_require__(__webpack_require__.s = moduleId))
/******/ __webpack_require__.O(0, ["/js/vendor"], () => (__webpack_exec__("./resources/js/loading.js")));
/******/ var __webpack_exports__ = __webpack_require__.O();
/******/ }
]);
//# sourceMappingURL=loading.js.map