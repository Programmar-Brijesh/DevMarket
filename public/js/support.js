document.addEventListener('DOMContentLoaded', function () {
    
    // --- 1. Prevent default behavior for disabled 'Coming Soon' links ---
    const disabledLinks = document.querySelectorAll('.disabled-link');
    
    disabledLinks.forEach(link => {
        link.addEventListener('click', function (e) {
            e.preventDefault();
        });
    });

    // --- 2. Custom File Upload UI Logic ---
    const fileUploadWrapper = document.getElementById('fileUploadWrapper');
    const fileInput = document.getElementById('ticketAttachment');
    const fileList = document.getElementById('fileList');

    if (fileUploadWrapper && fileInput) {
        
        // Trigger file input click when wrapper is clicked
        fileUploadWrapper.addEventListener('click', () => {
            fileInput.click();
        });

        // Handle Drag & Drop styling
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadWrapper.addEventListener(eventName, preventDefaults, false);
        });

        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }

        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadWrapper.addEventListener(eventName, () => {
                fileUploadWrapper.classList.add('dragover');
            }, false);
        });

        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadWrapper.addEventListener(eventName, () => {
                fileUploadWrapper.classList.remove('dragover');
            }, false);
        });

        // Handle File Drop
        fileUploadWrapper.addEventListener('drop', (e) => {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files; // Assign to input
            updateFileDisplay(files);
        }, false);

        // Handle File Selection via Click
        fileInput.addEventListener('change', function() {
            updateFileDisplay(this.files);
        });

        // Update UI with selected file names
        function updateFileDisplay(files) {
            if (files.length > 0) {
                let fileNames = Array.from(files).map(file => `<i class="bi bi-file-earmark-check me-1"></i> ${file.name}`).join('<br>');
                fileList.innerHTML = fileNames;
            } else {
                fileList.innerHTML = '';
            }
        }
    }

    // --- 3. Mock Form Submission with Loading State ---
    const supportForm = document.getElementById('supportTicketForm');
    const submitBtn = document.querySelector('.btn-submit-ticket');

    if (supportForm && submitBtn) {
        submitBtn.addEventListener('click', function (e) {
            e.preventDefault();
            
            // Trigger HTML5 validation UI
            if (!supportForm.checkValidity()) {
                supportForm.classList.add('was-validated');
                return;
            }

            // Simulate loading state
            const originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Submitting...`;

            // Reset after 1.5 seconds (Mock backend delay)
            setTimeout(() => {
                submitBtn.disabled = false;
                submitBtn.innerHTML = `<i class="bi bi-check-circle-fill"></i> Ticket Submitted`;
                submitBtn.classList.replace('btn-primary', 'btn-success');
                
                // Clear form
                supportForm.reset();
                supportForm.classList.remove('was-validated');
                if(fileList) fileList.innerHTML = '';

                // Restore original button after 3 seconds
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.classList.replace('btn-success', 'btn-primary');
                }, 3000);

            }, 1500);
        });
    }
});