/**
 * PowerFit Gym - Responsive Tables & Sidebar JavaScript
 * Makes tables responsive and manages sidebar behavior for mobile view.
 */


document.addEventListener("DOMContentLoaded", function () {
    "use strict";

    /**
     * Makes tables responsive by converting them to a card-like view on small screens.
     */
    function makeTablesResponsive() {
        const tables = document.querySelectorAll(".table");

        tables.forEach((table) => {
            table.classList.add("table-to-cards");

            const headerCells = table.querySelectorAll("thead th");
            const headerTexts = Array.from(headerCells).map((th, index) => {
                const text = th.textContent.trim();
                if (text === "" && index === 0 && th.querySelector(".form-check-input")) {
                    return "Select";
                }
                if (text === "" && index === headerCells.length - 1) {
                    return "Actions";
                }
                return text;
            });

            const rows = table.querySelectorAll("tbody tr");
            rows.forEach((row) => {
                const cells = row.querySelectorAll("td");
                cells.forEach((cell, index) => {
                    if (index < headerTexts.length && headerTexts[index]) {
                        cell.setAttribute("data-label", headerTexts[index]);
                    }
                });
            });
        });
    }


    /**
     * Handles mobile sidebar toggle, overlay, and close logic.
     */
    function enhanceMobileSidebar() {
        const toggleSidebarBtn = document.getElementById("mobile-toggle-sidebar");
        const closeSidebarBtn = document.getElementById("close-sidebar");
        const sidebar = document.getElementById("sidebar");

        function closeSidebar() {
            sidebar.classList.remove("show", "d-block");
            document.body.style.overflow = "";
            const overlay = document.querySelector(".sidebar-overlay");
            if (overlay) overlay.remove();
        }

        // فتح وإغلاق الشريط الجانبي
        if (toggleSidebarBtn && sidebar) {
            toggleSidebarBtn.addEventListener("click", function (e) {
                e.preventDefault();
                e.stopPropagation();

                const isVisible = sidebar.classList.toggle("show");
                document.body.style.overflow = isVisible ? "hidden" : "";

                if (isVisible) {
                    if (!document.querySelector(".sidebar-overlay")) {
                        const overlay = document.createElement("div");
                        overlay.className = "sidebar-overlay";
                        Object.assign(overlay.style, {
                            position: "fixed",
                            top: "0",
                            left: "0",
                            right: "0",
                            bottom: "0",
                            backgroundColor: "rgba(0, 0, 0, 0.5)",
                            zIndex: "999"
                        });
                        document.body.appendChild(overlay);

                        overlay.addEventListener("click", closeSidebar);
                    }
                } else {
                    closeSidebar();
                }
            });
        }

        // زر الإغلاق في الشريط الجانبي
        if (closeSidebarBtn && sidebar) {
            closeSidebarBtn.addEventListener("click", function () {
                closeSidebar();
            });
        }

        // إغلاق الشريط الجانبي عند الضغط على أحد الروابط (في وضع الجوال فقط)
        const navLinks = sidebar?.querySelectorAll("a") || [];
        navLinks.forEach((link) => {
            link.addEventListener("click", function () {
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            });
        });
    }

    // Initialize functions
    makeTablesResponsive();
    enhanceMobileSidebar();

    // Reapply table responsiveness on window resize
    window.addEventListener("resize", function () {
        makeTablesResponsive();
        
    });
});
