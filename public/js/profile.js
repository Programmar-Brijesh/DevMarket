/* ==================================================
   PROFILE PAGE - FRONTEND LOGIC
   ================================================== */

document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // 1. Initialize Bootstrap Tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // 2. Avatar Upload Preview (Frontend Only)
    const avatarUploadInput = document.getElementById('avatarUpload');
    const avatarPreview = document.getElementById('avatarPreview');

    if (avatarUploadInput && avatarPreview) {
        avatarUploadInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            
            if (file) {
                // Ensure it's an image
                if (!file.type.match('image.*')) {
                    alert('Please select a valid image file.');
                    return;
                }

                // Smooth fade transition
                avatarPreview.style.opacity = '0.5';
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    avatarPreview.src = e.target.result;
                    // Reset opacity after load
                    setTimeout(() => {
                        avatarPreview.style.transition = 'opacity 0.3s ease';
                        avatarPreview.style.opacity = '1';
                    }, 150);
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // 3. Progress Bar Animation on Load (Visual effect)
    const progressBar = document.querySelector('.progress-bar');
    if (progressBar) {
        const targetWidth = progressBar.style.width;
        // Start from 0
        progressBar.style.width = '0%';
        progressBar.style.transition = 'width 1s cubic-bezier(0.4, 0, 0.2, 1)';
        
        // Animate to actual value
        setTimeout(() => {
            progressBar.style.width = targetWidth;
        }, 300);
    }
});