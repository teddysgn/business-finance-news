// State
let isSidebarCollapsed = false;

// DOM Elements
const sidebar = document.getElementById("sidebar");
const mainContent = document.querySelector(".main-content");
const mobileOverlay = document.getElementById("mobileOverlay");
const sidebarToggle = document.getElementById("sidebar-toggle");
const closeSidebarBtn = document.getElementById("closeSidebar");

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
    const saved = localStorage.getItem("sidebarCollapsed");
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
        if (
            e.key === "Escape" &&
            isMobile() &&
            !sidebar.classList.contains("-translate-x-full")
        ) {
            closeMobileSidebar();
        }
    });

    // Window resize
    let resizeTimeout;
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
