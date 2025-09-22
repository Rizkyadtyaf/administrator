import "./bootstrap";

// Sidebar functionality
document.addEventListener("DOMContentLoaded", function () {
    const mobileMenuButton = document.getElementById("mobile-menu-button");
    const desktopToggleButton = document.getElementById(
        "desktop-toggle-button"
    );
    const logoToggleButton = document.getElementById("logo-toggle-button");
    const floatingShowButton = document.getElementById("floating-show-button");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebar-overlay");
    const mainContent = document.getElementById("main-content");

    // Check if sidebar is collapsed in desktop
    let isDesktopCollapsed =
        localStorage.getItem("sidebar-collapsed") === "true";

    // Apply initial state for desktop
    function initDesktopSidebar() {
        if (window.innerWidth >= 1024) {
            if (isDesktopCollapsed) {
                sidebar.classList.add("collapsed");
                if (mainContent) {
                    mainContent.classList.remove("lg:ml-64");
                    mainContent.classList.add("lg:ml-18"); // ml-18 = 72px width (4.5rem)
                }
                if (floatingShowButton) {
                    floatingShowButton.classList.add("hidden"); // Hide floating button in collapsed mode
                }
                updateToggleIcon(false);
                console.log("Sidebar collapsed");
            } else {
                sidebar.classList.remove("collapsed");
                if (mainContent) {
                    mainContent.classList.add("lg:ml-64");
                    mainContent.classList.remove("lg:ml-18");
                }
                if (floatingShowButton) {
                    floatingShowButton.classList.add("hidden");
                }
                updateToggleIcon(true);
                console.log("Sidebar expanded");
            }
        } else {
            // Hide floating button on mobile & remove collapsed class
            if (floatingShowButton) {
                floatingShowButton.classList.add("hidden");
            }
            sidebar.classList.remove("collapsed");
        }
    }

    // Update toggle icon direction
    function updateToggleIcon(isExpanded) {
        const icon = desktopToggleButton?.querySelector("svg path");
        if (icon) {
            if (isExpanded) {
                // Arrow pointing left (collapse sidebar)
                icon.setAttribute("d", "M11 19l-7-7 7-7m8 14l-7-7 7-7");
            } else {
                // Arrow pointing right (expand sidebar)
                icon.setAttribute("d", "M13 5l7 7-7 7M5 5l7 7-7 7");
            }
        }
    }

    // Toggle desktop sidebar
    function toggleDesktopSidebar() {
        isDesktopCollapsed = !isDesktopCollapsed;
        localStorage.setItem(
            "sidebar-collapsed",
            isDesktopCollapsed.toString()
        );
        initDesktopSidebar();
    }

    // Toggle mobile menu
    function toggleMobileMenu() {
        const isOpen = sidebar.classList.contains("mobile-open");

        if (isOpen) {
            sidebar.classList.remove("mobile-open");
            overlay.classList.add("hidden");
        } else {
            sidebar.classList.add("mobile-open");
            overlay.classList.remove("hidden");
        }
    }

    // Close mobile menu
    function closeMobileMenu() {
        if (window.innerWidth < 1024) {
            sidebar.classList.remove("mobile-open");
            overlay.classList.add("hidden");
        }
    }

    // Event listeners
    if (mobileMenuButton) {
        mobileMenuButton.addEventListener("click", function (e) {
            e.stopPropagation();
            toggleMobileMenu();
        });
    }

    if (desktopToggleButton) {
        desktopToggleButton.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            console.log(
                "Toggle button clicked, current state:",
                isDesktopCollapsed
            );
            toggleDesktopSidebar();
        });
    }

    if (logoToggleButton) {
        logoToggleButton.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (window.innerWidth >= 1024) {
                console.log("Logo clicked for toggle");
                toggleDesktopSidebar();
            }
        });
    }

    if (floatingShowButton) {
        floatingShowButton.addEventListener("click", function (e) {
            e.stopPropagation();
            toggleDesktopSidebar();
        });
    }

    if (overlay) {
        overlay.addEventListener("click", closeMobileMenu);
    }

    // Close mobile menu when clicking outside
    document.addEventListener("click", function (e) {
        if (window.innerWidth < 1024) {
            const isClickInsideSidebar = sidebar.contains(e.target);
            const isClickOnMobileButton =
                mobileMenuButton && mobileMenuButton.contains(e.target);

            if (!isClickInsideSidebar && !isClickOnMobileButton) {
                closeMobileMenu();
            }
        }
    });

    // Handle window resize
    window.addEventListener("resize", function () {
        if (window.innerWidth >= 1024) {
            // Desktop mode
            overlay.classList.add("hidden");
            sidebar.classList.remove("mobile-open");
            initDesktopSidebar();
        } else {
            // Mobile mode - remove collapsed class and reset margins
            closeMobileMenu();
            sidebar.classList.remove("collapsed");
            if (mainContent) {
                mainContent.classList.remove("lg:ml-18");
                mainContent.classList.add("lg:ml-64");
            }
            if (floatingShowButton) {
                floatingShowButton.classList.add("hidden");
            }
        }
    });

    // Initialize on page load
    initDesktopSidebar();
});
