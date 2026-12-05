document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. Prevent default behavior for disabled 'Coming Soon' links ---
    const disabledLinks = document.querySelectorAll('.disabled-link, .disabled');
    
    disabledLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });

    // --- 2. Animate Security Score Circle on load ---
    const scoreProgress = document.getElementById('scoreProgress');
    
    if (scoreProgress) {
        // We want to show a 70% score for this demo layout
        // Circumference of r=50 is ~314
        // 70% of 314 is ~220
        // Offset is total - target (314 - 220 = 94)
        
        setTimeout(() => {
            scoreProgress.style.strokeDashoffset = '94';
        }, 300); // Slight delay for smooth visual effect after render
    }

    // --- 3. Initialize Bootstrap Tooltips (if any future elements need it) ---
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});