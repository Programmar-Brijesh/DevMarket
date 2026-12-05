document.addEventListener('DOMContentLoaded', () => {
    
    // --- Theme Toggle Setup ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeIcon = document.getElementById('theme-icon');
    const htmlElement = document.documentElement;
    
    // Check local storage for existing theme preference
    const currentTheme = localStorage.getItem('admin-theme') || 'light';
    setTheme(currentTheme);

    // Listen for toggle click
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const newTheme = htmlElement.getAttribute('data-bs-theme') === 'light' ? 'dark' : 'light';
            setTheme(newTheme);
        });
    }

    // Function to apply theme and icon
    function setTheme(theme) {
        htmlElement.setAttribute('data-bs-theme', theme);
        localStorage.setItem('admin-theme', theme);
        
        if (themeIcon) {
            if (theme === 'dark') {
                themeIcon.classList.remove('bi-moon-stars');
                themeIcon.classList.add('bi-sun');
            } else {
                themeIcon.classList.remove('bi-sun');
                themeIcon.classList.add('bi-moon-stars');
            }
        }
    }
    
    // --- Responsive Offcanvas fix on resize ---
    // If user resizes window to desktop view while offcanvas is open, close the offcanvas backdrop
    const adminSidebar = document.getElementById('adminSidebar');
    window.addEventListener('resize', () => {
        if (window.innerWidth >= 992) {
            const bsOffcanvas = bootstrap.Offcanvas.getInstance(adminSidebar);
            if (bsOffcanvas) {
                bsOffcanvas.hide();
            }
        }
    });

});