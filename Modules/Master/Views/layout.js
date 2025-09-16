$(function () {
    // Fixed header functionality
    var $header = $("header");
    var $headerSpacer = $("#header-spacer");

    // Calculate header height and set spacer
    function updateHeaderSpacer() {
        var headerHeight = $header.outerHeight();
        $headerSpacer.css("height", headerHeight + "px");
    }

    // Update spacer on load and resize
    updateHeaderSpacer();
    $(window).on("resize", updateHeaderSpacer);

    // Header scroll effect
    $(window).on("scroll", function () {
        var scrollTop = $(this).scrollTop();

        if (scrollTop > 10) {
            $header.addClass("shadow-lg").removeClass("shadow-sm");
        } else {
            $header.removeClass("shadow-lg").addClass("shadow-sm");
        }
    });

    // Legacy sticky header effect (for backward compatibility)
    var $stickyHeader = $(".sticky-header");
    $(window).on("scroll", function () {
        if ($(this).scrollTop() > 10) {
            $stickyHeader.addClass("scrolled");
        } else {
            $stickyHeader.removeClass("scrolled");
        }
    });

    // Mobile menu toggle
    var $mobileMenuButton = $("#mobile-menu-button");
    var $mobileMenu = $("#mobile-menu");

    $mobileMenuButton.on("click", function () {
        $mobileMenu.toggleClass("hidden");
        var $icon = $(this).find("i");
        if ($mobileMenu.hasClass("hidden")) {
            $icon.removeClass("fa-times").addClass("fa-bars");
        } else {
            $icon.removeClass("fa-bars").addClass("fa-times");
        }

        // Update spacer when mobile menu is toggled
        setTimeout(updateHeaderSpacer, 100);
    });

    // Update spacer when mobile menu is shown/hidden
    var observer = new MutationObserver(function (mutations) {
        mutations.forEach(function (mutation) {
            if (
                mutation.type === "attributes" &&
                mutation.attributeName === "class"
            ) {
                setTimeout(updateHeaderSpacer, 100);
            }
        });
    });

    if ($mobileMenu.length) {
        observer.observe($mobileMenu[0], {
            attributes: true,
            attributeFilter: ["class"],
        });
    }

    // Dark mode toggle
    var $darkModeToggle = $("#dark-mode-toggle");
    var $mobileDarkModeToggle = $("#mobile-dark-mode-toggle");

    function toggleDarkMode() {
        $("html").toggleClass("dark");
        var isDark = $("html").hasClass("dark");

        // Desktop icon
        var $desktopIcon = $darkModeToggle.find("i");
        if (isDark) {
            $desktopIcon
                .removeClass("fa-moon text-gray-600")
                .addClass("fa-sun text-yellow-400");
        } else {
            $desktopIcon
                .removeClass("fa-sun text-yellow-400")
                .addClass("fa-moon text-gray-600");
        }

        // Mobile icon
        var $mobileIcon = $mobileDarkModeToggle.find("i");
        if (isDark) {
            $mobileIcon
                .removeClass("fa-moon text-gray-600")
                .addClass("fa-sun text-yellow-400");
        } else {
            $mobileIcon
                .removeClass("fa-sun text-yellow-400")
                .addClass("fa-moon text-gray-600");
        }

        localStorage.setItem("darkMode", isDark ? "enabled" : "disabled");
    }

    // Áp dụng nếu đã lưu preference
    if (localStorage.getItem("darkMode") === "enabled") {
        $("html").addClass("dark");
        $("#dark-mode-toggle i, #mobile-dark-mode-toggle i")
            .removeClass("fa-moon text-gray-600")
            .addClass("fa-sun text-yellow-400");
    }

    $darkModeToggle.on("click", toggleDarkMode);
    $mobileDarkModeToggle.on("click", toggleDarkMode);

    // Enhanced Categories Slider Functionality
    var $slider = $("#categories-slider");
    var $scrollLeft = $("#scroll-left");
    var $scrollRight = $("#scroll-right");
    var $fadeLeft = $("#fade-left");
    var $fadeRight = $("#fade-right");
    var scrollAmount = 200;

    function updateScrollIndicators() {
        var scrollLeft = $slider.scrollLeft();
        var maxScroll = $slider.get(0).scrollWidth - $slider.innerWidth();

        if (scrollLeft > 10) {
            $fadeLeft.removeClass("opacity-0").addClass("opacity-100");
            $scrollLeft.addClass("visible");
        } else {
            $fadeLeft.addClass("opacity-0").removeClass("opacity-100");
            $scrollLeft.removeClass("visible");
        }

        if (scrollLeft < maxScroll - 10) {
            $fadeRight.removeClass("opacity-0").addClass("opacity-100");
            $scrollRight.addClass("visible");
        } else {
            $fadeRight.addClass("opacity-0").removeClass("opacity-100");
            $scrollRight.removeClass("visible");
        }
    }

    $scrollLeft.on("click", function () {
        $slider.get(0).scrollBy({ left: -scrollAmount, behavior: "smooth" });
    });
    $scrollRight.on("click", function () {
        $slider.get(0).scrollBy({ left: scrollAmount, behavior: "smooth" });
    });

    // Mouse drag
    var isDown = false,
        startX,
        scrollLeftStart;
    $slider
        .on("mousedown", function (e) {
            isDown = true;
            $(this).addClass("dragging");
            startX = e.pageX - $slider.offset().left;
            scrollLeftStart = $slider.scrollLeft();
            e.preventDefault();
        })
        .on("mouseup mouseleave", function () {
            isDown = false;
            $(this).removeClass("dragging");
        })
        .on("mousemove", function (e) {
            if (!isDown) return;
            e.preventDefault();
            var x = e.pageX - $slider.offset().left;
            var walk = (x - startX) * 2;
            $slider.scrollLeft(scrollLeftStart - walk);
        });

    // Touch drag
    var touchStartX = 0,
        touchScrollStart = 0;
    $slider
        .on("touchstart", function (e) {
            touchStartX = e.touches[0].clientX;
            touchScrollStart = $slider.scrollLeft();
        })
        .on("touchmove", function (e) {
            if (!touchStartX) return;
            var diff = touchStartX - e.touches[0].clientX;
            $slider.scrollLeft(touchScrollStart + diff);
        })
        .on("touchend", function () {
            touchStartX = 0;
        });

    // Category selection
    // var $items = $(".category-item");
    // $items.on("click", function (e) {
    //     e.preventDefault();
    //     $items
    //         .removeClass("active text-primary-600 font-medium")
    //         .addClass("text-gray-600");
    //     $(this)
    //         .addClass("active text-primary-600 font-medium")
    //         .removeClass("text-gray-600");
    // });

    // Scroll & resize listeners
    $slider.on("scroll", updateScrollIndicators);
    $(window).on("resize", updateScrollIndicators);

    // Initial
    updateScrollIndicators();

    // Keyboard navigation
    $slider.on("keydown", function (e) {
        if (e.key === "ArrowLeft" || e.key === "ArrowRight") {
            e.preventDefault();
            var delta = e.key === "ArrowLeft" ? -scrollAmount : scrollAmount;
            $slider.get(0).scrollBy({ left: delta, behavior: "smooth" });
        }
    });
});
