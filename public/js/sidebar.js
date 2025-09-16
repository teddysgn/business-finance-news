(self["webpackChunk"] = self["webpackChunk"] || []).push([["/js/sidebar"],{

/***/ "./Modules/Admin/Views/assets/sidebar.js":
/*!***********************************************!*\
  !*** ./Modules/Admin/Views/assets/sidebar.js ***!
  \***********************************************/
/***/ (() => {

// State
var isSidebarCollapsed = false;

// DOM Elements
var sidebar = document.getElementById("sidebar");
var mainContent = document.querySelector(".main-content");
var mobileOverlay = document.getElementById("mobileOverlay");
var sidebarToggle = document.getElementById("sidebar-toggle");
var closeSidebarBtn = document.getElementById("closeSidebar");

// Functions
function isMobile() {
  return window.innerWidth < 1024;
}
function updateSidebarState() {
  if (isMobile()) {
    sidebar.style.width = "256px";
    sidebar.classList.remove("sidebar-collapsed");
    mainContent.style.marginLeft = "0";
  } else {
    if (isSidebarCollapsed) {
      sidebar.style.width = "80px";
      sidebar.classList.add("sidebar-collapsed");
      mainContent.style.marginLeft = "80px";
    } else {
      sidebar.style.width = "256px";
      sidebar.classList.remove("sidebar-collapsed");
      mainContent.style.marginLeft = "256px";
    }
  }
}
function openMobileSidebar() {
  sidebar.classList.remove("-translate-x-full");
  mobileOverlay.classList.remove("hidden");
  document.body.style.overflow = "hidden";
}
function closeMobileSidebar() {
  sidebar.classList.add("-translate-x-full");
  mobileOverlay.classList.add("hidden");
  document.body.style.overflow = "";
}
function toggleSidebar() {
  if (isMobile()) {
    if (sidebar.classList.contains("-translate-x-full")) {
      openMobileSidebar();
    } else {
      closeMobileSidebar();
    }
  } else {
    isSidebarCollapsed = !isSidebarCollapsed;
    updateSidebarState();
    localStorage.setItem("sidebarCollapsed", isSidebarCollapsed);
  }
}

// Event Listeners
document.addEventListener("DOMContentLoaded", function () {
  // Initialize sidebar state
  var saved = localStorage.getItem("sidebarCollapsed");
  if (saved !== null) {
    isSidebarCollapsed = saved === "true";
  }
  updateSidebarState();

  // Toggle button click
  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", toggleSidebar);
  }

  // Close button click (mobile)
  if (closeSidebarBtn) {
    closeSidebarBtn.addEventListener("click", closeMobileSidebar);
  }

  // Overlay click (mobile)
  if (mobileOverlay) {
    mobileOverlay.addEventListener("click", closeMobileSidebar);
  }

  // Escape key
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && isMobile() && !sidebar.classList.contains("-translate-x-full")) {
      closeMobileSidebar();
    }
  });

  // Window resize
  var resizeTimeout;
  window.addEventListener("resize", function () {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(function () {
      if (isMobile()) {
        closeMobileSidebar();
      } else {
        sidebar.classList.remove("-translate-x-full");
        mobileOverlay.classList.add("hidden");
        document.body.style.overflow = "";
      }
      updateSidebarState();
    }, 100);
  });
});

/***/ })

},
/******/ __webpack_require__ => { // webpackRuntimeModules
/******/ var __webpack_exec__ = (moduleId) => (__webpack_require__(__webpack_require__.s = moduleId))
/******/ var __webpack_exports__ = (__webpack_exec__("./Modules/Admin/Views/assets/sidebar.js"));
/******/ }
]);
//# sourceMappingURL=sidebar.js.map