document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. Prevent default behavior for disabled dummy links ---
    const disabledLinks = document.querySelectorAll('.disabled-link');
    
    disabledLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
            
            // If the link was meant to trigger a download modal, manually open it for demo purposes
            // (Assuming links with text "Download Project" should trigger it)
            if (this.innerText.includes('Download Project')) {
                const downloadModal = new bootstrap.Modal(document.getElementById('downloadModal'));
                downloadModal.show();
            }
        });
    });

    // --- 2. Empty State Toggler (For Development/UI Testing) ---
    // You can call `window.toggleEmptyState()` in the browser console to test the empty state design.
    window.toggleEmptyState = function() {
        const gridContainer = document.getElementById('downloadsGridContainer');
        const emptyStateContainer = document.getElementById('emptyStateContainer');
        const pagination = document.querySelector('nav[aria-label="Downloads pagination"]');
        const featuredCard = document.querySelector('.featured-card');
        
        if (gridContainer.classList.contains('d-none')) {
            // Show Grid
            gridContainer.classList.remove('d-none');
            if(pagination) pagination.classList.remove('d-none');
            if(featuredCard) featuredCard.classList.remove('d-none');
            emptyStateContainer.classList.add('d-none');
        } else {
            // Show Empty State
            gridContainer.classList.add('d-none');
            if(pagination) pagination.classList.add('d-none');
            if(featuredCard) featuredCard.classList.add('d-none');
            emptyStateContainer.classList.remove('d-none');
        }
    };
});