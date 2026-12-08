/**
 * ============================================================
 * SAIL & HUNT CHAPTER I
 * Navigation / Navbar JavaScript
 * ============================================================
 */

(function () {
    "use strict";

    function initNavigation() {
        const navbar = document.getElementById("navbar");
        const navToggle = document.getElementById("navToggle");
        const navMenu = document.getElementById("navMenu");

        if (!navbar || !navToggle || !navMenu) {
            console.warn("Sail & Hunt: navbar elements not found.");
            return;
        }

        const dropdowns = navbar.querySelectorAll(".nav-dropdown");

        function isMobile() {
            return window.innerWidth <= 1100;
        }

        function setIcon(open) {
            const icon = navToggle.querySelector("i");

            if (!icon) {
                return;
            }

            icon.classList.toggle("fa-bars", !open);
            icon.classList.toggle("fa-times", open);
        }

        function closeDropdowns() {
            dropdowns.forEach(function (dropdown) {
                dropdown.classList.remove("open");

                const toggle =
                    dropdown.querySelector(".nav-dropdown-toggle");

                if (toggle) {
                    toggle.setAttribute("aria-expanded", "false");
                }
            });
        }

        function openMenu() {
            navMenu.classList.add("show");
            navToggle.classList.add("active");
            navToggle.setAttribute("aria-expanded", "true");
            setIcon(true);
        }

        function closeMenu() {
            navMenu.classList.remove("show");
            navToggle.classList.remove("active");
            navToggle.setAttribute("aria-expanded", "false");

            closeDropdowns();
            setIcon(false);
        }

        function toggleMenu(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            if (navMenu.classList.contains("show")) {
                closeMenu();
            } else {
                openMenu();
            }
        }

        function toggleDropdown(dropdown, event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            const willOpen = !dropdown.classList.contains("open");

            closeDropdowns();

            if (willOpen) {
                dropdown.classList.add("open");

                const toggle =
                    dropdown.querySelector(".nav-dropdown-toggle");

                if (toggle) {
                    toggle.setAttribute("aria-expanded", "true");
                }
            }
        }

        /* ------------------------------------------------------
           NAVBAR SCROLL
           ------------------------------------------------------ */
        function updateNavbar() {
            if (!navbar) {
                return;
            }

            navbar.classList.toggle(
                "scrolled",
                window.scrollY > 60
            );
        }

        window.addEventListener("scroll", updateNavbar);

        /* ------------------------------------------------------
           HAMBURGER
           ------------------------------------------------------ */
        navToggle.addEventListener("click", toggleMenu);

        /* ------------------------------------------------------
           DROPDOWN
           ------------------------------------------------------ */
        dropdowns.forEach(function (dropdown) {
            const toggle =
                dropdown.querySelector(".nav-dropdown-toggle");

            const menu =
                dropdown.querySelector(".nav-dropdown-menu");

            if (toggle) {
                toggle.addEventListener("click", function (event) {
                    toggleDropdown(dropdown, event);
                });
            }

            if (menu) {
                menu.addEventListener("click", function (event) {
                    event.stopPropagation();
                });
            }
        });

        /* ------------------------------------------------------
           NAVIGATION LINKS
           ------------------------------------------------------ */
        navMenu.querySelectorAll("a").forEach(function (link) {
            link.addEventListener("click", function () {
                closeMenu();
            });
        });

        /* ------------------------------------------------------
           CLICK OUTSIDE
           ------------------------------------------------------ */
        document.addEventListener("click", function (event) {
            if (!navbar.contains(event.target)) {
                closeMenu();
            }
        });

        /* ------------------------------------------------------
           ESCAPE
           ------------------------------------------------------ */
        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape") {
                closeMenu();
            }
        });

        /* ------------------------------------------------------
           RESIZE
           ------------------------------------------------------ */
        window.addEventListener("resize", function () {
            if (!isMobile()) {
                closeMenu();
            }
        });

        /* ------------------------------------------------------
           INITIAL STATE
           ------------------------------------------------------ */
        navToggle.setAttribute("aria-expanded", "false");
        closeDropdowns();
        setIcon(false);
        updateNavbar();

        console.log("Sail & Hunt navigation initialized.");
    }

    if (document.readyState === "loading") {
        document.addEventListener(
            "DOMContentLoaded",
            initNavigation,
            { once: true }
        );
    } else {
        initNavigation();
    }
})();
