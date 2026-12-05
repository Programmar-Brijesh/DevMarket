document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. Avatar Upload & Preview Logic ---
    const avatarInput = document.getElementById('avatarInput');
    const headerAvatarPreview = document.getElementById('headerAvatarPreview');
    const sidebarAvatarPreview = document.getElementById('sidebarAvatarPreview');
    const btnRemovePhoto = document.getElementById('btnRemovePhoto');
    const removeAvatarFlag = document.getElementById('removeAvatarFlag');
    
    // Default placeholder image (ensure this path matches your project structure)
    const defaultAvatarUrl = '/images/default-avatar.png';
    const originalAvatarSrc = sidebarAvatarPreview.src;

    if (avatarInput) {
        avatarInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const result = e.target.result;
                    headerAvatarPreview.src = result;
                    sidebarAvatarPreview.src = result;
                    removeAvatarFlag.value = '0'; // Unflag removal if new image uploaded
                }
                reader.readAsDataURL(file);
            }
        });
    }

    if (btnRemovePhoto) {
        btnRemovePhoto.addEventListener('click', function () {
            // Reset input
            avatarInput.value = '';
            // Show default avatar
            headerAvatarPreview.src = defaultAvatarUrl;
            sidebarAvatarPreview.src = defaultAvatarUrl;
            // Set flag for backend to delete current avatar
            removeAvatarFlag.value = '1';
        });
    }


    // --- 2. Dynamic Profile Completion Progress ---
    // Calculates frontend completion purely based on form fields
    const formFields = document.querySelectorAll('#editProfileForm input:not([type="hidden"]), #editProfileForm select, #editProfileForm textarea');
    const progressBar = document.getElementById('completionProgressBar');
    const percentageText = document.getElementById('completionPercentage');
    const completionText = document.getElementById('completionText');

    function calculateProgress() {
        let totalFields = formFields.length;
        let filledFields = 0;

        formFields.forEach(field => {
            // Skip file inputs for calculation
            if(field.type === 'file') {
                totalFields--;
                return;
            }
            if (field.value.trim() !== '') {
                filledFields++;
            }
        });

        if (totalFields === 0) return;

        const percentage = Math.round((filledFields / totalFields) * 100);
        
        // Update DOM
        progressBar.style.width = `${percentage}%`;
        progressBar.setAttribute('aria-valuenow', percentage);
        percentageText.textContent = `${percentage}%`;

        // Update motivational text
        if (percentage === 100) {
            completionText.innerHTML = '<span class="text-success fw-medium"><i class="bi bi-star-fill"></i> Amazing! Your profile is complete.</span>';
        } else if (percentage > 70) {
            completionText.textContent = 'Almost there! Add a few more details to stand out.';
        } else {
            completionText.textContent = 'Fill out your profile to stand out in the marketplace.';
        }
    }

    // Initialize progress on load
    calculateProgress();

    // Listen for changes on all inputs to recalculate dynamically
    formFields.forEach(field => {
        field.addEventListener('input', calculateProgress);
        field.addEventListener('change', calculateProgress);
    });


    // --- 3. Form Submission State ---
    const editForm = document.getElementById('editProfileForm');
    
    if (editForm) {
        editForm.addEventListener('submit', function () {
            const submitBtns = document.querySelectorAll('button[type="submit"]');
            
            submitBtns.forEach(btn => {
                const originalText = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Saving...`;
                
                // Safety reset after 5 seconds just in case of validation failure blocking redirect
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = originalText;
                }, 5000);
            });
        });
    }

    // --- 4. Initialize Bootstrap Tooltips ---
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});