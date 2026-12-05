document.addEventListener("DOMContentLoaded", function () {
    // 1. Time-based Greeting
    const greetingElement = document.getElementById("time-greeting");
    if (greetingElement) {
        const hour = new Date().getHours();
        let greeting = "Good evening";

        if (hour >= 5 && hour < 12) {
            greeting = "Good morning";
        } else if (hour >= 12 && hour < 17) {
            greeting = "Good afternoon";
        }

        greetingElement.textContent = greeting;
    }

    // 2. Mobile Sidebar Toggle
    const sidebar = document.getElementById("dashSidebar");
    const toggleBtn = document.getElementById("sidebarToggleBtn");
    const closeBtn = document.getElementById("sidebarCloseBtn");

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener("click", () => {
            sidebar.classList.add("show");
        });
    }

    if (closeBtn && sidebar) {
        closeBtn.addEventListener("click", () => {
            sidebar.classList.remove("show");
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener("click", function (event) {
        if (window.innerWidth < 992) {
            if (
                !sidebar.contains(event.target) &&
                !toggleBtn.contains(event.target)
            ) {
                sidebar.classList.remove("show");
            }
        }
    });

    // 3. Random Developer Tip Generator
    const tips = [
        "Consistent code formatting is as important as code functionality.",
        "A 100ms delay in website load time can hurt conversion rates by 7%. Optimize your assets!",
        "Always sanitize user inputs to prevent SQL injection and XSS attacks.",
        "Use Laravel's exact version pinning in composer.json for production stability.",
        "Read the documentation carefully before searching Stack Overflow.",
    ];

    const tipElement = document.getElementById("dev-tip-text");
    if (tipElement) {
        const randomTip = tips[Math.floor(Math.random() * tips.length)];
        tipElement.textContent = randomTip;
    }
});
