// Mobile menu functionality
document.addEventListener("DOMContentLoaded", function () {
    const menuBtn = document.getElementById("mobileMenuBtn");
    const sidebar = document.getElementById("sidebar");
    const overlay = document.getElementById("sidebarOverlay");

    if (menuBtn && sidebar && overlay) {
        function toggleMenu() {
            sidebar.classList.toggle("mobile-open");
            overlay.classList.toggle("active");
        }

        menuBtn.addEventListener("click", toggleMenu);
        overlay.addEventListener("click", toggleMenu);

        // Close menu when clicking on nav links on mobile
        const navLinks = document.querySelectorAll(".nav-link");
        navLinks.forEach((link) => {
            link.addEventListener("click", function () {
                if (window.innerWidth <= 768) {
                    toggleMenu();
                }
            });
        });

        // Handle window resize
        window.addEventListener("resize", function () {
            if (window.innerWidth > 768) {
                sidebar.classList.remove("mobile-open");
                overlay.classList.remove("active");
            }
        });
    }
});

// Responsive table enhancements
document.addEventListener("DOMContentLoaded", function () {
    // Add responsive wrapper to all tables
    const tables = document.querySelectorAll("table");
    tables.forEach((table) => {
        if (!table.closest(".table-responsive")) {
            const wrapper = document.createElement("div");
            wrapper.className = "table-responsive";
            table.parentNode.insertBefore(wrapper, table);
            wrapper.appendChild(table);
        }
    });
});

// Form enhancements for mobile
document.addEventListener("DOMContentLoaded", function () {
    // Add mobile-friendly classes to form elements
    const inputs = document.querySelectorAll("input, select, textarea");
    inputs.forEach((input) => {
        input.classList.add("form-control");
    });

    // Make buttons more touch-friendly on mobile
    const buttons = document.querySelectorAll(".btn");
    buttons.forEach((btn) => {
        btn.classList.add("touch-friendly");
    });
});
