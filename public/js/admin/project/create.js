document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // Core Variables & DOM
    // ==========================================
    const form = document.getElementById('projectWizardForm');
    const steps = document.querySelectorAll('.wizard-step');
    const stepIndicators = document.querySelectorAll('.step');
    const progressBar = document.querySelector('.stepper-progress');
    
    const btnNext = document.getElementById('btn-next');
    const btnPrev = document.getElementById('btn-prev');
    const btnSubmits = document.querySelectorAll('.btn-submit');
    const featuresContainer = document.getElementById('features-container');
    
    let currentStep = 1;
    const totalSteps = steps.length;
    const STORAGE_KEY = 'laravel_marketplace_project_draft';

    // ==========================================
    // 1. Navigation & Stepper Logic
    // ==========================================
    function updateUI() {
        // Show/Hide Steps
        steps.forEach((step, index) => {
            step.classList.toggle('d-none', index + 1 !== currentStep);
            step.classList.toggle('active', index + 1 === currentStep);
        });

        // Update Stepper Visuals
        stepIndicators.forEach((indicator, index) => {
            const stepNum = index + 1;
            indicator.classList.toggle('active', stepNum === currentStep);
            indicator.classList.toggle('completed', stepNum < currentStep);
        });

        // Update Progress Bar
        const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        progressBar.style.width = `${progressPercentage}%`;

        // Buttons Visibility
        btnPrev.classList.toggle('d-none', currentStep === 1);
        
        if (currentStep === totalSteps) {
            btnNext.classList.add('d-none');
            btnSubmits.forEach(btn => btn.classList.remove('d-none'));
            buildPreview(); // Generate preview on last step
        } else {
            btnNext.classList.remove('d-none');
            btnSubmits.forEach(btn => btn.classList.add('d-none'));
        }

        saveToLocal(); // Save current step
    }

    // Next Button Click
    btnNext.addEventListener('click', () => {
        if (validateCurrentStep()) {
            currentStep++;
            updateUI();
        } else {
            form.classList.add('was-validated');
        }
    });

    // Prev Button Click
    btnPrev.addEventListener('click', () => {
        currentStep--;
        form.classList.remove('was-validated');
        updateUI();
    });

    // ==========================================
    // 2. Validation Logic
    // ==========================================
    function validateCurrentStep() {
        const currentStepEl = document.getElementById(`step-${currentStep}`);
        const inputs = currentStepEl.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.checkValidity()) isValid = false;
        });

        // Custom File Validation for Step 3
        if (currentStep === 3) {
            // Thumbnail check
            const thumb = document.getElementById('thumbnail');
            const thumbErr = document.querySelector('.thumb-error');
            // If empty and no preview exists in UI (restored from local storage)
            if (!thumb.files.length && document.getElementById('thumb-preview').classList.contains('d-none')) {
                thumbErr.classList.remove('d-none');
                isValid = false;
            } else {
                thumbErr.classList.add('d-none');
            }

            // Gallery check
            const gallery = document.getElementById('gallery');
            const galleryErr = document.querySelector('.gallery-error');
            const previewCount = document.getElementById('gallery-preview-container').children.length;
            if ((!gallery.files.length && previewCount === 0) || previewCount > 5) {
                galleryErr.classList.remove('d-none');
                isValid = false;
            } else {
                galleryErr.classList.add('d-none');
            }

            // Project File Check
            const srcFile = document.getElementById('project_file');
            const srcErr = document.querySelector('.source-error');
            const restoredFileName = document.getElementById('source-filename').textContent;
            if (!srcFile.files.length && !restoredFileName) {
                srcErr.classList.remove('d-none');
                isValid = false;
            } else {
                srcErr.classList.add('d-none');
            }
        }

        return isValid;
    }

    // ==========================================
    // 3. Slug Auto-Generation
    // ==========================================
    document.getElementById('title').addEventListener('input', function() {
        let slug = this.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
        document.getElementById('slug').value = slug;
        saveToLocal();
    });

    // ==========================================
    // 4. Dynamic Features
    // ==========================================
    document.getElementById('add-feature-btn').addEventListener('click', () => {
        addFeatureRow('');
        saveToLocal();
    });

    featuresContainer.addEventListener('click', (e) => {
        if (e.target.closest('.remove-feature-btn')) {
            e.target.closest('.feature-row').remove();
            saveToLocal();
        }
    });

    function addFeatureRow(value) {
        const row = document.createElement('div');
        row.className = 'feature-row input-group mb-2';
        row.innerHTML = `
            <span class="input-group-text bg-light cursor-move"><i class="bi bi-grip-vertical"></i></span>
            <input type="text" class="form-control premium-input feature-input" placeholder="Enter feature..." value="${value}" required>
            <button class="btn btn-outline-danger remove-feature-btn" type="button"><i class="bi bi-trash"></i></button>
        `;
        featuresContainer.appendChild(row);
        
        // Listen for save
        row.querySelector('input').addEventListener('input', saveToLocal);
    }

    // ==========================================
    // 5. File Upload Previews & Validation
    // ==========================================
    
    // Convert Image to resized Base64 for LocalStorage safely
    function compressImageToBase64(file, callback) {
        const reader = new FileReader();
        reader.readAsDataURL(file);
        reader.onload = event => {
            const img = new Image();
            img.src = event.target.result;
            img.onload = () => {
                const canvas = document.createElement('canvas');
                const MAX_WIDTH = 300; // Small size for local storage preview
                const scaleSize = MAX_WIDTH / img.width;
                canvas.width = MAX_WIDTH;
                canvas.height = img.height * scaleSize;
                
                const ctx = canvas.getContext('2d');
                ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
                callback(canvas.toDataURL('image/jpeg', 0.6));
            }
        }
    }

    // Thumbnail
    document.getElementById('thumbnail').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        if (file.size > 5 * 1024 * 1024) { alert('Max 5MB allowed.'); this.value=''; return; }
        
        const url = URL.createObjectURL(file);
        const preview = document.getElementById('thumb-preview');
        preview.src = url;
        preview.classList.remove('d-none');
        document.getElementById('thumb-message').classList.add('opacity-0');

        compressImageToBase64(file, base64 => {
            saveToLocal('thumbnailPreview', base64);
        });
    });

    // Gallery
    document.getElementById('gallery').addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        if (files.length > 5) { alert('Max 5 images allowed.'); this.value=''; return; }
        
        const container = document.getElementById('gallery-preview-container');
        container.innerHTML = '';
        let galleryB64s = [];

        files.forEach((file, index) => {
            if (file.size > 5 * 1024 * 1024) return;
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.className = 'gallery-thumb';
            container.appendChild(img);

            compressImageToBase64(file, base64 => {
                galleryB64s.push(base64);
                if (index === files.length - 1) saveToLocal('galleryPreviews', galleryB64s);
            });
        });
    });

    // Project File (ZIP/RAR) - Save only Name
    document.getElementById('project_file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;
        if (file.size > 500 * 1024 * 1024) { alert('Max 500MB allowed.'); this.value=''; return; }
        
        document.getElementById('source-message').classList.add('d-none');
        document.getElementById('source-preview').classList.remove('d-none');
        document.getElementById('source-filename').textContent = file.name;
        saveToLocal('projectFileName', file.name);
    });

    // ==========================================
    // 6. Preview Generation (Step 6)
    // ==========================================
    function buildPreview() {
        document.getElementById('prev-title').textContent = document.getElementById('title').value || 'Project Title';
        document.getElementById('prev-category').textContent = document.getElementById('category').value || 'Category';
        document.getElementById('prev-tech').textContent = document.getElementById('technology').value || 'Tech';
        document.getElementById('prev-desc').textContent = document.getElementById('short_description').value || 'Description';
        
        // Pricing
        const rPrice = document.getElementById('regular_price').value;
        const dPrice = document.getElementById('discount_price').value;
        
        if (dPrice && parseFloat(dPrice) > 0) {
            document.getElementById('prev-price').textContent = `$${parseFloat(dPrice).toFixed(2)}`;
            document.getElementById('prev-discount').textContent = `$${parseFloat(rPrice).toFixed(2)}`;
            document.getElementById('prev-discount').classList.remove('d-none');
        } else {
            document.getElementById('prev-price').textContent = rPrice ? `$${parseFloat(rPrice).toFixed(2)}` : 'Free';
            document.getElementById('prev-discount').classList.add('d-none');
        }

        // Featured Badge
        const isFeat = document.getElementById('is_featured').checked;
        document.getElementById('prev-featured-badge').classList.toggle('d-none', !isFeat);

        // Thumbnail
        const thumbPrev = document.getElementById('thumb-preview').src;
        if (thumbPrev) document.getElementById('prev-thumbnail').src = thumbPrev;

        // Features
        const fList = document.getElementById('prev-features-list');
        fList.innerHTML = '';
        document.querySelectorAll('.feature-input').forEach(input => {
            if(input.value.trim()) {
                fList.innerHTML += `<li class="mb-1"><i class="bi bi-check2 text-success me-2"></i>${input.value}</li>`;
            }
        });
    }

    // ==========================================
    // 7. LocalStorage Auto-Save & Restore
    // ==========================================
    
    // Listen to all text/select/checkbox inputs for save
    form.addEventListener('input', (e) => {
        if (!e.target.matches('input[type="file"]')) saveToLocal();
    });

    function saveToLocal(customKey = null, customValue = null) {
        let data = JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
        
        // Save Standard Inputs
        const formData = new FormData(form);
        for (let [key, value] of formData.entries()) {
            if (key !== 'thumbnail' && key !== 'gallery[]' && key !== 'project_file' && key !== 'doc_file' && key !== 'features[]') {
                data[key] = value;
            }
        }
        
        // Save Checkbox explicitly (FormData ignores unchecked)
        data['is_featured'] = document.getElementById('is_featured').checked;

        // Save Features
        const features = [];
        document.querySelectorAll('.feature-input').forEach(input => {
            if (input.value) features.push(input.value);
        });
        data['features'] = features;

        // Save Current Step
        data['currentStep'] = currentStep;

        // Save Custom Data (Images Base64/Filenames)
        if (customKey) data[customKey] = customValue;

        localStorage.setItem(STORAGE_KEY, JSON.stringify(data));
    }

    function restoreFromLocal() {
        const stored = localStorage.getItem(STORAGE_KEY);
        if (!stored) return;
        
        try {
            const data = JSON.parse(stored);
            
            // Restore Texts & Selects
            Object.keys(data).forEach(key => {
                const input = form.elements[key];
                if (input && input.type !== 'file' && input.type !== 'checkbox') {
                    input.value = data[key];
                }
            });

            // Restore Checkbox
            if (data.is_featured !== undefined) {
                document.getElementById('is_featured').checked = data.is_featured;
            }

            // Restore Features
            if (data.features && data.features.length > 0) {
                featuresContainer.innerHTML = ''; // Clear default
                data.features.forEach(val => addFeatureRow(val));
            }

            // Restore Image Previews
            if (data.thumbnailPreview) {
                const preview = document.getElementById('thumb-preview');
                preview.src = data.thumbnailPreview;
                preview.classList.remove('d-none');
                document.getElementById('thumb-message').classList.add('opacity-0');
            }

            if (data.galleryPreviews && data.galleryPreviews.length > 0) {
                const container = document.getElementById('gallery-preview-container');
                data.galleryPreviews.forEach(src => {
                    const img = document.createElement('img');
                    img.src = src;
                    img.className = 'gallery-thumb';
                    container.appendChild(img);
                });
            }

            // Restore File Names
            if (data.projectFileName) {
                document.getElementById('source-message').classList.add('d-none');
                document.getElementById('source-preview').classList.remove('d-none');
                document.getElementById('source-filename').textContent = data.projectFileName + " (Please re-select to upload)";
                document.getElementById('source-filename').classList.add('text-warning');
            }

            // Restore Step
            if (data.currentStep) {
                currentStep = parseInt(data.currentStep);
                updateUI();
            }
            
        } catch (e) {
            console.error('Error restoring auto-save data', e);
            localStorage.removeItem(STORAGE_KEY);
        }
    }

    // ==========================================
    // 8. Form Submission (Clear Storage)
    // ==========================================
    btnSubmits.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            
            // Set the status dropdown based on which button was clicked
            document.getElementById('status').value = btn.getAttribute('data-action');
            
            // Validate all
            if (form.checkValidity()) {
                // Here you would normally submit via AJAX or form.submit()
                // form.submit();
                
                alert(`Project ${btn.getAttribute('data-action')} successfully! Local storage cleared.`);
                localStorage.removeItem(STORAGE_KEY); // CLEAR STORAGE ON SUCCESS
                window.location.reload(); 
            } else {
                form.classList.add('was-validated');
                alert("Please ensure all required files are selected (ZIP/Images cannot be fully restored on refresh).");
                currentStep = 1; // Jump back to find error
                updateUI();
            }
        });
    });

    // Initialize UI
    restoreFromLocal();
    updateUI();
});